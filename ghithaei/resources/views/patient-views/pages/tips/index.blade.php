@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ translate('health_tips') ?: 'Health Tips' }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('tips_for_your_condition') ?: 'Tips tailored to your health condition.' }}</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($tips as $tip)
        <article class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] {{ $textAlign }}">
            @if($tip->image)
            <img src="{{ asset('storage/' . $tip->image) }}" alt="" class="mb-3 h-40 w-full rounded-lg object-cover" />
            @endif
            <h3 class="font-semibold text-gray-800 dark:text-white/90">{{ $tip->title }}</h3>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($tip->content, 160) }}</p>
        </article>
        @empty
        <div class="col-span-full rounded-2xl border border-gray-200 bg-white p-8 text-center dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-gray-500 dark:text-gray-400">{{ translate('no_tips') ?: 'No tips available at the moment.' }}</p>
        </div>
        @endforelse
    </div>
    @if($tips->hasPages())
    <div class="mt-6 {{ $textAlign }}">
        {{ $tips->links() }}
    </div>
    @endif
</div>
@endsection
