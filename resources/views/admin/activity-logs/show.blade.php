@extends('admin.layouts.app')

@section('title', 'Activity Detail')
@section('breadcrumb', 'Activity Logs / Detail')

@section('content')
<div class="mx-auto max-w-5xl">
 {{-- Header --}}
 <div class="mb-6 flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Activity Detail</h1>
 <p class="mt-1 text-sm text-gray-500 ">Full audit trail entry with before/after comparison.</p>
 </div>
 <a href="{{ route('admin.activity-logs.index') }}"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
 </svg>
 Back to Activity Logs
 </a>
 </div>

 {{-- Summary Card --}}
 <div class="mb-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200 ">
 <div class="bg-gradient-to-r from-fet to-fet-dark px-8 py-6">
 <div class="flex flex-wrap items-center justify-between gap-4">
 <div>
 <div class="flex items-center gap-3">
 <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-lg font-bold text-white">
 {{ $activityLog->user ? strtoupper(substr($activityLog->user->name, 0, 1)) : 'S' }}
 </div>
 <div>
 <p class="text-lg font-semibold text-white">{{ $activityLog->user?->name ?? 'System' }}</p>
 <p class="text-sm text-white/70">{{ $activityLog->created_at->format('F j, Y g:i A') }}</p>
 </div>
 </div>
 </div>
 <div class="flex items-center gap-3">
 @php
 $actionVariants = [
 'created' => 'bg-emerald-500/20 text-emerald-200',
 'updated' => 'bg-blue-500/20 text-blue-200',
 'deleted' => 'bg-red-500/20 text-red-200',
 'restored' => 'bg-emerald-500/20 text-emerald-200',
 'published' => 'bg-emerald-500/20 text-emerald-200',
 'archived' => 'bg-amber-500/20 text-amber-200',
 ];
 $actionClass = $actionVariants[$activityLog->action] ?? 'bg-gray-500/20 text-gray-200';
 @endphp
 <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ $actionClass }}">
 {{ ucfirst($activityLog->action) }}
 </span>
 <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-xs font-medium text-white">
 {{ $activityLog->module }}
 @if ($activityLog->module_id) #{{ $activityLog->module_id }} @endif
 </span>
 </div>
 </div>
 </div>

 <div class="grid grid-cols-1 gap-6 p-8 sm:grid-cols-3">
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">IP Address</h3>
 <p class="mt-1 text-sm font-mono text-gray-900 ">{{ $activityLog->ip_address ?? 'N/A' }}</p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 sm:col-span-2 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">Description</h3>
 <p class="mt-1 text-sm text-gray-900 ">{{ $activityLog->description ?? 'N/A' }}</p>
 </div>
 <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 sm:col-span-3 ">
 <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 ">User Agent</h3>
 <p class="mt-1 text-sm text-gray-600 break-words">{{ $activityLog->user_agent ?? 'N/A' }}</p>
 </div>
 </div>
 </div>

 {{-- Before / After Comparison --}}
 <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
 {{-- Old Values --}}
 <div class="rounded-xl border border-gray-200 bg-white p-6 ">
 <div class="mb-4 flex items-center gap-2">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-100 text-red-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </div>
 <h2 class="text-lg font-semibold text-gray-900 ">Before</h2>
 </div>
 @if ($oldValues)
 <pre class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-sm text-green-600"><code>{{ json_encode($oldValues, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
 @else
 <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 p-8 text-center ">
 <p class="text-sm text-gray-500 ">No previous values recorded.</p>
 </div>
 @endif
 </div>

 {{-- New Values --}}
 <div class="rounded-xl border border-gray-200 bg-white p-6 ">
 <div class="mb-4 flex items-center gap-2">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </div>
 <h2 class="text-lg font-semibold text-gray-900 ">After</h2>
 </div>
 @if ($newValues)
 <pre class="overflow-x-auto rounded-lg bg-gray-900 p-4 text-sm text-green-600"><code>{{ json_encode($newValues, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
 @else
 <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 p-8 text-center ">
 <p class="text-sm text-gray-500 ">No new values recorded.</p>
 </div>
 @endif
 </div>
 </div>

 {{-- Changed Fields Summary --}}
 @if ($oldValues && $newValues)
 @php
 $changed = [];
 $allKeys = array_unique(array_merge(array_keys($oldValues), array_keys($newValues)));
 foreach ($allKeys as $key) {
 $old = $oldValues[$key] ?? null;
 $new = $newValues[$key] ?? null;
 if ($old !== $new) {
 $changed[] = ['field' => $key, 'old' => $old, 'new' => $new];
 }
 }
 @endphp
 @if (count($changed))
 <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 ">
 <h2 class="mb-4 text-lg font-semibold text-gray-900 ">Changed Fields</h2>
 <div class="overflow-hidden rounded-lg border border-gray-200 ">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead class="bg-gray-50 ">
 <tr>
 <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 ">Field</th>
 <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 ">Old Value</th>
 <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 ">New Value</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @foreach ($changed as $change)
 <tr class="text-sm">
 <td class="px-4 py-2 font-medium text-gray-900 ">{{ $change['field'] }}</td>
 <td class="px-4 py-2 text-red-600 ">
 <code class="text-xs">{{ is_string($change['old']) ? $change['old'] : json_encode($change['old']) }}</code>
 </td>
 <td class="px-4 py-2 text-emerald-600 ">
 <code class="text-xs">{{ is_string($change['new']) ? $change['new'] : json_encode($change['new']) }}</code>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 @endif
 @endif
</div>
@endsection
