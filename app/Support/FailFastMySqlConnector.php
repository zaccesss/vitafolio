<?php

namespace App\Support;

use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Database\LostConnectionDetector;
use Throwable;

/**
 * The framework opens a lost connection twice, then runs the whole query again, which opens it twice more.
 * That is right for a dropped connection, which fails at once. Against a database that never replies each try
 * waited its full 15 seconds. One request took a minute and the host's own health check failed behind it.
 *
 * One stuck connection is not an outage though. On 27 December 2026 a single visitor was turned away while the
 * database answered everyone else. A page therefore gives a silent connection a short wait and opens one fresh
 * one. Only when both stay silent is the database taken to be out. The two waits together stay under the old one.
 */
class FailFastMySqlConnector extends MySqlConnector
{
    /** a refused or dropped connection fails in milliseconds. anything slower was a wait for no reply */
    public const SLOW_SECONDS = 3.0;

    /** how long a page waits for each reply on its connection. the usual pages are answered in well under a second */
    public const PAGE_REPLY_SECONDS = 7;

    public function createConnection($dsn, array $config, array $options)
    {
        DatabaseOutage::guard();
        // the driver copies the limit when a connection opens. it is put back straight after
        $usual = $this->isLongJob() ? false : ini_set('mysqlnd.net_read_timeout', (string) self::PAGE_REPLY_SECONDS);

        try {
            return $this->open($dsn, $config, $options);
        } finally {
            if ($usual !== false) {
                ini_set('mysqlnd.net_read_timeout', $usual);
            }
        }
    }

    private function open(string $dsn, array $config, array $options): mixed
    {
        $username = $config['username'] ?? null;
        $password = $config['password'] ?? null;

        try {
            return $this->createPdoConnection($dsn, $username, $password, $options);
        } catch (Throwable $e) {
            if (! (new LostConnectionDetector)->causedByLostConnection($e)) {
                throw $e;
            }
        }

        $started = microtime(true);
        try {
            return $this->createPdoConnection($dsn, $username, $password, $options);
        } catch (Throwable $e) {
            if (microtime(true) - $started >= self::SLOW_SECONDS) {
                DatabaseOutage::remember($e);
            }

            throw $e;
        }
    }

    /** the nightly run, the job feed and commands may send slow queries. they keep the limit from php.ini */
    private function isLongJob(): bool
    {
        return app()->runningInConsole() || request()->is('cron', 'jobs/feed');
    }
}
