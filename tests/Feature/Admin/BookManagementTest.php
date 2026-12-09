<?php

namespace Tests\Feature\Admin;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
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
        Book::factory()->count(3)->create();
        $this->get(route('admin.books.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.books.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $category = BookCategory::factory()->create();
        $this->post(route('admin.books.store'), [
            'title' => 'Test Book',
            'author_name' => 'Author Name',
            'short_description' => 'Short desc',
            'description' => 'Full description',
            'book_category_id' => $category->id,
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('books', ['title' => 'Test Book']);
    }

    public function test_edit_loads(): void
    {
        $book = Book::factory()->create();
        $this->get(route('admin.books.edit', $book))->assertStatus(200);
    }

    public function test_update(): void
    {
        $book = Book::factory()->create();
        $this->put(route('admin.books.update', $book), [
            'title' => 'Updated Book',
            'author_name' => 'Updated Author',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('books', ['title' => 'Updated Book']);
    }

    public function test_delete(): void
    {
        $book = Book::factory()->create();
        $this->delete(route('admin.books.destroy', $book))->assertRedirect();
        $this->assertSoftDeleted($book);
    }

    public function test_category_index_loads(): void
    {
        BookCategory::factory()->count(3)->create();
        $this->get(route('admin.book-categories.index'))->assertStatus(200);
    }

    public function test_category_store(): void
    {
        $this->post(route('admin.book-categories.store'), ['name' => 'New Book Category', 'status' => 'active'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('book_categories', ['name' => 'New Book Category']);
    }
}
