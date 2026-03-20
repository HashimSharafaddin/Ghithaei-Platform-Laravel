@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
    $isDiabetes = in_array($diseaseType, ['diabetes', 'both']);
    $isPressure = in_array($diseaseType, ['hypertension', 'both']);
@endphp
<div class="dashboard-theme py-6 px-4 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="max-w-7xl mx-auto mb-6 {{ $textAlign }}">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            {{ translate('food_guide') ?: 'Food Guide' }}
        </h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ translate('food_suitability_for_condition') ?: 'Search foods and see how they suit your condition.' }}
        </p>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Search + Category pills --}}
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-gray-100 dark:bg-gray-900 dark:border-gray-800">
            <form method="GET" action="{{ route('patient.foods.index') }}" class="space-y-3">
                <div class="flex flex-wrap gap-3 {{ $textAlign }}">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="{{ translate('search_foods') ?: 'Search foods' }}"
                           class="w-full sm:w-64 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-950 dark:text-white" />
                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-brand-600">
                        {{ translate('search') ?: 'Search' }}
                    </button>
                </div>

                {{-- Category filter pills --}}
                <div class="mt-3 flex flex-wrap gap-3">
                    @php $activeCategoryId = request('category_id'); @endphp
                    <button type="submit"
                            name="category_id"
                            value=""
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-medium border transition
                                {{ empty($activeCategoryId)
                                    ? 'bg-brand-500 text-white border-brand-500 shadow-sm'
                                    : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700' }}">
                        {{ translate('all_categories') ?: 'All categories' }}
                    </button>

                    @foreach($categories as $cat)
                        @php $isActive = (string)$activeCategoryId === (string)$cat->id; @endphp
                        <button type="submit"
                                name="category_id"
                                value="{{ $cat->id }}"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-medium border transition
                                    {{ $isActive
                                        ? 'bg-brand-500 text-white border-brand-500 shadow-sm'
                                        : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700' }}">
                            @if(!empty($cat->image))
                                <span class="h-6 w-6 rounded-full overflow-hidden border border-gray-200 dark:border-gray-700">
                                    <img src="{{ asset($cat->image) }}"
                                         alt="{{ $cat->name }}"
                                         class="h-full w-full object-cover">
                                </span>
                            @endif
                            <span>{{ $cat->name }}</span>
                        </button>
                    @endforeach
                </div>
            </form>
        </div>

        {{-- Foods grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($foods as $food)
                @php
                    $okDiabetes = $food->is_allowed_diabetes ?? false;
                    $okPressure = $food->is_allowed_pressure ?? false;
                    if ($diseaseType === 'diabetes') {
                        $suitability = $okDiabetes ? 'suitable' : 'avoid';
                    } elseif ($diseaseType === 'hypertension') {
                        $suitability = $okPressure ? 'suitable' : 'avoid';
                    } else {
                        $suitability = ($okDiabetes && $okPressure)
                            ? 'suitable'
                            : ((!$okDiabetes && !$okPressure) ? 'avoid' : 'caution');
                    }

                    $badgeClasses = match($suitability) {
                        'suitable' => 'bg-green-50 border-green-500 text-green-700 dark:bg-green-900/20 dark:text-green-300',
                        'caution' => 'bg-yellow-50 border-yellow-500 text-yellow-700 dark:bg-yellow-900/20 dark:text-yellow-300',
                        default => 'bg-red-50 border-red-500 text-red-700 dark:bg-red-900/20 dark:text-red-300',
                    };
                    $statusLabel = match($suitability) {
                        'suitable' => translate('suitable') ?: 'Suitable',
                        'caution' => translate('caution') ?: 'Caution',
                        default => translate('avoid') ?: 'Avoid',
                    };
                @endphp
                <article class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-gray-100 overflow-hidden transition dark:bg-gray-900 dark:border-gray-800">
                    {{-- Image --}}
                    @if(!empty($food->image))
                        <div class="relative h-40 w-full overflow-hidden">
                            <img src="{{ asset($food->image) }}"
                                 alt="{{ $food->name }}"
                                 class="h-full w-full object-cover rounded-t-2xl">
                            <span class="absolute {{ $isRTL ? 'left-3' : 'right-3' }} top-3 inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-medium {{ $badgeClasses }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    @else
                        <div class="relative h-40 w-full bg-gray-100 flex items-center justify-center text-xs text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                            <span>{{ translate('food') ?: 'Food' }}</span>
                            <span class="absolute {{ $isRTL ? 'left-3' : 'right-3' }} top-3 inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-medium {{ $badgeClasses }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="p-4 space-y-2 {{ $textAlign }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $food->name }}
                                </h3>
                                @if($food->category)
                                    <p class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ $food->category->name }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($food->description)
                            <p class="mt-1 text-xs text-gray-600 line-clamp-3 dark:text-gray-300">
                                {{ Str::limit($food->description, 110) }}
                            </p>
                        @endif

                        <div class="mt-3 grid grid-cols-2 gap-3 text-[11px]">
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-800/80">
                                <span class="block text-gray-500 dark:text-gray-400">
                                    {{ translate('glycemic_index') ?: 'Glycemic index' }}
                                </span>
                                <span class="font-semibold text-gray-900 dark:text-white">
                                    {{ $food->glycemic_index ?? '-' }}
                                </span>
                            </div>
                            <div class="rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-800/80">
                                <span class="block text-gray-500 dark:text-gray-400">
                                    {{ translate('sodium_level') ?: 'Sodium level' }}
                                </span>
                                <span class="font-semibold text-gray-900 dark:text-white">
                                    {{ $food->sodium_level ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-300">
                    {{ translate('no_foods') ?: 'No foods found.' }}
                </div>
            @endforelse
        </div>

        @if($foods->hasPages())
            <div class="mt-4 {{ $textAlign }}">
                {{ $foods->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
