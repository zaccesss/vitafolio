<?php

namespace App\Http\Controllers;

use App\Support\DatabaseOutage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * answers at /up/db for monitors that need to know the database is reachable. it sits outside the
 * web middleware group, so a check never starts a session, sets a cookie or writes a row
 */
class DatabaseHealthController extends Controller
{
    private const KEY = 'health:database';

    private const UP_SECONDS = 600;

    private const DOWN_SECONDS = 60;

    public function __invoke(): JsonResponse
    {
        // anyone can call this address and a flood of requests must not become a flood of queries. a good
        // answer is kept for ten minutes because each check also wakes a sleeping database, which spends the
        // free allowance for as long as it stays awake
        $up = Cache::get(self::KEY);
        // a page that failed since then is newer news than a good answer
        if ($up === null || ($up === 1 && DatabaseOutage::isRemembered())) {
            $up = $this->ask();
            Cache::put(self::KEY, $up, $up === 1 ? self::UP_SECONDS : self::DOWN_SECONDS);
        }

        // the 503 is the signal; reporting every failed poll would flood the error tracker
        return response()->json(['status' => $up === 1 ? 'up' : 'down'], $up === 1 ? 200 : 503, ['Cache-Control' => 'no-store']);
    }

    private function ask(): int
    {
        try {
            DatabaseOutage::ask();
            DatabaseOutage::forget();

            return 1;
        } catch (Throwable $e) {
            DatabaseOutage::remember($e);

            return 0;
        }
    }
}
