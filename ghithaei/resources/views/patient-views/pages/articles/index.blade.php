@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="max-w-7xl mx-auto mb-6 {{ $textAlign }}">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ translate('health_articles') ?: 'Health Articles' }}
        </h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ translate('educational_articles') ?: 'Educational articles for your condition.' }}
        </p>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <article class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-gray-100 overflow-hidden transition dark:bg-gray-900 dark:border-gray-800">
                    <a href="{{ route('patient.articles.show', $article) }}" class="flex flex-col h-full {{ $textAlign }}">
                        {{-- Image --}}
                        @if($article->image)
                            <div class="h-48 w-full overflow-hidden">
                                <img src="{{ asset($article->image) }}"
                                     alt="{{ $article->title }}"
                                     class="h-full w-full object-cover rounded-t-2xl">
                            </div>
                        @else
                            <div class="h-48 w-full bg-gray-100 flex items-center justify-center dark:bg-gray-800">
                                <img src="{{ asset('images/logo/logo-icon.png') }}" alt="App Logo" class="h-20 w-20 object-contain" style="opacity: 0.3;">
                            </div>
                        @endif

                        {{-- Content --}}
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white line-clamp-2">
                                {{ $article->title }}
                            </h3>

                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $article->created_at?->format('Y-m-d') }}
                            </p>

                            <p class="mt-2 text-sm text-gray-600 line-clamp-2 dark:text-gray-300">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <div class="mt-4">
                                <span class="inline-flex items-center text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400">
                                    {{ translate('view_more') ?: 'Read more' }}
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-300">
                    {{ translate('no_articles') ?: 'No articles available.' }}
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-4 {{ $textAlign }}">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
