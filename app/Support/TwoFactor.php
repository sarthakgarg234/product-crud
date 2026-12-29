<?php

namespace App\Support;

use App\Mail\TwoFactorCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TwoFactor
{
    public const CODE_MINUTES = 10;   // code kitni der chalega
    public const MAX_ATTEMPTS = 5;    // galat code ki limit
    public const RESEND_SECONDS = 60; // dobara bhejne se pehle intezaar

    /** Is user ko login ke waqt email code dena hai? */
    public static function required(User $user): bool
    {
        return (bool) config('app.two_factor_all') || (bool) $user->two_factor_enabled;
    }

    /** Naya 6 ank ka code banao (database me sirf hash), aur email karo */
    public static function send(User $user): bool
    {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'two_factor_code'       => Hash::make($code),
            'two_factor_expires_at' => now()->addMinutes(self::CODE_MINUTES),
            'two_factor_sent_at'    => now(),
            'two_factor_attempts'   => 0,
        ])->save();

        try {
            Mail::to($user)->send(new TwoFactorCodeMail($user, $code, self::CODE_MINUTES));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
