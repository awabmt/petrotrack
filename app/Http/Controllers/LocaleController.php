<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function set(Request $request, string $locale)
    {
        if (!in_array($locale, config('app.available_locales', ['en', 'ar']))) {
            $locale = 'en';
        }
        Session::put('locale', $locale);
        App::setLocale($locale);
        return redirect()->back();
    }
}
