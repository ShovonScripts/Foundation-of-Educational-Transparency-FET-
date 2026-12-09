<div class="overflow-hidden rounded-2xl border border-red-200/60 bg-white/70 backdrop-blur-xl ">
 <div class="px-6 py-5 border-b border-red-100/50 ">
 <div class="flex items-center gap-4">
 <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600 ">
 <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-base font-semibold text-text-primary">Delete Account</h3>
 <p class="text-xs text-text-muted">Permanently delete your account and all associated data.</p>
 </div>
 </div>
 </div>

 <div class="p-6">
 <div class="mb-5 flex items-start gap-3 rounded-xl bg-red-50/80 border border-red-200/50 px-4 py-3 text-sm text-red-700 backdrop-blur-sm">
 <svg class="mt-0.5 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 <span>Once your account is deleted, all resources and data will be permanently removed. Please download any information you wish to retain before proceeding.</span>
 </div>

 <x-ui.button
 x-data=""
 x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
 variant="primary"
 ripple
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 Delete Account
 </x-ui.button>
 </div>

 <x-modal name="confirm-user-deletion" maxWidth="md" :show="$errors->userDeletion->isNotEmpty()">
 <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
 @csrf
 @method('delete')

 <div class="mb-6 flex items-center gap-4">
 <div class="flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600 ">
 <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 </div>
 <div>
 <h3 class="text-xl font-bold text-text-primary">Are you absolutely sure?</h3>
 <p class="text-sm text-text-muted">This action cannot be undone. Enter your password to confirm.</p>
 </div>
 </div>

 <div class="mb-5 flex items-start gap-3 rounded-xl bg-red-50/80 border border-red-200/50 px-4 py-3 text-sm text-red-700 backdrop-blur-sm">
 <svg class="mt-0.5 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
 </svg>
 <span>Your account, data, content, and activity will be permanently removed.</span>
 </div>

 <div class="relative">
 <input
 id="password"
 name="password"
 type="password"
 placeholder=" "
 class="peer block w-full rounded-xl border border-border-light bg-white px-4 pt-5 pb-2 text-base text-text-primary placeholder-transparent shadow-sm transition-all duration-200 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/10 "
 >
 <label for="password" class="pointer-events-none absolute left-4 top-0.5 text-xs text-text-muted transition-all duration-200 peer-placeholder-shown:top-3.5 peer-placeholder-shown:text-sm peer-focus:top-0.5 peer-focus:text-xs peer-focus:text-red-600">
 Enter your password to confirm
 </label>
 <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
 <svg class="h-4 w-4 text-text-muted/40 peer-focus:text-red-600/50 transition-colors duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
 </svg>
 </div>
 @error('password', 'userDeletion')
 <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
 <svg class="h-3 w-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
 {{ $message }}
 </p>
 @enderror
 </div>

 <div class="mt-6 flex items-center justify-end gap-3">
 <x-ui.button
 type="button"
 variant="outline"
 x-on:click="$dispatch('close-modal', 'confirm-user-deletion')"
 ripple
 >
 Cancel
 </x-ui.button>
 <x-ui.button
 type="submit"
 variant="primary"
 ripple
 >
 <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
 </svg>
 Delete My Account
 </x-ui.button>
 </div>
 </form>
 </x-modal>
</div>
