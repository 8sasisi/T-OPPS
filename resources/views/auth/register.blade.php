<x-guest-layout :footer="''">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Full Name -->
        <div class="form-group">
            <x-input-label for="name" :value="__('Full Name')" />
            <div class="input-wrapper">
                <i class="fas fa-user input-icon-left"></i>
                <input
                    id="name"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    class="form-control-custom @error('name') is-invalid @enderror"
                    placeholder="{{ __('Enter your full name') }}"
                    maxlength="100"
                />
            </div>
            @error('name')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Phone Number -->
        <div class="form-group mt-3">
            <x-input-label for="phone" :value="__('Phone Number')" />
            <div class="input-wrapper">
                <i class="fas fa-phone input-icon-left"></i>
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    :value="old('phone')"
                    autocomplete="tel"
                    class="form-control-custom @error('phone') is-invalid @enderror"
                    placeholder="{{ __('e.g., +255 123 456 789') }}"
                    maxlength="20"
                />
            </div>
            @error('phone')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="form-group mt-3">
            <x-input-label for="email" :value="__('Email Address')" />
            <div class="input-wrapper">
                <i class="fas fa-envelope input-icon-left"></i>
                <input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    class="form-control-custom @error('email') is-invalid @enderror"
                    placeholder="{{ __('you.email@example.com') }}"
                    maxlength="255"
                />
            </div>
            @error('email')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group mt-3">
            <x-input-label for="password" :value="__('Password')" />
            <div class="input-wrapper">
                <i class="fas fa-lock input-icon-left"></i>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="form-control-custom has-icon-right @error('password') is-invalid @enderror"
                    placeholder="{{ __('Create a strong password') }}"
                    minlength="8"
                />
                <button
                    type="button"
                    class="password-toggle-btn"
                    id="toggleRegPassword"
                    onclick="togglePasswordVisibility('password', 'toggleRegPassword')"
                    title="{{ __('Show password') }}"
                    aria-label="{{ __('Toggle password visibility') }}"
                >
                    <i class="fas fa-eye" id="toggleRegPasswordIcon"></i>
                </button>
            </div>
            @error('password')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group mt-3">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="input-wrapper">
                <i class="fas fa-lock input-icon-left"></i>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="form-control-custom has-icon-right @error('password_confirmation') is-invalid @enderror"
                    placeholder="{{ __('Re-enter your password') }}"
                />
                <button
                    type="button"
                    class="password-toggle-btn"
                    id="toggleConfirmPassword"
                    onclick="togglePasswordVisibility('password_confirmation', 'toggleConfirmPassword')"
                    title="{{ __('Show password') }}"
                    aria-label="{{ __('Toggle password visibility') }}"
                >
                    <i class="fas fa-eye" id="toggleConfirmPasswordIcon"></i>
                </button>
            </div>
            @error('password_confirmation')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Register Button -->
        <div class="mt-2">
            <button type="submit" class="btn-login w-100" id="registerBtn">
                <span class="btn-text">
                    <i class="fas fa-user-plus"></i>
                    {{ __('Create Account') }}
                </span>
                <span class="spinner"></span>
            </button>
        </div>

        <!-- Sign In Link -->
        <div class="signup-link">
            <p class="mb-0" style="color: #6c8b7c;">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}" class="auth-link fw-bold">
                    {{ __('Sign in here') }}
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>

@push('scripts')
<script>
    function togglePasswordVisibility(passwordId, toggleId) {
        const passwordInput = document.getElementById(passwordId);
        const toggleButton = document.getElementById(toggleId);
        const icon = toggleButton.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Add loading state on form submit
    document.querySelector('form').addEventListener('submit', function () {
        const btn = document.getElementById('registerBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>
@endpush