<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * An address or a form can carry a list where one value belongs (?token[]=x). It is nearly always
 * a scanner. It has to be treated as a missing value and never end in a server error.
 */
class ListInputTest extends TestCase
{
    use RefreshDatabase;

    private function ticket(): SupportTicket
    {
        return SupportTicket::create([
            'name' => 'Sam', 'email' => 'sam@example.com', 'category' => 'account', 'subject' => 'Cannot sign in',
            'status' => 'open', 'token_hash' => hash('sha256', 'secret'), 'last_activity_at' => now(),
        ]);
    }

    public function test_a_list_as_the_ticket_token_opens_nothing(): void
    {
        Mail::fake();
        $ticket = $this->ticket();

        $this->get('/support/tickets/'.$ticket->id.'?token[]=secret')->assertNotFound();
        $this->get('/support/tickets/'.$ticket->id.'?token[a][b]=secret')->assertNotFound();
        $this->post(route('support.reply', $ticket), ['token' => ['secret'], 'body' => 'Let me in'])->assertNotFound();
        $this->assertSame(0, $ticket->messages()->count());
        // the real link still works
        $this->get(route('support.show', ['ticket' => $ticket, 'token' => 'secret']))->assertOk();
    }

    public function test_a_list_as_an_attachment_token_opens_nothing(): void
    {
        $message = $this->ticket()->messages()->create(['body' => 'See the picture', 'from_staff' => false]);
        $file = $message->attachments()->create(['public_id' => 'x', 'extension' => 'png', 'original_name' => 'x.png', 'size' => 1]);

        $this->get('/support/files/'.$file->id.'?token[]=secret')->assertNotFound();
    }

    public function test_the_public_pages_ignore_lists_in_the_address(): void
    {
        foreach (['/jobs?kind[]=x&sector[]=x&q[]=x&where[]=x', '/?q[]=x&sort[]=x&tags=x', '/language?locale[]=x', '/login?email[]=x', '/register?email[]=x'] as $address) {
            $this->assertLessThan(500, $this->get($address)->getStatusCode(), $address);
        }
        $this->get('/jobs?kind[]=x&sector[]=x&q[]=x&where[]=x')->assertOk();
    }

    public function test_the_editors_ignore_a_list_as_the_template(): void
    {
        $user = User::factory()->create();
        $cv = Cv::factory()->for($user)->create();

        $this->actingAs($user)->get(route('cvs.latex', $cv).'?template[]=x')->assertOk();
        $this->actingAs($user)->get(route('cvs.edit', [$cv, 'letter']).'?template[]=x')->assertOk();
        $this->actingAs($user)->get(route('cvs.edit', [$cv, 'details']).'?template[]=x')->assertOk();
    }

    public function test_signing_in_with_lists_is_refused_and_not_an_error(): void
    {
        $this->from('/login')->post('/login', ['email' => ['a@example.com'], 'password' => ['x']])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->get('/login')->assertOk();
        $this->assertGuest();
    }

    public function test_a_form_sent_with_lists_comes_back_with_errors(): void
    {
        foreach (['/support/new' => route('support.store'), '/register' => '/register', '/forgot-password' => '/forgot-password', '/contact' => '/contact'] as $page => $target) {
            $this->from($page)->post($target, array_fill_keys(['name', 'email', 'password', 'category', 'subject', 'body', 'message', 'sender_name', 'sender_email'], ['x']))
                ->assertRedirect($page)->assertSessionHasErrors($page === '/contact' ? 'sender_email' : 'email');
            $this->get($page)->assertOk();
        }
    }
}
