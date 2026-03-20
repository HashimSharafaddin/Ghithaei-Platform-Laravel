@extends('layouts.admin')

@section('content')
@php $isRTL = app()->getLocale() === 'ar'; $textAlign = $isRTL ? 'text-right' : 'text-left'; @endphp
<div class="p-4 md:p-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ $title }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('manage_tips') ?: 'Manage health tips for patients.' }}</p>
        </div>
        <a href="{{ route('admin.tips.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">{{ translate('add') ?: 'Add' }} {{ translate('tip') ?: 'Tip' }}</a>
    </div>

    <form method="GET" class="mt-4 flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ translate('search') ?: 'Search' }}..." class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        <select name="disease_type" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="">{{ translate('all_disease_types') ?: 'All types' }}</option>
            <option value="diabetes" {{ request('disease_type') === 'diabetes' ? 'selected' : '' }}>{{ translate('diabetes') ?: 'Diabetes' }}</option>
            <option value="hypertension" {{ request('disease_type') === 'hypertension' ? 'selected' : '' }}>{{ translate('hypertension') ?: 'Hypertension' }}</option>
            <option value="both" {{ request('disease_type') === 'both' ? 'selected' : '' }}>{{ translate('both') ?: 'Both' }}</option>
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
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('title') ?: 'Title' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('disease_type') ?: 'Disease type' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('created_at') ?: 'Created' }}</th>
                    <th scope="col" class="{{ $textAlign }} px-4 py-3 text-xs font-medium uppercase text-gray-500 dark:text-gray-400">{{ translate('actions') ?: 'Actions' }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($tips as $t)
                <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                    <td class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white/90">{{ Str::limit($t->title, 50) }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $t->disease_type ? translate($t->disease_type) : '-' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $t->created_at?->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.tips.edit', $t) }}" class="text-brand-600 hover:text-brand-700 dark:text-brand-400">{{ translate('edit') ?: 'Edit' }}</a>
                            <form action="{{ route('admin.tips.destroy', $t) }}" method="POST" class="inline" onsubmit="return confirm('{{ translate('confirm_delete') ?: 'Delete?' }}');">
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
        @if($tips->hasPages())
            <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">{{ $tips->links() }}</div>
        @endif
    </div>
</div>
@endsection
