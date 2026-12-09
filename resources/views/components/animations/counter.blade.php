@props([
 'from' => 0,
 'to' => 100,
 'duration' => 1500,
 'prefix' => '',
 'suffix' => '',
 'decimals' => 0,
])

<span
 x-data="{ val: {{ $from }} }"
 x-intersect="$store.countUp.animate($el, {{ $to }}, {{ $duration }})"
 {{ $attributes }}
>{{ $prefix }}{{ number_format($from, $decimals) }}{{ $suffix }}</span>
