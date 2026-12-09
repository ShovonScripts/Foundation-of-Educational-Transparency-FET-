<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreBookRequest;
use App\Http\Requests\Admin\UpdateBookRequest;
use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request): View
    {
        $query = Book::query()->with(['category', 'author']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($categoryId = $request->input('book_category_id')) {
            $query->where('book_category_id', $categoryId);
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        if ($trashed = $request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $sortField = $request->input('sort', 'updated_at');
        $sortDir = $request->input('dir', 'desc');
        $allowedSorts = ['title', 'status', 'featured', 'view_count', 'published_at', 'publication_year', 'updated_at', 'created_at'];

        if (in_array($sortField, $allowedSorts, true)) {
            $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('updated_at');
        }

        $books = $query->paginate(15)->withQueryString();
        $categories = BookCategory::active()->orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create(): View
    {
        $book = new Book;
        $statuses = ContentStatus::cases();
        $categories = BookCategory::active()->orderBy('name')->get();

        return view('admin.books.create', compact('book', 'statuses', 'categories'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['author_id'] = Auth::id();
            $data['view_count'] = 0;

            Book::create($data);

            return redirect()->route('admin.books.index')
                ->with('success', 'Book created successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookController] Failed to create book', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to create book. Please try again.')->withInput();
        }
    }

    public function edit(Book $book): View
    {
        $statuses = ContentStatus::cases();
        $categories = BookCategory::active()->orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'statuses', 'categories'));
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->boolean('remove_cover_image') && $book->cover_image) {
                $data['cover_image'] = null;
            }

            if ($request->boolean('remove_og_image') && $book->og_image) {
                $data['og_image'] = null;
            }

            $book->update(collect($data)->except(['remove_cover_image', 'remove_og_image'])->toArray());

            return redirect()->route('admin.books.index')
                ->with('success', 'Book updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookController] Failed to update book', [
                'error' => $e->getMessage(),
                'book_id' => $book->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update book. Please try again.')->withInput();
        }
    }

    public function destroy(Book $book): RedirectResponse
    {
        try {
            $book->delete();

            return redirect()->route('admin.books.index')
                ->with('success', 'Book moved to trash.');
        } catch (\Throwable $e) {
            Log::error('[BookController] Failed to delete book', [
                'error' => $e->getMessage(),
                'book_id' => $book->id,
            ]);

            return back()->with('error', 'Failed to delete book. Please try again.');
        }
    }

    public function restore(int $id): RedirectResponse
    {
        try {
            $book = Book::onlyTrashed()->findOrFail($id);
            $book->restore();

            return redirect()->route('admin.books.index', ['trashed' => 1])
                ->with('success', 'Book restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookController] Failed to restore book', [
                'error' => $e->getMessage(),
                'book_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore book. Please try again.');
        }
    }

    public function preview(Book $book): View
    {
        $book->load('category');

        return view('admin.books.preview', compact('book'));
    }

    public function duplicate(Book $book): RedirectResponse
    {
        try {
            $copy = $book->replicate();
            $copy->title = 'Copy of '.$book->title;
            $copy->slug = Str::slug($copy->title).'-'.Str::random(4);
            $copy->status = ContentStatus::Draft;
            $copy->author_id = Auth::id();
            $copy->view_count = 0;
            $copy->save();

            return redirect()->route('admin.books.edit', $copy)
                ->with('success', 'Book duplicated successfully.');
        } catch (\Throwable $e) {
            Log::error('[BookController] Failed to duplicate book', [
                'error' => $e->getMessage(),
                'original_book_id' => $book->id,
            ]);

            return back()->with('error', 'Failed to duplicate book. Please try again.');
        }
    }

    public function bulkPublish(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Book::class, 'Publish', [
            'status' => ContentStatus::Published,
            'published_at' => now(),
        ], 'admin.books.index', 'books published.');
    }

    public function bulkArchive(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Book::class, 'Archive', [
            'status' => ContentStatus::Archived,
        ], 'admin.books.index', 'books archived.');
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkDeleteAction($request, Book::class, 'admin.books.index', 'books moved to trash.');
    }

    public function bulkRestore(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkRestoreAction($request, Book::class, 'admin.books.index', 'books restored.');
    }

    public function bulkFeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Book::class, 'Feature', [
            'featured' => true,
        ], 'admin.books.index', 'books featured.');
    }

    public function bulkUnfeature(BulkActionRequest $request): RedirectResponse
    {
        return $this->bulkUpdateAction($request, Book::class, 'Unfeature', [
            'featured' => false,
        ], 'admin.books.index', 'books unfeatured.');
    }
}
