@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($tip->title, 60) }}</p>
    </div>

    <form action="{{ route('admin.tips.update', $tip) }}" method="POST" enctype="multipart/form-data" class="max-w-3xl rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label for="title" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('title') ?: 'Title' }} <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $tip->title) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('title') border-red-500 @enderror" />
                @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="content" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('content') ?: 'Content' }} <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="6" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('content') border-red-500 @enderror">{{ old('content', $tip->content) }}</textarea>
                @error('content') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('image') ?: 'Image' }}</label>
                @if($tip->image)
                    <div class="mb-2">
                        <img src="{{ asset($tip->image) }}" alt="" class="h-24 w-auto rounded-lg border border-gray-200 object-cover dark:border-gray-700" onerror="this.style.display='none'" />
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ translate('current_image') ?: 'Current image' }}</p>
                    </div>
                @endif
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('image') border-red-500 @enderror" />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $tip->image ? (translate('upload_new_replace') ?: 'Upload new image to replace.') : (translate('image_upload_hint') ?: 'JPEG, PNG, GIF, WebP. Max 5MB.') }}</p>
                @error('image') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="disease_type" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('disease_type') ?: 'Disease type' }}</label>
                <select id="disease_type" name="disease_type" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('disease_type') border-red-500 @enderror">
                    <option value="">{{ translate('select') ?: 'Select' }}</option>
                    <option value="diabetes" {{ old('disease_type', $tip->disease_type) === 'diabetes' ? 'selected' : '' }}>{{ translate('diabetes') ?: 'Diabetes' }}</option>
                    <option value="hypertension" {{ old('disease_type', $tip->disease_type) === 'hypertension' ? 'selected' : '' }}>{{ translate('hypertension') ?: 'Hypertension' }}</option>
                    <option value="both" {{ old('disease_type', $tip->disease_type) === 'both' ? 'selected' : '' }}>{{ translate('both') ?: 'Both' }}</option>
                </select>
                @error('disease_type') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="min_age" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('min_age') ?: 'Min age' }}</label>
                    <input type="number" id="min_age" name="min_age" value="{{ old('min_age', $tip->min_age) }}" min="0" max="120" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="max_age" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('max_age') ?: 'Max age' }}</label>
                    <input type="number" id="max_age" name="max_age" value="{{ old('max_age', $tip->max_age) }}" min="0" max="120" step="1" inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="min_sugar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('min_sugar') ?: 'Min sugar' }}</label>
                    <input type="number" id="min_sugar" name="min_sugar" value="{{ old('min_sugar', $tip->min_sugar) }}" step="0.1" min="0" max="999" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="max_sugar" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('max_sugar') ?: 'Max sugar' }}</label>
                    <input type="number" id="max_sugar" name="max_sugar" value="{{ old('max_sugar', $tip->max_sugar) }}" step="0.1" min="0" max="999" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="min_pressure_systolic" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('min_pressure_systolic') ?: 'Min pressure systolic (mmHg)' }}</label>
                    <input type="number" id="min_pressure_systolic" name="min_pressure_systolic" value="{{ old('min_pressure_systolic', $tip->min_pressure_systolic) }}" step="0.1" min="0" max="300" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="max_pressure_systolic" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('max_pressure_systolic') ?: 'Max pressure systolic (mmHg)' }}</label>
                    <input type="number" id="max_pressure_systolic" name="max_pressure_systolic" value="{{ old('max_pressure_systolic', $tip->max_pressure_systolic) }}" step="0.1" min="0" max="300" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="min_pressure_diastolic" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('min_pressure_diastolic') ?: 'Min pressure diastolic (mmHg)' }}</label>
                    <input type="number" id="min_pressure_diastolic" name="min_pressure_diastolic" value="{{ old('min_pressure_diastolic', $tip->min_pressure_diastolic) }}" step="0.1" min="0" max="200" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                <div>
                    <label for="max_pressure_diastolic" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">{{ translate('max_pressure_diastolic') ?: 'Max pressure diastolic (mmHg)' }}</label>
                    <input type="number" id="max_pressure_diastolic" name="max_pressure_diastolic" value="{{ old('max_pressure_diastolic', $tip->max_pressure_diastolic) }}" step="0.1" min="0" max="200" inputmode="decimal" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('save') ?: 'Save' }}</button>
            <a href="{{ route('admin.tips.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 dark:border-gray-600 dark:text-gray-300">{{ translate('cancel') ?: 'Cancel' }}</a>
        </div>
    </form>
</div>
@endsection
