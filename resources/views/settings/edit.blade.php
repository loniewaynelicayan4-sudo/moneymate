<x-layouts.app breadcrumb="Settings" title="Settings · MoneyMate">
    @php
        $timezones = collect([
            'Asia/Manila', 'Asia/Singapore', 'Asia/Tokyo', 'Asia/Seoul', 'Asia/Hong_Kong', 'Asia/Dubai',
            'Australia/Sydney', 'Europe/London', 'Europe/Berlin', 'America/New_York', 'America/Chicago',
            'America/Los_Angeles', 'UTC',
        ])->push($setting->timezone)->unique()->values();
    @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <div>
            <h1 class="text-[32px] font-bold tracking-tight text-ink">Your account, your way.</h1>
            <p class="mt-1 text-[15px] text-ink-soft">Currency, dates, and the notifications you actually want.</p>
        </div>

        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="card p-6">
                <h2 class="text-xl font-bold text-ink">Account settings</h2>
                <p class="mt-1 text-[13px] text-ink-muted">These affect how amounts and dates appear everywhere.</p>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="default_currency" class="label">Default currency</label>
                        <select id="default_currency" name="default_currency" class="field @error('default_currency') field-error @enderror">
                            @foreach (\App\Models\UserSetting::CURRENCIES as $code => $label)
                                <option value="{{ $code }}" @selected(old('default_currency', $setting->default_currency) === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('default_currency')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="country_code" class="label">Country / region</label>
                        <input id="country_code" name="country_code" type="text" maxlength="2" value="{{ old('country_code', $setting->country_code) }}" class="field uppercase @error('country_code') field-error @enderror" placeholder="PH">
                        <p class="hint">Two-letter code, e.g. PH for the Philippines.</p>
                        @error('country_code')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_format" class="label">Date format</label>
                        <select id="date_format" name="date_format" class="field @error('date_format') field-error @enderror">
                            @foreach (\App\Models\UserSetting::DATE_FORMATS as $format => $example)
                                <option value="{{ $format }}" @selected(old('date_format', $setting->date_format) === $format)>{{ $example }}</option>
                            @endforeach
                        </select>
                        @error('date_format')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="timezone" class="label">Time zone</label>
                        <select id="timezone" name="timezone" class="field @error('timezone') field-error @enderror">
                            @foreach ($timezones as $timezone)
                                <option value="{{ $timezone }}" @selected(old('timezone', $setting->timezone) === $timezone)>{{ $timezone }}</option>
                            @endforeach
                        </select>
                        <p class="hint">Saved for your upcoming weekly summary.</p>
                        @error('timezone')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="card p-6">
                <h2 class="text-xl font-bold text-ink">Opening balance</h2>
                <p class="mt-1 text-[13px] text-ink-muted">The money you had before you started logging.</p>

                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="opening_balance" class="label">Amount</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[15px] font-semibold text-ink-muted">{{ $setting->currencySymbol() }}</span>
                            <input id="opening_balance" name="opening_balance" type="number" step="0.01" value="{{ old('opening_balance', $setting->opening_balance) }}" class="field pl-10 @error('opening_balance') field-error @enderror">
                        </div>
                        @error('opening_balance')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="opening_balance_date" class="label">As of</label>
                        <input id="opening_balance_date" name="opening_balance_date" type="date" value="{{ old('opening_balance_date', $setting->opening_balance_date?->format('Y-m-d')) }}" class="field @error('opening_balance_date') field-error @enderror">
                        @error('opening_balance_date')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <section class="card p-6">
                <h2 class="text-xl font-bold text-ink">Notifications</h2>

                <label class="mt-5 flex items-start gap-3">
                    <input type="checkbox" name="weekly_summary_enabled" value="1" class="mt-0.5 size-4 rounded border-line text-brand focus:ring-brand" @checked(old('weekly_summary_enabled', $setting->weekly_summary_enabled))>
                    <span class="text-[14px] text-ink-soft">
                        <span class="font-semibold text-ink">Weekly money summary</span>
                        Get an email every Monday with last week's income, expenses, and net result.
                    </span>
                </label>
            </section>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Save changes</button>
            </div>
        </form>

        <section class="card p-6">
            <h2 class="text-xl font-bold text-ink">Connected accounts</h2>
            <p class="mt-1 text-[13px] text-ink-muted">Link Google to sync your transactions as calendar events. Tokens are stored encrypted.</p>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[15px] font-semibold text-ink">Google</p>
                    @if ($googleAccount)
                        <p class="text-[13px] text-ink-muted">Connected as {{ $googleAccount->email }}</p>
                    @else
                        <p class="text-[13px] text-ink-muted">Not connected yet.</p>
                    @endif
                </div>

                @if ($googleAccount)
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('google.calendar.sync') }}">
                            @csrf
                            <button type="submit" class="btn-ghost">Sync calendar</button>
                        </form>
                        <form method="POST" action="{{ route('google.disconnect') }}">
                            @csrf
                            <button type="submit" class="btn-ghost">Disconnect</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('google.redirect') }}" class="btn-ghost">Connect Google</a>
                @endif
            </div>
        </section>

        <section class="card p-6">
            <h2 class="text-xl font-bold text-ink">Security</h2>

            <div class="mt-5 divide-y divide-line">
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div>
                        <p class="text-[15px] font-semibold text-ink">Password</p>
                        <p class="text-[13px] text-ink-muted">Last changed {{ auth()->user()->updated_at?->diffForHumans() ?? 'recently' }}.</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn-ghost">Change password</a>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div>
                        <p class="flex items-center gap-2 text-[15px] font-semibold text-ink">
                            Two-step verification
                            <span class="chip bg-subtle text-ink-muted">Coming soon</span>
                        </p>
                        <p class="text-[13px] text-ink-muted">Not available in this version yet.</p>
                    </div>
                    <button type="button" class="btn-ghost" disabled>Enable</button>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div>
                        <p class="text-[15px] font-semibold text-ink">Active session</p>
                        <p class="text-[13px] text-ink-muted">{{ Str::limit(request()->userAgent() ?? 'Unknown device', 70) }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="chip bg-success-tint text-success">Active</span>
                        <x-logout-form>
                            <button type="submit" class="btn-ghost px-4 py-2 text-sm">
                                <x-icon name="logout" class="size-4" /> Log out
                            </button>
                        </x-logout-form>
                    </div>
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="text-xl font-bold text-ink">Your data</h2>
            <p class="mt-1 text-[13px] text-ink-muted">Take it with you whenever you like.</p>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[15px] font-semibold text-ink">Export transactions</p>
                    <p class="text-[13px] text-ink-muted">A CSV of every income and expense you have logged.</p>
                </div>
                <a href="{{ route('reports.export', ['range' => 'all']) }}" download class="btn-ghost">
                    <x-icon name="download" class="size-4" /> Export CSV
                </a>
            </div>
        </section>

        <section class="rounded-3xl border border-danger/30 bg-danger-tint/40 p-6">
            <h2 class="text-xl font-bold text-danger-strong">Delete account</h2>
            <p class="mt-1 text-[13px] text-ink-soft">This removes your transactions and settings. It cannot be undone.</p>
            <button type="button" class="btn-danger mt-5" data-open-dialog="#delete-account-dialog">Delete account</button>
        </section>
    </div>

    <dialog id="delete-account-dialog"{{ $errors->has('password') ? ' open' : '' }} aria-labelledby="delete-account-title" class="w-full max-w-md rounded-3xl border border-line bg-surface p-6 shadow-xl backdrop:bg-navy/40">
        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-5">
            @csrf
            @method('DELETE')

            <div>
                <h2 id="delete-account-title" class="text-xl font-bold text-ink">Delete your account?</h2>
                <p class="mt-1 text-[13px] text-ink-soft">Enter your password to confirm. This cannot be undone.</p>
            </div>

            <div>
                <label for="delete_password" class="label">Password</label>
                <input id="delete_password" name="password" type="password" required class="field @error('password') field-error @enderror">
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" class="btn-ghost" data-close-dialog>Cancel</button>
                <button type="submit" class="btn-danger">Delete account</button>
            </div>
        </form>
    </dialog>
</x-layouts.app>
