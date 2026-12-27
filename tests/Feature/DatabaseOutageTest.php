<?php

namespace Tests\Feature;

use App\Exceptions\DatabaseUnavailable;
use App\Support\DatabaseOutage;
use App\Support\FailFastMySqlConnector;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use PDO;
use PDOException;
use ReflectionProperty;
use RuntimeException;
use Tests\TestCase;

class DatabaseOutageTest extends TestCase
{
    private function quotaError(): QueryException
    {
        return new QueryException('mysql', 'select 1', [], new PDOException(
            'SQLSTATE[HY000] [1105] Due to the usage quota being exhausted, access to the cluster has been restricted.'
        ));
    }

    public function test_an_exhausted_or_unreachable_database_is_told_apart_from_other_errors(): void
    {
        $this->assertTrue(DatabaseOutage::is($this->quotaError()));
        $this->assertTrue(DatabaseOutage::is(new PDOException('SQLSTATE[HY000] [2002] Connection refused')));
        $this->assertFalse(DatabaseOutage::is(new QueryException('mysql', 'select x', [], new PDOException("Unknown column 'x'"))));
        $this->assertFalse(DatabaseOutage::is(new RuntimeException('something else')));
    }

    public function test_a_page_shows_back_shortly_instead_of_a_server_error_when_the_database_refuses(): void
    {
        Route::get('/outage-probe', fn () => throw $this->quotaError());

        $this->get('/outage-probe')->assertStatus(503)->assertHeader('Retry-After', '120')->assertSee(__('Back shortly'));
        $this->getJson('/outage-probe')->assertStatus(503)->assertJson(['message' => 'Service unavailable']);
    }

    public function test_an_ordinary_query_error_is_still_a_server_error(): void
    {
        Route::get('/query-probe', fn () => throw new QueryException('mysql', 'select x', [], new PDOException("Unknown column 'x'")));

        $this->get('/query-probe')->assertStatus(500);
    }

    private function stalledError(): QueryException
    {
        return new QueryException('mysql', 'select * from job_listings', [], new PDOException('SQLSTATE[HY000]: General error: 2006 MySQL server has gone away'));
    }

    public function test_the_page_after_a_failure_answers_without_asking_the_database(): void
    {
        $queries = 0;
        DB::listen(function () use (&$queries) {
            $queries++;
        });
        Route::get('/outage-probe', fn () => throw $this->stalledError());
        Route::get('/query-probe', fn () => DB::select('select 1'));

        $this->get('/query-probe')->assertOk();
        $this->assertSame(1, $queries);
        $this->get('/outage-probe')->assertStatus(503);
        $this->get('/query-probe')->assertStatus(503)->assertSee(__('Back shortly'));
        $this->assertSame(1, $queries);

        // the wait ends by itself and the site comes back even when nothing calls the health check
        $this->travel(DatabaseOutage::REMEMBER_SECONDS + 1)->seconds();
        $this->get('/query-probe')->assertOk();
    }

    public function test_a_page_turned_away_never_extends_the_outage(): void
    {
        DatabaseOutage::remember($this->stalledError());
        $this->travel(DatabaseOutage::REMEMBER_SECONDS - 10)->seconds();
        Route::get('/query-probe', fn () => DB::select('select 1'));
        $this->get('/query-probe')->assertStatus(503);

        $this->travel(11)->seconds();
        $this->assertFalse(DatabaseOutage::isRemembered());
    }

    public function test_an_ordinary_error_is_never_remembered_as_an_outage(): void
    {
        DatabaseOutage::remember(new QueryException('mysql', 'select x', [], new PDOException("Unknown column 'x'")));

        $this->assertFalse(DatabaseOutage::isRemembered());
    }

