<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\Activity;
use Illuminate\Support\Arr;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $old = $user->only(['name', 'email']);
        $user->fill($data);
        $emailChanged = $user->isDirty('email');

        if ($emailChanged) {
            $user->email_verified_at = null; // naya email dobara verify hoga
        }

        $user->save();

        $changed = array_diff_assoc($data, $old);
        if ($changed) {
            Activity::log('profile.updated', $user, [
                'old' => Arr::only($old, array_keys($changed)),
                'new' => $changed,
            ], 'Profile updated');
        }

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $e) {
                report($e);
            }

            return redirect()->route('verification.notice')
                ->with('success', __('Email changed. Please verify your new email address.'));
        }

        return back()->with('success', __('Profile updated successfully.'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'different:current_password',
                                   Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update(['password' => $request->password]);

        Activity::log('profile.password_changed', $request->user(), [], 'Password changed');
    }

    public function updateTwoFactor(Request $request)
    {
        $request->validateWithBag('twoFactor', [
            'current_password' => ['required', 'current_password'],
        ]);

        $enable = $request->boolean('enabled');

        $request->user()->forceFill(['two_factor_enabled' => $enable])->save();

        Activity::log(
            'profile.two_factor',
            $request->user(),
            [],
            $enable ? 'Two-step verification turned on' : 'Two-step verification turned off'
        );

        return back()->with('success', $enable
            ? __('Two-step verification turned on.')
            : __('Two-step verification turned off.'));
    }

}