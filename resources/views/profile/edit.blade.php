<x-layouts.app breadcrumb="Profile" title="Profile · MoneyMate">
    @php
        $user = auth()->user();
        $setting = $user->setting();
    @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <div>
            <h1 class="text-[32px] font-bold tracking-tight text-ink">Your profile</h1>
            <p class="mt-1 text-[15px] text-ink-soft">Who you are, and how we reach you.</p>
        </div>

        <section class="card p-6">
            <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                <span class="grid size-20 place-items-center rounded-full bg-brand-tint text-2xl font-bold text-brand">{{ $user->initials() }}</span>
                <div class="min-w-0">
                    <p class="text-2xl font-bold text-ink">{{ $user->name }}</p>
                    <p class="text-[14px] text-ink-soft">{{ $user->email }}</p>
                    <span class="chip mt-2 bg-brand-tint text-brand">
                        <x-icon name="graduation" class="size-3.5" /> Student account
                    </span>
                </div>
                <div class="sm:ml-auto sm:text-right">
                    <p class="text-[12px] font-semibold uppercase tracking-wider text-ink-muted">Member since</p>
                    <p class="text-[15px] font-semibold text-ink">{{ $user->created_at?->format('M Y') }}</p>
                    <x-logout-form class="mt-3 sm:flex sm:justify-end">
                        <button type="submit" class="btn-ghost px-4 py-2 text-sm">
                            <x-icon name="logout" class="size-4" /> Log out
                        </button>
                    </x-logout-form>
                </div>
            </div>
        </section>

        <section class="card p-6">
            <h2 class="text-xl font-bold text-ink">Profile details</h2>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="field @error('name') field-error @enderror">
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="label">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="field @error('email') field-error @enderror">
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="student_id" class="label">Student ID</label>
                        <input id="student_id" name="student_id" type="text" value="{{ old('student_id', $user->student_id) }}" placeholder="2023-00123" class="field @error('student_id') field-error @enderror">
                        @error('student_id')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="school" class="label">School</label>
                        <input id="school" name="school" type="text" value="{{ old('school', $user->school) }}" placeholder="Your university" class="field @error('school') field-error @enderror">
                        @error('school')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Save profile</button>
                </div>
            </form>
        </section>

        <section class="card p-6">
            <h2 class="text-xl font-bold text-ink">Change password</h2>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="label">Current password</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="field @error('current_password') field-error @enderror">
                    @error('current_password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="password" class="label">New password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password" class="field @error('password') field-error @enderror">
                        <p class="hint">At least 8 characters.</p>
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="label">Confirm new password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Update password</button>
                </div>
            </form>
        </section>

        <section class="rounded-3xl border border-danger/30 bg-danger-tint/40 p-6">
            <h2 class="text-xl font-bold text-danger-strong">Delete account</h2>
            <p class="mt-1 text-[13px] text-ink-soft">Your data will be removed from the app. Export a copy first if you need one.</p>
            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('reports.export', ['range' => 'all']) }}" download class="btn-ghost">Export all data first</a>
                <button type="button" class="btn-danger" data-open-dialog="#delete-profile-dialog">Delete account</button>
            </div>
        </section>
    </div>

    <dialog id="delete-profile-dialog"{{ $errors->has('password') ? ' open' : '' }} aria-labelledby="delete-profile-title" class="w-full max-w-md rounded-3xl border border-line bg-surface p-6 shadow-xl backdrop:bg-navy/40">
        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-5">
            @csrf
            @method('DELETE')

            <div>
                <h2 id="delete-profile-title" class="text-xl font-bold text-ink">Delete your account?</h2>
                <p class="mt-1 text-[13px] text-ink-soft">Enter your password to confirm. This cannot be undone.</p>
            </div>

            <div>
                <label for="delete_password_profile" class="label">Password</label>
                <input id="delete_password_profile" name="password" type="password" required class="field @error('password') field-error @enderror">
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
