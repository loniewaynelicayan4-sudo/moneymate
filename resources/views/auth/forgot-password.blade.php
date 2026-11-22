<x-layouts.auth title="Forgot password · MoneyMate">
    <div class="text-center">
        <h1 class="text-[30px] font-bold tracking-tight text-ink">Forgot password?</h1>
        <p class="mt-2 text-[15px] text-ink-soft">Enter your email and we will send you a reset link.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="w-full space-y-5">
        @csrf

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="you@university.edu" class="field @error('email') field-error @enderror">
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Reset Password</button>
    </form>

    <a href="{{ route('login') }}" class="text-[13px] font-semibold text-brand hover:underline">← Back to Login</a>
</x-layouts.auth>
