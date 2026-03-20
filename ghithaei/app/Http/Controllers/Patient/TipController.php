<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Tip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TipController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $profile = $patient->profile;
        $diseaseType = $profile?->disease_type ?? 'diabetes';
        $age = $profile?->age;

        $latestReading = $patient->healthReadings()->orderByDesc('reading_time')->first();

        $sugar = $latestReading?->blood_sugar;
        $systolic = $latestReading?->systolic_pressure;
        $diastolic = $latestReading?->diastolic_pressure;

        $tips = Tip::query()
            ->where(function ($q) use ($diseaseType) {
                $q->where('disease_type', $diseaseType)->orWhere('disease_type', 'both');
            });

        if ($age !== null) {
            $tips->where(function ($q) use ($age) {
                $q->whereNull('min_age')->orWhere('min_age', '<=', $age);
            })->where(function ($q) use ($age) {
                $q->whereNull('max_age')->orWhere('max_age', '>=', $age);
            });
        }

        $allMatching = $tips->orderBy('id')->get();
        $filtered = $allMatching->filter(function ($tip) use ($sugar, $systolic, $diastolic, $diseaseType) {
            $showForDiabetes = in_array($diseaseType, ['diabetes', 'both']);
            $showForHypertension = in_array($diseaseType, ['hypertension', 'both']);

            $hasSugarFilter = $tip->min_sugar !== null || $tip->max_sugar !== null;
            $hasPressureFilter = $tip->min_pressure_systolic !== null || $tip->max_pressure_systolic !== null
                || $tip->min_pressure_diastolic !== null || $tip->max_pressure_diastolic !== null;

            if ($hasSugarFilter && $showForDiabetes) {
                if ($sugar === null) {
                    return false;
                }
                if ($tip->min_sugar !== null && $sugar < $tip->min_sugar) {
                    return false;
                }
                if ($tip->max_sugar !== null && $sugar > $tip->max_sugar) {
                    return false;
                }
            }

            if ($hasPressureFilter && $showForHypertension) {
                if ($systolic === null && $diastolic === null) {
                    return false;
                }
                if ($tip->min_pressure_systolic !== null && $systolic !== null && $systolic < $tip->min_pressure_systolic) {
                    return false;
                }
                if ($tip->max_pressure_systolic !== null && $systolic !== null && $systolic > $tip->max_pressure_systolic) {
                    return false;
                }
                if ($tip->min_pressure_diastolic !== null && $diastolic !== null && $diastolic < $tip->min_pressure_diastolic) {
                    return false;
                }
                if ($tip->max_pressure_diastolic !== null && $diastolic !== null && $diastolic > $tip->max_pressure_diastolic) {
                    return false;
                }
            }

            return true;
        });

        $tips = new \Illuminate\Pagination\LengthAwarePaginator(
            $filtered->forPage($request->integer('page', 1), 12)->values(),
            $filtered->count(),
            12,
            $request->integer('page', 1),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('patient-views.pages.tips.index', [
            'title' => translate('health_tips') ?: 'Health Tips',
            'patient' => $patient,
            'tips' => $tips,
        ]);
    }
}
