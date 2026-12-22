<section>
    <header>
        <h2 class="text-base font-bold text-slate-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Name') }}</label>
            <input id="name" name="name" type="text"
                   class="neu-inset w-full max-w-xl px-4 py-2.5 text-sm text-slate-900"
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-600 mb-1.5">{{ __('Email') }}</label>
            <input id="email" name="email" type="email"
                   class="neu-inset w-full max-w-xl px-4 py-2.5 text-sm text-slate-900"
                   value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-xs text-slate-700">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline text-green-700 hover:text-green-800 font-semibold">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-semibold text-xs text-emerald-700">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-1">
            <button type="submit" class="neu-btn-primary px-5 py-2.5 text-xs font-semibold uppercase tracking-wider">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-xs font-semibold text-emerald-700">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>