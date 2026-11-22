<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid university email address.',
        ]);

        $request->session()->forget('dev_reset_link');

        $status = Password::sendResetLink($request->only('email'), function (User $user, string $token): void {
            $user->sendPasswordResetNotification($token);

            if (app()->isLocal()) {
                session()->put('dev_reset_link', route('password.reset', [
                    'token' => $token,
                    'email' => $user->email,
                ]));
            }
        });

        if ($status === Password::RESET_THROTTLED) {
            return back()->with('status', 'Please wait a moment before requesting another reset link.');
        }

        return redirect()->route('password.sent')->with(
            'status',
            'If that email is registered, we have sent a reset link.'
        );
    }

    public function sent(): View
    {
        return view('auth.password-sent', [
            'devResetLink' => session('dev_reset_link'),
        ]);
    }
}
