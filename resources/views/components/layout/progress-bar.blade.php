@props([
 'color' => 'gradient',
])

<div
 x-data
 x-init="$store.readingProgress.init()"
 class="progress-bar"
 :style="{ width: $store.readingProgress.value + '%' }"
 role="progressbar"
 aria-valuenow="0"
 aria-valuemin="0"
 aria-valuemax="100"
 {{ $attributes }}
></div>
