@props([
 'stats' => [],
 'variant' => 'default',
 'columns' => 4,
])

@php
 $colMap = [
 2 => 'md:grid-cols-2',
 3 => 'md:grid-cols-3',
 4 => 'md:grid-cols-4',
 5 => 'md:grid-cols-3 lg:grid-cols-5',
 6 => 'md:grid-cols-3 lg:grid-cols-6',
 ];
$variants = [
 'default' => 'card-base p-6 md:p-8 text-center',
 'glass' => 'glass rounded-2xl p-6 md:p-8 text-center',
 'bordered' => 'border border-border-light rounded-2xl p-6 md:p-8 text-center bg-white',
];
@endphp

<div {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-4 md:gap-6 ' . ($colMap[$columns] ?? $colMap[4])]) }}>
 @foreach ($stats as $stat)
 <div class="{{ $variants[$variant] ?? $variants['default'] }}">
 <div class="animate animate-fade-up" style="--stagger-delay: {{ $loop->index * 100 }}ms">
 @if (!empty($stat['icon']))
  <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-fet/10 text-fet">
  {!! $stat['icon'] !!}
  </div>
 @endif
 <div class="counter-value gradient-text">
 {{ $stat['prefix'] ?? '' }}{{ $stat['value'] }}{{ $stat['suffix'] ?? '' }}
 </div>
 <div class="mt-1 text-sm text-text-secondary">{{ $stat['label'] }}</div>
 </div>
 </div>
 @endforeach
</div>
