<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\JobListing;
use App\Models\SupportTicket;
use App\Models\User;
use App\Support\Demos;
use App\Support\HelpTopics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Sends every address a stranger can reach the kind of thing a scanner sends. Each one has an answer
 * written down first. A new public route fails here until it has one too.
 */
class OddInputTest extends TestCase
{
    use RefreshDatabase;

    /** what a page, a form or a file answers when every value sent to it is odd */
    private const ANSWERS = [
        200 => [
            'GET /', 'GET about', 'GET privacy', 'GET cookies', 'GET terms', 'GET accessibility', 'GET copyright', 'GET features',
            'GET changelog', 'GET docs', 'GET help', 'GET help/{topic}', 'GET features/demo/{clip}', 'GET contact', 'GET contact/sent',
            'GET support', 'GET support/new', 'GET support/sent', 'GET offline', 'GET jobs', 'GET language', 'GET manifest.webmanifest',
            'GET robots.txt', 'GET sitemap.xml', 'GET .well-known/security.txt', 'GET up', 'GET up/db', 'GET login', 'GET register',
            'GET forgot-password', 'GET reset-password/{token}', 'GET passkeys/login/options', 'GET @{handle}', 'GET cv/{cv}',
            'GET cv/{cv}/og.png', 'GET cv/{cv}/qr.svg', 'GET cv/{cv}/pdf', 'GET cv/{cv}/word',
        ],
        // a form goes back to its page with the errors, a link goes on to where it leads
        302 => [
            'POST login', 'POST register', 'POST forgot-password', 'POST reset-password', 'POST passkeys/login', 'POST two-factor-challenge',
            'GET two-factor-challenge', 'GET .well-known/change-password', 'GET jobs/{job}/apply', 'POST language', 'POST contact',
            'POST support', 'POST cv/{cv}/report', 'POST cv/{cv}/message',
        ],
        // no token, no such thing or switched off here. None of these says which
        404 => [
            'POST cron', 'POST jobs/feed', 'GET indexnow.txt', 'GET .well-known/microsoft-identity-association.json',
            'GET auth/{provider}/redirect', 'GET auth/{provider}/callback', 'GET support/tickets/{ticket}',
            'POST support/tickets/{ticket}/reply', 'GET support/files/{attachment}', 'GET avatar/{user}', 'GET cv/{cv}/letter',
            'GET cv/{cv}/letter/pdf', 'GET cv/{cv}/letter/word', 'GET cv/{cv}/file', 'POST cv/{cv}/endorsements/{endorsement}/report',
        ],
    ];

    private const NAMES = [
        'q', 'where', 'kind', 'sector', 'sort', 'tags', 'availability', 'university', 'v', 'src', 'utm_source', 'locale', 'token', 'page',
        'email', 'password', 'password_confirmation', 'name', 'code', 'recovery_code', 'credential', 'state', 'error', 'category', 'subject',
        'body', 'message', 'sender_name', 'sender_email', 'website', 'reason', 'details', 'images', 'cf-turnstile-response',
    ];

    /** @return array<string, array{mixed}> */
    public static function oddValues(): array
    {
        return [
            'a list' => [['x']],
            'a list inside a list' => [['a' => ['b' => 'x']]],
            'nothing' => [''],
            'a null byte' => ["a\0b"],
            'broken text' => ["\xff\xfe"],
            '5,000 letters' => [str_repeat('a', 5000)],
            'a number too big to hold' => ['99999999999999999999'],
            'a minus number' => ['-1'],
            'an infinite number' => ['1e309'],
            'quotes and brackets' => ["'\"<%\\"],
            'an emoji and a direction mark' => ["\u{1F600}\u{202E}"],
        ];
    }

    /** @return list<string> every method and address that needs no account */
    private static function publicRoutes(): array
    {
        $found = [];
        foreach (Route::getRoutes()->getRoutes() as $route) {
            // the framework's own file routes check a signature and are not part of the site
            if (str_starts_with($route->uri(), 'storage/') || preg_match('/(^|,)auth(:|,|$)/', implode(',', $route->gatherMiddleware()))) {
                continue;
            }
            foreach (array_diff($route->methods(), ['HEAD']) as $method) {
                $found[] = $method.' '.$route->uri();
            }
        }

        return $found;
    }

