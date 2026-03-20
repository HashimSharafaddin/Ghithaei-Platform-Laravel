<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use Illuminate\Http\Request;

class FoodCategoryController extends Controller
{
    public function index()
    {
        $categories = FoodCategory::withCount('foods')->orderBy('name')->paginate(15);
        return view('admin-views.pages.food-categories.index', [
            'title' => translate('food_categories') ?: 'Food Categories',
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        return view('admin-views.pages.food-categories.create', [
            'title' => translate('add_food_category') ?: 'Add Food Category',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('food_categories', 'public');
        }
        FoodCategory::create($validated);
        return redirect()->route('admin.food-categories.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function edit(FoodCategory $food_category)
    {
        return view('admin-views.pages.food-categories.edit', [
            'title' => translate('edit_food_category') ?: 'Edit Food Category',
            'category' => $food_category,
        ]);
    }

    public function update(Request $request, FoodCategory $food_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('food_categories', 'public');
        }
        $food_category->update($validated);
        return redirect()->route('admin.food-categories.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function destroy(FoodCategory $food_category)
    {
        if ($food_category->foods()->exists()) {
            return redirect()->route('admin.food-categories.index')->with('error', translate('category_has_foods') ?: 'Category has foods. Delete or move them first.');
        }
        $food_category->delete();
        return redirect()->route('admin.food-categories.index')->with('success', translate('deleted_successfully') ?: 'Deleted successfully.');
    }
}
