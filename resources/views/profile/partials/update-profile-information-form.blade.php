<section>
    <header class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <div class="text-2xl">ℹ️</div>
            <h2 class="text-xl font-bold text-slate-100">
                {{ __('Account Information') }}
            </h2>
        </div>
        <p class="text-sm text-slate-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-slate-300 mb-2" />
            <x-text-input id="name" name="name" type="text" class="input w-full" :value="old('name', $user->name)"
                required autofocus autocomplete="name" placeholder="Enter your full name" />
            <x-input-error class="mt-2 text-red-400" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-slate-300 mb-2" />
            <x-text-input id="email" name="email" type="email" class="input w-full" :value="old('email', $user->email)"
                required autocomplete="username" placeholder="your@email.com" />
            <x-input-error class="mt-2 text-red-400" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-yellow-500/10 border border-yellow-500/30 rounded-lg">
                    <div class="flex items-start gap-2">
                        <span class="text-yellow-400">⚠️</span>
                        <div>
                            <p class="text-sm text-yellow-400">
                                {{ __('Your email address is unverified.') }}
                            </p>
                            <button form="send-verification"
                                class="text-sm text-yellow-300 hover:text-yellow-200 underline mt-1">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-green-400 flex items-center gap-2">
                            <span>✓</span> {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn-primary">
                <span class="mr-2">💾</span> {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center gap-2 text-green-400 text-sm font-medium">
                    <span class="text-lg">✓</span> {{ __('Profile updated successfully!') }}
                </div>
            @endif
        </div>
    </form>
</section>