@extends('admin.layouts.app')

@section('title', 'Activity Logs')
@section('breadcrumb', 'Activity Logs')

@section('content')
<div x-data="activityLogList()" x-init="init()">
 {{-- Header --}}
 <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold text-gray-900 ">Activity Logs</h1>
 <p class="mt-1 text-sm text-gray-500 ">Audit trail of all system activities and changes.</p>
 </div>
 <div class="flex items-center gap-3">
 <form method="POST" action="{{ route('admin.activity-logs.export-csv') }}" class="inline">
 @csrf
 @foreach(request()->only(['search', 'user_id', 'module', 'action', 'from', 'to']) as $key => $value)
 <input type="hidden" name="{{ $key }}" value="{{ $value }}">
 @endforeach
 <button type="submit" title="Export CSV"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 CSV
 </button>
 </form>
 <form method="POST" action="{{ route('admin.activity-logs.export-json') }}" class="inline">
 @csrf
 @foreach(request()->only(['search', 'user_id', 'module', 'action', 'from', 'to']) as $key => $value)
 <input type="hidden" name="{{ $key }}" value="{{ $value }}">
 @endforeach
 <button type="submit" title="Export JSON"
 class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
 </svg>
 JSON
 </button>
 </form>
 </div>
 </div>

 {{-- Filters --}}
 <form method="GET" action="{{ route('admin.activity-logs.index') }}" x-ref="filterForm"
 class="mb-6 space-y-4 rounded-xl border border-gray-200 bg-white p-4 ">
 <div class="flex flex-wrap items-center gap-3">
 <div class="relative min-w-[200px] flex-1">
 <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
 </svg>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description, module, action, IP..."
 class="w-full rounded-lg border border-gray-300 bg-white py-2.5 pl-10 pr-4 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>

 <select name="user_id"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Users</option>
 @foreach ($users as $user)
 <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
 @endforeach
 </select>

 <select name="module"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Modules</option>
 @foreach ($modules as $module)
 <option value="{{ $module }}" @selected(request('module') === $module)>{{ $module }}</option>
 @endforeach
 </select>

 <select name="action"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="">All Actions</option>
 @foreach ($actions as $action)
 <option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst($action) }}</option>
 @endforeach
 </select>
 </div>

 <div class="flex flex-wrap items-center gap-3">
 <div>
 <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
 <input type="date" name="from" value="{{ request('from') }}"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 <div>
 <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
 <input type="date" name="to" value="{{ request('to') }}"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-base focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 </div>
 <div class="flex items-end gap-2">
 <button type="submit"
 class="rounded-lg bg-fet px-4 py-2 text-sm font-medium text-white hover:bg-fet-dark focus:outline-none focus:ring-2 focus:ring-fet/40">
 Filter
 </button>
 <a href="{{ route('admin.activity-logs.index') }}"
 class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 :bg-gray-700">
 Clear
 </a>
 </div>
 </div>
 </form>

 {{-- Logs --}}
 @php
 $todayGroup = [];
 $yesterdayGroup = [];
 $weekGroup = [];
 $earlierGroup = [];

 foreach ($logs as $log) {
 if ($log->created_at->isToday()) {
 $todayGroup[] = $log;
 } elseif ($log->created_at->isYesterday()) {
 $yesterdayGroup[] = $log;
 } elseif ($log->created_at->greaterThanOrEqualTo(now()->subDays(7)->startOfDay())) {
 $weekGroup[] = $log;
 } else {
 $earlierGroup[] = $log;
 }
 }

 $groups = [];
 if (count($todayGroup)) $groups['Today'] = $todayGroup;
 if (count($yesterdayGroup)) $groups['Yesterday'] = $yesterdayGroup;
 if (count($weekGroup)) $groups['Last 7 Days'] = $weekGroup;
 if (count($earlierGroup)) $groups['Earlier'] = $earlierGroup;
 @endphp

 @forelse ($groups as $groupLabel => $groupLogs)
 <div class="mb-8">
 <h2 class="mb-3 text-lg font-semibold text-gray-900 ">{{ $groupLabel }}</h2>
 <div class="overflow-hidden rounded-xl border border-gray-200 bg-white ">
 <div class="overflow-x-auto">
 <table class="min-w-full divide-y divide-gray-200 ">
 <thead class="bg-gray-50 ">
 <tr>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Time</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">User</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Action</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Module</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">Description</th>
 <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 ">IP</th>
 <th scope="col" class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 "></th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-200 ">
 @foreach ($groupLogs as $log)
 <tr class="transition hover:bg-gray-50 :bg-gray-700/50">
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-500 ">
 {{ $log->created_at->format('H:i') }}
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 <div class="flex items-center gap-2">
 <div class="flex h-7 w-7 items-center justify-center rounded-full bg-fet/10 text-xs font-bold text-fet">
 {{ $log->user ? strtoupper(substr($log->user->name, 0, 1)) : 'S' }}
 </div>
 <span class="text-sm font-medium text-gray-900 ">
 {{ $log->user?->name ?? 'System' }}
 </span>
 </div>
 </td>
 <td class="whitespace-nowrap px-4 py-3">
 @php
 $actionVariants = [
 'created' => 'success',
 'updated' => 'info',
 'deleted' => 'danger',
 'restored' => 'success',
 'published' => 'success',
 'archived' => 'warning',
 ];
 $variant = $actionVariants[$log->action] ?? 'default';
 @endphp
 <x-admin-badge :variant="$variant">{{ ucfirst($log->action) }}</x-admin-badge>
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 ">
 {{ $log->module }}
 @if ($log->module_id)
 <span class="text-xs text-gray-400">#{{ $log->module_id }}</span>
 @endif
 </td>
 <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">
 {{ $log->description ?? '-' }}
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-xs text-gray-500 font-mono">
 {{ $log->ip_address ?? '-' }}
 </td>
 <td class="whitespace-nowrap px-4 py-3 text-right">
 <a href="{{ route('admin.activity-logs.show', $log) }}"
 class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 :bg-gray-700"
 title="View Details">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </a>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 </div>
 @empty
 <div class="rounded-xl border border-gray-200 bg-white p-12 text-center ">
 <svg class="mx-auto h-12 w-12 text-gray-300 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
 </svg>
 <h3 class="mt-4 text-lg font-medium text-gray-900 ">No activity logs found</h3>
 <p class="mt-2 text-sm text-gray-500 ">
 @if(request()->anyFilled(['search', 'user_id', 'module', 'action', 'from', 'to']))
 Try adjusting your filters.
 @else
 No activities have been recorded yet. They will appear here automatically once activity tracking is enabled.
 @endif
 </p>
 </div>
 @endforelse

 {{-- Pagination --}}
 <div class="mt-6">
 {{ $logs->links() }}
 </div>
</div>
@endsection
