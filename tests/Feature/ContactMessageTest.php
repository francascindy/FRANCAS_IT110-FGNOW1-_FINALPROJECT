<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_send_a_message()
    {
        $this->post('/contact', [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'subject' => 'Hello',
            'message' => 'Nice portfolio!',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@example.com', 'read_at' => null]);
    }

    public function test_an_incomplete_message_is_not_saved()
    {
        $this->post('/contact', ['name' => 'Ana', 'email' => 'not-an-email'])
            ->assertSessionHasErrors(['email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_the_owner_can_mark_a_message_as_read()
    {
        $message = ContactMessage::factory()->create();
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get('/manage/messages')->assertOk();
        $this->actingAs($owner)->patch("/manage/messages/{$message->id}/read")->assertRedirect('/manage/messages');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_only_the_owner_can_use_the_inbox()
    {
        $message = ContactMessage::factory()->create();

        $this->get('/manage/messages')->assertRedirect('/login');

        $visitor = User::factory()->create();
        $this->actingAs($visitor)->get('/manage/messages')->assertForbidden();
        $this->actingAs($visitor)->patch("/manage/messages/{$message->id}/read")->assertForbidden();

        $this->assertNull($message->fresh()->read_at);
    }
}
