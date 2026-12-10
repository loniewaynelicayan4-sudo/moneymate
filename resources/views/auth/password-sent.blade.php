<x-layouts.auth title="Check your email · MoneyMate">
    <span class="grid size-14 place-items-center rounded-full bg-success-tint text-success">
        <x-icon name="mail" class="size-7" />
    </span>

    <div class="text-center">
        <h1 class="text-[26px] font-bold tracking-tight text-ink">Check your email</h1>
        <p class="mt-2 text-[15px] text-ink-soft">{{ session('status', 'If that email is registered, we have sent a reset link.') }}</p>
        <p class="mt-2 text-[13px] text-ink-muted">The link expires in 60 minutes.</p>
    </div>

    @if ($devResetLink)
        <div class="w-full rounded-xl border border-line bg-subtle px-4 py-3 text-[12px] text-ink-soft">
            <p class="font-semibold text-ink">Local development</p>
            <a href="{{ $devResetLink }}" class="mt-1 block break-all font-medium text-brand hover:underline">{{ $devResetLink }}</a>
        </div>
    @endif

    <a href="{{ route('login') }}" class="btn-ghost w-full">Back to Login</a>
</x-layouts.auth>
