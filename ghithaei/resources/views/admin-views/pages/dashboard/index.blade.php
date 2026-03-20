@extends('layouts.admin')

@section('content')
  @php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';

    $admin = auth('admin')->user();
    $adminName = '';
    if ($admin) {
        $adminName = $admin->name ?: ($admin->email ?: '');
    }

    $now = \Carbon\Carbon::now();
    $todayDate = $now->format('Y-m-d');

    // Chart windows (last 7 days + previous 7 days)
    $startLast7 = $now->copy()->subDays(6)->startOfDay();
    $endLast7 = $now->copy()->endOfDay();
    $startPrev7 = $now->copy()->subDays(13)->startOfDay();
    $endPrev7 = $now->copy()->subDays(7)->endOfDay();

    $categoriesCount = \App\Models\FoodCategory::count();

    // Cards change % (added last 7 days vs previous 7 days)
    $patientsAddedLast7 = \App\Models\Patient::whereBetween('created_at', [$startLast7, $endLast7])->count();
    $patientsAddedPrev7 = \App\Models\Patient::whereBetween('created_at', [$startPrev7, $endPrev7])->count();
    $patientsChange = $patientsAddedPrev7 > 0 ? (($patientsAddedLast7 - $patientsAddedPrev7) / $patientsAddedPrev7) * 100 : ($patientsAddedLast7 > 0 ? 100 : 0);
    $patientsChangeAbs = (int) round(abs($patientsChange));
    $patientsTrendUp = $patientsChange >= 0;

    $articlesAddedLast7 = \App\Models\Article::whereBetween('created_at', [$startLast7, $endLast7])->count();
    $articlesAddedPrev7 = \App\Models\Article::whereBetween('created_at', [$startPrev7, $endPrev7])->count();
    $articlesChange = $articlesAddedPrev7 > 0 ? (($articlesAddedLast7 - $articlesAddedPrev7) / $articlesAddedPrev7) * 100 : ($articlesAddedLast7 > 0 ? 100 : 0);
    $articlesChangeAbs = (int) round(abs($articlesChange));
    $articlesTrendUp = $articlesChange >= 0;

    $foodsAddedLast7 = \App\Models\Foods::whereBetween('created_at', [$startLast7, $endLast7])->count();
    $foodsAddedPrev7 = \App\Models\Foods::whereBetween('created_at', [$startPrev7, $endPrev7])->count();
    $foodsChange = $foodsAddedPrev7 > 0 ? (($foodsAddedLast7 - $foodsAddedPrev7) / $foodsAddedPrev7) * 100 : ($foodsAddedLast7 > 0 ? 100 : 0);
    $foodsChangeAbs = (int) round(abs($foodsChange));
    $foodsTrendUp = $foodsChange >= 0;

    $tipsAddedLast7 = \App\Models\Tip::whereBetween('created_at', [$startLast7, $endLast7])->count();
    $tipsAddedPrev7 = \App\Models\Tip::whereBetween('created_at', [$startPrev7, $endPrev7])->count();
    $tipsChange = $tipsAddedPrev7 > 0 ? (($tipsAddedLast7 - $tipsAddedPrev7) / $tipsAddedPrev7) * 100 : ($tipsAddedLast7 > 0 ? 100 : 0);
    $tipsChangeAbs = (int) round(abs($tipsChange));
    $tipsTrendUp = $tipsChange >= 0;

    $categoriesAddedLast7 = \App\Models\FoodCategory::whereBetween('created_at', [$startLast7, $endLast7])->count();
    $categoriesAddedPrev7 = \App\Models\FoodCategory::whereBetween('created_at', [$startPrev7, $endPrev7])->count();
    $categoriesChange = $categoriesAddedPrev7 > 0 ? (($categoriesAddedLast7 - $categoriesAddedPrev7) / $categoriesAddedPrev7) * 100 : ($categoriesAddedLast7 > 0 ? 100 : 0);
    $categoriesChangeAbs = (int) round(abs($categoriesChange));
    $categoriesTrendUp = $categoriesChange >= 0;

    // Line chart data: articles & foods per day (last 7 days)
    $articlesByDay = \Illuminate\Support\Facades\DB::table('articles')
        ->select(
            \Illuminate\Support\Facades\DB::raw('DATE(created_at) as d'),
            \Illuminate\Support\Facades\DB::raw('COUNT(*) as c')
        )
        ->whereBetween('created_at', [$startLast7, $endLast7])
        ->groupBy('d')
        ->pluck('c', 'd')
        ->toArray();

    $foodsByDay = \Illuminate\Support\Facades\DB::table('foods')
        ->select(
            \Illuminate\Support\Facades\DB::raw('DATE(created_at) as d'),
            \Illuminate\Support\Facades\DB::raw('COUNT(*) as c')
        )
        ->whereBetween('created_at', [$startLast7, $endLast7])
        ->groupBy('d')
        ->pluck('c', 'd')
        ->toArray();

    $lineLabels = [];
    $articlesSeries = [];
    $foodsSeries = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = $now->copy()->subDays($i);
        $key = $day->format('Y-m-d');
        $lineLabels[] = $day->format('M d');
        $articlesSeries[] = (int) ($articlesByDay[$key] ?? 0);
        $foodsSeries[] = (int) ($foodsByDay[$key] ?? 0);
    }

    // Pie chart data: foods distribution by category
    $categoryCounts = \App\Models\FoodCategory::withCount('foods')->get();
    $pieLabels = [];
    $pieSeries = [];
    if ($categoryCounts->isNotEmpty()) {
        $sorted = $categoryCounts->sortByDesc('foods_count')->values();
        $top = $sorted->take(6);
        $total = (int) $sorted->sum('foods_count');
        $topSum = (int) $top->sum('foods_count');

        foreach ($top as $c) {
            $pieLabels[] = $c->name ?: '—';
            $pieSeries[] = (int) $c->foods_count;
        }

        $others = $total - $topSum;
        if ($sorted->count() > 6) {
            $pieLabels[] = translate('others') ?: ($isRTL ? 'أخرى' : 'Others');
            $pieSeries[] = (int) $others;
        }
    } else {
        $pieLabels = [$isRTL ? 'لا بيانات' : 'No data'];
        $pieSeries = [0];
    }

    // Latest activity
    $latestArticle = \App\Models\Article::orderByDesc('created_at')->first();
    $latestFood = \App\Models\Foods::orderByDesc('created_at')->first();
    $latestUpdatedArticle = \App\Models\Article::orderByDesc('updated_at')->first();
    $latestUpdatedFood = \App\Models\Foods::orderByDesc('updated_at')->first();

    $articleTs = ($latestUpdatedArticle && $latestUpdatedArticle->updated_at) ? $latestUpdatedArticle->updated_at->getTimestamp() : 0;
    $foodTs = ($latestUpdatedFood && $latestUpdatedFood->updated_at) ? $latestUpdatedFood->updated_at->getTimestamp() : 0;

    $latestUpdatedType = null;
    $latestUpdatedItem = null;
    if ($articleTs >= $foodTs) {
        $latestUpdatedType = 'article';
        $latestUpdatedItem = $latestUpdatedArticle;
    } else {
        $latestUpdatedType = 'food';
        $latestUpdatedItem = $latestUpdatedFood;
    }
  @endphp

  <div class="dashboard-theme grid grid-cols-12 gap-4 md:gap-6">

      {{-- Header --}}
      <div class="col-span-12">
          <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
              <div>
                  <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">
                      {{ translate('dashboard') ?: ($isRTL ? 'لوحة التحكم' : 'Dashboard') }}
                  </h1>
                  <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                      {{ translate('hello_name') ?: ($isRTL ? 'مرحباً' : 'Hello') }}
                      @if($adminName)
                          {{ $isRTL ? '، ' : ', ' }}{{ $adminName }}
                      @endif
                  </p>
              </div>
              <div class="{{ $textAlign }}">
                  <p class="text-sm text-gray-500 dark:text-gray-400">
                      {{ translate('date') ?: ($isRTL ? 'التاريخ' : 'Date') }}: {{ $todayDate }}
                  </p>
              </div>
          </div>
      </div>

      {{-- Stats Cards --}}
      <div class="col-span-12 space-y-6 xl:col-span-8">
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4 md:gap-6">
              <div class="rounded-xl shadow-sm border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                  <div class="flex items-center justify-center w-12 h-12 bg-brand-100 rounded-xl dark:bg-brand-900/30">
                      <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                  </div>
                  <div class="mt-5">
                      <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('patients') }}</span>
                      <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ number_format($patientsCount ?? 0) }}</h4>
                      <div class="mt-2 flex items-center gap-2">
                          <span class="text-xs font-semibold {{ $patientsTrendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                              {{ $patientsTrendUp ? '↑' : '↓' }} {{ $patientsChangeAbs }}%
                          </span>
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $isRTL ? 'مقارنة بالأسبوع السابق' : 'vs last week' }}</span>
                      </div>
                  </div>
              </div>
              <div class="rounded-xl shadow-sm border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                  <div class="flex items-center justify-center w-12 h-12 bg-emerald-100 rounded-xl dark:bg-emerald-900/30">
                      <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                  </div>
                  <div class="mt-5">
                      <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('articles') }}</span>
                      <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ number_format($articlesCount ?? 0) }}</h4>
                      <div class="mt-2 flex items-center gap-2">
                          <span class="text-xs font-semibold {{ $articlesTrendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                              {{ $articlesTrendUp ? '↑' : '↓' }} {{ $articlesChangeAbs }}%
                          </span>
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $isRTL ? 'مقارنة بالأسبوع السابق' : 'vs last week' }}</span>
                      </div>
                  </div>
              </div>
              <div class="rounded-xl shadow-sm border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                  <div class="flex items-center justify-center w-12 h-12 bg-amber-100 rounded-xl dark:bg-amber-900/30">
                      <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                  </div>
                  <div class="mt-5">
                      <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('foods') }}</span>
                      <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ number_format($foodsCount ?? 0) }}</h4>
                      <div class="mt-2 flex items-center gap-2">
                          <span class="text-xs font-semibold {{ $foodsTrendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                              {{ $foodsTrendUp ? '↑' : '↓' }} {{ $foodsChangeAbs }}%
                          </span>
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $isRTL ? 'مقارنة بالأسبوع السابق' : 'vs last week' }}</span>
                      </div>
                  </div>
              </div>
              <div class="rounded-xl shadow-sm border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                  <div class="flex items-center justify-center w-12 h-12 bg-violet-100 rounded-xl dark:bg-violet-900/30">
                      <svg class="w-6 h-6 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                  </div>
                  <div class="mt-5">
                      <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('tips') }}</span>
                      <h4 class="mt-2 font-bold text-gray-800 text-title-sm dark:text-white/90">{{ number_format($tipsCount ?? 0) }}</h4>
                      <div class="mt-2 flex items-center gap-2">
                          <span class="text-xs font-semibold {{ $tipsTrendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                              {{ $tipsTrendUp ? '↑' : '↓' }} {{ $tipsChangeAbs }}%
                          </span>
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $isRTL ? 'مقارنة بالأسبوع السابق' : 'vs last week' }}</span>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      {{-- Food categories summary --}}
      <div class="col-span-12 xl:col-span-4">
          <div class="rounded-xl shadow-sm border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
              <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-xl dark:bg-indigo-900/30">
                  <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4 8 4 8-4zM4 11l8 4 8-4M4 15l8 4 8-4" />
                  </svg>
              </div>
              <h3 class="mt-5 text-lg font-semibold text-gray-800 dark:text-white/90">{{ translate('food_categories') ?: ($isRTL ? 'التصنيفات' : 'Food categories') }}</h3>
              <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white/90">{{ number_format($categoriesCount ?? 0) }}</p>
              <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                  {{ $isRTL ? 'إجمالي عدد التصنيفات' : 'Total categories' }}
              </p>
              <div class="mt-2 flex items-center gap-2">
                  <span class="text-xs font-semibold {{ $categoriesTrendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                      {{ $categoriesTrendUp ? '↑' : '↓' }} {{ $categoriesChangeAbs }}%
                  </span>
                  <span class="text-xs text-gray-500 dark:text-gray-400">{{ $isRTL ? 'مقارنة بالأسبوع السابق' : 'vs last week' }}</span>
              </div>
          </div>
      </div>

      {{-- Charts --}}
      <div class="col-span-12">
          <div class="h-full min-h-[320px] rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-white/[0.03] sm:p-6 flex flex-col">
              <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                  <div>
                      <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $isRTL ? 'التحليلات' : 'Analytics' }}</h3>
                      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                          {{ $isRTL ? 'مقالات وأطعمة آخر 7 أيام، وتوزيع التصنيفات' : 'Articles & foods (last 7 days) + category distribution' }}
                      </p>
                  </div>
              </div>

              <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                  <div class="rounded-2xl border border-gray-100 bg-white p-4 dark:border-gray-800 dark:bg-gray-900/20">
                      <h4 class="mb-3 text-sm font-semibold text-gray-800 dark:text-white/90">
                          {{ $isRTL ? 'مخطط خطي: إضافات آخر 7 أيام' : 'Line chart: last 7 days added' }}
                      </h4>
                      <div id="adminArticlesFoodsLineChart" class="min-h-[320px]"></div>
                  </div>

                  <div class="rounded-2xl border border-gray-100 bg-white p-4 dark:border-gray-800 dark:bg-gray-900/20">
                      <h4 class="mb-3 text-sm font-semibold text-gray-800 dark:text-white/90">
                          {{ $isRTL ? 'مخطط دائري: توزيع التصنيفات' : 'Pie chart: category distribution' }}
                      </h4>
                      <div id="adminFoodCategoriesPieChart" class="min-h-[320px]"></div>
                  </div>
              </div>
          </div>
      </div>

      {{-- Latest Activity --}}
      <div class="col-span-12 lg:col-span-6">
          <div class="h-full min-h-[320px] rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-white/[0.03] sm:p-6 flex flex-col">
              <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ $isRTL ? 'آخر العمليات' : 'Latest Activity' }}</h3>
              <ul class="flex-1 overflow-y-auto custom-scrollbar space-y-3 pr-1">
                  <li class="flex items-start justify-between rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 dark:bg-gray-800 dark:border-gray-800">
                      <div class="min-w-0 {{ $textAlign }}">
                          <div class="text-sm font-semibold text-gray-900 dark:text-white">
                              {{ $isRTL ? 'آخر مقال تم إضافته' : 'Latest article added' }}
                          </div>
                          <div class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                              {{ $latestArticle ? ($latestArticle->title ?: '—') : '—' }}
                          </div>
                      </div>
                      <span class="shrink-0 text-xs text-gray-500 dark:text-gray-400">
                          {{ $latestArticle ? optional($latestArticle->created_at)->diffForHumans() : '—' }}
                      </span>
                  </li>

                  <li class="flex items-start justify-between rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 dark:bg-gray-800 dark:border-gray-800">
                      <div class="min-w-0 {{ $textAlign }}">
                          <div class="text-sm font-semibold text-gray-900 dark:text-white">
                              {{ $isRTL ? 'آخر طعام' : 'Latest food' }}
                          </div>
                          <div class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                              {{ $latestFood ? ($latestFood->name ?: '—') : '—' }}
                          </div>
                      </div>
                      <span class="shrink-0 text-xs text-gray-500 dark:text-gray-400">
                          {{ $latestFood ? optional($latestFood->created_at)->diffForHumans() : '—' }}
                      </span>
                  </li>

                  <li class="flex items-start justify-between rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 dark:bg-gray-800 dark:border-gray-800">
                      <div class="min-w-0 {{ $textAlign }}">
                          <div class="text-sm font-semibold text-gray-900 dark:text-white">
                              {{ $isRTL ? 'آخر تعديل' : 'Last update' }}
                          </div>
                          <div class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                              @if($latestUpdatedItem)
                                  {{ $latestUpdatedType === 'article' ? ($latestUpdatedItem->title ?: '—') : ($latestUpdatedItem->name ?: '—') }}
                              @else
                                  —
                              @endif
                          </div>
                      </div>
                      <span class="shrink-0 text-xs text-gray-500 dark:text-gray-400">
                          {{ $latestUpdatedItem ? optional($latestUpdatedItem->updated_at)->diffForHumans() : '—' }}
                      </span>
                  </li>
              </ul>
          </div>
      </div>

      {{-- Quick Actions --}}
      <div class="col-span-12 lg:col-span-6">
          <div class="h-full min-h-[320px] rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-white/[0.03] sm:p-6 flex flex-col">
              <h3 class="mb-4 text-base font-semibold text-gray-800 dark:text-white/90">{{ $isRTL ? 'اختصارات سريعة' : 'Quick Actions' }}</h3>

              <div class="grid grid-cols-2 gap-3 flex-1">
                  <a href="{{ route('admin.articles.create') }}" class="group rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-800 shadow-sm hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40 dark:text-white/90 dark:hover:bg-white/[0.03]">
                      <div class="flex items-center gap-2">
                          <svg class="h-5 w-5 text-brand-600 dark:text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5" />
                          </svg>
                          <span>{{ $isRTL ? 'إضافة مقال' : 'Add Article' }}</span>
                      </div>
                  </a>

                  <a href="{{ route('admin.foods.create') }}" class="group rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-800 shadow-sm hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40 dark:text-white/90 dark:hover:bg-white/[0.03]">
                      <div class="flex items-center gap-2">
                          <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4m10-7v14m-5-9h5" />
                          </svg>
                          <span>{{ $isRTL ? 'إضافة طعام' : 'Add Food' }}</span>
                      </div>
                  </a>

                  <a href="{{ route('admin.food-categories.create') }}" class="group rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-800 shadow-sm hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40 dark:text-white/90 dark:hover:bg-white/[0.03]">
                      <div class="flex items-center gap-2">
                          <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                          </svg>
                          <span>{{ $isRTL ? 'إضافة تصنيف' : 'Add Category' }}</span>
                      </div>
                  </a>

                  <a href="{{ route('admin.patients.index') }}" class="group rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-800 shadow-sm hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40 dark:text-white/90 dark:hover:bg-white/[0.03]">
                      <div class="flex items-center gap-2">
                          <svg class="h-5 w-5 text-violet-600 dark:text-violet-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11c1.657 0 3-1.343 3-3S17.657 5 16 5s-3 1.343-3 3 1.343 3 3 3zM8 11c1.657 0 3-1.343 3-3S9.657 5 8 5 5 6.343 5 8s1.343 3 3 3z" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 21c0-3.314-2.686-6-6-6s-6 2.686-6 6M22 21c0-3.314-2.686-6-6-6s-6 2.686-6 6" />
                          </svg>
                          <span>{{ $isRTL ? 'عرض المرضى' : 'View Patients' }}</span>
                      </div>
                  </a>

                  <a href="{{ route('admin.tips.create') }}" class="group rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-800 shadow-sm hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900/40 dark:text-white/90 dark:hover:bg-white/[0.03]">
                      <div class="flex items-center gap-2">
                          <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                          </svg>
                          <span>{{ $isRTL ? 'إضافة نصيحة' : 'Add Tip' }}</span>
                      </div>
                  </a>
              </div>
          </div>
      </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.ApexCharts === 'undefined') return;

    const dark = document.documentElement.classList.contains('dark');
    const foreColor = dark ? '#9CA3AF' : '#6B7280';

    const lineEl = document.querySelector('#adminArticlesFoodsLineChart');
    if (lineEl) {
      const labels = @json($lineLabels ?? []);
      const articlesSeries = @json($articlesSeries ?? []);
      const foodsSeries = @json($foodsSeries ?? []);
      const lineOptions = {
        chart: {
          type: 'line',
          height: 320,
          toolbar: { show: false },
          zoom: { enabled: false },
          foreColor: foreColor
        },
        stroke: { curve: 'smooth', width: 3 },
        markers: { size: 0 },
        grid: { borderColor: dark ? '#1F2937' : '#E5E7EB', strokeDashArray: 4 },
        series: [
          { name: '{{ translate("articles") }}', data: articlesSeries },
          { name: '{{ translate("foods") }}', data: foodsSeries },
        ],
        xaxis: { categories: labels, labels: { rotate: -20, style: { fontSize: '12px' } } },
        yaxis: { min: 0, forceNiceScale: true },
        colors: ['#2563eb', '#10b981'],
        tooltip: { theme: dark ? 'dark' : 'light' }
      };
      (new ApexCharts(lineEl, lineOptions)).render();
    }

    const pieEl = document.querySelector('#adminFoodCategoriesPieChart');
    if (pieEl) {
      const pieLabels = @json($pieLabels ?? []);
      const pieSeries = @json($pieSeries ?? []);
      const pieOptions = {
        chart: { type: 'pie', height: 320 },
        labels: pieLabels,
        series: pieSeries,
        colors: ['#f59e0b', '#8b5cf6', '#22c55e', '#3b82f6', '#ef4444', '#06b6d4'],
        legend: { position: 'bottom', labels: { colors: foreColor } },
        dataLabels: { enabled: false },
        tooltip: { theme: dark ? 'dark' : 'light' }
      };
      (new ApexCharts(pieEl, pieOptions)).render();
    }
  });
</script>
@endpush
