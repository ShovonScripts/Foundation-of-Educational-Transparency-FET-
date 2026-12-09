<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Critical: FK columns with zero indexes ──
        Schema::table('media', function (Blueprint $table) {
            $table->index('uploaded_by');
        });

        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->index('author_id');
        });

        // ── [status, published_at] composites for content tables ──
        Schema::table('pages', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
            $table->index(['status', 'start_date']);
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('pen_articles', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('books', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('fet_news', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('resources', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
        });

        // ── [status, sort_order] composites for display tables ──
        Schema::table('executive_committee', function (Blueprint $table) {
            $table->index(['status', 'sort_order']);
        });

        Schema::table('advisory_committee', function (Blueprint $table) {
            $table->index(['status', 'sort_order']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->index(['status', 'sort_order']);
            $table->index(['featured', 'status']);
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->index(['category', 'status']);
            $table->index(['status', 'sort_order']);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->index(['status', 'sort_order']);
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->index(['status', 'sort_order']);
            $table->index(['type', 'status']);
        });

        // ── Additional useful indexes ──
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('action');
            $table->index(['module', 'action']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index('end_date');
        });

        Schema::table('resources', function (Blueprint $table) {
            $table->index('file_type');
        });

        Schema::table('fet_news', function (Blueprint $table) {
            $table->index('news_source');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->index('type');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index('read_at');
            $table->index('replied_at');
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->index('subscribed_at');
            $table->index('unsubscribed_at');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex(['uploaded_by']);
        });

        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropIndex(['author_id']);
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['status', 'start_date']);
            $table->dropIndex(['end_date']);
        });

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('pen_articles', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
        });

        Schema::table('fet_news', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['news_source']);
        });

        Schema::table('resources', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['file_type']);
        });

        Schema::table('executive_committee', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
        });

        Schema::table('advisory_committee', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
            $table->dropIndex(['featured', 'status']);
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropIndex(['category', 'status']);
            $table->dropIndex(['status', 'sort_order']);
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
            $table->dropIndex(['type', 'status']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['action']);
            $table->dropIndex(['module', 'action']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropIndex(['type']);
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['read_at']);
            $table->dropIndex(['replied_at']);
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropIndex(['subscribed_at']);
            $table->dropIndex(['unsubscribed_at']);
        });
    }
};
