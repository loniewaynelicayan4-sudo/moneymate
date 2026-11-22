@php
    $splashMessage = session('splash_message');
    $defaultSplashMessage = request()->routeIs('register') ? 'Setting up your space' : 'Getting your space ready';
    $showSplash = filled($splashMessage) || (request()->routeIs('login', 'register') && ! $errors->any());
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'MoneyMate' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-auth">
    @if ($showSplash)
        <x-splash-screen :message="$splashMessage ?? $defaultSplashMessage" />
    @endif

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="w-full max-w-[580px] rounded-3xl border border-line bg-surface p-8 shadow-[0_16px_64px_rgba(20,43,77,0.05)] sm:p-11">
            <div class="flex flex-col items-center gap-6">
                <div class="flex items-center gap-3">
                    <span class="grid size-[42px] place-items-center rounded-xl bg-brand text-white">
                        <x-icon name="wallet" class="size-6" />
                    </span>
                    <span class="text-[26px] font-bold text-ink">MoneyMate</span>
                </div>

                {{ $slot }}
            </div>
        </div>

        <p class="mt-6 text-center text-[13px] text-white/60">A clearer view of your money.</p>
    </div>

    @stack('scripts')
</body>
</html>
