<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::published()->latestPublished()
            ->select('id', 'title', 'slug', 'short_description', 'description', 'cover_image', 'author_name', 'publisher', 'isbn', 'publication_year', 'page_count', 'book_category_id', 'published_at')
            ->with('category:id,name')
            ->paginate((int) config('fet.books.per_page', 12));

        return view('pages.books', compact('books'));
    }

    public function show(Book $book)
    {
        if ($book->status !== ContentStatus::Published) {
            abort(404);
        }

        $book->load('category:id,name');
        $book->increment('view_count');

        return view('pages.book-detail', compact('book'));
    }
}
