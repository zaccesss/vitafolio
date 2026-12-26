<?php

namespace App\Providers;

use App\Listeners\SendSecurityNotice;
use App\Models\User;
use App\Support\DatabaseOutage;
use App\Support\FailFastMySqlConnector;
use App\Support\LazyDatabaseSessionHandler;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Events\PasswordUpdatedViaController;
use Laravel\Fortify\Events\RecoveryCodesGenerated;
use Laravel\Fortify\Events\TwoFactorAuthenticationConfirmed;
use Laravel\Fortify\Events\TwoFactorAuthenticationDisabled;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;
use Laravel\Passkeys\Events\PasskeyDeleted;
use Laravel\Passkeys\Events\PasskeyRegistered;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Microsoft\Provider as MicrosoftProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('db.connector.mysql', FailFastMySqlConnector::class);
    }

    public function boot(): void
    {
        // every sign-in change is emailed to the account holder and written to the audit log
        foreach ([
            PasswordReset::class, PasswordUpdatedViaController::class, TwoFactorAuthenticationConfirmed::class,
            TwoFactorAuthenticationDisabled::class, RecoveryCodesGenerated::class, PasskeyRegistered::class,
            PasskeyDeleted::class, Login::class, Logout::class, Failed::class, Lockout::class, TwoFactorAuthenticationFailed::class,
        ] as $event) {
            Event::listen($event, SendSecurityNotice::class);
        }

        // once the database is known to be out, a query fails at once instead of waiting for no reply.
        // building the connection object does not open a connection
        DB::connection()->beforeExecuting(fn () => DatabaseOutage::guard());

        // database sessions skip the write when nothing changed, which saves most of their requests
        Session::extend('database', fn ($app) => new LazyDatabaseSessionHandler(
            $app['db']->connection(config('session.connection')),
            config('session.table'),
            (int) config('session.lifetime'),
            $app,
        ));

        // /up stays free of the database on purpose: the host polls it every few seconds, so a database
        // query there spends the database's monthly allowance and turns a database outage into a
        // restart loop. /up/db checks the database separately for monitors that need it

        // replies to automated mail reach a monitored inbox. a global reply-to in config/mail.php
        // would be added beside a contact message's own reply-to, so it is filled only when empty
        Event::listen(function (MessageSending $event): void {
            $replyTo = config('vitafolio.reply_to');
            if (filled($replyTo) && $event->message->getReplyTo() === []) {
                $event->message->replyTo((string) $replyTo);
            }
        });

        // microsoft sign-in comes from the socialite providers package rather than socialite itself
        Event::listen(fn (SocialiteWasCalled $event) => $event->extendSocialite('microsoft', MicrosoftProvider::class));

        // tls ends at the host's proxy, so generated links are forced to https in production
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
            // every generated link uses the configured address, never the host a request claimed
            URL::forceRootUrl((string) config('app.url'));
        }

        // bcrypt ignores everything past 72 bytes. uncompromised() checks the password
        // against known breaches using k-anonymity, so only a hash prefix leaves the server
        Password::defaults(fn () => Password::min(10)->max(72)->letters()->numbers()->uncompromised());

        Gate::define('admin', fn (User $user) => $user->isAdmin());

        RateLimiter::for('reports', fn (Request $request) => Limit::perHour(5)->by($request->ip()));
        // tickets and replies: enough for a real conversation, too few for a flood
        RateLimiter::for('tickets', fn (Request $request) => Limit::perHour(10)->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('messages', fn (Request $request) => [
            Limit::perHour(5)->by('ip:'.$request->ip()),
            Limit::perDay(20)->by('ip-day:'.$request->ip()),
        ]);
        // endorsements come from signed-in accounts, so the limit follows the account as well as the address
        RateLimiter::for('endorsements', fn (Request $request) => [
            Limit::perHour(10)->by('user:'.$request->user()?->id),
            Limit::perHour(20)->by('ip:'.$request->ip()),
        ]);
        RateLimiter::for('pdf', fn (Request $request) => Limit::perMinute(6)->by($request->ip()));
        RateLimiter::for('uploads', fn (Request $request) => Limit::perMinute(10)->by((string) $request->user()?->id));
    }
}
