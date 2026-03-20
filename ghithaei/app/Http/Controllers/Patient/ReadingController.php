<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\HealthReading;
use App\Services\HealthRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $patientId = $patient->id;
        $diseaseType = $patient->profile?->disease_type ?? 'both';

        $readings = HealthReading::where('patient_id', $patientId)
            ->orderByDesc('reading_time')
            ->paginate(15)
            ->withQueryString();

        return view('patient-views.pages.readings.index', [
            'title' => translate('health_readings') ?: 'Health Readings',
            'patient' => $patient,
            'readings' => $readings,
            'diseaseType' => $diseaseType,
        ]);
    }

    public function store(Request $request, HealthRecommendationService $healthRecommendationService)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $diseaseType = $patient->profile?->disease_type ?? 'both';

        $validated = $request->validate([
            'blood_sugar' => 'nullable|numeric|min:0|max:600',
            'systolic_pressure' => 'nullable|integer|min:50|max:250',
            'diastolic_pressure' => 'nullable|integer|min:30|max:150',
            'reading_time' => 'required|date',
        ], [], [
            'blood_sugar' => translate('blood_sugar') ?: 'Blood sugar',
            'systolic_pressure' => translate('systolic') ?: 'Systolic',
            'diastolic_pressure' => translate('diastolic') ?: 'Diastolic',
            'reading_time' => translate('reading_time') ?: 'Reading time',
        ]);

        $needSugar = in_array($diseaseType, ['diabetes', 'both'], true);
        $needPressure = in_array($diseaseType, ['hypertension', 'both'], true);
        $hasSugar = isset($validated['blood_sugar']) && $validated['blood_sugar'] !== '' && $validated['blood_sugar'] !== null;
        $hasPressure = isset($validated['systolic_pressure']) && $validated['systolic_pressure'] !== '' && $validated['systolic_pressure'] !== null
            && isset($validated['diastolic_pressure']) && $validated['diastolic_pressure'] !== '' && $validated['diastolic_pressure'] !== null;

        if ($needSugar && $needPressure && !$hasSugar && !$hasPressure) {
            return redirect()->back()->withInput()->withErrors([
                'blood_sugar' => translate('enter_sugar_or_pressure') ?: 'Please enter at least blood sugar or both blood pressure values.',
            ]);
        }
        if ($needSugar && !$needPressure && !$hasSugar) {
            return redirect()->back()->withInput()->withErrors([
                'blood_sugar' => translate('enter_blood_sugar_reading') ?: 'Please enter your blood sugar reading.',
            ]);
        }
        if ($needPressure && !$needSugar && !$hasPressure) {
            return redirect()->back()->withInput()->withErrors([
                'systolic_pressure' => translate('enter_blood_pressure_reading') ?: 'Please enter your blood pressure reading (systolic and diastolic).',
            ]);
        }

        if (!empty($validated['systolic_pressure']) && empty($validated['diastolic_pressure'])) {
            $validated['diastolic_pressure'] = 0;
        }
        if (empty($validated['systolic_pressure']) && !empty($validated['diastolic_pressure'])) {
            $validated['systolic_pressure'] = 0;
        }

        $validated['patient_id'] = Auth::guard('patient')->id();
        $reading = HealthReading::create($validated);

        $patient = Auth::guard('patient')->user();
        if ($patient) {
            $healthRecommendationService->persistRecommendationsAndInsights($patient);
        }

        return redirect()->route('patient.readings.index')
            ->with('success', translate('reading_saved') ?: 'Reading saved successfully.');
    }
}
