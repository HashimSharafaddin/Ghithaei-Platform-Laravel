<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Article;
use App\Models\Foods;
use App\Models\Tip;
use App\Models\HealthReading;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $patientsCount = Patient::count();
        $articlesCount = Article::count();
        $foodsCount = Foods::count();
        $tipsCount = Tip::count();
        $readingsCount = HealthReading::count();

        $readingsThisMonth = HealthReading::whereMonth('reading_time', $now->month)
            ->whereYear('reading_time', $now->year)
            ->count();

        $latestPatients = Patient::with('profile')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentReadings = HealthReading::with('patient')
            ->orderByDesc('reading_time')
            ->limit(5)
            ->get();

        $start = $now->copy()->startOfMonth()->subMonths(11);
        $end = $now->copy()->endOfMonth();
        $rawSeries = HealthReading::query()
            ->select([
                DB::raw("DATE_FORMAT(reading_time, '%Y-%m') as ym"),
                DB::raw('COUNT(*) as c'),
            ])
            ->whereBetween('reading_time', [$start, $end])
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('c', 'ym')
            ->toArray();

        $readingsChartLabels = [];
        $readingsChartSeries = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m');
            $readingsChartLabels[] = $cursor->format('M Y');
            $readingsChartSeries[] = (int) ($rawSeries[$key] ?? 0);
            $cursor->addMonth();
        }

        return view('admin-views.pages.dashboard.index', [
            'title' => translate('dashboard') ?: 'Admin Dashboard',
            'patientsCount' => $patientsCount,
            'articlesCount' => $articlesCount,
            'foodsCount' => $foodsCount,
            'tipsCount' => $tipsCount,
            'readingsCount' => $readingsCount,
            'readingsThisMonth' => $readingsThisMonth,
            'latestPatients' => $latestPatients,
            'recentReadings' => $recentReadings,
            'readingsChartLabels' => $readingsChartLabels,
            'readingsChartSeries' => $readingsChartSeries,
        ]);
    }
}
