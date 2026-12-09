<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Services\ActivityLogService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends AdminController
{
    protected array $fields = [
        'meta_title' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string|max:500',
        'meta_keywords' => 'nullable|string|max:500',
        'og_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
        'canonical_url' => 'nullable|url|max:500',
        'google_search_console' => 'nullable|string|max:255',
        'robots_meta' => 'nullable|string',
        'schema_organization_json' => 'nullable|string',
    ];

    public function __construct(
        protected SettingsService $settings,
        protected ActivityLogService $activityLog,
    ) {}

    public function index(): View
    {
        $seoSettings = [];
        foreach (array_keys($this->fields) as $field) {
            $seoSettings[$field] = $this->settings->get('seo.'.$field, '');
        }

        return view('admin.seo.index', compact('seoSettings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->fields);

        $oldSettings = $this->settings->all();

        foreach ($validated as $field => $value) {
            $key = 'seo.'.$field;
            $this->settings->set($key, $value);
        }

        $this->logChanges($oldSettings);

        return redirect()->route('admin.seo')
            ->with('success', 'SEO settings updated successfully.');
    }

    protected function logChanges(array $oldSettings): void
    {
        $newSettings = $this->settings->all();
        $changed = [];

        foreach ($newSettings as $key => $value) {
            $oldValue = $oldSettings[$key] ?? null;

            if (str_starts_with($key, 'seo.') && $oldValue !== $value) {
                $changed[$key] = ['old' => $oldValue, 'new' => $value];
            }
        }

        if (! empty($changed)) {
            $this->activityLog->logSettingsUpdate([
                'old' => array_map(fn ($c) => $c['old'], $changed),
                'new' => array_map(fn ($c) => $c['new'], $changed),
            ]);
        }
    }
}
