<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::with('profile');
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }
        if ($request->filled('disease_type')) {
            $query->whereHas('profile', function ($q) use ($request) {
                $q->where('disease_type', $request->disease_type);
            });
        }
        $patients = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('admin-views.pages.patients.index', [
            'title' => translate('patients') ?: 'Patients',
            'patients' => $patients,
        ]);
    }

    public function show(Patient $patient)
    {
        $patient->load(['profile', 'healthReadings' => fn ($q) => $q->orderByDesc('reading_time')->limit(50)]);
        return view('admin-views.pages.patients.show', [
            'title' => translate('patient_data') ?: 'Patient Data',
            'patient' => $patient,
        ]);
    }
}
