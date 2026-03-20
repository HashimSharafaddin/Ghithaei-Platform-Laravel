@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ translate('health_alerts') ?: 'Health Alerts' }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('health_alerts_description') ?: 'Important health alerts and guidelines for your condition.' }}</p>
    </div>
    <ul class="space-y-4">
        @forelse($alerts as $alert)
        <li class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] {{ $textAlign }}">
            <div class="font-semibold text-gray-800 dark:text-white">{{ $alert->title }}</div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $alert->message }}</p>
            @if($alert->alert_type)
            <span class="mt-2 inline-block rounded-full bg-brand-50 px-2 py-1 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-400">{{ $alert->alert_type }}</span>
            @endif
        </li>
        @empty
        <li class="rounded-2xl border border-gray-200 bg-white p-8 text-center dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-gray-500 dark:text-gray-400">{{ translate('no_data') ?: 'No alerts at the moment.' }}</p>
        </li>
        @endforelse
    </ul>
    @if($alerts->hasPages())
    <div class="mt-6 {{ $textAlign }}">
        {{ $alerts->links() }}
    </div>
    @endif
</div>
@endsection