    /** @return array<string, string> */
    private function realParts(): array
    {
        $cv = Cv::factory()->create();

        return [
            'cv' => (string) $cv->getRouteKey(), 'handle' => $cv->user->handle, 'user' => (string) $cv->user->getRouteKey(),
            'ticket' => (string) SupportTicket::factory()->create()->getRouteKey(), 'job' => (string) JobListing::factory()->create()->getRouteKey(),
            'topic' => (string) array_key_first(HelpTopics::ALL), 'clip' => Demos::CLIPS[0], 'provider' => 'google', 'token' => 'x',
            'attachment' => '1', 'endorsement' => '1',
        ];
    }

    public function test_the_threat_model_only_names_tests_that_exist(): void
    {
        preg_match_all('/`(test_\w+)`/', (string) file_get_contents(base_path('docs/threat-model.md')), $named);
        $code = implode('', array_map(file_get_contents(...), glob(base_path('tests/Feature/*.php')) ?: []));
        $this->assertGreaterThan(20, count($named[1]));
        foreach ($named[1] as $test) {
            $this->assertStringContainsString("function {$test}(", $code, $test);
        }
    }

    public function test_every_public_address_has_an_answer_written_down(): void
    {
        $listed = array_merge(...array_values(self::ANSWERS));
        $this->assertSame([], array_values(array_diff(self::publicRoutes(), $listed)), 'add the new public route to ANSWERS');
        $this->assertSame([], array_values(array_diff($listed, self::publicRoutes())), 'this route is gone or needs an account now');
    }

    #[DataProvider('oddValues')]
    public function test_odd_values_get_the_answer_written_down(mixed $value): void
    {
        Mail::fake();
        Http::fake();
        // the limits have tests of their own. Here they would answer before the page does
        $this->withoutMiddleware(ThrottleRequests::class);
        $parts = $this->realParts();
        $data = array_fill_keys(self::NAMES, $value);

        foreach (self::ANSWERS as $status => $routes) {
            foreach ($routes as $route) {
                [$method, $uri] = explode(' ', $route);
                $path = '/'.ltrim((string) preg_replace_callback('/\{(\w+)}/', fn (array $m): string => $parts[$m[1]], $uri), '/');
                $response = $method === 'GET' ? $this->get($path.'?'.http_build_query($data)) : $this->post($path, $data);
                $this->assertSame($status, $response->getStatusCode(), $route);
            }
        }
        $this->assertGuest();
        Mail::assertNothingOutgoing();
    }

    #[DataProvider('oddValues')]
    public function test_an_odd_part_of_an_address_is_never_a_server_error(mixed $value): void
    {
        if (! is_string($value) || $value === '') {
            $this->expectNotToPerformAssertions();

            return;
        }
        $this->withoutMiddleware(ThrottleRequests::class);
        // the reset form opens for any token and only says it is wrong once it is sent. Nobody can test tokens here
        foreach (array_diff(self::publicRoutes(), ['GET reset-password/{token}']) as $route) {
            [$method, $uri] = explode(' ', $route);
            if (! str_contains($uri, '{')) {
                continue;
            }
            $path = '/'.preg_replace('/\{\w+}/', rawurlencode(substr($value, 0, 900)), $uri);
            $status = $this->call($method, $path)->getStatusCode();
            $this->assertContains($status, [400, 404], $route);
        }
    }

    public function test_a_list_as_the_current_password_is_refused_on_every_form_that_asks_for_it(): void
    {
        $user = User::factory()->create();
        $before = $user->only(['password', 'email', 'name']);
        $forms = [
            ['PUT', '/user/password', 'updatePassword', ['password' => 'a-new-Passw0rd-here', 'password_confirmation' => 'a-new-Passw0rd-here']],
            ['PUT', '/user/profile-information', 'updateProfileInformation', ['name' => 'Someone Else', 'email' => 'new@example.com']],
            ['POST', '/account/sessions', 'sessions', []],
        ];
        foreach ($forms as [$method, $address, $bag, $rest]) {
            foreach ([['password'], ['a' => ['b' => 'password']]] as $list) {
                $this->actingAs($user)->from('/settings/security')->call($method, $address, $rest + ['current_password' => $list])
                    ->assertRedirect('/settings/security')->assertSessionHasErrorsIn($bag, 'current_password');
            }
        }
        $this->assertSame($before, $user->fresh()?->only(['password', 'email', 'name']));
    }
}
