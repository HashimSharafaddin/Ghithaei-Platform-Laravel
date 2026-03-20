<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    public function index()
    {
        $patient = Auth::guard('patient')->user();
        $profile = $patient->profile;

        $alerts = Alert::orderBy('alert_type')->orderBy('id')->paginate(20);

        return view('patient-views.pages.alerts.index', [
            'title' => translate('health_alerts') ?: 'Health Alerts',
            'alerts' => $alerts,
            'patient' => $patient,
        ]);
    }
}
