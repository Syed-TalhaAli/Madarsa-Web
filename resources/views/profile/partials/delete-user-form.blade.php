<section class="space-y-4">
    <header>
        <h2 class="text-base font-bold text-slate-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-slate-500">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button type="button"
            onclick="document.getElementById('confirm-user-deletion-modal').classList.remove('hidden')"
            class="neu-raised-sm px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-red-700">
        {{ __('Delete Account') }}
    </button>

    <div id="confirm-user-deletion-modal"
         class="{{ $errors->userDeletion->isNotEmpty() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
        <div class="neu-card w-full max-w-lg p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="text-xs sm:text-sm text-slate-600">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_password" class="sr-only">{{ __('Password') }}</label>
                    <input id="delete_password" name="password" type="password"
                           class="neu-inset w-full px-4 py-2.5 text-sm text-slate-900"
                           placeholder="{{ __('Password') }}" />
                    @error('password', 'userDeletion')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-1">
                    <button type="button"
                            onclick="document.getElementById('confirm-user-deletion-modal').classList.add('hidden')"
                            class="neu-raised-sm px-4 py-2 text-xs font-semibold text-slate-700">
                        {{ __('Cancel') }}
                    </button>

                    <button type="submit"
                            class="neu-btn-primary px-4 py-2 text-xs font-semibold"
                            style="background: linear-gradient(145deg, #ef4444, #b91c1c);">
                        {{ __('Delete Account') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>