    public function test_pages_without_data_keep_working_for_a_new_visitor_during_an_outage(): void
    {
        config(['session.driver' => 'database']);
        DatabaseOutage::remember($this->stalledError());

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Macintosh) Safari/605.1.15')->get(route('about'))->assertOk();
        $this->get(route('jobs'))->assertStatus(503);
    }

    public function test_the_health_check_reads_a_stored_row_and_ends_a_remembered_outage(): void
    {
        $sql = [];
        DB::listen(function ($query) use (&$sql) {
            $sql[] = $query->sql;
        });
        $this->artisan('migrate:install');
        $sql = [];
        $this->get('/up/db')->assertOk();
        $this->assertSame(['select migration from migrations limit 1'], $sql);

        DatabaseOutage::remember($this->stalledError());
        $this->get('/up/db')->assertOk()->assertExactJson(['status' => 'up']);
        $this->assertFalse(DatabaseOutage::isRemembered());
        $this->assertCount(2, $sql);
    }

    public function test_an_outage_is_logged_once_and_never_sent_to_the_error_tracker(): void
    {
        Exceptions::fake();
        Log::spy();
        Route::get('/outage-probe', fn () => throw $this->stalledError());
        // the shape of the report on 27 december: the query error the framework wraps around a turned away page
        Route::get('/turned-away', fn () => throw new QueryException('mysql', 'select 1', [], new DatabaseUnavailable('The database is not answering.')));
        Route::get('/broken-probe', fn () => throw new QueryException('mysql', 'select x', [], new PDOException("Unknown column 'x'")));

        $this->get('/outage-probe')->assertStatus(503);
        $this->get('/outage-probe')->assertStatus(503);
        $this->get('/turned-away')->assertStatus(503);
        Exceptions::assertNothingReported();
        Log::shouldHaveReceived('warning')->once();

        // a real mistake in a query still arrives
        $this->get('/broken-probe')->assertStatus(500);
        Exceptions::assertReported(QueryException::class);
    }

    /** a connector that fails after a set wait and counts how often it was asked to connect */
    private function connector(float $seconds): FailFastMySqlConnector
    {
        return new class($seconds) extends FailFastMySqlConnector
        {
            public int $tries = 0;

            public function __construct(private float $seconds) {}

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
            {
                $this->tries++;
                usleep((int) ($this->seconds * 1_000_000));

                throw new PDOException('SQLSTATE[HY000] [2006] MySQL server has gone away');
            }
        };
    }

    public function test_two_silent_connections_are_remembered_as_an_outage(): void
    {
        $connector = $this->connector(FailFastMySqlConnector::SLOW_SECONDS + 0.05);
        try {
            $connector->createConnection('mysql:host=example.test', [], []);
            $this->fail('the connection should have failed');
        } catch (PDOException) {
        }

        $this->assertSame(2, $connector->tries);
        $this->assertTrue(DatabaseOutage::isRemembered());

        // the framework's own second go is turned away before it can wait again
        $this->expectException(DatabaseUnavailable::class);
        $connector->createConnection('mysql:host=example.test', [], []);
    }

    public function test_one_stuck_connection_is_replaced_by_a_fresh_one(): void
    {
        $connector = new class extends FailFastMySqlConnector
        {
            public int $tries = 0;

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
            {
                if (++$this->tries === 1) {
                    throw new PDOException('SQLSTATE[HY000] [2006] MySQL server has gone away');
                }

                return new PDO('sqlite::memory:');
            }
        };

        $this->assertInstanceOf(PDO::class, $connector->createConnection('mysql:host=example.test', [], []));
        $this->assertSame(2, $connector->tries);
        $this->assertFalse(DatabaseOutage::isRemembered());
    }

    public function test_a_page_waits_less_for_a_reply_than_a_long_job_and_the_limit_is_put_back(): void
    {
        $connector = new class extends FailFastMySqlConnector
        {
            public string|false $limit = false;

            protected function createPdoConnection($dsn, $username, #[\SensitiveParameter] $password, $options)
            {
                $this->limit = ini_get('mysqlnd.net_read_timeout');

                return new PDO('sqlite::memory:');
            }
        };
        $usual = ini_get('mysqlnd.net_read_timeout');
        if ($usual === false) {
            $this->markTestSkipped('this php has no mysql driver');
        }
        $console = new ReflectionProperty($this->app, 'isRunningInConsole');

        // tests run in the console. a page is played by switching that answer off
        $connector->createConnection('mysql:host=example.test', [], []);
        $this->assertSame($usual, $connector->limit);

        $console->setValue($this->app, false);
        foreach (['/jobs' => (string) FailFastMySqlConnector::PAGE_REPLY_SECONDS, '/cron' => $usual, '/jobs/feed' => $usual] as $path => $limit) {
            $this->app->instance('request', Request::create($path));
            $connector->createConnection('mysql:host=example.test', [], []);
            $this->assertSame($limit, $connector->limit, $path);
            $this->assertSame($usual, ini_get('mysqlnd.net_read_timeout'));
        }
        $console->setValue($this->app, true);
    }

    public function test_a_connection_that_drops_at_once_is_still_tried_again(): void
    {
        $connector = $this->connector(0);
        try {
            $connector->createConnection('mysql:host=example.test', [], []);
            $this->fail('the connection should have failed');
        } catch (PDOException) {
        }

        $this->assertSame(2, $connector->tries);
        $this->assertFalse(DatabaseOutage::isRemembered());
    }

    public function test_the_mysql_driver_uses_the_connector_that_fails_fast(): void
    {
        $this->assertInstanceOf(FailFastMySqlConnector::class, $this->app->make('db.connector.mysql'));
    }
}
