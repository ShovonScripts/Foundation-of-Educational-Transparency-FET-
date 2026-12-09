<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Public\ContactForm;
use App\Livewire\Public\GlobalSearch;
use App\Livewire\Public\NewsletterSubscribe;
use App\Livewire\Public\PenFeed;
use App\Models\Blog;
use App\Models\PenFeedPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class LivewirePublicComponentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_search_filters_and_finds_published_content(): void
    {
        Blog::factory()->create([
            'title' => 'Transparency Initiative Report',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        Livewire::test(GlobalSearch::class)
            ->set('query', 'Transparency')
            ->assertSee('Initiative Report')
            ->call('toggleType', 'Blog')
            ->assertDontSee('Initiative Report')
            ->call('toggleType', 'Blog')
            ->assertSee('Initiative Report');
    }

    public function test_newsletter_subscribe_validates_and_saves_subscriber(): void
    {
        Livewire::test(NewsletterSubscribe::class)
            ->set('email', 'invalid-email')
            ->call('subscribe')
            ->assertHasErrors(['email'])
            ->set('email', 'reader@example.com')
            ->call('subscribe')
            ->assertHasNoErrors()
            ->assertSet('successMessage', 'Successfully subscribed to the newsletter!');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
            'status' => 'subscribed',
        ]);
    }

    public function test_contact_form_validates_and_creates_message(): void
    {
        Queue::fake();

        Livewire::test(ContactForm::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('subject', 'Partnership Inquiry')
            ->set('message', 'We would like to collaborate with FET.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('successMessage', 'Thank you for your message. We will get back to you soon.');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'jane@example.com',
            'subject' => 'Partnership Inquiry',
        ]);
    }

    public function test_pen_feed_creates_post_likes_and_comments(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(PenFeed::class)
            ->set('body', 'Education transparency matters for every student.')
            ->call('createPost')
            ->assertHasNoErrors()
            ->assertSee('Education transparency matters for every student.');

        $post = PenFeedPost::firstOrFail();

        Livewire::actingAs($user)
            ->test(PenFeed::class)
            ->call('toggleLike', $post->id)
            ->set("commentInputs.{$post->id}", 'Completely agree!')
            ->call('addComment', $post->id)
            ->assertSee('Completely agree!');

        $this->assertDatabaseHas('pen_feed_likes', [
            'pen_feed_post_id' => $post->id,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('pen_feed_comments', [
            'pen_feed_post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'Completely agree!',
        ]);
    }
}
