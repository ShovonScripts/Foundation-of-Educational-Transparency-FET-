@php $resolvedSettings = $initialSettings ?? $settings; @endphp

<label for="field_{{ str_replace('.', '_', $key) }}" class="mb-1.5 block text-sm font-medium text-gray-700 ">
 {{ $def['label'] }}
</label>

@if(!empty($def['description']))
 <p class="mb-2 text-xs text-gray-400 ">{{ $def['description'] }}</p>
@endif

@switch($def['type'] ?? 'text')
 @case('textarea')
 <textarea
 id="field_{{ str_replace('.', '_', $key) }}"
 name="{{ input_name($key) }}"
 x-model="form['{{ $key }}']"
 rows="3"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 ></textarea>
 @break

 @case('boolean')
 <div class="flex items-center gap-3">
 <input type="hidden" name="{{ input_name($key) }}" value="0">
 <label class="relative inline-flex cursor-pointer items-center">
 <input
 type="checkbox"
 id="field_{{ str_replace('.', '_', $key) }}"
 name="{{ input_name($key) }}"
 value="1"
 x-model="form['{{ $key }}']"
 class="peer sr-only"
 >
 <div class="h-6 w-11 rounded-full border border-gray-300 bg-gray-200 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:border-fet peer-checked:bg-fet peer-checked:after:translate-x-full peer-focus:ring-2 peer-focus:ring-fet/20 :border-fet :bg-fet"></div>
 </label>
 <span class="text-sm text-gray-500 " x-text="form['{{ $key }}'] ? 'Enabled' : 'Disabled'"></span>
 </div>
 @break

 @case('image')
 <div class="space-y-3">
 <input type="hidden" name="{{ input_name($key) }}" x-model="form['{{ $key }}']" value="{{ setting_value($resolvedSettings, $key) }}">
 <div class="flex items-center gap-4">
 <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 :bg-gray-700">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
 </svg>
 Choose File
 <input
 type="file"
 accept="image/png,image/jpg,image/jpeg,image/webp"
 name="{{ input_name($key) }}"
 @change="previewImage('{{ $key }}', $event)"
 class="sr-only"
 >
 </label>
 @if (!empty($resolvedSettings[$key]))
 <label class="flex cursor-pointer items-center gap-1.5 text-sm text-red-600 hover:text-red-800 :text-red-300">
 <input type="checkbox" name="remove_{{ str_replace('.', '_', $key) }}" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
 Remove
 </label>
 @endif
 </div>
 <div class="relative">
 @if (!empty($resolvedSettings[$key]))
 <div class="relative inline-block">
 <img
 src="{{ \Illuminate\Support\Facades\Storage::url($resolvedSettings[$key]) }}"
 alt="{{ $def['label'] }}"
 class="h-32 w-auto rounded-lg border border-gray-200 object-contain "
 x-show="!previews['{{ $key }}']"
 >
 <img
 :src="previews['{{ $key }}']"
 alt="Preview"
 class="h-32 w-auto rounded-lg border border-gray-200 object-contain "
 x-show="previews['{{ $key }}']"
 >
 </div>
 @else
 <div
 class="flex h-32 w-48 items-center justify-center rounded-lg border-2 border-dashed border-gray-300 "
 x-show="!previews['{{ $key }}']"
 >
 <span class="text-sm text-gray-400">No image uploaded</span>
 </div>
 <img
 :src="previews['{{ $key }}']"
 alt="Preview"
 class="h-32 w-auto rounded-lg border border-gray-200 object-contain "
 x-show="previews['{{ $key }}']"
 >
 @endif
 </div>
 </div>
 @break

 @case('color')
 <div class="flex items-center gap-3">
 <input
 type="color"
 id="field_{{ str_replace('.', '_', $key) }}"
 x-model="form['{{ $key }}']"
 value="{{ setting_value($resolvedSettings, $key) }}"
 class="h-10 w-14 cursor-pointer rounded-lg border border-gray-300 bg-white p-1 "
 >
 <input
 type="text"
 name="{{ input_name($key) }}"
 x-model="form['{{ $key }}']"
 value="{{ setting_value($resolvedSettings, $key) }}"
 class="block w-32 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 placeholder="#000000"
 maxlength="7"
 >
 </div>
 @break

 @case('select')
 <select
 id="field_{{ str_replace('.', '_', $key) }}"
 name="{{ input_name($key) }}"
 x-model="form['{{ $key }}']"
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors focus:border-fet focus:ring-2 focus:ring-fet/20 :border-fet"
 >
 <option value="">Select...</option>
 @foreach ($def['options'] ?? [] as $optValue => $optLabel)
 <option value="{{ $optValue }}">{{ $optLabel }}</option>
 @endforeach
 </select>
 @break

 @default
 @php
 $inputType = match($def['type'] ?? 'text') {
 'email' => 'email',
 'url' => 'url',
 'number' => 'number',
 default => 'text',
 };
 @endphp
 <input
 type="{{ $inputType }}"
 id="field_{{ str_replace('.', '_', $key) }}"
 name="{{ input_name($key) }}"
 x-model="form['{{ $key }}']"
 value="{{ setting_value($resolvedSettings, $key) }}"
 @if(($def['type'] ?? 'text') === 'number') min="0" @endif
 class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-base text-gray-900 transition-colors placeholder:text-gray-400 focus:border-fet focus:ring-2 focus:ring-fet/20 :text-gray-500 :border-fet"
 placeholder="Enter {{ strtolower($def['label']) }}"
 >
@endswitch

@error('settings.' . $key)
 <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
@enderror

@if(array_key_exists('default', $def) && $def['default'] !== null && empty($resolvedSettings[$key]))
 <p class="mt-1 text-xs text-gray-400 ">Default: <code class="rounded bg-gray-100 px-1 py-0.5 ">{{ is_bool($def['default']) ? ($def['default'] ? 'true' : 'false') : $def['default'] }}</code></p>
@endif
