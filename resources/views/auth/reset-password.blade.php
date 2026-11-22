<x-layouts.auth title="Reset password · MoneyMate">
    <div class="text-center">
        <h1 class="text-[30px] font-bold tracking-tight text-ink">Choose a new password</h1>
        <p class="mt-2 text-[15px] text-ink-soft">Make it something you will remember.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="w-full space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="field @error('email') field-error @enderror">
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">New Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="field @error('password') field-error @enderror">
            <p class="hint">At least 8 characters.</p>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field">
        </div>

        <button type="submit" class="btn-primary w-full">Reset Password</button>
    </form>
</x-layouts.auth>
