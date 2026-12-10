@props(['breadcrumb' => 'Dashboard', 'showSplash' => false, 'splashMessage' => null])

@php
    $user = auth()->user();
    $setting = $user->setting();
    $navigation = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard')],
        ['label' => 'Transactions', 'route' => 'transactions.index', 'icon' => 'transactions', 'active' => request()->routeIs('transactions.*')],
        ['label' => 'Budgets', 'route' => 'budgets.index', 'icon' => 'calendar', 'active' => request()->routeIs('budgets.*')],
        ['label' => 'Recurring', 'route' => 'recurring.index', 'icon' => 'transactions', 'active' => request()->routeIs('recurring.*')],
        ['label' => 'Savings goals', 'route' => 'savings-goals.index', 'icon' => 'wallet', 'active' => request()->routeIs('savings-goals.*')],
        ['label' => 'Categories', 'route' => 'categories.index', 'icon' => 'filter', 'active' => request()->routeIs('categories.*')],
        ['label' => 'Reports', 'route' => 'reports.index', 'icon' => 'reports', 'active' => request()->routeIs('reports.*')],
        ['label' => 'Settings', 'route' => 'settings.edit', 'icon' => 'settings', 'active' => request()->routeIs('settings.*')],
    ];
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
<body class="min-h-screen bg-canvas">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Skip to content
    </a>

    @if ($showSplash)
        <x-splash-screen :message="$splashMessage ?? 'Getting your workspace ready'" />
    @endif

    <div class="flex min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-[264px] flex-col bg-navy px-6 py-9 lg:flex">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="grid size-[42px] place-items-center rounded-xl bg-brand text-white">
                    <x-icon name="wallet" class="size-6" />
                </span>
                <span class="text-[26px] font-bold tracking-tight text-white">MoneyMate</span>
            </a>

            <p class="mt-9 text-[11px] font-semibold uppercase tracking-[0.18em] text-navy-muted">Your workspace</p>

            <nav class="mt-4 space-y-1" aria-label="Main navigation">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link {{ $item['active'] ? 'nav-link-active' : '' }}" @if ($item['active']) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" class="size-[21px]" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-4">
                <div class="rounded-2xl bg-white/5 p-5">
                    <x-icon name="graduation" class="size-6 text-sand" />
                    <p class="mt-3 text-sm font-semibold text-white">Student tip</p>
                    <p class="mt-1.5 text-[13px] leading-relaxed text-navy-muted">Small habits. Big futures. Log today, thank yourself later.</p>
                </div>

                <details class="group relative" data-user-menu>
                    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-white/5 [&::-webkit-details-marker]:hidden">
                        <span class="grid size-[38px] shrink-0 place-items-center rounded-full bg-brand-tint text-sm font-bold text-brand">{{ $user->initials() }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-white">{{ $user->name }}</span>
                            <span class="block text-[13px] text-navy-muted">Student account</span>
                        </span>
                        <x-icon name="chevron-down" class="size-4 text-navy-muted transition group-open:rotate-180" />
                    </summary>

                    <div class="absolute bottom-[calc(100%+10px)] left-0 right-0 z-40 rounded-2xl border border-white/10 bg-navy-800 p-2 shadow-xl">
                        <div class="border-b border-white/10 px-3 pb-3 pt-2">
                            <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                            <p class="truncate text-[12px] text-navy-muted">{{ $user->email }}</p>
                        </div>
                        <div class="space-y-1 pt-2">
                            <a href="{{ route('profile.edit') }}" class="nav-link py-2.5 text-[14px]">
                                <x-icon name="user" class="size-[18px]" /> Profile
                            </a>
                            <a href="{{ route('settings.edit') }}" class="nav-link py-2.5 text-[14px]">
                                <x-icon name="settings" class="size-[18px]" /> Settings
                            </a>
                        </div>
                        <div class="my-2 h-px bg-white/10"></div>
                        <x-logout-form class="w-full">
                            <button type="submit" class="nav-link w-full py-2.5 text-[14px] text-danger hover:text-danger">
                                <x-icon name="logout" class="size-[18px]" /> Log out
                            </button>
                        </x-logout-form>
                    </div>
                </details>
            </div>
        </aside>

        <div class="flex min-h-screen w-full flex-col lg:ml-[264px]">
            <header class="flex h-[94px] items-center justify-between gap-6 border-b border-line bg-surface px-6 lg:px-12">
                <div class="flex items-center gap-3 text-sm">
                    <span class="text-ink-muted">Workspace</span>
                    <span class="text-ink-muted" aria-hidden="true">/</span>
                    <span class="truncate font-semibold text-ink">{{ $breadcrumb }}</span>
                </div>

                <div class="flex items-center gap-4">
                    <details class="relative" data-user-menu>
                        <summary class="relative grid size-[38px] cursor-pointer list-none place-items-center rounded-full border border-line text-ink-soft transition hover:bg-subtle [&::-webkit-details-marker]:hidden" aria-label="Notifications">
                            <x-icon name="bell" class="size-[21px]" />
                            @if ($unreadNotificationsCount > 0)
                                <span class="absolute -right-1 -top-1 grid min-w-[18px] place-items-center rounded-full bg-danger px-1 text-[10px] font-bold leading-[18px] text-white">
                                    {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                                </span>
                            @endif
                        </summary>

                        <div class="absolute right-0 top-[calc(100%+12px)] z-40 w-[340px] max-w-[calc(100vw-3rem)] rounded-2xl border border-line bg-surface p-2 shadow-xl">
                            <div class="flex items-center justify-between border-b border-line px-3 pb-2 pt-2">
                                <p class="text-sm font-bold text-ink">Notifications</p>

                                @if ($unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-[12px] font-semibold text-brand hover:underline">Mark all read</button>
                                    </form>
                                @endif
                            </div>

                            @forelse ($unreadNotifications as $notification)
                                <div class="rounded-xl px-3 py-2.5 transition hover:bg-subtle">
                                    <a href="{{ $notification->url() ?? route('notifications.index') }}" class="block">
                                        <p class="text-[13px] font-semibold text-ink">{{ $notification->title() }}</p>
                                        <p class="mt-0.5 line-clamp-2 text-[12px] text-ink-muted">{{ $notification->message() }}</p>
                                        <p class="mt-1 text-[11px] text-ink-muted">{{ $notification->created_at?->diffForHumans() }}</p>
                                    </a>
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}" class="mt-1">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-brand hover:underline">Mark as read</button>
                                    </form>
                                </div>
                            @empty
                                <p class="px-3 py-6 text-center text-[13px] text-ink-muted">You're all caught up.</p>
                            @endforelse

                            <div class="mt-1 border-t border-line px-3 py-2">
                                <a href="{{ route('notifications.index') }}" class="block text-center text-[13px] font-semibold text-brand hover:underline">View all notifications</a>
                            </div>
                        </div>
                    </details>
                    <details class="relative" data-user-menu>
                        <summary class="grid size-[38px] cursor-pointer list-none place-items-center rounded-full bg-brand-tint text-sm font-bold text-brand transition hover:bg-brand hover:text-white [&::-webkit-details-marker]:hidden" aria-label="Open account menu">
                            {{ $user->initials() }}
                        </summary>

                        <div class="absolute right-0 top-[calc(100%+12px)] z-40 w-60 rounded-2xl border border-line bg-surface p-2 shadow-xl">
                            <div class="border-b border-line px-3 pb-3 pt-2">
                                <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                                <p class="truncate text-[12px] text-ink-muted">{{ $user->email }}</p>
                            </div>
                            <div class="space-y-1 pt-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-subtle hover:text-ink">
                                    <x-icon name="user" class="size-4" /> Profile
                                </a>
                                <a href="{{ route('settings.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-soft transition hover:bg-subtle hover:text-ink">
                                    <x-icon name="settings" class="size-4" /> Settings
                                </a>
                            </div>
                            <div class="my-2 h-px bg-line"></div>
                            <x-logout-form class="w-full">
                                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-danger-strong transition hover:bg-danger-tint">
                                    <x-icon name="logout" class="size-4" /> Log out
                                </button>
                            </x-logout-form>
                        </div>
                    </details>
                </div>
            </header>

            <nav class="flex gap-2 overflow-x-auto border-b border-line bg-surface px-6 py-3 lg:hidden" aria-label="Mobile navigation">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif class="whitespace-nowrap rounded-full border-b-2 px-4 py-2 text-sm font-semibold {{ $item['active'] ? 'border-brand bg-brand-tint text-brand' : 'border-transparent text-ink-soft' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <x-logout-form class="ml-auto shrink-0">
                    <button type="submit" class="flex items-center gap-2 whitespace-nowrap rounded-full border border-line bg-surface px-4 py-2 text-sm font-semibold text-ink-soft transition hover:bg-subtle">
                        <x-icon name="logout" class="size-4" /> Log out
                    </button>
                </x-logout-form>
            </nav>

            <main id="main-content" class="flex-1 px-6 py-8 lg:px-12">
                {{ $slot }}
            </main>
        </div>
    </div>

    @if (session('status'))
        <div data-toast role="status" aria-live="polite" class="fixed right-6 top-6 z-50 flex items-center gap-3 rounded-2xl border border-success/20 bg-success-tint px-5 py-4 text-sm font-semibold text-success shadow-lg transition duration-200">
            <span class="grid size-6 place-items-center rounded-full bg-success text-white">
                <x-icon name="check" class="size-4" />
            </span>
            <span>{{ session('status') }}</span>
            <button type="button" data-toast-close class="ml-2 text-success/70 hover:text-success" aria-label="Dismiss">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    @elseif ($notificationToast ?? null)
        <div data-toast role="status" aria-live="polite" class="fixed right-6 top-6 z-50 flex items-center gap-3 rounded-2xl border border-brand/20 bg-brand-tint px-5 py-4 text-sm font-semibold text-brand shadow-lg transition duration-200">
            <span class="grid size-6 place-items-center rounded-full bg-brand text-white">
                <x-icon name="bell" class="size-4" />
            </span>
            <span>{{ $notificationToast }}</span>
            <button type="button" data-toast-close class="ml-2 text-brand/70 hover:text-brand" aria-label="Dismiss">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    @endif

    @stack('scripts')
</body>
</html>
