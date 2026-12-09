<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Traits\HasBulkActions;
use App\Http\Requests\Admin\BulkActionRequest;
use App\Models\PenFeedPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PenFeedPostController extends AdminController
{
    use HasBulkActions;

    public function index(Request $request)
    {
        $query = PenFeedPost::with(['user:id,name'])
            ->withCount(['likes', 'comments']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('body', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('trashed')) {
            $query->onlyTrashed();
        }

        $posts = $query->latest()->paginate(15);

        return view('admin.pen-feed.index', compact('posts'));
    }

    public function destroy(PenFeedPost $penFeedPost)
    {
        try {
            $penFeedPost->delete();

            return redirect()->route('admin.pen-feed.index')->with('success', 'Post deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenFeedPostController] Failed to delete post', [
                'error' => $e->getMessage(),
                'post_id' => $penFeedPost->id,
            ]);

            return back()->with('error', 'Failed to delete post. Please try again.');
        }
    }

    public function restore(int $id)
    {
        try {
            $post = PenFeedPost::onlyTrashed()->findOrFail($id);
            $post->restore();

            return redirect()->route('admin.pen-feed.index')->with('success', 'Post restored successfully.');
        } catch (\Throwable $e) {
            Log::error('[PenFeedPostController] Failed to restore post', [
                'error' => $e->getMessage(),
                'post_id' => $id,
            ]);

            return back()->with('error', 'Failed to restore post. Please try again.');
        }
    }

    public function bulkDelete(BulkActionRequest $request)
    {
        return $this->bulkDeleteAction($request, PenFeedPost::class, 'admin.pen-feed.index', 'posts deleted.');
    }

    public function bulkRestore(BulkActionRequest $request)
    {
        return $this->bulkRestoreAction($request, PenFeedPost::class, 'admin.pen-feed.index', 'posts restored.');
    }
}
