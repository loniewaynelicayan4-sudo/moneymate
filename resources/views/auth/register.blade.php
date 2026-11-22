<x-layouts.auth title="Create account · MoneyMate">
    <div class="text-center">
        <h1 class="text-[30px] font-bold tracking-tight text-ink">Your money. Your next chapter.</h1>
        <p class="mt-2 text-[15px] text-ink-soft">Create your student account in under a minute.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="w-full space-y-5">
        @csrf

        <div>
            <label for="name" class="label">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" class="field @error('name') field-error @enderror">
            @error('name')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="label">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@university.edu" class="field @error('email') field-error @enderror">
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Create a password" class="field @error('password') field-error @enderror" data-password-input>
            <p class="hint">At least 8 characters.</p>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Re-enter your password" class="field">
        </div>

        <label class="flex items-start gap-2.5 text-[13px] text-ink-soft">
            <input type="checkbox" name="terms" value="1" required class="mt-0.5 size-4 rounded border-line text-brand focus:ring-brand" @checked(old('terms'))>
            <span>
                I agree to the
                <a href="#" class="font-semibold text-brand hover:underline">Terms of Service</a>
                and
                <a href="#" class="font-semibold text-brand hover:underline">Privacy Policy</a>.
            </span>
        </label>
        @error('terms')
            <p class="error-text">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn-primary w-full">Create Account</button>
    </form>

    <p class="text-[13px] text-ink-soft">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Log in</a>
    </p>
</x-layouts.auth>
