@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';

    // Derive simple status from last reading
    $status = 'neutral';
    $statusLabel = translate('status_neutral') ?: 'Moderate';
    $statusMessage = translate('status_neutral_message') ?: 'Keep tracking your readings regularly to maintain stability.';

    if ($lastReading) {
        $sugar = $lastReading->blood_sugar;
        $sys = $lastReading->systolic_pressure;
        $dia = $lastReading->diastolic_pressure;

        $isSugarHigh = $sugar && $sugar > 180;
        $isSugarBorder = $sugar && $sugar > 130 && $sugar <= 180;
        $isBpHigh = $sys && $dia && ($sys >= 140 || $dia >= 90);
        $isBpBorder = $sys && $dia && ($sys >= 130 || $dia >= 80);

        if ($isSugarHigh || $isBpHigh) {
            $status = 'danger';
            $statusLabel = translate('status_critical') ?: 'Critical';
            $statusMessage = translate('status_critical_message') ?: 'Some of your readings are very high. Follow your doctor’s instructions or contact them if needed.';
        } elseif ($isSugarBorder || $isBpBorder) {
            $status = 'warning';
            $statusLabel = translate('status_warning') ?: 'Warning';
            $statusMessage = translate('status_warning_message') ?: 'Some readings are above the normal range. Pay extra attention to food and activity today.';
        } elseif ($sugar || ($sys && $dia)) {
            $status = 'normal';
            $statusLabel = translate('status_stable') ?: 'Stable';
            $statusMessage = translate('status_stable_message') ?: 'Your recent readings are within the target range. Keep following your current plan.';
        }
    }

    // Food grouping (allowed / avoid) without breaking if flags don’t exist
    $allowedFoods = collect();
    $avoidFoods = collect();
    foreach(($foods ?? []) as $food) {
        if (isset($food->is_allowed) && $food->is_allowed) {
            $allowedFoods->push($food);
        } elseif (isset($food->should_avoid) && $food->should_avoid) {
            $avoidFoods->push($food);
        } else {
            $allowedFoods->push($food);
        }
    }

    // Simple on-the-fly recommendations based on last reading
    $autoRecommendations = [];
    if ($lastReading) {
        if ($lastReading->blood_sugar && $lastReading->blood_sugar > 180) {
            $autoRecommendations[] = translate('rec_high_sugar_1') ?: 'Avoid sugary foods as much as possible today.';
            $autoRecommendations[] = translate('rec_high_sugar_2') ?: 'Drink water regularly throughout the day.';
        } elseif ($lastReading->blood_sugar && $lastReading->blood_sugar > 130) {
            $autoRecommendations[] = translate('rec_border_sugar_1') ?: 'Choose light snacks that are high in fibre and low in carbohydrates.';
        }

        if ($lastReading->systolic_pressure && $lastReading->diastolic_pressure && ($lastReading->systolic_pressure >= 140 || $lastReading->diastolic_pressure >= 90)) {
            $autoRecommendations[] = translate('rec_high_bp_1') ?: 'Reduce your salt intake today.';
            $autoRecommendations[] = translate('rec_high_bp_2') ?: 'Take short breaks for relaxation and deep breathing.';
        }
    }
