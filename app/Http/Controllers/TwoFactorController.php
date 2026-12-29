<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use App\Support\TwoFactor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->expired();
        }

        return view('auth.two-factor', ['email' => $this->maskEmail($user->email)]);
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => ['required', 'digits:6']], [
            'code.required' => __('Enter the 6-digit code.'),
            'code.digits'   => __('Enter the 6-digit code.'),
        ]);

        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->expired();
        }

        // Bahut galat koshishein: code bekaar, dobara login se shuru
        if ($user->two_factor_attempts >= TwoFactor::MAX_ATTEMPTS) {
            $this->clearCode($user);
            $request->session()->forget(['two_factor_user_id', 'two_factor_started_at']);

            return redirect()->route('login')
                ->withErrors(['email' => __('Too many wrong attempts. Please log in again.')]);
        }

        if (! $user->two_factor_code || ! $user->two_factor_expires_at || $user->two_factor_expires_at->isPast()) {
            return back()->withErrors(['code' => __('This code has expired. Please request a new one.')]);
        }

        if (! Hash::check($request->input('code'), $user->two_factor_code)) {
            $user->forceFill(['two_factor_attempts' => $user->two_factor_attempts + 1])->save();

            Activity::log('auth.2fa_failed', null, [], 'Wrong verification code', $user->id);

            return back()->withErrors(['code' => __('The code is incorrect.')]);
        }

        // Code sahi: ab asli login
        $this->clearCode($user);
        $request->session()->forget(['two_factor_user_id', 'two_factor_started_at']);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', __('Logged in successfully.'));
    }

    public function resend(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->expired();
        }

        if ($user->two_factor_sent_at && $user->two_factor_sent_at->gt(now()->subSeconds(TwoFactor::RESEND_SECONDS))) {
            return back()->withErrors(['code' => __('Please wait a minute before requesting another code.')]);
        }

        if (! TwoFactor::send($user)) {
            return back()->withErrors(['code' => __('Could not send the verification code. Please try again later.')]);
        }

        return back()->with('success', __('A new code has been sent to your email.'));
    }

    /** Password sahi dene wala user jiska code abhi baaki hai (10 minute tak) */
    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('two_factor_user_id');
        $startedAt = $request->session()->get('two_factor_started_at');

        if (! $id || ! $startedAt || (now()->timestamp - $startedAt) > TwoFactor::CODE_MINUTES * 60) {
            $request->session()->forget(['two_factor_user_id', 'two_factor_started_at']);

            return null;
        }

        return User::find($id);
    }

    private function expired()
    {
        return redirect()->route('login')
            ->withErrors(['email' => __('Your login session has expired. Please log in again.')]);
    }

    private function clearCode(User $user): void
    {
        $user->forceFill([
            'two_factor_code'       => null,
            'two_factor_expires_at' => null,
            'two_factor_attempts'   => 0,
        ])->save();
    }

    private function maskEmail(string $email): string
    {
        [$name, $domain] = explode('@', $email, 2);

        return mb_substr($name, 0, 2) . str_repeat('*', max(1, mb_strlen($name) - 2)) . '@' . $domain;
    }
}
