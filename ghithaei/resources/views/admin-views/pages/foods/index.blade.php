@extends('layouts.admin')

@section('content')
@php $isRTL = app()->getLocale() === 'ar'; $textAlign = $isRTL ? 'text-right' : 'text-left'; @endphp
<div class="p-4 md:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('manage_foods') ?: 'Manage foods and suitability.' }}</p>
        </div>
        <a href="{{ route('admin.foods.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('add') ?: 'Add' }} {{ translate('food') ?: 'Food' }}</a>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ translate('search') ?: 'Search' }}..." class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        <select name="category_id" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="">{{ translate('all_categories') ?: 'All categories' }}</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-gray-200 px-4 py-2 text-sm dark:bg-gray-700 dark:text-white/90">{{ translate('search') ?: 'Search' }}</button>
    </form>

    @if(session('success'))
        <div class="mt-4 rounded-lg bg-green-100 dark:bg-green-900/30 px-4 py-3 text-sm text-green-800 dark:text-green-200">{{ session('success') }}</div>
    @endif

    <div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('name') ?: 'Name' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('category') ?: 'Category' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('health_score') ?: 'Health score' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('diabetes') ?: 'Diabetes' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('pressure') ?: 'Pressure' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('actions') ?: 'Actions' }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($foods as $f)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white/90">{{ $f->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $f->category->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $f->health_score !== null ? $f->health_score : '-' }}</td>
                    <td class="px-4 py-3 text-sm">{{ $f->is_allowed_diabetes ? (translate('allowed') ?: 'Allowed') : (translate('avoid') ?: 'Avoid') }}</td>
                    <td class="px-4 py-3 text-sm">{{ $f->is_allowed_pressure ? (translate('allowed') ?: 'Allowed') : (translate('avoid') ?: 'Avoid') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.foods.edit', $f) }}" class="text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ translate('edit') ?: 'Edit' }}</a>
                            <form action="{{ route('admin.foods.destroy', $f) }}" method="POST" class="inline" onsubmit="return confirm('{{ translate('confirm_delete') ?: 'Delete?' }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 dark:text-red-400">{{ translate('delete') ?: 'Delete' }}</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') ?: 'No data' }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($foods->hasPages())
            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">{{ $foods->links() }}</div>
        @endif
    </div>
</div>
@endsection
