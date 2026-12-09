<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use App\Models\PenFeedComment;
use App\Models\PenFeedLike;
use App\Models\PenFeedPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $posts = PenFeedPost::where('user_id', $user->id)
            ->withCount(['likes', 'comments'])
            ->with(['likes.user:id,name', 'comments.user:id,name'])
            ->latest()
            ->paginate(10);

        $activities = ActivityLog::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $totalPosts = PenFeedPost::where('user_id', $user->id)->count();
        $totalDrafts = PenFeedPost::where('user_id', $user->id)->where('status', 'hidden')->count();
        $totalLikesReceived = PenFeedLike::whereIn('pen_feed_post_id', function ($q) use ($user) {
            $q->select('id')->from('pen_feed_posts')->where('user_id', $user->id);
        })->count();
        $totalCommentsReceived = PenFeedComment::whereIn('pen_feed_post_id', function ($q) use ($user) {
            $q->select('id')->from('pen_feed_posts')->where('user_id', $user->id);
        })->count();

        $recentLikes = PenFeedLike::whereIn('pen_feed_post_id', function ($q) use ($user) {
            $q->select('id')->from('pen_feed_posts')->where('user_id', $user->id);
        })->with('user:id,name')->latest()->take(5)->get();

        $memberDays = (int) $user->created_at->diffInDays(now());

        return view('profile.edit', compact(
            'user', 'posts', 'activities', 'totalPosts', 'totalDrafts', 'totalLikesReceived',
            'totalCommentsReceived', 'recentLikes', 'memberDays'
        ));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        try {
            $request->user()->fill($request->validated());

            if ($request->user()->isDirty('email')) {
                $request->user()->email_verified_at = null;
            }

            $request->user()->save();

            return Redirect::route('profile.edit')->with('status', 'profile-updated');
        } catch (\Throwable $e) {
            Log::error('[ProfileController] Failed to update profile', [
                'error' => $e->getMessage(),
                'user_id' => $request->user()->id,
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update profile. Please try again.')->withInput();
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        try {
            $user = $request->user();

            Auth::logout();

            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return Redirect::to('/');
        } catch (\Throwable $e) {
            Log::error('[ProfileController] Failed to delete account', [
                'error' => $e->getMessage(),
                'user_id' => $request->user()?->id,
            ]);

            return back()->with('error', 'Failed to delete account. Please try again.');
        }
    }
}
