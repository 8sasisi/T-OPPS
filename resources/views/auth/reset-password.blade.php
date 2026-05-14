<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <div class="input-wrapper">
                <i class="fas fa-envelope input-icon-left"></i>
                <input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email', $request->email)"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control-custom @error('email') is-invalid @enderror"
                    placeholder="example@email.com"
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
                    placeholder="Enter a new password"
                />
                <button
                    type="button"
                    class="password-toggle-btn"
                    id="togglePassword"
                    onclick="togglePasswordVisibility('password', 'togglePassword')"
                    title="{{ __('Show password') }}"
                    aria-label="{{ __('Toggle password visibility') }}"
                >
                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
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
                    placeholder="Re-enter your password"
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

        <!-- Reset Button -->
        <div class="mt-2">
            <button type="submit" class="btn-login w-100" id="resetBtn">
                <span class="btn-text">
                    <i class="fas fa-check-circle"></i>
                    {{ __('Reset Password') }}
                </span>
                <span class="spinner"></span>
            </button>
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

    document.querySelector('form').addEventListener('submit', function () {
        const btn = document.getElementById('resetBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>
@endpush