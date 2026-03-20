<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $diseaseType = strtolower(trim((string) ($patient->profile?->disease_type ?? 'diabetes')));

        $articles = Article::where(function ($q) use ($diseaseType) {
            // Make matching more resilient to legacy/old data:
            // - case-insensitive
            // - ignore empty strings
            // - include articles with NULL/empty target_disease
            $q->whereRaw('LOWER(TRIM(target_disease)) = ?', [$diseaseType])
                ->orWhereRaw('LOWER(TRIM(target_disease)) = ?', ['both'])
                ->orWhereNull('target_disease')
                ->orWhereRaw('TRIM(COALESCE(target_disease, \'\')) = \'\'');
        })->orderByDesc('id')->paginate(12)->withQueryString();

        return view('patient-views.pages.articles.index', [
            'title' => translate('health_articles') ?: 'Health Articles',
            'patient' => $patient,
            'articles' => $articles,
        ]);
    }

    public function show(Article $article)
    {
        $patient = Auth::guard('patient')->user();

        return view('patient-views.pages.articles.show', [
            'title' => $article->title,
            'patient' => $patient,
            'article' => $article,
        ]);
    }
}
