<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_unless(in_array($locale, SetLocale::SUPPORTED, true), 404);

        $request->session()->put('locale', $locale);

        // Cookie se logout ke baad ya naye session me bhi bhasha yaad rehti hai
        return back()->withCookie(cookie()->forever('locale', $locale));
    }
}
