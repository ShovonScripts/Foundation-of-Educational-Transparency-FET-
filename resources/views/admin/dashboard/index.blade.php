@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="space-y-6" x-data="dashboardCharts()">
 {{-- Welcome Section --}}
 <div class="rounded-2xl bg-gradient-to-r from-fet to-fet-dark p-6 sm:p-8">
 <div class="flex items-center justify-between">
 <div>
 <h1 class="text-2xl font-bold text-white">Welcome back, {{ Auth::user()->name }}!</h1>
 <p class="mt-1 text-sm text-white/80">{{ now()->format('l, F j, Y') }}</p>
 </div>
 <div class="hidden sm:flex items-center gap-3 rounded-xl bg-white/10 px-4 py-2.5 backdrop-blur-sm">
 <svg class="h-5 w-5 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span class="text-sm font-medium text-white">{{ now()->format('g:i A') }}</span>
 </div>
 </div>
 </div>

 {{-- Stat Cards --}}
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
 <x-admin-stat-card
 title="Blog Posts"
 :value="$stats['blogs']"
 icon="M19 20l5-5-5-5M14 20l5-5-5-5M9 20l5-5-5-5M4 20l5-5-5-5"
 color="emerald"
 :trend="$chartData['trends']['blogs']['change'] . '% vs last month'"
 :trendUp="$chartData['trends']['blogs']['up']"
 />

 <x-admin-stat-card
 title="Upcoming Events"
 :value="$stats['events_upcoming']"
 icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
 color="orange"
 :trend="$chartData['trends']['events']['change'] . '% vs last month'"
 :trendUp="$chartData['trends']['events']['up']"
 />

 <x-admin-stat-card
 title="Books"
 :value="$stats['books']"
 icon="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
 color="blue"
 :trend="$chartData['trends']['books']['change'] . '% vs last month'"
 :trendUp="$chartData['trends']['books']['up']"
 />

 <x-admin-stat-card
 title="Programs"
 :value="$stats['programs']"
 icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
 color="purple"
 :trend="$chartData['trends']['programs']['change'] . '% vs last month'"
 :trendUp="$chartData['trends']['programs']['up']"
 />
 </div>

 {{-- Second Row Stats --}}
 <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
 <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 text-sky-600 ">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
 </svg>
 </div>
 <div>
 <p class="text-sm font-medium text-gray-500 ">FET News</p>
 <p class="text-2xl font-bold text-gray-900 ">{{ $stats['news'] }}</p>
 </div>
 </div>
 </div>

 <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
 </svg>
 </div>
 <div>
 <p class="text-sm font-medium text-gray-500 ">Resources</p>
 <p class="text-2xl font-bold text-gray-900 ">{{ $stats['resources'] }}</p>
 </div>
 </div>
 </div>

 <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 </div>
 <div>
 <p class="text-sm font-medium text-gray-500 ">Gallery Images</p>
 <p class="text-2xl font-bold text-gray-900 ">{{ $stats['gallery_images'] }}</p>
 </div>
 </div>
 </div>

 <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="flex items-center gap-4">
 <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ">
 <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
 </svg>
 </div>
 <div>
 <p class="text-sm font-medium text-gray-500 ">Users</p>
 <p class="text-2xl font-bold text-gray-900 ">{{ $stats['users'] }}</p>
 </div>
 </div>
 </div>
 </div>

 {{-- Charts Section --}}
 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Monthly Content Chart --}}
 <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 lg:col-span-2">
 <div class="flex items-center justify-between mb-6">
 <div>
 <h3 class="text-lg font-semibold text-gray-900 ">Content Overview</h3>
 <p class="text-sm text-gray-500 ">Monthly creation trends over the past year</p>
 </div>
 <div class="flex items-center gap-3">
 <select x-model="selectedMetric" @change="updateContentChart()" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-base font-medium text-gray-600 focus:border-fet focus:ring-2 focus:ring-fet/20 ">
 <option value="all">All Content</option>
 <option value="Blog">Blogs</option>
 <option value="Event">Events</option>
 <option value="Book">Books</option>
 <option value="Program">Programs</option>
 <option value="News">News</option>
 <option value="Resource">Resources</option>
 <option value="Gallery">Gallery</option>
 </select>
 </div>
 </div>
 <div class="relative h-72">
 <canvas x-ref="contentChart"></canvas>
 </div>
 </div>

 {{-- Content Distribution Pie --}}
 <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-900/5 ">
 <div class="mb-6">
 <h3 class="text-lg font-semibold text-gray-900 ">Content Distribution</h3>
 <p class="text-sm text-gray-500 ">Total content by type</p>
 </div>
 <div class="relative h-64">
 <canvas x-ref="distributionChart"></canvas>
 </div>
 <div class="mt-4 space-y-2 border-t border-gray-100 pt-4 ">
 @foreach($chartData['contentDistribution'] as $label => $count)
 <div class="flex items-center justify-between text-sm">
 <span class="text-gray-600 ">{{ $label }}</span>
 <span class="font-semibold text-gray-900 ">{{ $count }}</span>
 </div>
 @endforeach
 </div>
 </div>
 </div>

 {{-- Bottom Section: Activity + Quick Stats --}}
 <div class="grid gap-6 lg:grid-cols-3">
 {{-- Recent Activity --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 lg:col-span-2">
 <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 ">
 <div class="flex items-center gap-3">
 <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-sm font-semibold text-gray-900 ">Recent Activity</h3>
 <p class="text-xs text-gray-500 ">Latest actions across the platform</p>
 </div>
 </div>
 <a href="{{ route('admin.activity-logs.index') }}" class="text-xs font-medium text-fet hover:text-fet-dark">View all</a>
 </div>
 <div class="p-6">
 @if($recentActivity->isNotEmpty())
 <div class="space-y-4">
 @foreach($recentActivity as $log)
 <div class="flex items-start gap-3">
 <span class="mt-1 inline-flex h-2 w-2 shrink-0 rounded-full {{ $log->action === 'created' || $log->action === 'login' ? 'bg-emerald-400' : ($log->action === 'deleted' || $log->action === 'logout' ? 'bg-red-400' : ($log->action === 'updated' ? 'bg-blue-400' : 'bg-gray-400')) }}"></span>
 <div class="flex-1 min-w-0">
 <div class="flex items-center justify-between gap-2">
 <p class="text-sm text-gray-900 truncate ">{{ $log->description }}</p>
 <span class="shrink-0 text-xs text-gray-400 ">{{ $log->created_at->diffForHumans() }}</span>
 </div>
 <div class="mt-0.5 flex items-center gap-2">
 @if($log->user)
 <span class="text-xs text-gray-500 ">{{ $log->user->name }}</span>
 @endif
 @if($log->module)
 <span class="inline-flex items-center rounded-md bg-gray-100 px-1.5 py-0.5 text-xs font-medium text-gray-600 ">{{ $log->module }}</span>
 @endif
 </div>
 </div>
 </div>
 @endforeach
 </div>
 @else
 <x-admin-empty-state
 title="No recent activity"
 description="Activity will appear here as you start using the admin panel."
 />
 @endif
 </div>
 </div>

 {{-- Right Sidebar Stats --}}
 <div class="space-y-5">
 {{-- Messages Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-100 px-5 py-4 ">
 <div class="flex items-center justify-between">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
 </svg>
 </div>
 <span class="text-sm font-semibold text-gray-900 ">Messages</span>
 </div>
 <a href="{{ route('admin.contacts.index') }}" class="text-xs font-medium text-fet hover:text-fet-dark">View all</a>
 </div>
 </div>
 <div class="p-5">
 <div class="flex items-baseline gap-2">
 <span class="text-3xl font-bold text-gray-900 ">{{ $stats['messages'] }}</span>
 <span class="text-sm text-gray-500 ">total</span>
 </div>
 @if($stats['messages_unread'] > 0)
 <div class="mt-3 flex items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700 ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 <span>{{ $stats['messages_unread'] }} unread</span>
 </div>
 @endif
 </div>
 </div>

 {{-- Subscribers Card --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-100 px-5 py-4 ">
 <div class="flex items-center justify-between">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
 </svg>
 </div>
 <span class="text-sm font-semibold text-gray-900 ">Newsletter</span>
 </div>
 <a href="{{ route('admin.newsletter.index') }}" class="text-xs font-medium text-fet hover:text-fet-dark">View all</a>
 </div>
 </div>
 <div class="p-5">
 <div class="flex items-baseline gap-2">
 <span class="text-3xl font-bold text-gray-900 ">{{ $stats['subscribers'] }}</span>
 <span class="text-sm text-gray-500 ">subscribers</span>
 </div>
 </div>
 </div>

 {{-- System Queue --}}
 <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ">
 <div class="border-b border-gray-100 px-5 py-4 ">
 <div class="flex items-center gap-2.5">
 <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-fet/10 text-fet ">
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
 </svg>
 </div>
 <span class="text-sm font-semibold text-gray-900 ">System Queue</span>
 </div>
 </div>
 <div class="p-5">
 <div class="grid grid-cols-3 gap-3">
 <div class="rounded-xl bg-gray-50 p-3 text-center ">
 <p class="text-xl font-bold text-gray-900 ">{{ $queueStats['pending'] }}</p>
 <p class="text-xs text-gray-500 mt-0.5">Pending</p>
 </div>
 <div class="rounded-xl bg-gray-50 p-3 text-center ">
 <p class="text-xl font-bold {{ $queueStats['failed'] > 0 ? 'text-red-600 ' : 'text-gray-900 ' }}">{{ $queueStats['failed'] }}</p>
 <p class="text-xs text-gray-500 mt-0.5">Failed</p>
 </div>
 <div class="rounded-xl bg-gray-50 p-3 text-center ">
 <p class="text-xl font-bold text-gray-900 ">{{ $queueStats['last_scheduler_run'] ? $queueStats['last_scheduler_run']->diffForHumans() : 'N/A' }}</p>
 <p class="text-xs text-gray-500 mt-0.5">Schedule</p>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" nonce="{{ $cspNonce }}"></script>
<script nonce="{{ $cspNonce }}">
(() => {
 const registerDashboardCharts = () => {
 if (!window.Alpine || window.__fetDashboardChartsRegistered) return;
 window.__fetDashboardChartsRegistered = true;
 window.Alpine.data('dashboardCharts', () => ({
 contentChart: null,
 distributionChart: null,
 selectedMetric: 'all',

 init() {
 this.initContentChart();
 this.initDistributionChart();
 },

 chartColors: {
 Blogs: '#10b981',
 Events: '#f97316',
 Books: '#3b82f6',
 Programs: '#8b5cf6',
 News: '#06b6d4',
 Resources: '#f59e0b',
 'Gallery Albums': '#ec4899',
 },

 initContentChart() {
 const ctx = this.$refs.contentChart;

 const labels = @json($chartData['monthlyLabels']);
 const rawData = @json($chartData['monthlyData']);

 const datasets = Object.entries(rawData).map(([label, data]) => ({
 label,
 data,
 borderColor: this.chartColors[label] || '#6b7280',
 backgroundColor: this.chartColors[label] ? this.chartColors[label] + '20' : '#6b728020',
 tension: 0.3,
 fill: true,
 pointRadius: 3,
 pointHoverRadius: 5,
 borderWidth: 2,
 }));

 this.contentChart = new Chart(ctx, {
 type: 'line',
 data: { labels, datasets },
 options: {
 responsive: true,
 maintainAspectRatio: false,
 interaction: { intersect: false, mode: 'index' },
 plugins: {
 legend: {
 display: false,
 },
 tooltip: {
 backgroundColor: '#1f2937',
 titleColor: '#f9fafb',
 bodyColor: '#d1d5db',
 padding: 12,
 cornerRadius: 8,
 },
 },
 scales: {
 x: {
 grid: { display: false },
 ticks: { color: '#9ca3af', font: { size: 11 } },
 },
 y: {
 beginAtZero: true,
 grid: { color: '#f3f4f6' },
 ticks: {
 color: '#9ca3af',
 font: { size: 11 },
 stepSize: 1,
 precision: 0,
 },
 },
 },
 },
 });
 },

 updateContentChart() {
 if (!this.contentChart) return;

 const rawData = @json($chartData['monthlyData']);

 if (this.selectedMetric === 'all') {
 this.contentChart.data.datasets = Object.entries(rawData).map(([label, data]) => ({
 label,
 data,
 borderColor: this.chartColors[label] || '#6b7280',
 backgroundColor: this.chartColors[label] ? this.chartColors[label] + '20' : '#6b728020',
 tension: 0.3,
 fill: true,
 pointRadius: 3,
 pointHoverRadius: 5,
 borderWidth: 2,
 }));
 } else {
 const data = rawData[this.selectedMetric] || [];
 this.contentChart.data.datasets = [{
 label: this.selectedMetric,
 data,
 borderColor: this.chartColors[this.selectedMetric] || '#6b7280',
 backgroundColor: this.chartColors[this.selectedMetric] ? this.chartColors[this.selectedMetric] + '20' : '#6b728020',
 tension: 0.3,
 fill: true,
 pointRadius: 3,
 pointHoverRadius: 5,
 borderWidth: 2,
 }];
 }

 this.contentChart.update();
 },

 initDistributionChart() {
 const ctx = this.$refs.distributionChart;
 const distData = @json($chartData['contentDistribution']);
 const labels = Object.keys(distData);
 const values = Object.values(distData);
 const colors = labels.map(l => this.chartColors[l] || '#6b7280');

 this.distributionChart = new Chart(ctx, {
 type: 'doughnut',
 data: {
 labels,
 datasets: [{
 data: values,
 backgroundColor: colors,
 borderWidth: 0,
 hoverOffset: 8,
 }],
 },
 options: {
 responsive: true,
 maintainAspectRatio: false,
 cutout: '65%',
 plugins: {
 legend: { display: false },
 tooltip: {
 backgroundColor: '#1f2937',
 titleColor: '#f9fafb',
 bodyColor: '#d1d5db',
 padding: 12,
 cornerRadius: 8,
 callbacks: {
 label: function(ctx) {
 const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
 const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
 return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`;
 },
 },
 },
 },
 },
 });
 },
 }));
 };
 if (window.Alpine) registerDashboardCharts();
 document.addEventListener('alpine:init', registerDashboardCharts);
})();
</script>
@endpush
