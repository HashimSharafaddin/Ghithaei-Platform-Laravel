<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tip;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TipController extends Controller
{
    protected function uploadImage(Request $request, string $field, string $folder): ?string
    {
        if (!$request->hasFile($field) || !$request->file($field)->isValid()) {
            return null;
        }
        $file = $request->file($field);
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array(strtolower($file->getClientOriginalExtension()), $allowed)) {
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
        $query = Tip::query();
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('disease_type')) {
            $query->where('disease_type', $request->disease_type);
        }
        $tips = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('admin-views.pages.tips.index', [
            'title' => translate('tips') ?: 'Tips',
            'tips' => $tips,
        ]);
    }

    public function create()
    {
        return view('admin-views.pages.tips.create', [
            'title' => translate('add_tip') ?: 'Add Tip',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'disease_type' => 'nullable|string|in:diabetes,hypertension,both',
            'min_age' => 'nullable|integer|min:0|max:255',
            'max_age' => 'nullable|integer|min:0|max:255',
            'min_sugar' => 'nullable|numeric|min:0',
            'max_sugar' => 'nullable|numeric|min:0',
            'min_pressure_systolic' => 'nullable|numeric|min:0',
            'max_pressure_systolic' => 'nullable|numeric|min:0',
            'min_pressure_diastolic' => 'nullable|numeric|min:0',
            'max_pressure_diastolic' => 'nullable|numeric|min:0',
        ]);
        $validated['image'] = $this->uploadImage($request, 'image', 'tips');
        $validated['disease_type'] = in_array($validated['disease_type'] ?? '', ['diabetes', 'hypertension', 'both'], true) ? $validated['disease_type'] : null;
        Tip::create($validated);
        return redirect()->route('admin.tips.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function edit(Tip $tip)
    {
        return view('admin-views.pages.tips.edit', [
            'title' => translate('edit_tip') ?: 'Edit Tip',
            'tip' => $tip,
        ]);
    }

    public function update(Request $request, Tip $tip)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'disease_type' => 'nullable|string|in:diabetes,hypertension,both',
            'min_age' => 'nullable|integer|min:0|max:255',
            'max_age' => 'nullable|integer|min:0|max:255',
            'min_sugar' => 'nullable|numeric|min:0',
            'max_sugar' => 'nullable|numeric|min:0',
            'min_pressure_systolic' => 'nullable|numeric|min:0',
            'max_pressure_systolic' => 'nullable|numeric|min:0',
            'min_pressure_diastolic' => 'nullable|numeric|min:0',
            'max_pressure_diastolic' => 'nullable|numeric|min:0',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request, 'image', 'tips');
        }
        $validated['disease_type'] = in_array($validated['disease_type'] ?? '', ['diabetes', 'hypertension', 'both'], true) ? $validated['disease_type'] : null;
        $tip->update($validated);
        return redirect()->route('admin.tips.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function destroy(Tip $tip)
    {
        $tip->delete();
        return redirect()->route('admin.tips.index')->with('success', translate('deleted_successfully') ?: 'Deleted successfully.');
    }
}
