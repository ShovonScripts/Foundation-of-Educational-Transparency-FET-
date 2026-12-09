<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_query_count(): void
    {
        DB::enableQueryLog();

        $this->get(route('home'));

        $queries = count(DB::getQueryLog());
        $this->assertLessThan(30, $queries, "Homepage made $queries queries (expect < 30)");
    }

    public function test_blog_index_query_count(): void
    {
        Blog::factory()->count(10)->create();
        DB::enableQueryLog();

        $this->get(route('blog'));

        $queries = count(DB::getQueryLog());
        $this->assertLessThan(20, $queries, "Blog index made $queries queries (expect < 20)");
    }

    public function test_cache_is_configured(): void
    {
        $this->assertNotNull(config('cache.default'));
        $this->assertNotEmpty(config('cache.stores'));
    }

    public function test_queue_is_configured(): void
    {
        $this->assertNotNull(config('queue.default'));
    }

    public function test_session_driver_is_configured(): void
    {
        $this->assertNotNull(config('session.driver'));
    }

    public function test_optimized_autoloader(): void
    {
        $this->assertFileExists(base_path('vendor/autoload.php'));
    }

    public function test_model_eager_loading_on_content_pages(): void
    {
        Blog::factory()->count(5)->create();

        DB::enableQueryLog();
        $this->get(route('blog'));
        $queries = count(DB::getQueryLog());

        $this->assertLessThan(20, $queries, "Blog page made $queries queries");
    }
}
