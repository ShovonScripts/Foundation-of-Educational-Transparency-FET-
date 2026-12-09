<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends AdminController
{
    public function index(Request $request): View
    {
        $query = ActivityLog::query()->with('user:id,name')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->select('id', 'user_id', 'action', 'module', 'module_id', 'description', 'ip_address', 'created_at')
            ->paginate(30)
            ->withQueryString();

        $users = User::select('id', 'name')->orderBy('name')->get();
        $modules = ActivityLog::distinct()->pluck('module')->sort()->values();
        $actions = ActivityLog::distinct()->pluck('action')->sort()->values();

        return view('admin.activity-logs.index', compact('logs', 'users', 'modules', 'actions'));
    }

    public function show(ActivityLog $activityLog): View
    {
        $activityLog->load('user:id,name');

        $oldValues = $this->parseJson($activityLog->old_values);
        $newValues = $this->parseJson($activityLog->new_values);

        return view('admin.activity-logs.show', compact('activityLog', 'oldValues', 'newValues'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = $this->buildExportQuery($request);
        $filename = 'activity-log-'.now()->format('Y-m-d-His').'.csv';

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'User', 'Action', 'Module', 'Module ID', 'Description', 'IP Address', 'User Agent']);

            $query->with('user:id,name')->chunk(200, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->user?->name ?? 'System',
                        $log->action,
                        $log->module,
                        $log->module_id,
                        $log->description,
                        $log->ip_address,
                        $log->user_agent,
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function exportJson(Request $request): StreamedResponse
    {
        $query = $this->buildExportQuery($request);
        $filename = 'activity-log-'.now()->format('Y-m-d-His').'.json';

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, '[');

            $first = true;

            $query->with('user:id,name')->chunk(200, function ($logs) use ($handle, &$first) {
                foreach ($logs as $log) {
                    if (! $first) {
                        fwrite($handle, ',');
                    }
                    $first = false;

                    fwrite($handle, json_encode([
                        'date' => $log->created_at->toDateTimeString(),
                        'user' => $log->user?->name ?? 'System',
                        'action' => $log->action,
                        'module' => $log->module,
                        'module_id' => $log->module_id,
                        'description' => $log->description,
                        'ip_address' => $log->ip_address,
                        'user_agent' => $log->user_agent,
                        'old_values' => $this->parseJson($log->old_values),
                        'new_values' => $this->parseJson($log->new_values),
                    ], JSON_UNESCAPED_UNICODE));
                }
            });

            fwrite($handle, ']');
            fclose($handle);
        }, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function buildExportQuery(Request $request)
    {
        $query = ActivityLog::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }

    private function parseJson(string|array|null $value): ?array
    {
        if (is_array($value)) {
            return ! empty($value) ? $value : null;
        }

        if (empty($value)) {
            return null;
        }

        $decoded = json_decode($value, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }
}
