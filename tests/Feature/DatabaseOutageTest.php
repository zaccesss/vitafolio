<?php

namespace Tests\Feature;

use App\Support\DatabaseOutage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Route;
use PDOException;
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

        $this->get('/outage-probe')->assertStatus(503)->assertHeader('Retry-After', '300')->assertSee(__('Back shortly'));
        $this->getJson('/outage-probe')->assertStatus(503)->assertJson(['message' => 'Service unavailable']);
    }

    public function test_an_ordinary_query_error_is_still_a_server_error(): void
    {
        Route::get('/query-probe', fn () => throw new QueryException('mysql', 'select x', [], new PDOException("Unknown column 'x'")));

        $this->get('/query-probe')->assertStatus(500);
    }
}
