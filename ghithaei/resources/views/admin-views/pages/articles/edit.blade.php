@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($article->title, 60) }}</p>
    </div>

    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="max-w-3xl rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('title') ?: 'Title' }} <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('title') border-red-500 @enderror" />
                @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('content') ?: 'Content' }} <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="10" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('content') border-red-500 @enderror">{{ old('content', $article->content) }}</textarea>
                @error('content') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('image') ?: 'Image' }}</label>
                @if($article->image)
                    <div class="mb-2">
                        <img src="{{ asset($article->image) }}" alt="" class="h-24 w-auto rounded-lg border border-gray-200 object-cover dark:border-gray-700" onerror="this.style.display='none'" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ translate('current_image') ?: 'Current image' }}</p>
                    </div>
                @endif
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('image') border-red-500 @enderror" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $article->image ? (translate('upload_new_replace') ?: 'Upload new image to replace.') : (translate('image_upload_hint') ?: 'JPEG, PNG, GIF, WebP. Max 5MB.') }}</p>
                @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="target_disease" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('target_disease') ?: 'Target disease' }}</label>
                    <select id="target_disease" name="target_disease" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('target_disease') border-red-500 @enderror">
                        <option value="">{{ translate('select') ?: 'Select' }}</option>
                        <option value="diabetes" {{ old('target_disease', $article->target_disease) === 'diabetes' ? 'selected' : '' }}>{{ translate('diabetes') ?: 'Diabetes' }}</option>
                        <option value="hypertension" {{ old('target_disease', $article->target_disease) === 'hypertension' ? 'selected' : '' }}>{{ translate('hypertension') ?: 'Hypertension' }}</option>
                        <option value="both" {{ old('target_disease', $article->target_disease) === 'both' ? 'selected' : '' }}>{{ translate('both') ?: 'Both' }}</option>
                    </select>
                    @error('target_disease') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
                @php
                    $parsedAgeFrom = old('from_age', null);
                    $parsedAgeTo = old('to_age', null);
                    if ((string) $parsedAgeFrom === '' && (string) $parsedAgeTo === '') {
                        $ageGroup = (string) ($article->target_age_group ?? '');
                        $parts = preg_split('/\s*-\s*/', $ageGroup);
                        $parsedAgeFrom = $parts[0] ?? null;
                        $parsedAgeTo = $parts[1] ?? null;
                    }
                @endphp
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="from_age" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('from_age') ?: 'From age' }}
                        </label>
                        <input
                            type="number"
                            id="from_age"
                            name="from_age"
                            value="{{ old('from_age', $parsedAgeFrom) }}"
                            min="0"
                            max="120"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                        @error('from_age') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="to_age" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('to_age') ?: 'To age' }}
                        </label>
                        <input
                            type="number"
                            id="to_age"
                            name="to_age"
                            value="{{ old('to_age', $parsedAgeTo) }}"
                            min="0"
                            max="120"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                        @error('to_age') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-2">
                <div>
                    <label for="reading_time" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('reading_time') ?: 'Reading time (minutes)' }}</label>
                    <input type="number" id="reading_time" name="reading_time" value="{{ old('reading_time', $article->reading_time) }}" min="1" max="240" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="difficulty_level" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('difficulty_level') ?: 'Difficulty level' }}</label>
                    <select id="difficulty_level" name="difficulty_level" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">{{ translate('not_set') ?: 'Not set' }}</option>
                        <option value="easy" {{ old('difficulty_level', $article->difficulty_level) === 'easy' ? 'selected' : '' }}>{{ translate('easy') ?: 'Easy' }}</option>
                        <option value="medium" {{ old('difficulty_level', $article->difficulty_level) === 'medium' ? 'selected' : '' }}>{{ translate('medium') ?: 'Medium' }}</option>
                        <option value="advanced" {{ old('difficulty_level', $article->difficulty_level) === 'advanced' ? 'selected' : '' }}>{{ translate('advanced') ?: 'Advanced' }}</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <label for="tags" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('tags') ?: 'Tags' }}</label>
                <textarea id="tags" name="tags" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" placeholder="{{ translate('tags_hint') ?: 'Example: diabetes, nutrition, exercise' }}">{{ old('tags', is_array($article->tags) ? implode(', ', $article->tags) : $article->tags) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('save') ?: 'Save' }}</button>
            <a href="{{ route('admin.articles.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-600 dark:text-gray-300">{{ translate('cancel') ?: 'Cancel' }}</a>
        </div>
    </form>
</div>
@endsection
