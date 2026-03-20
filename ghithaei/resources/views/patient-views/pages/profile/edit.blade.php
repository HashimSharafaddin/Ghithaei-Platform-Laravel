@extends('layouts.patient')

@section('content')
@php
    $isRTL = app()->getLocale() === 'ar';
    $textAlign = $isRTL ? 'text-right' : 'text-left';
@endphp
<div class="dashboard-theme">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">{{ translate('edit_profile') }}</h1>
    </div>
    @if(session('success'))
    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/20 dark:text-green-300">{{ session('success') }}</div>
    @endif
    <div class="space-y-6 {{ $textAlign }}">
        {{-- Personal data (read-only) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="section" value="personal" />

                <div class="mb-2">
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ translate('patient_data') }}</h2>
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div>
                        <div class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ translate('name') }}</div>
                        <div class="mt-1 text-sm font-semibold text-gray-900 dark:text-white/90">
                            {{ optional($patient)->name ?? '' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ translate('email') }}</div>
                        <div class="mt-1 text-sm font-semibold text-gray-900 dark:text-white/90">
                            {{ optional($patient)->email ?? '' }}
                        </div>
                    </div>
                </div>


            </form>
        </div>

        {{-- Health profile --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="section" value="health" />

                @php
                    $parseList = function ($value) {
                        if (is_array($value)) {
                            $items = $value;
                        } else {
                            // PCRE2 doesn't support `\uXXXX` escapes. Use `\x{060C}` (Arabic comma) with `u` modifier.
                            $items = preg_split('/[,\x{060C}\n]+/u', (string) $value);
                        }

                        return array_values(array_filter(array_map('trim', $items ?: [])));
                    };

                    $foodItems = $parseList(old('food_preferences', $profile->food_preferences));
                    $allergiesItems = $parseList(old('allergies', $profile->allergies));
                    $medicationsItems = $parseList(old('medications', $profile->medications));

                    $currentDisease = old('disease_type', $profile->disease_type);
                    $diseaseLabel = '';
                    if ($currentDisease === 'diabetes') {
                        $diseaseLabel = translate('diabetes');
                    } elseif ($currentDisease === 'hypertension') {
                        $diseaseLabel = translate('hypertension');
                    } elseif ($currentDisease === 'both') {
                        $diseaseLabel = translate('both');
                    }
                @endphp

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ translate('health_profile') }}</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ translate('manage_health_data') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('age') }}<span class="text-error-500">*</span>
                        </label>
                        <input type="number" name="age" value="{{ old('age', $profile->age) }}" min="1" max="120" required
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('age') border-error-500 @enderror" />
                        @error('age')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('weight') }} (kg)<span class="text-error-500">*</span>
                        </label>
                        <input type="number" step="0.1" name="weight" value="{{ old('weight', $profile->weight) }}" min="20" max="300" required
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('weight') border-error-500 @enderror" />
                        @error('weight')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- disease_type read-only --}}
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('disease_type') }}<span class="text-error-500">*</span>
                        </label>
                        <div class="shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 flex items-center">
                            {{ $diseaseLabel }}
                        </div>
                        <input type="hidden" name="disease_type" value="{{ $currentDisease }}" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('activity_level') }}
                        </label>
                        <select name="activity_level"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">{{ translate('not_set') }}</option>
                            <option value="low" {{ old('activity_level', $profile->activity_level) == 'low' ? 'selected' : '' }}>
                                {{ translate('activity_low') }}
                            </option>
                            <option value="medium" {{ old('activity_level', $profile->activity_level) == 'medium' ? 'selected' : '' }}>
                                {{ translate('activity_medium') }}
                            </option>
                            <option value="high" {{ old('activity_level', $profile->activity_level) == 'high' ? 'selected' : '' }}>
                                {{ translate('activity_high') }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('target_sugar_range') }}
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.1" name="target_sugar_min"
                                   value="{{ old('target_sugar_min', $profile->target_sugar_min) }}"
                                   placeholder="80"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            <span class="text-xs text-gray-500 dark:text-gray-400">–</span>
                            <input type="number" step="0.1" name="target_sugar_max"
                                   value="{{ old('target_sugar_max', $profile->target_sugar_max) }}"
                                   placeholder="130"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('target_bp_range') }}
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="target_pressure_systolic_min"
                                   value="{{ old('target_pressure_systolic_min', $profile->target_pressure_systolic_min) }}"
                                   placeholder="100"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            <span class="text-xs text-gray-500 dark:text-gray-400">/</span>
                            <input type="number" name="target_pressure_diastolic_min"
                                   value="{{ old('target_pressure_diastolic_min', $profile->target_pressure_diastolic_min) }}"
                                   placeholder="60"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            <span class="text-xs text-gray-500 dark:text-gray-400">–</span>
                            <input type="number" name="target_pressure_systolic_max"
                                   value="{{ old('target_pressure_systolic_max', $profile->target_pressure_systolic_max) }}"
                                   placeholder="130"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            <span class="text-xs text-gray-500 dark:text-gray-400">/</span>
                            <input type="number" name="target_pressure_diastolic_max"
                                   value="{{ old('target_pressure_diastolic_max', $profile->target_pressure_diastolic_max) }}"
                                   placeholder="80"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="space-y-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('food_preferences') }}
                        </label>

                        <div x-data="chipsList(@js($foodItems))" class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-white/[0.02]">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in items" :key="item">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-200">
                                        <span x-text="item"></span>
                                        <button type="button" @click="removeItem(item)" class="inline-flex h-5 w-5 items-center justify-center rounded-full hover:bg-brand-100 dark:hover:bg-brand-500/20">
                                            <span aria-hidden="true" class="text-xs leading-none">&times;</span>
                                        </button>
                                    </span>
                                </template>
                                <template x-if="items.length === 0">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') }}</span>
                                </template>
                            </div>

                            <div class="mt-3 flex gap-2">
                                <input type="text"
                                       x-model="newItem"
                                       @keydown.enter.prevent="addFromInput()"
                                       placeholder="{{ translate('food_preferences_hint') }}"
                                       class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <button type="button"
                                        @click.prevent="addFromInput()"
                                        class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                    <span class="text-lg leading-none">+</span>
                                </button>
                            </div>

                            <input type="hidden" name="food_preferences" :value="items.join(', ')" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('allergies') }}
                        </label>

                        <div x-data="chipsList(@js($allergiesItems))" class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-white/[0.02]">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in items" :key="item">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-200">
                                        <span x-text="item"></span>
                                        <button type="button" @click="removeItem(item)" class="inline-flex h-5 w-5 items-center justify-center rounded-full hover:bg-brand-100 dark:hover:bg-brand-500/20">
                                            <span aria-hidden="true" class="text-xs leading-none">&times;</span>
                                        </button>
                                    </span>
                                </template>
                                <template x-if="items.length === 0">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') }}</span>
                                </template>
                            </div>

                            <div class="mt-3 flex gap-2">
                                <input type="text"
                                       x-model="newItem"
                                       @keydown.enter.prevent="addFromInput()"
                                       placeholder="{{ translate('allergies_hint') }}"
                                       class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <button type="button"
                                        @click.prevent="addFromInput()"
                                        class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                    <span class="text-lg leading-none">+</span>
                                </button>
                            </div>

                            <input type="hidden" name="allergies" :value="items.join(', ')" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('medications') }}
                        </label>

                        <div x-data="chipsList(@js($medicationsItems))" class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-white/[0.02]">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in items" :key="item">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-200">
                                        <span x-text="item"></span>
                                        <button type="button" @click="removeItem(item)" class="inline-flex h-5 w-5 items-center justify-center rounded-full hover:bg-brand-100 dark:hover:bg-brand-500/20">
                                            <span aria-hidden="true" class="text-xs leading-none">&times;</span>
                                        </button>
                                    </span>
                                </template>
                                <template x-if="items.length === 0">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ translate('no_data') }}</span>
                                </template>
                            </div>

                            <div class="mt-3 flex gap-2">
                                <input type="text"
                                       x-model="newItem"
                                       @keydown.enter.prevent="addFromInput()"
                                       placeholder="{{ translate('medications_hint') }}"
                                       class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <button type="button"
                                        @click.prevent="addFromInput()"
                                        class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                    <span class="text-lg leading-none">+</span>
                                </button>
                            </div>

                            <input type="hidden" name="medications" :value="items.join(', ')" />
                        </div>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        {{ translate('diagnosis_date') }}
                    </label>
                    <input type="date" name="diagnosis_date" value="{{ old('diagnosis_date', optional($profile->diagnosis_date)->format('Y-m-d')) }}"
                        class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    @error('diagnosis_date')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                        {{ translate('save') }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Change password --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="section" value="password" />

                <div>
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ translate('change_password') }}</h2>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('current_password') }}
                        </label>
                        <input type="password" name="current_password" autocomplete="current-password"
                               class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('current_password') border-error-500 @enderror" />
                        @error('current_password')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            {{ translate('new_password') }}
                        </label>
                        <input type="password" name="new_password" autocomplete="new-password"
                               class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('new_password') border-error-500 @enderror" />
                        @error('new_password')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        {{ translate('confirm_password') }}
                    </label>
                    <input type="password" name="new_password_confirmation" autocomplete="new-password"
                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('new_password_confirmation') border-error-500 @enderror" />
                    @error('new_password_confirmation')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                        {{ translate('save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chipsList', (initialItems = []) => ({
                items: Array.isArray(initialItems) ? initialItems : [],
                newItem: '',
                addFromInput() {
                    const raw = (this.newItem || '').trim();
                    if (!raw) return;

                    const parts = raw.split(/[,\u060C]+/).map(p => p.trim()).filter(Boolean);
                    parts.forEach(part => {
                        if (!this.items.includes(part)) {
                            this.items.push(part);
                        }
                    });

                    this.newItem = '';
                },
                removeItem(val) {
                    this.items = this.items.filter(i => i !== val);
                }
            }));
        });
    </script>
@endpush
</div>
@endsection
