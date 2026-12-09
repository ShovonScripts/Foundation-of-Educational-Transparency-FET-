<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\ActivityLogService;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettingsController extends AdminController
{
    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function index(Request $request): View
    {
        $groups = $this->settings->groups();
        $definitions = $this->settings->definitions();
        $settings = $this->settings->all();
        $search = $request->query('search');

        $pageGroups = ['homepage', 'about', 'programs', 'blog', 'news', 'gallery', 'resources', 'events', 'books', 'pen', 'login', 'register', 'profile', 'seo', 'popup'];

        if ($search) {
            $definitions = $this->settings->search($search);
        } else {
            $definitions = array_filter($definitions, fn ($def) => ! in_array($def['group'], $pageGroups));
            $groups = array_filter($groups, fn ($key) => ! in_array($key, $pageGroups), ARRAY_FILTER_USE_KEY);
        }

        return view('admin.settings.index', compact('groups', 'definitions', 'settings', 'search'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        try {
            $oldSettings = $this->settings->all();
            $validated = $request->validated();
            $data = Arr::dot($validated['settings'] ?? []);

            foreach ($data as $key => $value) {
                if ($value instanceof UploadedFile) {
                    continue;
                }
                $this->settings->set($key, $value);
            }

            foreach ($this->settings->definitions() as $key => $def) {
                if ($def['type'] !== 'image') {
                    continue;
                }

                $fileKey = 'settings.'.$key;

                if ($request->hasFile($fileKey)) {
                    $path = $this->settings->handleImageUpload($request->file($fileKey), $key);
                    $this->settings->set($key, $path, type: 'image');
                }

                $removeKey = 'remove_'.str_replace('.', '_', $key);
                if ($request->boolean($removeKey)) {
                    $this->settings->deleteImage($key);
                }
            }

            $newSettings = $this->settings->all();
            $changed = [];

            foreach ($newSettings as $key => $value) {
                $oldValue = $oldSettings[$key] ?? null;

                if ($oldValue !== $value) {
                    $changed[$key] = ['old' => $oldValue, 'new' => $value];
                }
            }

            if (! empty($changed)) {
                $this->activityLog->logSettingsUpdate([
                    'old' => array_map(fn ($c) => $c['old'], $changed),
                    'new' => array_map(fn ($c) => $c['new'], $changed),
                ]);
            }

            return redirect()->route('admin.settings')
                ->with('success', 'Settings updated successfully.');
        } catch (\Throwable $e) {
            Log::error('[SettingsController] Failed to update settings', [
                'error' => $e->getMessage(),
                'input' => $request->except('_token'),
            ]);

            return back()->with('error', 'Failed to update settings. Please try again.')->withInput();
        }
    }

    public function export(): StreamedResponse|JsonResponse
    {
        $data = $this->settings->export();
        $filename = 'settings-export-'.now()->format('Y-m-d-His').'.json';

        return response()->stream(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:json|max:2048',
            ]);

            $contents = json_decode($request->file('file')->get(), true);

            if (! $contents || ! isset($contents['settings'])) {
                return redirect()->route('admin.settings')
                    ->with('error', 'Invalid import file format. Please use a valid JSON export file.');
            }

            $result = $this->settings->import($contents);

            $message = "Imported {$result['imported']} settings.";

            if ($result['skipped'] > 0) {
                $message .= " {$result['skipped']} unknown settings skipped.";
            }

            if (! empty($result['errors'])) {
                return redirect()->route('admin.settings')
                    ->with('error', $message.' Errors: '.implode('; ', $result['errors']));
            }

            return redirect()->route('admin.settings')
                ->with('success', $message);
        } catch (\Throwable $e) {
            Log::error('[SettingsController] Failed to import settings', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to import settings. Please try again.');
        }
    }

    public function resetGroup(Request $request): RedirectResponse
    {
        try {
            $request->validate(['group' => 'required|string']);

            $oldSettings = $this->settings->all();
            $group = $request->input('group');
            $count = $this->settings->resetGroup($group);
            $newSettings = $this->settings->all();
            $changed = [];

            foreach ($newSettings as $key => $value) {
                $oldValue = $oldSettings[$key] ?? null;

                if ($oldValue !== $value && str_starts_with($key, $group.'.')) {
                    $changed[$key] = ['old' => $oldValue, 'new' => $value];
                }
            }

            if (! empty($changed)) {
                $this->activityLog->logSettingsUpdate([
                    'old' => array_map(fn ($c) => $c['old'], $changed),
                    'new' => array_map(fn ($c) => $c['new'], $changed),
                ]);
            }

            return redirect()->route('admin.settings')
                ->with('success', "Reset {$count} settings in the '{$group}' group to their defaults.");
        } catch (\Throwable $e) {
            Log::error('[SettingsController] Failed to reset settings group', [
                'error' => $e->getMessage(),
                'group' => $request->input('group'),
            ]);

            return back()->with('error', 'Failed to reset settings group. Please try again.');
        }
    }

    public function resetAll(): RedirectResponse
    {
        try {
            $oldSettings = $this->settings->all();
            $count = $this->settings->resetAll();
            $newSettings = $this->settings->all();
            $changed = [];

            foreach ($newSettings as $key => $value) {
                $oldValue = $oldSettings[$key] ?? null;

                if ($oldValue !== $value) {
                    $changed[$key] = ['old' => $oldValue, 'new' => $value];
                }
            }

            if (! empty($changed)) {
                $this->activityLog->logSettingsUpdate([
                    'old' => array_map(fn ($c) => $c['old'], $changed),
                    'new' => array_map(fn ($c) => $c['new'], $changed),
                ]);
            }

            return redirect()->route('admin.settings')
                ->with('success', "Reset all {$count} settings to their defaults.");
        } catch (\Throwable $e) {
            Log::error('[SettingsController] Failed to reset all settings', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to reset all settings. Please try again.');
        }
    }
}
