@extends('layouts.admin')

@section('content')
@php $isRTL = app()->getLocale() === 'ar'; $textAlign = $isRTL ? 'text-right' : 'text-left'; @endphp
<div class="p-4 md:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('food_categories_description') ?: 'Manage food categories.' }}</p>
        </div>
        <a href="{{ route('admin.food-categories.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
            {{ translate('add') ?: 'Add' }} {{ translate('food_category') ?: 'Category' }}
        </a>
    </div>

    @if(session('success'))
        <div class="mt-4 rounded-lg bg-green-100 dark:bg-green-900/30 px-4 py-3 text-sm text-green-800 dark:text-green-200">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mt-4 rounded-lg bg-red-100 dark:bg-red-900/30 px-4 py-3 text-sm text-red-800 dark:text-red-200">{{ session('error') }}</div>
    @endif

    <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
                <tr>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('name') ?: 'Name' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('description') ?: 'Description' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('foods') ?: 'Foods' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('actions') ?: 'Actions' }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($categories as $cat)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white/90">{{ $cat->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($cat->description, 50) }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $cat->foods_count ?? 0 }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.food-categories.edit', $cat) }}" class="text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ translate('edit') ?: 'Edit' }}</a>
                            <form action="{{ route('admin.food-categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('{{ translate('confirm_delete') ?: 'Delete?' }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 dark:text-red-400">{{ translate('delete') ?: 'Delete' }}</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') ?: 'No data' }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($categories->hasPages())
            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">{{ $categories->links() }}</div>
        @endif
    </div>
</div>
@endsection
