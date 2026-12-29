<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Auth\Events\Registered;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Support\TwoFactor;
use Illuminate\Auth\Events\Failed;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'email.unique' => __('This email is already registered.'),
        ]);

        $user = User::create($data);

        // Sabse pehla user admin ban jata hai
        if (User::count() === 1) {
            $user->forceFill(['is_admin' => true])->save();
        }

        event(new Registered($user)); // sends the verification email

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $provider = Auth::getProvider();
        $user = $provider->retrieveByCredentials(['email' => $credentials['email']]);

        if (! $user || ! $provider->validateCredentials($user, $credentials)) {
            event(new Failed('web', $user, $credentials)); // Activity log me "Failed login attempt" ke liye

            return back()
                ->withErrors(['email' => __('These credentials do not match our records.')])
                ->onlyInput('email');
        }

        // 2FA: password sahi hai, ab email par code bhejo. Login abhi nahi.
        if (TwoFactor::required($user)) {
            if (! TwoFactor::send($user)) {
                return back()
                    ->withErrors(['email' => __('Could not send the verification code. Please try again later.')])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();
            $request->session()->put([
                'two_factor_user_id'    => $user->id,
                'two_factor_started_at' => now()->timestamp,
            ]);

            return redirect()->route('two-factor.show');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', __('Logged in successfully.'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', __('You have been logged out.'));
    }

    // Page that says "check your email"
    public function verifyNotice()
    {
        return view('auth.verify-email');
    }

    // The link inside the email points here
    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('products.index')
            ->with('success', __('Your email has been verified. Welcome!'));
    }

    // "Resend" button
    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('products.index');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', __('A new verification link has been sent to your email.'));
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        try {
            $status = PasswordBroker::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['email' => __('Could not send the email right now. Please try again later.')])
                ->onlyInput('email');
        }

        return $status === PasswordBroker::RESET_LINK_SENT
            ? back()->with('success', __('We have emailed your password reset link.'))
            : back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $status = PasswordBroker::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password'       => $password, // model hash kar deta hai
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === PasswordBroker::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __('Your password has been reset. Please login.'))
            : back()->withErrors(['email' => __($status)])->onlyInput('email');
    }
}