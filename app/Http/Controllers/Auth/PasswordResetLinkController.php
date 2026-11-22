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

        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if ($user !== null) {
            $token = Password::broker()->createToken($user);
            $user->sendPasswordResetNotification($token);

            $request->session()->put('dev_reset_link', app()->isLocal()
                ? route('password.reset', ['token' => $token, 'email' => $user->email])
                : null);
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
