<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Article;
use App\Models\HealthReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WelcomeController extends Controller
{
    /**
     * Show the welcome page.
     */
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::guard('patient')->check()) {
            return redirect()->route('patient.dashboard');
        }

        $stats = [
            'patients_count' => Patient::count(),
            'articles_count' => Article::count(),
            'readings_count' => HealthReading::count(),
        ];

        return view('welcome', ['title' => translate('welcome') ?: 'Welcome', 'stats' => $stats]);
    }
}
