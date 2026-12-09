<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminManagementController extends AdminController
{
    public function __construct(
        protected ActivityLogService $activityLog
    ) {}

    public function index(Request $request): View
    {
        $query = User::admins()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $admins = $query->paginate(15)->withQueryString();

        return view('admin.admins.index', compact('admins'));
    }

    public function create(): View
    {
        return view('admin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        try {
            $data['role'] = 'admin';

            $user = User::create($data);

            $this->activityLog->log(
                'create',
                'Admins',
                (int) $user->getKey(),
                "Created admin {$user->name}",
            );

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin created successfully.');
        } catch (\Throwable $e) {
            Log::error('[AdminManagementController] Failed to create admin', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token', 'password', 'password_confirmation'),
            ]);

            return back()->with('error', 'Failed to create admin. Please try again.')->withInput();
        }
    }

    public function edit(User $admin): View
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin),
            ],
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
        ]);

        try {
            if (empty($data['password'])) {
                unset($data['password']);
            }

            $admin->update($data);

            $this->activityLog->log(
                'update',
                'Admins',
                (int) $admin->getKey(),
                "Updated admin {$admin->name}",
            );

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[AdminManagementController] Failed to update admin', [
                'error' => $e->getMessage(),
                'admin_id' => $admin->id,
                'input' => $request->except('_token', 'password', 'password_confirmation'),
            ]);

            return back()->with('error', 'Failed to update admin. Please try again.')->withInput();
        }
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        if ($admin->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $adminCount = User::admins()->count();

        if ($adminCount <= 1) {
            return back()->with('error', 'Cannot delete the last admin account.');
        }

        try {
            $admin->delete();

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('[AdminManagementController] Failed to delete admin', [
                'error' => $e->getMessage(),
                'admin_id' => $admin->id,
            ]);

            return back()->with('error', 'Failed to delete admin. Please try again.');
        }
    }
}
