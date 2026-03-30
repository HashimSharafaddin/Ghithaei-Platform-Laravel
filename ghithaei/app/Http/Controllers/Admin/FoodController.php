<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use App\Models\Foods;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    protected function uploadImage(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field) || !$request->file($field)->isValid()) {
            return null;
        }

        $file = $request->file($field);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed, true)) {
            return null;
        }

        $dir = public_path('uploads/' . $folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'uploads/' . $folder . '/' . $name;
    }
    public function index(Request $request)
    {
        $query = Foods::with('category');
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
        $foods = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = FoodCategory::orderBy('name')->get();
        return view('admin-views.pages.foods.index', [
            'title' => translate('foods') ?: 'Foods',
            'foods' => $foods,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = FoodCategory::orderBy('name')->get();
        return view('admin-views.pages.foods.create', [
            'title' => translate('add_food') ?: 'Add Food',
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:food_categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'glycemic_index' => 'nullable|integer|min:0|max:255',
            'sodium_level' => 'nullable|integer|min:0',
            'is_allowed_diabetes' => 'boolean',
            'is_allowed_pressure' => 'boolean',
            'health_score' => 'nullable|integer|min:0|max:100',
            'sugar_impact' => 'nullable|string|in:low,medium,high',
            'pressure_impact' => 'nullable|string|in:low,medium,high',
            'recommended_for' => 'nullable|array',
            'recommended_for.*' => 'string',
            'avoid_for' => 'nullable|array',
            'avoid_for.*' => 'string',
        ]);
        $validated['is_allowed_diabetes'] = $request->boolean('is_allowed_diabetes');
        $validated['is_allowed_pressure'] = $request->boolean('is_allowed_pressure');
        // DB column `health_score` is NOT NULL; ensure we never insert null.
        $validated['health_score'] = $validated['health_score'] ?? 0;
        $validated['recommended_for'] = $this->normalizeList($request->input('recommended_for'));
        $validated['avoid_for'] = $this->normalizeList($request->input('avoid_for'));
        $imagePath = $this->uploadImage($request, 'image', 'foods');
        if ($imagePath) {
            $validated['image'] = $imagePath;
        }
        Foods::create($validated);
        return redirect()->route('admin.foods.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function edit(Foods $food)
    {
        $categories = FoodCategory::orderBy('name')->get();
        return view('admin-views.pages.foods.edit', [
            'title' => translate('edit_food') ?: 'Edit Food',
            'food' => $food,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Foods $food)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:food_categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'glycemic_index' => 'nullable|integer|min:0|max:255',
            'sodium_level' => 'nullable|integer|min:0',
            'is_allowed_diabetes' => 'boolean',
            'is_allowed_pressure' => 'boolean',
            'health_score' => 'nullable|integer|min:0|max:100',
            'sugar_impact' => 'nullable|string|in:low,medium,high',
            'pressure_impact' => 'nullable|string|in:low,medium,high',
            'recommended_for' => 'nullable|array',
            'recommended_for.*' => 'string',
            'avoid_for' => 'nullable|array',
            'avoid_for.*' => 'string',
        ]);
        $validated['is_allowed_diabetes'] = $request->boolean('is_allowed_diabetes');
        $validated['is_allowed_pressure'] = $request->boolean('is_allowed_pressure');
        // DB column `health_score` is NOT NULL; ensure we never update it to null.
        $validated['health_score'] = $validated['health_score'] ?? 0;
        $validated['recommended_for'] = $this->normalizeList($request->input('recommended_for'));
        $validated['avoid_for'] = $this->normalizeList($request->input('avoid_for'));
        $imagePath = $this->uploadImage($request, 'image', 'foods');
        if ($imagePath) {
            $validated['image'] = $imagePath;
        }
        $food->update($validated);
        return redirect()->route('admin.foods.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function destroy(Foods $food)
    {
        $food->delete();
        return redirect()->route('admin.foods.index')->with('success', translate('deleted_successfully') ?: 'Deleted successfully.');
    }

    protected function normalizeList($value): ?array
    {
        if (!$value) {
            return null;
        }

        if (is_array($value)) {
            $items = array_values(array_filter(array_map('trim', $value)));
            return $items ?: null;
        }

        $items = array_filter(array_map('trim', preg_split('/[,\n]+/', $value)));

        return $items ?: null;
    }
}
