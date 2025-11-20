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
            <div class="relative">
                <x-text-input id="update_password_password" name="password" type="password" class="input w-full pr-44"
                    autocomplete="new-password" placeholder="Enter a strong password"
                    oninput="checkPasswordStrength()" />
                <button type="button" onclick="generateSecurePassword()"
                    class="absolute inset-y-0 right-20 flex items-center px-2 text-sm text-indigo-400 hover:text-indigo-300 font-semibold transition-all hover:scale-110 hover:drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]">
                    ⚡ Generate
                </button>
                <button type="button" onclick="toggleNewPasswordVisibility()"
                    class="absolute inset-y-0 right-4 flex items-center px-2 text-sm text-slate-400 hover:text-slate-200 font-medium transition-all hover:scale-110"
                    id="toggleNewButton">
                    Show
                </button>
            </div>

            <!-- Password Strength Meter -->
            <div class="mt-3">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-xs font-medium text-slate-400">Password Strength:</span>
                    <span id="strengthText" class="text-xs font-semibold text-slate-500">-</span>
                </div>
                <div class="password-strength-meter">
                    <div id="strengthBar" class="h-full transition-all duration-500 rounded-full" style="width: 0%;">
                    </div>
                </div>
            </div>

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-400" />
            <p class="mt-2 text-xs text-slate-500">
                <span class="font-semibold">💡 Tip:</span> Use at least 12 characters with uppercase, lowercase, numbers
                & symbols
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

    <script>
        // Generate military-grade secure password
        function generateSecurePassword() {
            const length = 20; // Increased for military-grade security
            const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            const lowercase = 'abcdefghijklmnopqrstuvwxyz';
            const numbers = '0123456789';
            const special = '@$!%*?&#^()_+-=[]{}|;:,.<>';
            const all = uppercase + lowercase + numbers + special;

            let password = '';

            // Guarantee at least 2 of each type for extra security
            for (let i = 0; i < 2; i++) {
                password += uppercase[Math.floor(Math.random() * uppercase.length)];
                password += lowercase[Math.floor(Math.random() * lowercase.length)];
                password += numbers[Math.floor(Math.random() * numbers.length)];
                password += special[Math.floor(Math.random() * special.length)];
            }

            // Fill the rest
            for (let i = password.length; i < length; i++) {
                password += all[Math.floor(Math.random() * all.length)];
            }

            // Shuffle multiple times for better randomness
            for (let i = 0; i < 3; i++) {
                password = password.split('').sort(() => 0.5 - Math.random()).join('');
            }

            const passwordInput = document.getElementById('update_password_password');
            passwordInput.value = password;
            passwordInput.type = 'text';
            document.getElementById('toggleNewButton').textContent = 'Hide';

            // Check strength after generation
            checkPasswordStrength();

            // Show notification
            showPasswordGeneratedNotification();
        }

        function toggleNewPasswordVisibility() {
            const passwordInput = document.getElementById('update_password_password');
            const toggleButton = document.getElementById('toggleNewButton');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleButton.textContent = 'Show';
            }
        }

        function checkPasswordStrength() {
            const password = document.getElementById('update_password_password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            if (!password) {
                strengthBar.style.width = '0%';
                strengthBar.style.background = '';
                strengthText.textContent = '-';
                strengthText.className = 'text-xs font-semibold text-slate-500';
                return;
            }

            let strength = 0;
            let feedback = '';

            // Length check
            if (password.length >= 8) strength += 20;
            if (password.length >= 12) strength += 10;
            if (password.length >= 16) strength += 10;
            if (password.length >= 20) strength += 10;

            // Character variety checks
            if (/[a-z]/.test(password)) strength += 10;
            if (/[A-Z]/.test(password)) strength += 10;
            if (/[0-9]/.test(password)) strength += 10;
            if (/[^a-zA-Z0-9]/.test(password)) strength += 15;

            // Extra points for multiple special chars and numbers
            const specialCount = (password.match(/[^a-zA-Z0-9]/g) || []).length;
            const numberCount = (password.match(/[0-9]/g) || []).length;
            if (specialCount >= 2) strength += 5;
            if (numberCount >= 2) strength += 5;

            // Determine strength level and styling
            if (strength <= 40) {
                strengthBar.style.width = '33%';
                strengthBar.style.background = 'linear-gradient(90deg, #ef4444, #dc2626)';
                strengthText.textContent = '🔴 Weak - Not Secure';
                strengthText.className = 'text-xs font-semibold text-red-400';
            } else if (strength <= 70) {
                strengthBar.style.width = '66%';
                strengthBar.style.background = 'linear-gradient(90deg, #f59e0b, #d97706)';
                strengthText.textContent = '🟡 Medium - Could be Stronger';
                strengthText.className = 'text-xs font-semibold text-yellow-400';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.style.background = 'linear-gradient(90deg, #10b981, #059669)';
                strengthText.textContent = '🟢 Strong - Military Grade';
                strengthText.className = 'text-xs font-semibold text-green-400';
            }
        }

        function showPasswordGeneratedNotification() {
            const strengthText = document.getElementById('strengthText');
            const originalText = strengthText.textContent;
            strengthText.textContent = '✨ Secure Password Generated!';
            strengthText.className = 'text-xs font-semibold text-indigo-400';

            setTimeout(() => {
                checkPasswordStrength();
            }, 2000);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function () {
            checkPasswordStrength();
        });
    </script>
</section>