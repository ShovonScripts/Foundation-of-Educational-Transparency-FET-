@props([
 'padding' => true,
 'header' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 ']) }}>
 @if ($header)
 <div class="border-b border-gray-100 px-6 py-4 ">
 <h3 class="text-lg font-semibold text-gray-900 ">{{ $header }}</h3>
 </div>
 @endif

 @if ($padding)
 <div class="p-6">
 {{ $slot }}
 </div>
 @else
 {{ $slot }}
 @endif
</div>
