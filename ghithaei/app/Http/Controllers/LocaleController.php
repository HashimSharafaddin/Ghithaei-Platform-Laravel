<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    /**
     * Switch the application locale
     */
    public function switchLocale(Request $request, string $locale)
    {
        // Validate locale
        if (!in_array($locale, ['en', 'ar'])) {
            return redirect()->back()->with('error', 'Invalid locale');
        }

        // Set locale in session (used by SetLocale middleware on next request)
        Session::put('locale', $locale);
        App::setLocale($locale);

        $previous = $request->headers->get('referer');
        $localePath = '/' . ltrim(parse_url($request->url(), PHP_URL_PATH), '/');
        if (!$previous || str_contains($previous, $localePath)) {
            return redirect()->route('welcome');
        }
        return redirect()->back();
    }
}

