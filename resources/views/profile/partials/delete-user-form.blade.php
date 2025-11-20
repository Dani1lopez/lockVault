<section>
    <header class="mb-6">
        <div class="flex items-center gap-3 mb-2">
            <div class="text-2xl">⚠️</div>
            <h2 class="text-xl font-bold text-red-400">
                {{ __('Danger Zone') }}
            </h2>
        </div>
        <p class="text-sm text-slate-400">
            {{ __('Permanently delete your account and all of its data.') }}
        </p>
    </header>

    <div class="p-4 rounded-lg bg-red-500/5 border border-red-500/20 mb-4">
        <p class="text-sm text-slate-300">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </div>

    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="btn-danger">
        <span class="mr-2">🗑️</span> {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 mb-4">
                <div class="text-3xl">⚠️</div>
                <h2 class="text-2xl font-bold text-red-400">
                    {{ __('Delete Account?') }}
                </h2>
            </div>

            <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4 mb-6">
                <p class="text-sm text-slate-300">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </p>
            </div>

            <div class="mb-6">
                <x-input-label for="password" value="{{ __('Password') }}" class="text-slate-300 mb-2" />
                <x-text-input id="password" name="password" type="password" class="input w-full"
                    placeholder="{{ __('Enter your password to confirm') }}" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-400" />
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="btn-secondary">
                    <span class="mr-2">✕</span> {{ __('Cancel') }}
                </button>

                <button type="submit" class="btn-danger">
                    <span class="mr-2">🗑️</span> {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>