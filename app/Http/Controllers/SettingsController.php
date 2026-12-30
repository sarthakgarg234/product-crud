<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings.edit');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'currency'        => ['required', 'string', 'max:4'],
            'low_stock_limit' => ['required', 'integer', 'min:0', 'max:100000'],
            'per_page'        => ['required', 'integer', 'min:5', 'max:100'],
        ], [], [
            'currency'        => __('Currency symbol'),
            'low_stock_limit' => __('Low stock limit'),
            'per_page'        => __('Products per page'),
        ]);

        $user = $request->user();
        $user->forceFill(['settings' => array_merge($user->settings ?? [], $data)])->save();

        return redirect()->route('settings.edit')->with('success', __('Settings saved.'));
    }
}
