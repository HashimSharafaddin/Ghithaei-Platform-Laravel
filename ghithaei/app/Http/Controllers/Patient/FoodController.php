<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Foods;
use App\Models\FoodCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $patient = Auth::guard('patient')->user()->load('profile');
        $diseaseType = $patient->profile?->disease_type ?? 'diabetes';

        $query = Foods::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $foods = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = FoodCategory::orderBy('name')->get();

        return view('patient-views.pages.foods.index', [
            'title' => translate('food_guide') ?: 'Food Guide',
            'patient' => $patient,
            'foods' => $foods,
            'categories' => $categories,
            'diseaseType' => $diseaseType,
        ]);
    }
}
