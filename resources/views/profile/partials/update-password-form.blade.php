<section>
    <header class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <div class="text-2xl">🔒</div>
            <h2 class="text-xl font-bold text-slate-100">
                {{ __('Security & Password') }}
            </h2>
        </div>
        <p class="text-sm text-slate-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')"
                class="text-slate-300 mb-2" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="input w-full" autocomplete="current-password" placeholder="Enter your current password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-400" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" class="text-slate-300 mb-2" />
            <x-text-input id="update_password_password" name="password" type="password" class="input w-full"
                autocomplete="new-password" placeholder="Enter a strong password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-400" />
            <p class="mt-2 text-xs text-slate-500">Use at least 8 characters with a mix of letters, numbers & symbols
            </p>
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm New Password')"
                class="text-slate-300 mb-2" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="input w-full" autocomplete="new-password" placeholder="Confirm your new password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2 text-red-400" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn-primary">
                <span class="mr-2">🔑</span> {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                    class="flex items-center gap-2 text-green-400 text-sm font-medium">
                    <span class="text-lg">✓</span> {{ __('Password updated successfully!') }}
                </div>
            @endif
        </div>
    </form>
</section>