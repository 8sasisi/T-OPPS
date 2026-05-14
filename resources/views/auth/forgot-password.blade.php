<x-guest-layout>
    <div class="mb-3 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <div class="input-wrapper">
                <i class="fas fa-envelope input-icon-left"></i>
                <input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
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

        <!-- Reset Button -->
        <div class="mt-2">
            <button type="submit" class="btn-login w-100" id="resetBtn">
                <span class="btn-text">
                    <i class="fas fa-paper-plane"></i>
                    {{ __('Email Password Reset Link') }}
                </span>
                <span class="spinner"></span>
            </button>
        </div>
    </form>
</x-guest-layout>

@push('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function () {
        const btn = document.getElementById('resetBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>
@endpush