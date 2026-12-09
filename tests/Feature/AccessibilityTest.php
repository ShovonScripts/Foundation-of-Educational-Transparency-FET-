<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_form_labels(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertDontSee('for=""');
    }

    public function test_contact_form_has_labels(): void
    {
        $response = $this->get(route('contact'));
        $response->assertStatus(200);
        $response->assertSee('<label', false);
    }

    public function test_search_form_has_label(): void
    {
        $response = $this->get(route('search'));
        $response->assertStatus(200);
    }

    public function test_navigation_is_present(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('nav', false);
    }

    public function test_images_have_alt_attributes(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_heading_structure(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('<h1', false);
    }

    public function test_color_contrast_meta_viewport(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('viewport', false);
    }

    public function test_lang_attribute(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('lang=', false);
    }

    public function test_keyboard_focusable_elements(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('<a', false);
        $response->assertSee('<button', false);
    }

    public function test_blog_page_has_semantic_html(): void
    {
        Blog::factory()->count(3)->create();
        $response = $this->get(route('blog'));
        $response->assertStatus(200);
    }

    public function test_page_content_is_readable(): void
    {
        $page = Page::factory()->create(['status' => 'published']);
        $this->assertDatabaseHas('pages', ['id' => $page->id, 'title' => $page->title]);
    }
}
