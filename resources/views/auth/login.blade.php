<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email or Phone -->
        <div class="form-group">
            <x-input-label for="login" :value="__('Email Address or Phone Number')" />
            <div class="input-wrapper">
                <i class="fas fa-user input-icon-left"></i>
                <input
                    id="login"
                    type="text"
                    name="login"
                    :value="old('login')"
                    required
                    autofocus
                    autocomplete="username"
                    class="form-control-custom @error('login') is-invalid @enderror"
                    placeholder="example@email.com or +255 700 900 009"
                />
            </div>
            @error('login')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group mt-3">
            <x-input-label for="password" :value="__('Password')" />
            <div class="input-wrapper">
                {{-- <i class="fas fa-lock input-icon-left"></i> --}}
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="form-control-custom has-icon-right @error('password') is-invalid @enderror"
                    placeholder="Enter your password"
                />
                <button
                    type="button"
                    class="password-toggle-btn"
                    id="togglePassword"
                    onclick="togglePasswordVisibility()"
                    title="Show password"
                    aria-label="Toggle password visibility"
                >
                    <i class="fas fa-eye" id="passwordIcon"></i>
                </button>
            </div>
            @error('password')
                <span class="text-danger-custom mt-2">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="form-options-row">
            <div class="remember-me-group">
                <input id="remember_me" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember_me">{{ __('Remember me') }}</label>
            </div>

            @if (Route::has('password.request'))
                <a class="forgot-password-link" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="mt-2">
            <button type="submit" class="btn-login" id="loginBtn">
                <span class="btn-text">
                    <i class="fas fa-sign-in-alt"></i>
                    {{ __('Log in') }}
                </span>
                <span class="spinner"></span>
            </button>
        </div>
    </form>
</x-guest-layout>

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    }

    // Add loading state on form submit
    document.querySelector('form').addEventListener('submit', function(e) {
        // Only add loading if form is valid
        const loginInput = document.getElementById('login');
        const passwordInput = document.getElementById('password');
        if (loginInput.value && passwordInput.value) {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        }
    });
</script>
@endpush