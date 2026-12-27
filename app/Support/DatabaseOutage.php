<?php

namespace App\Support;

use App\Exceptions\DatabaseUnavailable;
use Illuminate\Database\LostConnectionDetector;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Tells an outage of the database apart from an ordinary query error. The free plan refuses every
 * query once its monthly allowance is used up. A refused or dropped connection looks the same to a
 * visitor, so both get the "back shortly" page instead of a server error.
 *
 * It also remembers an outage for two minutes. A database that accepts a query and never replies
 * costs each visitor several waits of 15 seconds and the free host only has two request threads. A
 * handful of visits used to hold up every page on the site. While an outage is remembered, a page that
 * needs the database fails straight away and the pages that do not need it keep working.
 */
class DatabaseOutage
{
    /** matches the Retry-After header sent with the "back shortly" page */
    public const REMEMBER_SECONDS = 120;

    private const KEY = 'database:outage';

    /** true while a health check asks the database whether it is back */
    private static bool $probing = false;

    public static function is(Throwable $e): bool
    {
        for ($cause = $e; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof DatabaseUnavailable || str_contains($cause->getMessage(), 'usage quota') || (new LostConnectionDetector)->causedByLostConnection($cause)) {
                return true;
            }
        }

        return false;
    }

    /** remembers a failure that really came from the database, never one this class raised itself */
    public static function remember(Throwable $e): void
    {
        if (self::is($e) && ! self::raisedHere($e)) {
            // one line per outage. the uptime monitor on /up/db sends the alert and the error tracker hears nothing
            if (! self::isRemembered()) {
                Log::warning('the database is not answering', ['reason' => ($e->getPrevious() ?? $e)->getMessage()]);
            }
            Cache::put(self::KEY, true, self::REMEMBER_SECONDS);
        }
    }

    public static function forget(): void
    {
        Cache::forget(self::KEY);
    }

    public static function isRemembered(): bool
    {
        return (bool) Cache::get(self::KEY, false);
    }

    /** runs before every query. a known outage then never costs another wait */
    public static function guard(): void
    {
        if (! self::$probing && self::isRemembered()) {
            throw new DatabaseUnavailable('The database is not answering.');
        }
    }

    /**
     * asks the database for a stored row and throws when it cannot give one. a bare "select 1" is answered
     * without touching storage. it kept working on 26 December 2026 while every real page failed
     */
    public static function ask(?string $connection = null): void
    {
        self::$probing = true;
        try {
            // opened on its own first. a query would open a failed connection a second time
            DB::connection($connection)->getPdo();
            DB::connection($connection)->select('select migration from migrations limit 1');
        } catch (QueryException $e) {
            // a new database has no tables yet. saying so is still an answer
            if ($e->getCode() !== '42S02' && ! str_contains($e->getMessage(), 'no such table')) {
                throw $e;
            }
        } finally {
            self::$probing = false;
        }
    }

    private static function raisedHere(Throwable $e): bool
    {
        for ($cause = $e; $cause !== null; $cause = $cause->getPrevious()) {
            if ($cause instanceof DatabaseUnavailable) {
                return true;
            }
        }

        return false;
    }
}
