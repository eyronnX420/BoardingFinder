<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'account_type' => 'required|in:renter,owner,admin',
        ]);

        // Require the selected account type to match the database role.
        $credentials = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['account_type'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Incorrect email, password, or account type.',
                ])
                ->onlyInput('email', 'account_type');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->isDisabled()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'This account has been disabled. Please contact the administrator.',
            ])->onlyInput('email', 'account_type');
        }

        $request->session()->regenerate();

        if (
            config('boardingfinder.require_email_verification')
            && ! $user->isAdmin()
            && ! $user->hasVerifiedEmail()
        ) {
            return redirect()->route('verification.notice');
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isOwner()) {
            if (! $user->isApprovedOwner()) {
                return redirect()->route('home')->with(
                    'status',
                    $user->owner_status === 'rejected'
                        ? 'Your owner account was not approved. Please contact the administrator.'
                        : 'Your owner account is waiting for administrator approval. You can add listings once it is approved.'
                );
            }

            return redirect()->intended(route('owner.dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'account_type' => 'required|in:renter,owner',
            'phone' => 'required_if:account_type,owner|nullable|string|max:50',
        ]);

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => $data['account_type'],
        ]);

        // Owners start as pending until approved by an administrator.
        $user->owner_status = $data['account_type'] === 'owner'
            ? 'pending'
            : null;

        $user->save();

        $mustVerify = (bool) config('boardingfinder.require_email_verification');

        if ($mustVerify) {
            $user->sendEmailVerificationNotification();
        } else {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        // Log the new user in right away.
        Auth::login($user);
        $request->session()->regenerate();

        if ($mustVerify) {
            return redirect()->route('verification.notice');
        }

        if ($user->isOwner()) {
            return redirect()->route('home')->with(
                'status',
                'Account created. You can add listings after an administrator approves your owner account.'
            );
        }

        return redirect()->route('listings.index')->with(
            'status',
            'Welcome to BoardingFinder! Your account is ready.'
        );
    }

    public function showVerifyNotice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('home');
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('home')->with(
            'status',
            'Your email address is verified.'
        );
    }

    public function resendVerification(Request $request)
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with(
            'status',
            'A new verification link was sent to your email.'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Password::sendResetLink($request->only('email'));

        // Same message whether or not the email exists.
        return back()->with(
            'status',
            'If that email is registered, a password reset link has been sent. (Local setup: open storage/logs/laravel.log to see the email.)'
        );
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with(
                'status',
                'Password updated. Please log in.'
            )
            : back()->withErrors([
                'email' => 'This reset link is invalid or has expired.',
            ]);
    }
}
