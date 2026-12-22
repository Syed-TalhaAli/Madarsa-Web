<section>
    <header>
        <h2 class="text-base font-bold text-slate-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-slate-500">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   class="neu-inset w-full max-w-xl px-4 py-2.5 text-sm text-slate-900"
                   autocomplete="current-password" />
            @error('current_password', 'updatePassword')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password"
                   class="neu-inset w-full max-w-xl px-4 py-2.5 text-sm text-slate-900"
                   autocomplete="new-password" />
            @error('password', 'updatePassword')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   class="neu-inset w-full max-w-xl px-4 py-2.5 text-sm text-slate-900"
                   autocomplete="new-password" />
            @error('password_confirmation', 'updatePassword')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button type="submit" class="neu-btn-primary px-5 py-2.5 text-xs font-semibold uppercase tracking-wider">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-xs font-semibold text-emerald-700">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>