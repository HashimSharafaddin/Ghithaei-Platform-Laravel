<?php

namespace App\Http\Controllers\Patient\Auth;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the patient registration form.
     */
    public function showRegistrationForm()
    {
        return view('patient-views.pages.auth.register', ['title' => translate('patient_register') ?: 'Patient Registration']);
    }

    /**
     * Handle a patient registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:patients',
            'password' => ['required', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'age' => 'required|integer|min:1|max:120',
            'weight' => 'required|numeric|min:20|max:300',
            'disease_type' => 'required|in:diabetes,hypertension,both',
            'diagnosis_date' => 'nullable|date',
            'activity_level' => 'nullable|string|in:low,medium,high',
            'target_sugar_min' => 'nullable|numeric|min:40|max:400',
            'target_sugar_max' => 'nullable|numeric|min:40|max:400',
            'target_pressure_systolic_min' => 'nullable|integer|min:70|max:200',
            'target_pressure_systolic_max' => 'nullable|integer|min:70|max:200',
            'target_pressure_diastolic_min' => 'nullable|integer|min:40|max:150',
            'target_pressure_diastolic_max' => 'nullable|integer|min:40|max:150',
            'food_preferences' => 'nullable|string',
            'allergies' => 'nullable|string',
            'medications' => 'nullable|string',
        ]);

        $patient = Patient::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => 1,
        ]);

        $profileData = [
            'patient_id' => $patient->id,
            'age' => $validated['age'],
            'weight' => $validated['weight'],
            'disease_type' => $validated['disease_type'],
            'diagnosis_date' => $validated['diagnosis_date'] ?? null,
            'activity_level' => $validated['activity_level'] ?? null,
            'target_sugar_min' => $validated['target_sugar_min'] ?? null,
            'target_sugar_max' => $validated['target_sugar_max'] ?? null,
            'target_pressure_systolic_min' => $validated['target_pressure_systolic_min'] ?? null,
            'target_pressure_systolic_max' => $validated['target_pressure_systolic_max'] ?? null,
            'target_pressure_diastolic_min' => $validated['target_pressure_diastolic_min'] ?? null,
            'target_pressure_diastolic_max' => $validated['target_pressure_diastolic_max'] ?? null,
        ];

        $profileData['food_preferences'] = $this->toList($request->input('food_preferences'));
        $profileData['allergies'] = $this->toList($request->input('allergies'));
        $profileData['medications'] = $this->toList($request->input('medications'));

        PatientProfile::create($profileData);

        Auth::guard('patient')->login($patient);

        return redirect()->route('patient.dashboard')->with('success', translate('patient_registration_success') ?: 'Registration successful! Welcome to the health platform.');
    }

    protected function toList(?string $value): ?array
    {
        if (! $value) {
            return null;
        }
        $items = array_filter(array_map('trim', preg_split('/[,\x{060C}\n]+/u', $value)));
        return $items ?: null;
    }
}
