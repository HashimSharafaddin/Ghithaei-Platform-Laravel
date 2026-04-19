@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme">
    <div class="mb-4">
        <a href="{{ route('patient.articles.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ translate('back_to_articles') ?: 'Back to articles' }}</a>
    </div>
    <article class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] {{ $textAlign }}">
        @if($article->image)
        <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="mb-4 w-full max-h-80 rounded-lg object-cover" />
        @else
        <div class="mb-4 flex w-full max-h-80 min-h-[16rem] items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800">
            <img src="{{ asset('images/logo/logo-icon.png') }}" alt="{{ $article->title }}" class="h-24 w-24 object-contain opacity-30" />
        </div>
        @endif
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $article->title }}</h1>
        <div class="prose prose-sm dark:prose-invert mt-4 max-w-none text-gray-700 dark:text-gray-300">
            {!! $article->content !!}
        </div>
    </article>
</div>
@endsection
