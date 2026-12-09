<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ===== H5: Foreign key constraints =====

        // author_id → users.id on all content tables (nullable, nullOnDelete)
        $this->addAuthorForeignKey('blogs');
        $this->addAuthorForeignKey('books');
        $this->addAuthorForeignKey('events');
        $this->addAuthorForeignKey('fet_news');
        $this->addAuthorForeignKey('fet_video_news');
        $this->addAuthorForeignKey('gallery_albums');
        $this->addAuthorForeignKey('pen_articles');
        $this->addAuthorForeignKey('programs');
        $this->addAuthorForeignKey('pages');
        $this->addAuthorForeignKey('resources');

        // user_id → users.id on activity_logs (nullable, nullOnDelete)
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        // ===== H6: Composite indexes =====

        // ['status', 'featured', 'published_at'] on all featured+published content tables
        $this->addStatusFeaturedPublishedIndex('blogs');
        $this->addStatusFeaturedPublishedIndex('books');
        $this->addStatusFeaturedPublishedIndex('events');
        $this->addStatusFeaturedPublishedIndex('fet_news');
        $this->addStatusFeaturedPublishedIndex('fet_video_news');
        $this->addStatusFeaturedPublishedIndex('gallery_albums');
        $this->addStatusFeaturedPublishedIndex('pen_articles');
        $this->addStatusFeaturedPublishedIndex('programs');
        $this->addStatusFeaturedPublishedIndex('pages');
        $this->addStatusFeaturedPublishedIndex('resources');

        // Catch-up: ['status', 'published_at'] on fet_video_news (was created after the perf migration)
        Schema::table('fet_video_news', function (Blueprint $table) {
            $table->index(['status', 'published_at'], 'idx_fet_video_news_status_published_at');
        });

        // ===== Composite indexes for comment/like tables =====
        Schema::table('pen_feed_comments', function (Blueprint $table) {
            $table->index(['pen_feed_post_id', 'user_id', 'created_at'], 'idx_pen_feed_comments_post_user_created');
        });

        Schema::table('blog_comments', function (Blueprint $table) {
            $table->index(['blog_id', 'user_id', 'created_at'], 'idx_blog_comments_blog_user_created');
        });
    }

    public function down(): void
    {
        // Drop FK constraints (author_id)
        $this->dropAuthorForeignKey('blogs');
        $this->dropAuthorForeignKey('books');
        $this->dropAuthorForeignKey('events');
        $this->dropAuthorForeignKey('fet_news');
        $this->dropAuthorForeignKey('fet_video_news');
        $this->dropAuthorForeignKey('gallery_albums');
        $this->dropAuthorForeignKey('pen_articles');
        $this->dropAuthorForeignKey('programs');
        $this->dropAuthorForeignKey('pages');
        $this->dropAuthorForeignKey('resources');

        // Drop activity_logs FK
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Drop composite indexes
        $this->dropIndexIfExists('blogs', 'idx_blogs_status_featured_published_at');
        $this->dropIndexIfExists('books', 'idx_books_status_featured_published_at');
        $this->dropIndexIfExists('events', 'idx_events_status_featured_published_at');
        $this->dropIndexIfExists('fet_news', 'idx_fet_news_status_featured_published_at');
        $this->dropIndexIfExists('fet_video_news', 'idx_fet_video_news_status_featured_published_at');
        $this->dropIndexIfExists('gallery_albums', 'idx_gallery_albums_status_featured_published_at');
        $this->dropIndexIfExists('pen_articles', 'idx_pen_articles_status_featured_published_at');
        $this->dropIndexIfExists('programs', 'idx_programs_status_featured_published_at');
        $this->dropIndexIfExists('pages', 'idx_pages_status_featured_published_at');
        $this->dropIndexIfExists('resources', 'idx_resources_status_featured_published_at');

        // Drop catch-up index
        $this->dropIndexIfExists('fet_video_news', 'idx_fet_video_news_status_published_at');

        // Drop comment table indexes
        $this->dropIndexIfExists('pen_feed_comments', 'idx_pen_feed_comments_post_user_created');
        $this->dropIndexIfExists('blog_comments', 'idx_blog_comments_blog_user_created');
    }

    private function addAuthorForeignKey(string $table): void
    {
        Schema::table($table, function (Blueprint $table) {
            $table->foreign('author_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    private function dropAuthorForeignKey(string $table): void
    {
        Schema::table($table, function (Blueprint $table) {
            $table->dropForeign(['author_id']);
        });
    }

    private function addStatusFeaturedPublishedIndex(string $table): void
    {
        $indexName = 'idx_'.str_replace('.', '_', $table).'_status_featured_published_at';

        Schema::table($table, function (Blueprint $table) use ($indexName) {
            $table->index(['status', 'featured', 'published_at'], $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        Schema::table($table, function (Blueprint $table) use ($indexName) {
            $table->dropIndex($indexName);
        });
    }
};
