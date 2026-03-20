@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ translate('health_readings') ?: 'Health Readings' }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('add_and_view_readings') ?: 'Add and view your blood sugar and blood pressure readings.' }}</p>
        </div>
    </div>
    @if(session('success'))
    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] {{ $textAlign }}">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4">{{ translate('add_reading') ?: 'Add Reading' }}</h2>
                <form method="POST" action="{{ route('patient.readings.store') }}" class="space-y-4">
                    @csrf
                    @php
                        $diseaseType = $diseaseType ?? $patient->profile?->disease_type ?? 'both';
                        $showSugar = in_array($diseaseType, ['diabetes', 'both'], true);
                        $showPressure = in_array($diseaseType, ['hypertension', 'both'], true);
                    @endphp
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('reading_time') ?: 'Date & time' }}</label>
                        <input type="datetime-local" name="reading_time" value="{{ old('reading_time', now()->format('Y-m-d\TH:i')) }}" required
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('reading_time') border-error-500 @enderror" />
                        @error('reading_time')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>
                    @if($showSugar)
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('blood_sugar') }} (mg/dL)</label>
                        <input type="number" step="0.01" name="blood_sugar" value="{{ old('blood_sugar') }}" min="0" max="600" placeholder="—"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('blood_sugar') border-error-500 @enderror" />
                        @error('blood_sugar')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>
                    @endif
                    @if($showPressure)
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('systolic') }}</label>
                            <input type="number" name="systolic_pressure" value="{{ old('systolic_pressure') }}" min="50" max="250" placeholder="—"
                                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('systolic_pressure') border-error-500 @enderror" />
                            @error('systolic_pressure')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('diastolic') }}</label>
                            <input type="number" name="diastolic_pressure" value="{{ old('diastolic_pressure') }}" min="30" max="150" placeholder="—"
                                class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('diastolic_pressure') border-error-500 @enderror" />
                            @error('diastolic_pressure')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    @endif
                    <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 w-full rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                        {{ translate('save_reading') ?: 'Save Reading' }}
                    </button>
                </form>
            </div>
        </div>
        <div class="col-span-12 lg:col-span-8">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-base font-semibold text-gray-800 dark:text-white/90 mb-4 {{ $textAlign }}">{{ translate('reading_history') ?: 'Reading History' }}</h3>
                <ul class="space-y-3">
                    @forelse($readings as $r)
                    <li class="flex flex-wrap justify-between items-center gap-2 rounded-xl bg-gray-50 dark:bg-gray-800 px-4 py-3 {{ $textAlign }}">
                        <div>
                            @if($r->blood_sugar)
                                <span class="text-sm font-medium text-gray-800 dark:text-white">{{ translate('blood_sugar') }}: {{ $r->blood_sugar }}</span>
                                @if($r->systolic_pressure || $r->diastolic_pressure) <span class="mx-2 text-gray-400">|</span> @endif
                            @endif
                            @if($r->systolic_pressure || $r->diastolic_pressure)
                                <span class="text-sm font-medium text-gray-800 dark:text-white">{{ translate('blood_pressure') }}: {{ $r->systolic_pressure }}/{{ $r->diastolic_pressure }}</span>
                            @endif
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $r->reading_time?->format('Y-m-d H:i') }}</div>
                        </div>
                    </li>
                    @empty
                    <li class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">{{ translate('no_readings_yet') ?: 'No readings yet. Add one above.' }}</li>
                    @endforelse
                </ul>
                @if($readings->hasPages())
                <div class="mt-4 {{ $textAlign }}">
                    {{ $readings->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
