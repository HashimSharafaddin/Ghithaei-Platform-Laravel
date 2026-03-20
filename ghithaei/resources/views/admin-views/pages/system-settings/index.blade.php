@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('medical_criteria_description') ?: 'Set medical thresholds and platform contact info.' }}</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 dark:bg-green-900/30 px-4 py-3 text-sm text-green-800 dark:text-green-200">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.system-settings.update') }}" method="POST" class="max-w-2xl space-y-8">
        @csrf
        @method('PUT')

        {{-- Medical criteria (used for health reading evaluation) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ translate('medical_criteria') ?: 'Medical criteria' }}</h2>
            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">{{ translate('medical_criteria_description') ?: 'Thresholds used for analyzing health readings and alerts.' }}</p>
            <div class="space-y-4">
                @foreach($medicalKeys as $key => $meta)
                    <div>
                        <label for="settings_{{ $key }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate($meta['label_key']) ?: $key }}</label>
                        <input type="{{ $meta['type'] }}" id="settings_{{ $key }}" name="settings[{{ $key }}]" value="{{ old('settings.'.$key, $settings[$key] ?? '') }}" step="1" min="0" max="{{ in_array($key, ['blood_sugar_min','blood_sugar_max']) ? '999' : ($key === 'blood_pressure_systolic_max' ? '300' : '200') }}" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Platform / contact --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ translate('platform_contact') ?: 'Platform & contact' }}</h2>
            <div class="space-y-4">
                @foreach($platformKeys as $key => $meta)
                    <div>
                        <label for="settings_{{ $key }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate($meta['label_key']) ?: $key }}</label>
                        <input type="{{ $meta['type'] }}" id="settings_{{ $key }}" name="settings[{{ $key }}]" value="{{ old('settings.'.$key, $settings[$key] ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('save') ?: 'Save' }}</button>
        </div>
    </form>
</div>
@endsection
