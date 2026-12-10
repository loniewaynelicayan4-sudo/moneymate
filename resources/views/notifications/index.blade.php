<x-layouts.app breadcrumb="Notifications" title="Notifications · MoneyMate">
    <div class="mx-auto max-w-[900px] space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-[32px] font-bold tracking-tight text-ink">Notifications</h1>
                <p class="mt-1 text-[15px] text-ink-soft">Updates about your budgets, balance, and transactions.</p>
            </div>

            @if ($hasUnread)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn-ghost">Mark all as read</button>
                </form>
            @endif
        </div>

        <section class="card divide-y divide-line p-0">
            @forelse ($notifications as $notification)
                <article id="notification-{{ $notification->id }}" class="flex gap-4 p-5 {{ $notification->unread() ? 'bg-brand-tint' : '' }}">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full {{ $notification->unread() ? 'bg-brand text-white' : 'bg-subtle text-ink-soft' }}">
                        <x-icon :name="$notification->icon()" class="size-5" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-[15px] font-bold text-ink">{{ $notification->title() }}</h2>
                                @if ($notification->severity() === 'danger')
                                    <span class="chip bg-danger-tint text-danger-strong">Needs attention</span>
                                @elseif ($notification->severity() === 'warning')
                                    <span class="chip bg-subtle text-ink-soft">Heads up</span>
                                @endif
                            </div>
                            <span class="text-[12px] text-ink-muted">{{ $notification->created_at?->diffForHumans() }}</span>
                        </div>

                        <p class="mt-1 text-[14px] text-ink-soft">{{ $notification->message() }}</p>

                        @if ($notification->advice())
                            <div class="mt-2 rounded-xl bg-brand-tint px-3 py-2 text-[13px] text-ink-soft">
                                <span class="font-semibold text-brand">Suggestion:</span> {{ $notification->advice() }}
                            </div>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-4">
                            @if ($notification->url())
                                <a href="{{ $notification->url() }}" class="text-[13px] font-semibold text-brand hover:underline">Open</a>
                            @endif

                            @if ($notification->unread())
                                <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                    @csrf
                                    <button type="submit" class="text-[13px] font-semibold text-ink-soft hover:text-ink hover:underline">Mark as read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="p-10 text-center">
                    <x-icon name="bell" class="mx-auto size-8 text-ink-muted" />
                    <p class="mt-3 text-[15px] font-semibold text-ink">No notifications yet</p>
                    <p class="mt-1 text-[13px] text-ink-muted">Alerts about budgets, low balances, and large transactions will appear here.</p>
                </div>
            @endforelse
        </section>

        {{ $notifications->links() }}
    </div>
</x-layouts.app>
