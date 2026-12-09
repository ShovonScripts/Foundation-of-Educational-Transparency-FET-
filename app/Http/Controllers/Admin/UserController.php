<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\BulkActionRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class UserController extends AdminController
{
    public function __construct(
        protected ActivityLogService $activityLog
    ) {}

    public function index(Request $request): View
    {
        $query = User::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($verified = $request->input('verified')) {
            if ($verified === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($verified === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['role'] = $request->input('role', 'user');

            $user = User::create($data);

            $this->activityLog->log(
                'create',
                'Users',
                (int) $user->getKey(),
                "Created user {$user->name} with role {$user->role}",
            );

            return redirect()->route('admin.users.index')
                ->with('success', 'User created successfully.');
        } catch (\Throwable $e) {
            Log::error('[UserController] Failed to create user', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token', 'password', 'password_confirmation'),
            ]);

            return back()->with('error', 'Failed to create user. Please try again.')->withInput();
        }
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        try {
            $data = $request->validated();

            if (empty($data['password'])) {
                unset($data['password']);
            }

            $user->update($data);

            $this->activityLog->log(
                'update',
                'Users',
                (int) $user->getKey(),
                "Updated user {$user->name}",
            );

            return redirect()->route('admin.users.index')
                ->with('success', 'User updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[UserController] Failed to update user', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'input' => $request->except('_token', 'password', 'password_confirmation'),
            ]);

            return back()->with('error', 'Failed to update user. Please try again.')->withInput();
        }
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function verify(User $user): RedirectResponse
    {
        if ($user->email_verified_at) {
            return back()->with('error', 'User is already verified.');
        }

        $user->update(['email_verified_at' => Date::now()]);

        $this->activityLog->log(
            'update',
            'Users',
            (int) $user->getKey(),
            "Verified email for user {$user->name}",
        );

        return back()->with('success', 'User verified successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        try {
            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('[UserController] Failed to delete user', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);

            return back()->with('error', 'Failed to delete user. Please try again.');
        }
    }

    public function bulkDelete(BulkActionRequest $request): RedirectResponse
    {
        $this->authorize('bulkDelete', User::class);
        $ids = $request->input('ids', []);

        $ids = array_filter($ids, fn ($id) => (int) $id !== $request->user()->id);

        if (empty($ids)) {
            return back()->with('error', 'No users could be deleted.');
        }

        try {
            User::whereIn('id', $ids)->delete();

            return redirect()->route('admin.users.index')
                ->with('success', count($ids).' users deleted.');
        } catch (\Throwable $e) {
            Log::error('[UserController] Failed to bulk delete users', [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', 'Failed to delete users. Please try again.');
        }
    }
}
