<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\HealthReading;
use App\Models\Tip;
use App\Models\Alert;
use App\Models\Article;
use App\Models\Foods;
use App\Models\HealthInsight;
use App\Models\Recommendation;
use App\Services\HealthRecommendationService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(HealthRecommendationService $healthRecommendationService)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $patientId = $patient->id;

        $readingsCount = HealthReading::where('patient_id', $patientId)->count();
        $latestReadings = HealthReading::where('patient_id', $patientId)
            ->orderByDesc('reading_time')
            ->limit(5)
            ->get();
        $lastReading = $latestReadings->first();

        // Chart: last 7 days, data according to patient disease type
        $chartReadings = HealthReading::where('patient_id', $patientId)
            ->where('reading_time', '>=', now()->subDays(7))
            ->orderBy('reading_time')
            ->get();
        $chartLabels = $chartReadings->pluck('reading_time')->map(function ($d) {
            return $d ? $d->format('m-d') : null;
        })->filter()->values();
        $chartSugar = $chartReadings->pluck('blood_sugar')->values();
        $chartSystolic = $chartReadings->pluck('systolic_pressure')->values();
        $chartDiastolic = $chartReadings->pluck('diastolic_pressure')->values();

        $profile = $patient->profile;
        $diseaseType = $profile ? $profile->disease_type : 'diabetes';
        $tips = Tip::where(function ($q) use ($diseaseType) {
            $q->where('disease_type', $diseaseType)->orWhere('disease_type', 'both');
        })->limit(5)->get();

        $alerts = Alert::orderBy('id')->limit(5)->get();

        $articles = Article::where(function ($q) use ($diseaseType) {
            $q->where('target_disease', $diseaseType)->orWhere('target_disease', 'both');
        })->orderByDesc('id')->limit(8)->get();

        $foods = Foods::with('category')->orderBy('name')->limit(8)->get();

        $insights = HealthInsight::where('patient_id', $patientId)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $latestRecommendations = Recommendation::where('patient_id', $patientId)
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return view('patient-views.pages.dashboard.index', [
            'title' => translate('patient_dashboard') ?: 'Patient Dashboard',
            'patient' => $patient,
            'readingsCount' => $readingsCount,
            'latestReadings' => $latestReadings,
            'lastReading' => $lastReading,
            'diseaseType' => $diseaseType,
            'chartLabels' => $chartLabels,
            'chartSugar' => $chartSugar,
            'chartSystolic' => $chartSystolic,
            'chartDiastolic' => $chartDiastolic,
            'tips' => $tips,
            'alerts' => $alerts,
            'articles' => $articles,
            'foods' => $foods,
            'insights' => $insights,
            'latestRecommendations' => $latestRecommendations,
        ]);
    }
}
