<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Traits;

use App\Http\Requests\Admin\BulkActionRequest;
use App\Services\NewsletterNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

trait HasBulkActions
{
    protected function bulkUpdateAction(
        BulkActionRequest $request,
        string $modelClass,
        string $action,
        array $updates,
        string $routeName,
        string $label,
        ?string $trashedParam = null,
    ): RedirectResponse {
        $this->authorize(sprintf('bulk%s', $action), $modelClass);

        try {
            $ids = $request->input('ids', []);

            $modelClass::whereIn('id', $ids)->update($updates);

            $this->notifyBulkPublished($modelClass, $ids, $updates);

            $params = $trashedParam ? [$trashedParam => 1] : [];

            return redirect()->route($routeName, $params)
                ->with('success', count($ids).' '.$label);
        } catch (\Throwable $e) {
            Log::error(sprintf('Bulk %s failed', lcfirst($action)), [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', sprintf('Failed to %s %s. Please try again.', lcfirst($action), $label));
        }
    }

    protected function bulkDeleteAction(
        BulkActionRequest $request,
        string $modelClass,
        string $routeName,
        string $label,
    ): RedirectResponse {
        $this->authorize('bulkDelete', $modelClass);

        try {
            $ids = $request->input('ids', []);

            $modelClass::whereIn('id', $ids)->delete();

            return redirect()->route($routeName)
                ->with('success', count($ids).' '.$label);
        } catch (\Throwable $e) {
            Log::error(sprintf('Bulk delete %s failed', $label), [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', sprintf('Failed to delete %s. Please try again.', $label));
        }
    }

    protected function bulkRestoreAction(
        BulkActionRequest $request,
        string $modelClass,
        string $routeName,
        string $label,
    ): RedirectResponse {
        $this->authorize('bulkRestore', $modelClass);

        try {
            $ids = $request->input('ids', []);

            $modelClass::onlyTrashed()->whereIn('id', $ids)->restore();

            return redirect()->route($routeName, ['trashed' => 1])
                ->with('success', count($ids).' '.$label);
        } catch (\Throwable $e) {
            Log::error(sprintf('Bulk restore %s failed', $label), [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', sprintf('Failed to restore %s. Please try again.', $label));
        }
    }

    protected function bulkForceDeleteAction(
        BulkActionRequest $request,
        string $modelClass,
        string $routeName,
        string $label,
    ): RedirectResponse {
        $this->authorize('bulkForceDelete', $modelClass);

        try {
            $ids = $request->input('ids', []);

            $modelClass::onlyTrashed()->whereIn('id', $ids)->forceDelete();

            return redirect()->route($routeName, ['trashed' => 1])
                ->with('success', count($ids).' '.$label);
        } catch (\Throwable $e) {
            Log::error(sprintf('Bulk force delete %s failed', $label), [
                'error' => $e->getMessage(),
                'ids' => $request->input('ids', []),
            ]);

            return back()->with('error', sprintf('Failed to permanently delete %s. Please try again.', $label));
        }
    }

    protected function notifyBulkPublished(string $modelClass, array $ids, array $updates): void
    {
        if (empty($updates['status'])) {
            return;
        }

        $targetStatus = $updates['status'];
        $targetStatus = $targetStatus instanceof \BackedEnum ? $targetStatus->value : $targetStatus;

        $statusClass = method_exists($modelClass, 'getStatusClass')
            ? (new $modelClass)->getStatusClass()
            : null;

        if (! $statusClass || ! method_exists($statusClass, 'publishedStatus')) {
            return;
        }

        if ($targetStatus !== $statusClass::publishedStatus()) {
            return;
        }

        $notifier = app(NewsletterNotificationService::class);

        $modelClass::whereIn('id', $ids)->get()->each(fn ($model) => $notifier->notifyNewContent($model));
    }
}
