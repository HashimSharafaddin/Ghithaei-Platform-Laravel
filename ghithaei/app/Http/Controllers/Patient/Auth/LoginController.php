<?php

namespace App\Http\Controllers\Patient\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the patient login form.
     */
    public function showLoginForm()
    {
        return view('patient-views.pages.auth.login', ['title' => translate('patient_login') ?: 'Patient Login']);
    }

    /**
     * Handle a patient authentication attempt.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::guard('patient')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('patient.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => [translate('invalid_credentials') ?: 'The provided credentials do not match our records.'],
        ]);
    }

    /**
     * Log the patient out of the application.
     */
    public function logout(Request $request)
    {
        // Preserve current locale before invalidating the session
        $locale = $request->session()->get('locale');

        Auth::guard('patient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Restore locale into the new session so language doesn't reset
        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect('/');
    }
}
