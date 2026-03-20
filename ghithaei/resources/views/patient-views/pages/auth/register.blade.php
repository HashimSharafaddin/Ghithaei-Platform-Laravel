@extends('layouts.fullscreen-layout')

@section('content')
@php
    $parseList = function ($value) {
        if (is_array($value)) {
            return $value;
        }
        $items = preg_split('/[,\x{060C}\n]+/u', (string) ($value ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter(array_map('trim', $items ?: [])));
    };
    $foodItems = $parseList(old('food_preferences'));
    $allergiesItems = $parseList(old('allergies'));
    $medicationsItems = $parseList(old('medications'));
@endphp
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-8 dark:bg-gray-900">
        <div class="w-full max-w-xl">
            <div class="auth-form-card shadow-theme-md rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
                 x-data="{ step: 1 }">
                <div class="mb-6 text-center">
                    <h1 class="text-lg sm:text-xl font-semibold text-gray-800 dark:text-white/90">
                        {{ translate('patient_register') }}
                    </h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ translate('create_account') }}
                    </p>
                </div>

                <div class="mb-6 flex items-center justify-center gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="h-7 w-7 rounded-full border text-xs flex items-center justify-center"
                             :class="step === 1 ? 'border-brand-500 bg-brand-500 text-white' : 'border-gray-300 bg-gray-100 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                            1
                        </div>
                        <span class="hidden sm:inline text-gray-600 dark:text-gray-300">
                            {{ translate('health_info') ?: 'Health info' }}
                        </span>
                    </div>
                    <span class="text-gray-400">—</span>
                    <div class="flex items-center gap-2">
                        <div class="h-7 w-7 rounded-full border text-xs flex items-center justify-center"
                             :class="step === 2 ? 'border-brand-500 bg-brand-500 text-white' : 'border-gray-300 bg-gray-100 text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                            2
                        </div>
                        <span class="hidden sm:inline text-gray-600 dark:text-gray-300">
                            {{ translate('account_info') ?: 'Account info' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('patient.register') }}">
                    @csrf
                    <div class="space-y-5" x-show="step === 1" x-cloak>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                {{ translate('name') }}<span class="text-error-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="{{ translate('enter_name') }}"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('name') border-error-500 @enderror" required />
                            @error('name')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('disease_type') }}<span class="text-error-500">*</span>
                                </label>
                                <select name="disease_type"
                                        class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('disease_type') border-error-500 @enderror"
                                        required>
                                    <option value="">{{ translate('select_disease_type') }}</option>
                                    <option value="diabetes" {{ old('disease_type') == 'diabetes' ? 'selected' : '' }}>{{ translate('diabetes') }}</option>
                                    <option value="hypertension" {{ old('disease_type') == 'hypertension' ? 'selected' : '' }}>{{ translate('hypertension') }}</option>
                                    <option value="both" {{ old('disease_type') == 'both' ? 'selected' : '' }}>{{ translate('both') }}</option>
                                </select>
                                @error('disease_type')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('diagnosis_date') }}
                                </label>
                                <input type="date" name="diagnosis_date" value="{{ old('diagnosis_date') }}"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('age') }}<span class="text-error-500">*</span>
                                </label>
                                <input type="number" name="age" value="{{ old('age') }}" min="1" max="120" placeholder="{{ translate('enter_age') }}"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('age') border-error-500 @enderror" required />
                                @error('age')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('weight') }} (kg)<span class="text-error-500">*</span>
                                </label>
                                <input type="number" step="0.1" name="weight" value="{{ old('weight') }}" min="20" max="300" placeholder="{{ translate('enter_weight') }}"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('weight') border-error-500 @enderror" required />
                                @error('weight')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('activity_level') }}
                                </label>
                                <select name="activity_level"
                                        class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                                    <option value="">{{ translate('not_set') }}</option>
                                    <option value="low" {{ old('activity_level') == 'low' ? 'selected' : '' }}>{{ translate('activity_low') }}</option>
                                    <option value="medium" {{ old('activity_level') == 'medium' ? 'selected' : '' }}>{{ translate('activity_medium') }}</option>
                                    <option value="high" {{ old('activity_level') == 'high' ? 'selected' : '' }}>{{ translate('activity_high') }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('target_sugar_range') }}
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="number" step="0.1" name="target_sugar_min" value="{{ old('target_sugar_min') }}" placeholder="80" min="0" max="999"
                                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                    <span class="text-xs text-gray-500 dark:text-gray-400">–</span>
                                    <input type="number" step="0.1" name="target_sugar_max" value="{{ old('target_sugar_max') }}" placeholder="130" min="0" max="999"
                                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                {{ translate('target_bp_range') }}
                            </label>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="number" name="target_pressure_systolic_min" value="{{ old('target_pressure_systolic_min') }}" placeholder="100" min="0" max="300"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-20 rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <span class="text-xs text-gray-500 dark:text-gray-400">/</span>
                                <input type="number" name="target_pressure_diastolic_min" value="{{ old('target_pressure_diastolic_min') }}" placeholder="60" min="0" max="200"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-20 rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <span class="text-xs text-gray-500 dark:text-gray-400">–</span>
                                <input type="number" name="target_pressure_systolic_max" value="{{ old('target_pressure_systolic_max') }}" placeholder="130" min="0" max="300"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-20 rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                <span class="text-xs text-gray-500 dark:text-gray-400">/</span>
                                <input type="number" name="target_pressure_diastolic_max" value="{{ old('target_pressure_diastolic_max') }}" placeholder="80" min="0" max="200"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-20 rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            </div>
                        </div>

                        <div>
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
                                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                    <button type="button"
                                            @click.prevent="addFromInput()"
                                            class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                        <span class="text-lg leading-none">+</span>
                                    </button>
                                </div>
                                <input type="hidden" name="food_preferences" :value="items.join(', ')" />
                            </div>
                            @error('food_preferences')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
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
                                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                    <button type="button"
                                            @click.prevent="addFromInput()"
                                            class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                        <span class="text-lg leading-none">+</span>
                                    </button>
                                </div>
                                <input type="hidden" name="allergies" :value="items.join(', ')" />
                            </div>
                            @error('allergies')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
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
                                           class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                    <button type="button"
                                            @click.prevent="addFromInput()"
                                            class="h-11 w-11 shrink-0 rounded-lg border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:hover:bg-gray-800">
                                        <span class="text-lg leading-none">+</span>
                                    </button>
                                </div>
                                <input type="hidden" name="medications" :value="items.join(', ')" />
                            </div>
                            @error('medications')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="button"
                                    @click="step = 2"
                                    class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                {{ translate('next_step') ?: 'Next step' }}
                            </button>
                        </div>
                    </div>

                    <div class="space-y-5" x-show="step === 2" x-cloak>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('email') }}<span class="text-error-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ translate('email_placeholder') }}"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('email') border-error-500 @enderror" required />
                                @error('email')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    {{ translate('phone') }}
                                </label>
                                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="{{ translate('enter_phone_number') }}"
                                       class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                {{ translate('password') }}<span class="text-error-500">*</span>
                            </label>
                            <input type="password" name="password" placeholder="{{ translate('enter_your_password') }}"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 @error('password') border-error-500 @enderror" required />
                            @error('password')<p class="mt-1 text-sm text-error-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                {{ translate('confirm_password') }}<span class="text-error-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation" placeholder="{{ translate('confirm_your_password') }}"
                                   class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required />
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <button type="button"
                                    @click="step = 1"
                                    class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                {{ translate('back') ?: 'Back' }}
                            </button>
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                {{ translate('register') }}
                            </button>
                        </div>
                    </div>
                </form>

                <p class="mt-5 text-center text-sm text-gray-700 dark:text-gray-400">
                    {{ translate('already_have_account') }}
                    <a href="{{ route('patient.login') }}" class="text-brand-500 hover:text-brand-600 dark:text-brand-400">{{ translate('login') }}</a>
                </p>
            </div>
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
@endsection
