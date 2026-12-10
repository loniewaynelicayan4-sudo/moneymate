@props(['message' => 'Getting everything ready'])

<div
    {{ $attributes->merge([
        'data-splash' => '',
        'data-state' => 'loading',
        'class' => 'splash-screen',
        'role' => 'status',
        'aria-live' => 'polite',
        'aria-busy' => 'true',
        'aria-label' => 'Loading MoneyMate',
    ]) }}
>
    <div class="splash-content">
        <span class="splash-mark" aria-hidden="true">
            <x-icon name="wallet" class="size-[22px]" />
        </span>

        <p class="splash-name mt-5 text-[20px] font-semibold tracking-[-0.02em] text-ink">MoneyMate</p>
        <p class="splash-tagline mt-1.5 text-[12px] text-ink-muted">A clearer view of your money.</p>

        <div class="mt-8 w-full">
            <div data-splash-progress class="splash-progress" aria-hidden="true">
                <span class="splash-progress-fill"></span>
            </div>

            <div class="splash-status mt-3 flex items-center justify-center gap-2 text-[12px] text-ink-muted">
                <span data-splash-message>{{ $message }}</span>
                <span class="splash-dots" aria-hidden="true"><i></i><i></i><i></i></span>
            </div>
        </div>
    </div>
</div>

<noscript>
    <style>
        .splash-screen { display: none !important; }
    </style>
</noscript>

@pushOnce('scripts')
    <script>
        window.setTimeout(function () {
            document.querySelectorAll('[data-splash]').forEach(function (splash) {
                if (splash.dataset.state === 'loading') {
                    splash.dataset.state = 'hidden';
                    splash.setAttribute('aria-hidden', 'true');
                    splash.setAttribute('aria-busy', 'false');
                    document.documentElement.classList.remove('splash-active');
                }
            });
        }, 8000);
    </script>
@endPushOnce
