<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="text-3xl">👤</div>
            <h2 class="text-3xl font-bold gradient-text">
                {{ __('My Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Profile Header Card -->
            <div class="glass-card animate-fade-in">
                <div class="flex items-center gap-6">
                    <div
                        class="w-20 h-20 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl font-bold text-white shadow-lg">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold text-slate-100 mb-1">{{ Auth::user()->name }}</h3>
                        <p class="text-slate-400">{{ Auth::user()->email }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="badge-success">Active</span>
                            <span class="badge-info">Member since {{ Auth::user()->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="glass-card animate-slide-in-left">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Security Section -->
            <div class="glass-card animate-slide-in-right">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Danger Zone -->
            <div class="glass-card border-red-500/20 animate-fade-in">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>