@endphp
<div class="dashboard-theme space-y-6 md:space-y-8">
    {{-- HERO SECTION --}}
    <div class="flex flex-col gap-3 {{ $textAlign }}">
        <div class="flex flex-col gap-2">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                {{ translate('dashboard') ?: 'Patient dashboard' }}
            </p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ translate('hello_name') ?: 'Hello' }}, {{ $patient->name ?? $patient->email }}
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-3 {{ $isRTL ? 'justify-start' : 'justify-start' }}">
            @php
                $statusClasses = match($status) {
                    'normal' => 'bg-green-50 border-green-500 text-green-700 dark:bg-green-900/20 dark:text-green-300',
                    'warning' => 'bg-yellow-50 border-yellow-500 text-yellow-700 dark:bg-yellow-900/20 dark:text-yellow-300',
                    'danger' => 'bg-red-50 border-red-500 text-red-700 dark:bg-red-900/20 dark:text-red-300',
                    default => 'bg-gray-50 border-gray-300 text-gray-700 dark:bg-gray-800 dark:text-gray-200',
                };
            @endphp
            <div class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium {{ $statusClasses }}">
                <span class="h-2 w-2 rounded-full
                    @if($status === 'normal') bg-green-500 @elseif($status === 'warning') bg-yellow-500 @elseif($status === 'danger') bg-red-500 @else bg-gray-400 @endif">
                </span>
                <span>{{ $statusLabel }}</span>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-300 max-w-xl">
                {{ $statusMessage }}
            </p>
        </div>
    </div>

    {{-- MAIN STATUS + QUICK STATS + ALERTS --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        {{-- MAIN HEALTH CARD --}}
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between {{ $textAlign }}">
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        {{ translate('current_condition') ?: 'Current health status' }}
                    </p>
                    <h2 class="mt-1 text-xl font-semibold text-gray-900 dark:text-white">
                        {{ translate('blood_sugar_and_pressure') ?: 'Blood sugar & blood pressure' }}
                    </h2>
                </div>
                <a href="{{ route('patient.readings.index') }}"
                   class="hidden md:inline-flex items-center rounded-full bg-brand-500 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-600">
                    + {{ translate('add_reading') ?: 'إضافة قراءة' }}
                </a>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl bg-gray-50 p-4 dark:bg-gray-800/80 {{ $textAlign }}">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        {{ translate('blood_sugar') ?: 'Blood sugar' }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                        @if($lastReading && $lastReading->blood_sugar)
                            {{ $lastReading->blood_sugar }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">mg/dL</span>
                        @else
                            —
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ translate('target_sugar_range') ?: 'Target: 80 – 130 mg/dL before meals' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-gray-50 p-4 dark:bg-gray-800/80 {{ $textAlign }}">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        {{ translate('blood_pressure') ?: 'Blood pressure' }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                        @if($lastReading && ($lastReading->systolic_pressure || $lastReading->diastolic_pressure))
                            {{ $lastReading->systolic_pressure }}/{{ $lastReading->diastolic_pressure }}
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">mmHg</span>
                        @else
                            —
                        @endif
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ translate('target_bp_range') ?: 'Target: less than 130 / 80 mmHg' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-gray-50 p-4 dark:bg-gray-800/80 flex flex-col justify-between {{ $textAlign }}">
                    <div>
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ translate('last_reading') ?: 'Last reading' }}
                        </p>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">
                            @if($lastReading && $lastReading->reading_time)
                                {{ $lastReading->reading_time->format('Y-m-d H:i') }}
                            @else
                                {{ translate('no_readings_yet') ?: 'لا توجد قراءات بعد' }}
                            @endif
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            {{ translate('if_you_feel_unwell') ?: 'If you feel unwell, follow your emergency plan or contact your doctor.' }}
                    </p>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 {{ $textAlign }}">
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ translate('total_readings') ?: 'Total readings recorded' }}:
                    <span class="font-semibold text-gray-800 dark:text-gray-100">{{ number_format($readingsCount ?? 0) }}</span>
                </div>
                <a href="{{ route('patient.readings.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400">
                    {{ translate('view_all_readings') ?: 'عرض جميع القراءات' }}
                </a>
            </div>
        </div>

        {{-- ALERTS CARD --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $textAlign }}">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    {{ translate('health_alerts') ?: 'Health alerts' }}
                </h3>
            </div>
            <ul class="space-y-2.5 text-xs">
                @forelse($alerts ?? [] as $alert)
                    @php
                        $level = $alert->level ?? 'warning';
                        $alertBg =
                            $level === 'high' || $level === 'critical'
                                ? 'bg-red-50 border-red-500 text-red-800 dark:bg-red-900/20 dark:text-red-200'
                                : 'bg-yellow-50 border-yellow-500 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-200';
                        $icon =
                            $level === 'high' || $level === 'critical'
                                ? '❗'
                                : '⚠️';
                    @endphp
                    <li class="flex items-start gap-2 rounded-2xl border px-3 py-2.5 {{ $alertBg }}">
                        <span class="mt-0.5 flex h-7 w-7 items-center justify-center rounded-full bg-white/70 text-base">
                            {{ $icon }}
                        </span>
                        <div class="flex-1">
                            <div class="font-semibold">
                                {{ $alert->title }}
                            </div>
                            <div class="mt-0.5 text-[11px] leading-relaxed">
                                {{ $alert->message }}
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="rounded-2xl bg-gray-50 px-3 py-3 text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                        {{ translate('no_alerts_now') ?: 'No urgent alerts right now. Keep tracking your readings regularly.' }}
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- CHART + LATEST READINGS + RECOMMENDATIONS --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- HEALTH TRENDS CHART (by disease type) --}}
        @php
            $diseaseType = $diseaseType ?? 'diabetes';
            $showSugar = in_array($diseaseType, ['diabetes', 'both']);
            $showPressure = in_array($diseaseType, ['hypertension', 'both']);
        @endphp
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between {{ $textAlign }}">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                        {{ translate('reading_history_last_7_days') ?: 'تطور القراءات خلال آخر 7 أيام' }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ translate('reading_history_hint') ?: 'هذا المؤشر يعرض قراءاتك حسب نوع مرضك المحدد في الملف الشخصي.' }}
                    </p>
                </div>
                <div class="hidden text-[11px] text-gray-500 dark:text-gray-400 md:flex items-center gap-3">
                    @if($showSugar)
                        <span class="inline-flex items-center gap-1">
                            <span class="h-1.5 w-6 rounded-full bg-sky-500"></span>
                            {{ translate('blood_sugar') ?: 'السكّر' }}
                        </span>
                    @endif
                    @if($showPressure)
                        <span class="inline-flex items-center gap-1">
                            <span class="h-1.5 w-6 rounded-full bg-green-500"></span>
                            {{ translate('systolic') ?: 'الانقباضي' }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <span class="h-1.5 w-6 rounded-full bg-orange-500"></span>
                            {{ translate('diastolic') ?: 'الانبساطي' }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="relative h-52 md:h-64">
                <canvas id="readingsChart" class="w-full h-full"></canvas>
            </div>
        </div>

        {{-- LATEST READINGS + RECOMMENDATIONS --}}
        <div class="space-y-4">
            {{-- Latest readings list --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $textAlign }}">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ translate('latest_readings') ?: 'Latest readings' }}
                    </h3>
                </div>
                <ul class="space-y-3">
                    @forelse($latestReadings ?? [] as $r)
                        <li class="flex items-center justify-between rounded-xl bg-gray-50 px-4 py-3 text-sm dark:bg-gray-800/80">
                            <div class="flex-1 {{ $textAlign }}">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    @if($r->blood_sugar)
                                        {{ translate('blood_sugar') }}: {{ $r->blood_sugar }}
                                    @endif
                                    @if($r->systolic_pressure || $r->diastolic_pressure)
                                        @if($r->blood_sugar) | @endif
                                        {{ translate('blood_pressure') }}: {{ $r->systolic_pressure }}/{{ $r->diastolic_pressure }}
                                    @endif
                                </div>
                                <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $r->reading_time?->format('Y-m-d H:i') }}
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                            {{ translate('no_data') ?: 'لا توجد بيانات حتى الآن.' }}
                        </li>
                    @endforelse
                </ul>
            </div>

            {{-- Insights & textual recommendations --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $textAlign }}">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ translate('today_recommendations') ?: 'توصيات اليوم' }}
                    </h3>
                </div>
                <ul class="space-y-2 text-xs">
                    @foreach(($insights ?? []) as $insight)
                        <li class="flex items-start gap-2 rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-800/80">
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                ✓
                            </span>
                            <span class="leading-relaxed text-gray-700 dark:text-gray-200">
                                {{ $insight->message }}
                            </span>
                        </li>
                    @endforeach
                    @if(($insights ?? collect())->isEmpty() && empty($autoRecommendations))
                        <li class="rounded-xl bg-gray-50 px-3 py-2 text-gray-500 dark:bg-gray-800/80 dark:text-gray-300">
                            {{ translate('no_specific_recommendations') ?: 'No specific recommendations for today. Keep following your care plan.' }}
                        </li>
                    @endif
                    @foreach($autoRecommendations as $item)
                        <li class="flex items-start gap-2 rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-800/80">
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                ✓
                            </span>
                            <span class="leading-relaxed text-gray-700 dark:text-gray-200">
                                {{ $item }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- SUGGESTED FOODS + ARTICLES ROW WITH SLIDERS --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Suggested Foods Slider Card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $textAlign }}"
             x-data="{
                index: 0,
                total: {{ max(($latestRecommendations->where('type', 'food')->count() ?: ($foods->count() ?? 0)), 1) }},
                init() {
                    if (this.total > 1) {
                        setInterval(() => { this.index = (this.index + 1) % this.total; }, 4000);
                    }
                }
             }">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    {{ translate('suggested_foods') ?: 'الأطعمة المقترحة' }}
                </h3>
                <a href="{{ route('patient.foods.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400">
                    {{ translate('view_all') ?: 'عرض الكل' }}
                </a>
            </div>

            @php
                $foodRecs = $latestRecommendations->where('type', 'food')
                    ->map(fn($rec) => $rec->referenced())
                    ->filter()
                    ->values();
                if ($foodRecs->isEmpty()) {
                    $foodRecs = $foods ?? collect();
                }
            @endphp

            <div class="relative h-52">
                @forelse($foodRecs as $food)
                    <a href="{{ route('patient.foods.index', ['search' => $food->name]) }}"
                       x-show="index === {{ $loop->index }}"
                       x-transition:enter="transition ease-out duration-500"
                       x-transition:enter-start="opacity-0 translate-x-4"
                       x-transition:enter-end="opacity-100 translate-x-0"
                       class="block h-full overflow-hidden rounded-2xl text-white shadow-sm"
                       style="{{ $food->image
                            ? 'background-image: linear-gradient(to top, rgba(15,23,42,.95), rgba(15,23,42,.65)), url(' . asset($food->image) . '); background-size: cover; background-position: center;'
                            : 'background: radial-gradient(circle at top left, #22c55e33, #0f172a);' }}">
                        <div class="flex h-full flex-col justify-between p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-emerald-500/90 px-3 py-1 text-[11px] font-semibold">
                                    {{ translate('suggested_foods') ?: 'الأطعمة المقترحة' }}
                                </span>
                                @if(!is_null($food->health_score))
                                    <span class="inline-flex items-center gap-1 rounded-full bg-black/40 px-3 py-1 text-[11px] font-semibold">
                                        {{ translate('health_score') ?: 'Health score' }}:
                                        <span>{{ $food->health_score }}/100</span>
                                    </span>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold">
                                    {{ $food->name }}
                                </h4>
                                @if($food->description)
                                    <p class="mt-2 text-xs text-white/80 line-clamp-3">
                                        {{ Str::limit($food->description, 110) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="flex h-full items-center justify-center rounded-2xl bg-gray-50 text-xs text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                        {{ translate('no_foods') ?: 'No foods found.' }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Suggested Articles Slider Card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 {{ $textAlign }}"
             x-data="{
                index: 0,
                total: {{ max(($latestRecommendations->where('type', 'article')->count() ?: ($articles->count() ?? 0)), 1) }},
                init() {
                    if (this.total > 1) {
                        setInterval(() => { this.index = (this.index + 1) % this.total; }, 4000);
                    }
                }
             }">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    {{ translate('suggested_articles') ?: 'المقالات المقترحة' }}
                </h3>
                <a href="{{ route('patient.articles.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700 dark:text-brand-400">
                    {{ translate('view_all') ?: 'عرض الكل' }}
                </a>
            </div>

            @php
                $articleRecs = $latestRecommendations->where('type', 'article')
                    ->map(fn($rec) => $rec->referenced())
                    ->filter()
                    ->values();
                if ($articleRecs->isEmpty()) {
                    $articleRecs = $articles ?? collect();
                }
            @endphp

            <div class="relative h-52">
                @forelse($articleRecs as $article)
                    <a href="{{ route('patient.articles.show', $article) }}"
                       x-show="index === {{ $loop->index }}"
                       x-transition:enter="transition ease-out duration-500"
                       x-transition:enter-start="opacity-0 translate-x-4"
                       x-transition:enter-end="opacity-100 translate-x-0"
                       class="block h-full overflow-hidden rounded-2xl text-white shadow-sm"
                       style="{{ $article->image
                            ? 'background-image: linear-gradient(to top, rgba(15,23,42,.95), rgba(15,23,42,.65)), url(' . asset($article->image) . '); background-size: cover; background-position: center;'
                            : 'background: radial-gradient(circle at top left, #2563eb33, #0f172a);' }}">
                        <div class="flex h-full flex-col justify-between p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-sky-500/90 px-3 py-1 text-[11px] font-semibold">
                                    {{ translate('suggested_articles') ?: 'المقالات المقترحة' }}
                                </span>
                                @if($article->reading_time)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-black/40 px-3 py-1 text-[11px] font-semibold">
                                        {{ translate('reading_time') ?: 'وقت القراءة' }}:
                                        <span>{{ $article->reading_time }} {{ translate('minutes') ?: 'دقيقة' }}</span>
                                    </span>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold">
                                    {{ $article->title }}
                                </h4>
                                <p class="mt-2 text-xs text-white/80 line-clamp-3">
                                    {{ Str::limit(strip_tags($article->content), 110) }}
                                </p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="flex h-full items-center justify-center rounded-2xl bg-gray-50 text-xs text-gray-500 dark:bg-gray-800 dark:text-gray-300">
                        {{ translate('no_articles') ?: 'No articles available at the moment.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Floating quick action button (mobile) --}}
    <div class="fixed inset-x-0 bottom-4 z-30 flex justify-center md:hidden">
        <a href="{{ route('patient.readings.index') }}"
           class="inline-flex items-center rounded-full bg-brand-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-brand-600">
            + {{ translate('add_reading') ?: 'إضافة قراءة' }}
        </a>
    </div>



</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        const ctx = document.getElementById('readingsChart');
        if (!ctx) return;

        const labels = @json($chartLabels ?? []);
        const sugar = @json($chartSugar ?? []);
        const systolic = @json($chartSystolic ?? []);
        const diastolic = @json($chartDiastolic ?? []);

        const showSugar = @json($showSugar ?? true);
        const showPressure = @json($showPressure ?? false);

        const datasets = [];
        if (showSugar) {
            datasets.push({
                label: '{{ translate('blood_sugar') ?: 'Blood sugar' }}',
                data: sugar,
                borderColor: '#0ea5e9',
                backgroundColor: 'rgba(14,165,233,0.1)',
                tension: 0.3
            });
        }
        if (showPressure) {
            datasets.push({
                label: '{{ translate('systolic') ?: 'Systolic' }}',
                data: systolic,
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34,197,94,0.1)',
                tension: 0.3
            });
            datasets.push({
                label: '{{ translate('diastolic') ?: 'Diastolic' }}',
                data: diastolic,
                borderColor: '#f97316',
                backgroundColor: 'rgba(249,115,22,0.1)',
                tension: 0.3
            });
        }

        if (!labels.length) return;

        new Chart(ctx, {
            type: 'line',
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, labels: { boxWidth: 10 } }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: 'rgba(148,163,184,0.2)' } }
                }
            }
        });
    })();
</script>
@endpush
@endsection
