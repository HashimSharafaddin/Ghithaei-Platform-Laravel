<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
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
        $query = Article::query();
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('target_disease')) {
            $query->where('target_disease', $request->target_disease);
        }
        $articles = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('admin-views.pages.articles.index', [
            'title' => translate('articles') ?: 'Articles',
            'articles' => $articles,
        ]);
    }

    public function create()
    {
        return view('admin-views.pages.articles.create', [
            'title' => translate('add_article') ?: 'Add Article',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'target_disease' => 'nullable|string|max:100',
            'target_age_group' => 'nullable|string|max:100', // backward compatibility
            'from_age' => 'nullable|integer|min:0|max:120|required_with:to_age',
            'to_age' => 'nullable|integer|min:0|max:120|after_or_equal:from_age',
            'reading_time' => 'nullable|integer|min:1|max:240',
            'difficulty_level' => 'nullable|string|in:easy,medium,advanced',
            'tags' => 'nullable|string',
        ]);
        $validated['image'] = $this->uploadImage($request, 'image', 'articles');
        // Store the range in the existing `target_age_group` field.
        $from = $validated['from_age'] ?? null;
        $to = $validated['to_age'] ?? null;
        $validated['target_age_group'] = !is_null($from) || !is_null($to)
            ? trim((string) $from) . '-' . trim((string) $to)
            : ($validated['target_age_group'] ?? null);
        unset($validated['from_age'], $validated['to_age']);
        $validated['tags'] = $this->normalizeTags($request->input('tags'));
        Article::create($validated);
        return redirect()->route('admin.articles.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function edit(Article $article)
    {
        return view('admin-views.pages.articles.edit', [
            'title' => translate('edit_article') ?: 'Edit Article',
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'target_disease' => 'nullable|string|max:100',
            'target_age_group' => 'nullable|string|max:100', // backward compatibility
            'from_age' => 'nullable|integer|min:0|max:120|required_with:to_age',
            'to_age' => 'nullable|integer|min:0|max:120|after_or_equal:from_age',
            'reading_time' => 'nullable|integer|min:1|max:240',
            'difficulty_level' => 'nullable|string|in:easy,medium,advanced',
            'tags' => 'nullable|string',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request, 'image', 'articles');
        }
        // Store the range in the existing `target_age_group` field.
        $from = $validated['from_age'] ?? null;
        $to = $validated['to_age'] ?? null;
        $validated['target_age_group'] = !is_null($from) || !is_null($to)
            ? trim((string) $from) . '-' . trim((string) $to)
            : ($validated['target_age_group'] ?? null);
        unset($validated['from_age'], $validated['to_age']);
        $validated['tags'] = $this->normalizeTags($request->input('tags'));
        $article->update($validated);
        return redirect()->route('admin.articles.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', translate('deleted_successfully') ?: 'Deleted successfully.');
    }

    protected function normalizeTags(?string $value): ?array
    {
        if (!$value) {
            return null;
        }

        $items = array_filter(array_map('trim', preg_split('/[,\n]+/', $value)));

        return $items ?: null;
    }
}
