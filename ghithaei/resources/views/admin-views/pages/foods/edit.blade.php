@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $food->name }}</p>
    </div>

    <form action="{{ route('admin.foods.update', $food) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('name') ?: 'Name' }} <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $food->name) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('name') border-red-500 @enderror" />
                @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('category') ?: 'Category' }} <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $food->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('description') ?: 'Description' }}</label>
                <textarea id="description" name="description" rows="3" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('description', $food->description) }}</textarea>
            </div>
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('image') ?: 'Image' }}</label>
                @if($food->image)
                    <div class="mb-2">
                        <img src="{{ asset($food->image) }}" alt="{{ $food->name }}" class="h-24 w-24 rounded-lg object-cover">
                    </div>
                @endif
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('image') border-red-500 @enderror" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ translate('image_upload_hint') ?: 'Leave empty to keep current image. Max 5MB.' }}</p>
                @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="glycemic_index" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('glycemic_index') ?: 'Glycemic index' }}</label>
                    <input type="number" id="glycemic_index" name="glycemic_index" value="{{ old('glycemic_index', $food->glycemic_index) }}" min="0" max="100" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="sodium_level" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('sodium_level') ?: 'Sodium level' }}</label>
                    <input type="number" id="sodium_level" name="sodium_level" value="{{ old('sodium_level', $food->sodium_level) }}" min="0" max="9999" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="health_score" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('health_score') ?: 'Health score (0-100)' }}</label>
                    <input type="number" id="health_score" name="health_score" value="{{ old('health_score', $food->health_score) }}" min="0" max="100" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="sugar_impact" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('sugar_impact') ?: 'Sugar impact' }}</label>
                        <select id="sugar_impact" name="sugar_impact" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">{{ translate('not_set') ?: 'Not set' }}</option>
                            <option value="low" {{ old('sugar_impact', $food->sugar_impact) === 'low' ? 'selected' : '' }}>{{ translate('low') ?: 'Low' }}</option>
                            <option value="medium" {{ old('sugar_impact', $food->sugar_impact) === 'medium' ? 'selected' : '' }}>{{ translate('medium') ?: 'Medium' }}</option>
                            <option value="high" {{ old('sugar_impact', $food->sugar_impact) === 'high' ? 'selected' : '' }}>{{ translate('high') ?: 'High' }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="pressure_impact" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('pressure_impact') ?: 'Pressure impact' }}</label>
                        <select id="pressure_impact" name="pressure_impact" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">{{ translate('not_set') ?: 'Not set' }}</option>
                            <option value="low" {{ old('pressure_impact', $food->pressure_impact) === 'low' ? 'selected' : '' }}>{{ translate('low') ?: 'Low' }}</option>
                            <option value="medium" {{ old('pressure_impact', $food->pressure_impact) === 'medium' ? 'selected' : '' }}>{{ translate('medium') ?: 'Medium' }}</option>
                            <option value="high" {{ old('pressure_impact', $food->pressure_impact) === 'high' ? 'selected' : '' }}>{{ translate('high') ?: 'High' }}</option>
                        </select>
                    </div>
                </div>
            </div>
            @php
                $segments = [
                    'diabetes', 'high_sugar', 'low_sugar', 'hypertension', 
                    'high_cholesterol', 'heart_disease', 'overweight', 'underweight', 
                    'kidney_disease', 'digestive_issues', 'gluten_free', 'dairy_free', 'pregnancy'
                ];
            @endphp
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="recommended_for" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('recommended_for') ?: 'Recommended for (segments)' }}</label>
                    <select id="recommended_for" name="recommended_for[]" multiple class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @foreach($segments as $segment)
                            <option value="{{ $segment }}" {{ collect(old('recommended_for', is_array($food->recommended_for) ? $food->recommended_for : []))->contains($segment) ? 'selected' : '' }}>{{ translate($segment) ?: ucfirst(str_replace('_', ' ', $segment)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="avoid_for" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('avoid_for') ?: 'Avoid for (segments)' }}</label>
                    <select id="avoid_for" name="avoid_for[]" multiple class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        @foreach($segments as $segment)
                            <option value="{{ $segment }}" {{ collect(old('avoid_for', is_array($food->avoid_for) ? $food->avoid_for : []))->contains($segment) ? 'selected' : '' }}>{{ translate($segment) ?: ucfirst(str_replace('_', ' ', $segment)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex gap-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_allowed_diabetes" value="1" {{ old('is_allowed_diabetes', $food->is_allowed_diabetes) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600" />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ translate('allowed_diabetes') ?: 'Allowed for diabetes' }}</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_allowed_pressure" value="1" {{ old('is_allowed_pressure', $food->is_allowed_pressure) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-600" />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ translate('allowed_pressure') ?: 'Allowed for blood pressure' }}</span>
                </label>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('save') ?: 'Save' }}</button>
            <a href="{{ route('admin.foods.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-600 dark:text-gray-300">{{ translate('cancel') ?: 'Cancel' }}</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Choices('#recommended_for', { removeItemButton: true, searchEnabled: true, placeholder: true });
        new Choices('#avoid_for', { removeItemButton: true, searchEnabled: true, placeholder: true });
    });
</script>
@endpush
