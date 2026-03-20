@extends('layouts.admin')

@section('content')
@php $isRTL = app()->getLocale() === 'ar'; $textAlign = $isRTL ? 'text-right' : 'text-left'; @endphp
<div class="p-4 md:p-6">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('admin.patients.index') }}" class="text-sm text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ translate('back') ?: 'Back' }} → {{ translate('patients') ?: 'Patients' }}</a>
            <h1 class="mt-2 text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $patient->name ?? $patient->email }}</p>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-4 md:gap-6">
        <div class="col-span-12 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ translate('account_info') ?: 'Account info' }}</h2>
            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('name') ?: 'Name' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('email') ?: 'Email' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('registered') ?: 'Registered' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->created_at?->format('Y-m-d H:i') }}</dd>
                </div>
            </dl>
        </div>

        @if($patient->profile)
        <div class="col-span-12 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ translate('health_profile') ?: 'Health profile' }}</h2>
            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('age') ?: 'Age' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->age ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('weight') ?: 'Weight' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->weight ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('height') ?: 'Height' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->height ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('disease_type') ?: 'Disease type' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->disease_type ? translate($patient->profile->disease_type) : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('diagnosis_date') ?: 'Diagnosis date' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->diagnosis_date ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('activity_level') ?: 'Activity level' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $patient->profile->activity_level ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('target_sugar_range') ?: 'Target sugar range' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">
                        @if(!is_null($patient->profile->target_sugar_min) || !is_null($patient->profile->target_sugar_max))
                            {{ $patient->profile->target_sugar_min ?? '–' }} – {{ $patient->profile->target_sugar_max ?? '–' }}
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('target_bp_range') ?: 'Target blood pressure' }}</dt>
                    <dd class="text-sm font-medium text-gray-800 dark:text-white/90">
                        @if(!is_null($patient->profile->target_pressure_systolic_min) || !is_null($patient->profile->target_pressure_systolic_max))
                            {{ $patient->profile->target_pressure_systolic_min ?? '–' }}/{{ $patient->profile->target_pressure_diastolic_min ?? '–' }}
                            –
                            {{ $patient->profile->target_pressure_systolic_max ?? '–' }}/{{ $patient->profile->target_pressure_diastolic_max ?? '–' }}
                        @else
                            -
                        @endif
                    </dd>
                </div>
            </dl>
            <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-3">
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('food_preferences') ?: 'Food preferences' }}</dt>
                    <dd class="text-xs font-medium text-gray-800 dark:text-white/90">
                        @php
                            $prefs = $patient->profile->food_preferences;
                            if (is_array($prefs)) {
                                $prefs = implode(', ', $prefs);
                            }
                        @endphp
                        {{ $prefs ?: '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('allergies') ?: 'Allergies' }}</dt>
                    <dd class="text-xs font-medium text-gray-800 dark:text-white/90">
                        @php
                            $all = $patient->profile->allergies;
                            if (is_array($all)) {
                                $all = implode(', ', $all);
                            }
                        @endphp
                        {{ $all ?: '-' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">{{ translate('medications') ?: 'Medications' }}</dt>
                    <dd class="text-xs font-medium text-gray-800 dark:text-white/90">
                        @php
                            $meds = $patient->profile->medications;
                            if (is_array($meds)) {
                                $meds = implode(', ', $meds);
                            }
                        @endphp
                        {{ $meds ?: '-' }}
                    </dd>
                </div>
            </div>
        </div>
        @endif

        <div class="col-span-12 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ translate('recent_readings') ?: 'Recent readings' }}</h2>
            <ul class="space-y-2">
                @forelse($patient->healthReadings ?? [] as $r)
                <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-gray-50 dark:bg-gray-800/50 px-4 py-3">
                    <span class="text-sm text-gray-800 dark:text-white/90">
                        @if($r->blood_sugar !== null) {{ translate('blood_sugar') ?: 'Blood sugar' }}: {{ $r->blood_sugar }}
                        @endif
                        @if($r->systolic_pressure !== null) {{ translate('blood_pressure') ?: 'BP' }}: {{ $r->systolic_pressure }}/{{ $r->diastolic_pressure }}
                        @endif
                    </span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $r->reading_time?->format('Y-m-d H:i') }}</span>
                </li>
                @empty
                <li class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') ?: 'No data' }}</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
