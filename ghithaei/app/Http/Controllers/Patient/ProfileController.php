<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $profile = $patient->profile ?? new PatientProfile(['patient_id' => $patient->id]);

        return view('patient-views.pages.profile.edit', [
            'title' => translate('health_profile') ?: 'Health Profile',
            'patient' => $patient,
            'profile' => $profile,
        ]);
    }

    public function update(Request $request)
    {
        $section = $request->input('section', 'health'); // personal | health | password

        if ($section === 'password') {
            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
                'new_password_confirmation' => 'required|string|min:8',
            ]);

            $patient = Auth::guard('patient')->user();

            if (!Hash::check($validated['current_password'], $patient->password)) {
                return redirect()->back()
                    ->withErrors([
                        'current_password' => translate('current_password_incorrect'),
                    ])
                    ->withInput();
            }

            $patient->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return redirect()->route('patient.profile.edit')
                ->with('success', translate('password_updated_successfully'));
        }

        if ($section === 'personal') {
            // Name & email are read-only in the UI, so we don't update anything here.
            return redirect()->route('patient.profile.edit')->with('success', translate('saved_successfully'));
        }

        // health
        $validated = $request->validate([
            'age' => 'required|integer|min:1|max:120',
            'weight' => 'required|numeric|min:20|max:300',
            'disease_type' => 'required|in:diabetes,hypertension,both',
            'diagnosis_date' => 'nullable|date',
            'activity_level' => 'nullable|string|max:50',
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

        $validated['food_preferences'] = $this->toList($request->input('food_preferences'));
        $validated['allergies'] = $this->toList($request->input('allergies'));
        $validated['medications'] = $this->toList($request->input('medications'));

        $patient = Auth::guard('patient')->user();
        $profile = $patient->profile;

        // disease_type is read-only in the UI; enforce it server-side.
        if ($profile && $profile->disease_type) {
            $validated['disease_type'] = $profile->disease_type;
        }

        if (!$profile) {
            $profile = PatientProfile::create(array_merge([
                'patient_id' => $patient->id,
            ], $validated));
        } else {
            $profile->update($validated);
        }

        return redirect()->route('patient.profile.edit')
            ->with('success', translate('profile_updated') ?: 'Profile updated successfully.');
    }

    protected function toList(?string $value): ?array
    {
        if (!$value) {
            return null;
        }

        // PCRE2 doesn't support `\uXXXX` escapes. Use `\x{060C}` (Arabic comma) with `u` modifier.
        $items = array_filter(array_map('trim', preg_split('/[,\x{060C}\n]+/u', $value)));

        return $items ?: null;
    }
}
