<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_index_loads(): void
    {
        ContactMessage::factory()->count(3)->create();
        $this->get(route('admin.contacts.index'))->assertStatus(200);
    }

    public function test_show_loads(): void
    {
        $contact = ContactMessage::factory()->create();
        $this->get(route('admin.contacts.show', $contact))->assertStatus(200);
    }

    public function test_mark_as_read(): void
    {
        $contact = ContactMessage::factory()->create(['status' => 'unread']);
        $this->post(route('admin.contacts.mark-read', $contact))->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $contact->id, 'status' => 'read']);
    }

    public function test_mark_as_replied(): void
    {
        $contact = ContactMessage::factory()->create(['status' => 'read']);
        $this->post(route('admin.contacts.mark-replied', $contact))->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $contact->id, 'status' => 'replied']);
    }

    public function test_delete(): void
    {
        $contact = ContactMessage::factory()->create();
        $this->delete(route('admin.contacts.destroy', $contact))->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $contact->id]);
    }

    public function test_bulk_mark_read(): void
    {
        $contacts = ContactMessage::factory()->count(3)->create(['status' => 'unread']);
        $this->post(route('admin.contacts.bulk-mark-read'), ['ids' => $contacts->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $contacts[0]->id, 'status' => 'read']);
    }
}
