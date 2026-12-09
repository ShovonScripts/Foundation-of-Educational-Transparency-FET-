@if (session('success'))
 <div
 x-data="{ show: true }"
 x-show="show"
 x-init="setTimeout(() => show = false, 4000)"
 x-transition:leave="transition ease-in duration-300"
 x-transition:leave-start="opacity-100"
 x-transition:leave-end="opacity-0"
 class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700 "
 role="alert"
 >
 <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
 </svg>
 <span>{{ session('success') }}</span>
 <button @click="show = false" class="ml-auto text-emerald-600 hover:text-emerald-700">&times;</button>
 </div>
@endif

@if ($errors->any())
 <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 ">
 <div class="mb-2 font-medium">Please fix the following errors:</div>
 <ul class="list-disc space-y-1 pl-5">
 @foreach ($errors->all() as $error)
 <li>{{ $error }}</li>
 @endforeach
 </ul>
 </div>
@endif
