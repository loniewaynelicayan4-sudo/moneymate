<x-layouts.auth title="Log in · MoneyMate">
    <div class="text-center">
        <h1 class="text-[30px] font-bold tracking-tight text-ink">Good to see you again.</h1>
        <p class="mt-2 text-[15px] text-ink-soft">Log in to make your money make sense.</p>
    </div>

    @if (session('status'))
        <div class="w-full rounded-xl border border-success/20 bg-success-tint px-4 py-3 text-sm font-medium text-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="w-full space-y-5">
        @csrf

        <div>
            <label for="email" class="label">Email</label>
            <div class="relative">
                <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-ink-muted" />
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@university.edu" class="field pl-11 @error('email') field-error @enderror">
            </div>
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="label">Password</label>
            <div class="relative">
                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-ink-muted" />
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password" class="field pl-11 pr-12 @error('password') field-error @enderror" data-password-input>
                <button type="button" class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-ink-muted hover:text-ink" data-password-toggle aria-label="Show password">
                    <x-icon name="eye-off" class="size-5" />
                </button>
            </div>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-[13px]">
            <label class="flex items-center gap-2 font-medium text-ink-soft">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line text-brand focus:ring-brand" @checked(old('remember'))>
                Remember me
            </label>
            <a href="{{ route('password.request') }}" class="font-semibold text-brand hover:underline">Forgot password?</a>
        </div>

        <button type="submit" class="btn-primary w-full">Log In</button>
    </form>

    <p class="text-[13px] text-ink-soft">
        New to MoneyMate?
        <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Create an account</a>
    </p>

    @if (app()->isLocal())
        <p class="w-full rounded-xl bg-subtle px-4 py-3 text-center text-[12px] text-ink-muted">
            Demo account: <span class="font-semibold text-ink-soft">demo@moneymate.test</span> · <span class="font-semibold text-ink-soft">password</span>
        </p>
    @endif
</x-layouts.auth>
