<?php

namespace Tests\Feature\Admin;

use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterManagementTest extends TestCase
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
        NewsletterSubscriber::factory()->count(3)->create();
        $this->get(route('admin.newsletter.index'))->assertStatus(200);
    }

    public function test_show_loads(): void
    {
        $subscriber = NewsletterSubscriber::factory()->create();
        $this->get(route('admin.newsletter.show', $subscriber))->assertStatus(200);
    }

    public function test_subscribe(): void
    {
        $subscriber = NewsletterSubscriber::factory()->create(['status' => 'unsubscribed']);
        $this->post(route('admin.newsletter.subscribe', $subscriber))->assertRedirect();
        $this->assertDatabaseHas('newsletter_subscribers', ['id' => $subscriber->id, 'status' => 'subscribed']);
    }

    public function test_unsubscribe(): void
    {
        $subscriber = NewsletterSubscriber::factory()->create(['status' => 'subscribed']);
        $this->post(route('admin.newsletter.unsubscribe', $subscriber))->assertRedirect();
        $this->assertDatabaseHas('newsletter_subscribers', ['id' => $subscriber->id, 'status' => 'unsubscribed']);
    }

    public function test_delete(): void
    {
        $subscriber = NewsletterSubscriber::factory()->create();
        $this->delete(route('admin.newsletter.destroy', $subscriber))->assertRedirect();
        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $subscriber->id]);
    }

    public function test_export_csv(): void
    {
        NewsletterSubscriber::factory()->count(3)->create();
        $this->get(route('admin.newsletter.export-csv'))->assertStatus(200);
    }

    public function test_export_json(): void
    {
        NewsletterSubscriber::factory()->count(3)->create();
        $this->get(route('admin.newsletter.export-json'))->assertStatus(200);
    }
}
