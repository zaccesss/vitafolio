<?php

namespace App\Support;

use Illuminate\Database\LostConnectionDetector;
use Throwable;

/**
 * Tells an outage of the database apart from an ordinary query error. The free plan refuses every
 * query once its monthly allowance is used up. A refused or dropped connection looks the same to a
 * visitor, so both get the "back shortly" page instead of a server error.
 */
class DatabaseOutage
{
    public static function is(Throwable $e): bool
    {
        for ($cause = $e; $cause !== null; $cause = $cause->getPrevious()) {
            if (str_contains($cause->getMessage(), 'usage quota') || (new LostConnectionDetector)->causedByLostConnection($cause)) {
                return true;
            }
        }

        return false;
    }
}
