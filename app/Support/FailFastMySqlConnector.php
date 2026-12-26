<?php

namespace App\Support;

use Illuminate\Database\Connectors\MySqlConnector;
use Throwable;

/**
 * The framework opens a lost connection twice, then runs the whole query again, which opens it twice more.
 * That is right for a dropped connection, which fails at once. Against a database that never replies each try
 * waits its full 15 seconds. One request took a minute and the host's own health check failed behind it.
 * A try that failed slowly is therefore the last one. A quick failure is still retried as before.
 */
class FailFastMySqlConnector extends MySqlConnector
{
    /** a sleeping database wakes well inside this; a refused or dropped connection fails in milliseconds */
    public const SLOW_SECONDS = 3.0;

    public function createConnection($dsn, array $config, array $options)
    {
        DatabaseOutage::guard();
        $started = microtime(true);

        try {
            return $this->createPdoConnection($dsn, $config['username'] ?? null, $config['password'] ?? null, $options);
        } catch (Throwable $e) {
            if (microtime(true) - $started >= self::SLOW_SECONDS) {
                DatabaseOutage::remember($e);

                throw $e;
            }

            return $this->tryAgainIfCausedByLostConnection($e, $dsn, $config['username'] ?? null, $config['password'] ?? null, $options);
        }
    }
}
