@extends('layouts.admin')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp

<div class="p-4 md:p-6 space-y-4">
    {{-- Breadcrumb --}}
    <x-common.page-breadcrumb :page-title="$title" />

    {{-- Toast notification --}}
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            x-init="setTimeout(() => show = false, 4000)"
            class="fixed inset-x-4 bottom-4 z-40 md:inset-x-auto md:right-6 md:w-80"
        >
            <div class="flex items-start gap-3 rounded-2xl bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-lg dark:bg-emerald-900/80 dark:text-emerald-50">
                <div class="mt-0.5">
                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1.33331C4.318 1.33331 1.33334 4.31798 1.33334 7.99998C1.33334 11.682 4.318 14.6666 8 14.6666C11.682 14.6666 14.6667 11.682 14.6667 7.99998C14.6667 4.31798 11.682 1.33331 8 1.33331Z" fill="currentColor" opacity="0.16"/>
                        <path d="M8 5.33331V8.66665" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8 10.6667H8.00667" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-medium leading-snug">{{ session('success') }}</p>
                </div>
                <button type="button" @click="show = false" class="mt-0.5 text-emerald-700 hover:text-emerald-900 dark:text-emerald-100 dark:hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 6L14 14M14 6L6 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    {{-- Delete modal (shared for desktop + mobile) --}}
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('adminDelete', {
                    open: false,
                    id: null,
                    openModal(id) {
                        this.id = id;
                        this.open = true;
                    },
                    closeModal() {
                        this.open = false;
                        this.id = null;
                    }
                });
            });
        </script>
    @endpush

    <x-modal
        show="$store.adminDelete.open"
        close="$store.adminDelete.closeModal()"
        title="{{ translate('confirm_delete') ?: 'Confirm delete' }}"
    >
        <div class="space-y-4">
            <p class="text-gray-700 dark:text-gray-200">
                {{ translate('confirm_delete') ?: 'Are you sure you want to delete this article?' }}
            </p>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button
                    type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900/40 dark:text-gray-200 dark:hover:bg-white/[0.03]"
                    @click="$store.adminDelete.closeModal()"
                >
                    {{ translate('cancel') ?: 'Cancel' }}
                </button>
                <button
                    type="button"
                    class="rounded-lg bg-red-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-600"
                    @click="
                        (document.getElementById('delete-form-' + $store.adminDelete.id + '-desktop')
                            || document.getElementById('delete-form-' + $store.adminDelete.id + '-mobile'))
                            ?.submit();
                        $store.adminDelete.closeModal();
                    "
                >
                    {{ translate('delete') ?: 'Delete' }}
                </button>
            </div>
        </div>
    </x-modal>

    {{-- Card layout --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-sm dark:border-gray-800 dark:bg-white/[0.02]">
        {{-- Header / Toolbar --}}
        <div class="border-b border-gray-100 px-4 py-4 sm:px-6 sm:py-5 dark:border-gray-800">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white/90">
                        {{ $title }}
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ translate('manage_articles') ?: 'Manage health articles.' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form
                        method="GET"
                        x-data="{
                            q: @js(request('q')),
                            timeout: null,
                            submitWithDelay() {
                                clearTimeout(this.timeout);
                                this.timeout = setTimeout(() => $el.submit(), 400);
                            }
                        }"
                        class="flex flex-1 items-center gap-2 md:flex-none"
                    >
                        <div class="relative flex-1 min-w-[180px]">
                            <input
                                type="text"
                                name="q"
                                x-model="q"
                                @input="submitWithDelay()"
                                placeholder="{{ translate('search') ?: 'Search' }}..."
                                class="w-full rounded-xl border border-gray-200 bg-white px-9 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500"
                            />
                            <span class="pointer-events-none absolute inset-y-0 {{ $isRTL ? 'left-3' : 'right-3' }} flex items-center text-gray-400 dark:text-gray-500">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.58333 15.4167C12.795 15.4167 15.4167 12.795 15.4167 9.58335C15.4167 6.37169 12.795 3.75002 9.58333 3.75002C6.37167 3.75002 3.75 6.37169 3.75 9.58335C3.75 12.795 6.37167 15.4167 9.58333 15.4167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.25 16.25L14.5833 14.5833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <select
                                name="target_disease"
                                class="min-w-[150px] rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                                onchange="this.form.submit()"
                            >
                                <option value="">{{ translate('all_disease_types') ?: 'All types' }}</option>
                                <option value="diabetes" {{ request('target_disease') === 'diabetes' ? 'selected' : '' }}>{{ translate('diabetes') ?: 'Diabetes' }}</option>
                                <option value="hypertension" {{ request('target_disease') === 'hypertension' ? 'selected' : '' }}>{{ translate('hypertension') ?: 'Hypertension' }}</option>
                                <option value="both" {{ request('target_disease') === 'both' ? 'selected' : '' }}>{{ translate('both') ?: 'Both' }}</option>
                            </select>
                        </div>
                    </form>

                    <a href="{{ route('admin.articles.create') }}">
                        <x-button size="sm" variant="primary">
                            <svg class="h-4 w-4 {{ $isRTL ? 'ml-1' : 'mr-1' }}" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 4.16669V15.8334" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M4.16666 10H15.8333" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ translate('add') ?: 'Add' }} {{ translate('article') ?: 'Article' }}
                        </x-button>
                    </a>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="hidden sm:block">
            <div class="overflow-x-auto">
            <table class="min-w-full border-t border-gray-100 text-sm text-gray-700 dark:border-gray-800 dark:text-gray-200">
                <thead class="bg-gray-50/80 text-xs font-medium uppercase tracking-wide text-gray-500 dark:bg-gray-900/60 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="{{ $textAlign }} px-4 py-3.5">
                            {{ translate('article') ?: 'Article' }}
                        </th>
                        <th scope="col" class="{{ $textAlign }} px-4 py-3.5">
                            {{ translate('target_disease') ?: 'Target disease' }}
                        </th>
                        <th scope="col" class="{{ $textAlign }} px-4 py-3.5">
                            {{ translate('reading_time') ?: 'Reading time' }}
                        </th>
                        <th scope="col" class="{{ $textAlign }} px-4 py-3.5">
                            {{ translate('difficulty_level') ?: 'Difficulty' }}
                        </th>
                        <th scope="col" class="{{ $textAlign }} px-4 py-3.5">
                            {{ translate('status') ?: 'Status' }}
                        </th>
                        <th scope="col" class="px-4 py-3.5 text-right">
                            {{ translate('actions') ?: 'Actions' }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-950/40">
                    @forelse($articles as $a)
                        <tr
                            class="group odd:bg-white even:bg-gray-50/60 hover:bg-gray-100 dark:odd:bg-gray-950/40 dark:even:bg-gray-900/60 dark:hover:bg-gray-900"
                            x-data
                        >
                            {{-- Article + thumbnail --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    @php
                                        $thumbnail = $a->image
                                            ? (Str::startsWith($a->image, ['http://', 'https://']) ? $a->image : asset($a->image))
                                            : asset('images/placeholders/article.png');
                                    @endphp
                                    <div class="h-11 w-11 flex-none overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200/70 dark:bg-gray-800 dark:ring-gray-700">
                                        <img
                                            src="{{ $thumbnail }}"
                                            alt="{{ $a->title }}"
                                            class="h-full w-full object-cover"
                                            onerror="this.src='{{ asset('images/placeholders/article.png') }}';"
                                        >
                                    </div>
                                    <div class="min-w-0">
                                        <div
                                            class="max-w-xs truncate text-sm font-medium text-gray-900 dark:text-white/90"
                                            title="{{ $a->title }}"
                                        >
                                            {{ $a->title }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400" title="{{ $a->created_at }}">
                                            {{ optional($a->created_at)->diffForHumans() }}
                                        </div>
                                        @if(!empty($a->tags))
                                            <div class="mt-1 flex flex-wrap gap-1.5">
                                                @foreach(is_array($a->tags) ? $a->tags : [] as $tag)
                                                        <x-badge size="sm" variant="light" color="light" class="text-[11px]">
                                                        {{ $tag }}
                                                        </x-badge>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Target disease --}}
                            <td class="px-4 py-3.5 align-middle">
                                @if($a->target_disease)
                                    <x-badge size="sm" variant="light" color="info">
                                        {{ translate($a->target_disease) ?: ucfirst($a->target_disease) }}
                                    </x-badge>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </td>

                            {{-- Reading time --}}
                            <td class="px-4 py-3.5 align-middle">
                                @if($a->reading_time)
                                    <span class="text-sm text-gray-700 dark:text-gray-200">
                                        {{ $a->reading_time }} {{ translate('minutes') ?: 'min' }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </td>

                            {{-- Difficulty --}}
                            <td class="px-4 py-3.5 align-middle">
                                @php
                                    $difficulty = $a->difficulty_level;
                                    $diffColor = 'light';
                                    if ($difficulty === 'easy') {
                                        $diffColor = 'success';
                                    } elseif ($difficulty === 'medium') {
                                        $diffColor = 'warning';
                                    } elseif ($difficulty === 'hard') {
                                        $diffColor = 'error';
                                    }
                                @endphp
                                @if($difficulty)
                                    <x-badge size="sm" variant="light" :color="$diffColor">
                                        {{ translate($difficulty) ?: ucfirst($difficulty) }}
                                    </x-badge>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3.5 align-middle">
                                @php
                                    $isActive = $a->is_active ?? null;
                                @endphp
                                @if(!is_null($isActive))
                                    @if($isActive)
                                        <x-badge size="sm" variant="light" color="success">
                                            {{ translate('active') ?: 'Active' }}
                                        </x-badge>
                                    @else
                                        <x-badge size="sm" variant="light" color="light">
                                            {{ translate('inactive') ?: 'Inactive' }}
                                        </x-badge>
                                    @endif
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5 text-right align-middle">
                                <div class="flex items-center justify-end gap-1">
                                    <x-common.table-dropdown>
                                        <x-slot name="button">
                                            <button
                                                type="button"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-100"
                                                aria-label="Actions"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10 4.16669C9.07953 4.16669 8.33334 3.4205 8.33334 2.50002C8.33334 1.57955 9.07953 0.833355 10 0.833355C10.9205 0.833355 11.6667 1.57955 11.6667 2.50002C11.6667 3.4205 10.9205 4.16669 10 4.16669Z" fill="currentColor"/>
                                                    <path d="M10 11.6667C9.07953 11.6667 8.33334 10.9205 8.33334 10C8.33334 9.07955 9.07953 8.33335 10 8.33335C10.9205 8.33335 11.6667 9.07955 11.6667 10C11.6667 10.9205 10.9205 11.6667 10 11.6667Z" fill="currentColor"/>
                                                    <path d="M10 19.1667C9.07953 19.1667 8.33334 18.4205 8.33334 17.5C8.33334 16.5796 9.07953 15.8334 10 15.8334C10.9205 15.8334 11.6667 16.5796 11.6667 17.5C11.6667 18.4205 10.9205 19.1667 10 19.1667Z" fill="currentColor"/>
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <a
                                                href="{{ route('admin.articles.edit', $a) }}"
                                                class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs text-gray-700 hover:bg-gray-100 dark:text-gray-100 dark:hover:bg-gray-800"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M12.0833 3.33335L14.5 5.75002M3.75 14.5834L5.70833 14.3542C6.04166 14.3125 6.20833 14.2917 6.36666 14.2396C6.50657 14.1935 6.63934 14.1307 6.76166 14.0521C6.89952 13.9623 7.02064 13.8412 7.26288 13.599L14.5833 6.27752C15.0458 5.81502 15.0458 5.06569 14.5833 4.60319C14.1208 4.14069 13.3715 4.14069 12.909 4.60319L5.58752 11.9236C5.34529 12.1659 5.22417 12.287 5.13438 12.4248C5.0558 12.5471 4.99302 12.6799 4.94696 12.8198C4.89486 12.9782 4.87402 13.1448 4.83234 13.4782L4.58333 15.4167L3.75 14.5834Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span>{{ translate('edit') ?: 'Edit' }}</span>
                                            </a>

                                            <form
                                                action="{{ route('admin.articles.destroy', $a) }}"
                                                method="POST"
                                                id="delete-form-{{ $a->id }}-desktop"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    @click.prevent="$store.adminDelete.openModal({{ $a->id }});"
                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10"
                                                >
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M4.16666 5.83335H15.8333" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M8.33334 3.33335H11.6667" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M5.41666 5.83335L5.83332 14.1667C5.91666 15.4167 6.66666 16.25 8.04166 16.25H11.9583C13.3333 16.25 14.0833 15.4167 14.1667 14.1667L14.5833 5.83335" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                    <span>{{ translate('delete') ?: 'Delete' }}</span>
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-common.table-dropdown>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10">
                                <div class="flex flex-col items-center justify-center gap-2 text-center">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7 9H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            <path d="M7 13H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            <rect x="4" y="4" width="16" height="16" rx="2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="4 4"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/80">
                                        {{ translate('no_articles_found') ?: 'No articles found' }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ translate('try_adjusting_filters_or_add_new') ?: 'Try adjusting filters or add a new article.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        {{-- Mobile Cards --}}
        <div class="sm:hidden space-y-3">
            @forelse($articles as $a)
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-white/[0.02] overflow-hidden">
                    <div class="p-4 flex items-start gap-3">
                        @php
                            $thumbnail = $a->image
                                ? (Str::startsWith($a->image, ['http://', 'https://']) ? $a->image : asset($a->image))
                                : asset('images/placeholders/article.png');
                        @endphp
                        <div class="h-12 w-12 flex-none overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200/70 dark:bg-gray-800 dark:ring-gray-700">
                            <img
                                src="{{ $thumbnail }}"
                                alt="{{ $a->title }}"
                                class="h-full w-full object-cover"
                                onerror="this.src='{{ asset('images/placeholders/article.png') }}';"
                            >
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div
                                        class="max-w-[220px] truncate text-sm font-semibold text-gray-900 dark:text-white/90"
                                        title="{{ $a->title }}"
                                    >
                                        {{ $a->title }}
                                    </div>
                                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ optional($a->created_at)->diffForHumans() }}
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    <x-common.table-dropdown>
                                        <x-slot name="button">
                                            <button
                                                type="button"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-100"
                                                aria-label="Actions"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M10 4.16669C9.07953 4.16669 8.33334 3.4205 8.33334 2.50002C8.33334 1.57955 9.07953 0.833355 10 0.833355C10.9205 0.833355 11.6667 1.57955 11.6667 2.50002C11.6667 3.4205 10.9205 4.16669 10 4.16669Z" fill="currentColor"/>
                                                    <path d="M10 11.6667C9.07953 11.6667 8.33334 10.9205 8.33334 10C8.33334 9.07955 9.07953 8.33335 10 8.33335C10.9205 8.33335 11.6667 9.07955 11.6667 10C11.6667 10.9205 10.9205 11.6667 10 11.6667Z" fill="currentColor"/>
                                                    <path d="M10 19.1667C9.07953 19.1667 8.33334 18.4205 8.33334 17.5C8.33334 16.5796 9.07953 15.8334 10 15.8334C10.9205 15.8334 11.6667 16.5796 11.6667 17.5C11.6667 18.4205 10.9205 19.1667 10 19.1667Z" fill="currentColor"/>
                                                </svg>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <a
                                                href="{{ route('admin.articles.edit', $a) }}"
                                                class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs text-gray-700 hover:bg-gray-100 dark:text-gray-100 dark:hover:bg-gray-800"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M12.0833 3.33335L14.5 5.75002M3.75 14.5834L5.70833 14.3542C6.04166 14.3125 6.20833 14.2917 6.36666 14.2396C6.50657 14.1935 6.63934 14.1307 6.76166 14.0521C6.89952 13.9623 7.02064 13.8412 7.26288 13.599L14.5833 6.27752C15.0458 5.81502 15.0458 5.06569 14.5833 4.60319C14.1208 4.14069 13.3715 4.14069 12.909 4.60319L5.58752 11.9236C5.34529 12.1659 5.22417 12.287 5.13438 12.4248C5.0558 12.5471 4.99302 12.6799 4.94696 12.8198C4.89486 12.9782 4.87402 13.1448 4.83234 13.4782L4.58333 15.4167L3.75 14.5834Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span>{{ translate('edit') ?: 'Edit' }}</span>
                                            </a>

                                            <form
                                                action="{{ route('admin.articles.destroy', $a) }}"
                                                method="POST"
                                                id="delete-form-{{ $a->id }}-mobile"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="button"
                                                    @click.prevent="$store.adminDelete.openModal({{ $a->id }});"
                                                    class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10"
                                                >
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M4.16666 5.83335H15.8333" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M8.33334 3.33335H11.6667" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M5.41666 5.83335L5.83332 14.1667C5.91666 15.4167 6.66666 16.25 8.04166 16.25H11.9583C13.3333 16.25 14.0833 15.4167 14.1667 15.4167L14.5833 5.83335" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                    <span>{{ translate('delete') ?: 'Delete' }}</span>
                                                </button>
                                            </form>
                                        </x-slot>
                                    </x-common.table-dropdown>
                                </div>
                            </div>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @if($a->target_disease)
                                    <x-badge size="sm" variant="light" color="info">
                                        {{ translate($a->target_disease) ?: ucfirst($a->target_disease) }}
                                    </x-badge>
                                @endif

                                @if($a->difficulty_level)
                                    @php
                                        $difficulty = $a->difficulty_level;
                                        $diffColor = 'light';
                                        if ($difficulty === 'easy') {
                                            $diffColor = 'success';
                                        } elseif ($difficulty === 'medium') {
                                            $diffColor = 'warning';
                                        } elseif ($difficulty === 'hard') {
                                            $diffColor = 'error';
                                        }
                                    @endphp
                                    <x-badge size="sm" variant="light" :color="$diffColor">
                                        {{ translate($difficulty) ?: ucfirst($difficulty) }}
                                    </x-badge>
                                @endif

                                @if(!is_null($a->is_active))
                                    <x-badge size="sm" variant="light" color="{{ $a->is_active ? 'success' : 'light' }}">
                                        {{ $a->is_active ? (translate('active') ?: 'Active') : (translate('inactive') ?: 'Inactive') }}
                                    </x-badge>
                                @endif
                            </div>

                            @if(!empty($a->tags))
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach(is_array($a->tags) ? $a->tags : [] as $tag)
                                        <x-badge size="sm" variant="light" color="light" class="text-[11px]">
                                            {{ $tag }}
                                        </x-badge>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-2 text-xs text-gray-600 dark:text-gray-300">
                                @if($a->reading_time)
                                    {{ $a->reading_time }} {{ translate('minutes') ?: 'min' }}
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-gray-200 bg-white p-6 text-center shadow-sm dark:border-gray-800 dark:bg-white/[0.02]">
                    <div class="flex flex-col items-center justify-center gap-2 text-center">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 9H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M7 13H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <rect x="4" y="4" width="16" height="16" rx="2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="4 4"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white/80">
                            {{ translate('no_articles_found') ?: 'No articles found' }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ translate('try_adjusting_filters_or_add_new') ?: 'Try adjusting filters or add a new article.' }}
                        </p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Footer / pagination --}}
        @if($articles->hasPages())
            <div class="border-t border-gray-100 px-4 py-3 sm:px-6 dark:border-gray-800">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
