<?php

namespace Tests\Feature;

use App\Jobs\PublishScheduledContentJob;
use App\Jobs\RefreshCacheJob;
use App\Jobs\RefreshSearchSuggestionsJob;
use App\Jobs\RefreshSitemapJob;
use App\Jobs\SendContactNotificationJob;
use App\Jobs\SendNewsletterEmailJob;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class QueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_contact_notification_job_dispatches(): void
    {
        Bus::fake();

        $message = ContactMessage::factory()->create();
        SendContactNotificationJob::dispatch($message);

        Bus::assertDispatched(SendContactNotificationJob::class);
    }

    public function test_refresh_cache_job_dispatches(): void
    {
        Bus::fake();

        RefreshCacheJob::dispatch();

        Bus::assertDispatched(RefreshCacheJob::class);
    }

    public function test_refresh_sitemap_job_dispatches(): void
    {
        Bus::fake();

        RefreshSitemapJob::dispatch();

        Bus::assertDispatched(RefreshSitemapJob::class);
    }

    public function test_publish_scheduled_content_job_dispatches(): void
    {
        Bus::fake();

        PublishScheduledContentJob::dispatch();

        Bus::assertDispatched(PublishScheduledContentJob::class);
    }

    public function test_all_jobs_are_registered(): void
    {
        $this->assertTrue(class_exists(SendNewsletterEmailJob::class));
        $this->assertTrue(class_exists(SendContactNotificationJob::class));
        $this->assertTrue(class_exists(RefreshCacheJob::class));
        $this->assertTrue(class_exists(RefreshSitemapJob::class));
        $this->assertTrue(class_exists(RefreshSearchSuggestionsJob::class));
        $this->assertTrue(class_exists(PublishScheduledContentJob::class));
    }
}
