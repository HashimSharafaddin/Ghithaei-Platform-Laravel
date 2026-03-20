@extends('layouts.fullscreen-layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-8 dark:bg-gray-900">
        <div class="w-full max-w-md">
            <div class="auth-form-card rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-md dark:border-gray-800 dark:bg-gray-900">
                        <div class="mb-5 sm:mb-8">
                            <h1 class="text-title-sm sm:text-title-md mb-2 font-semibold text-gray-800 dark:text-white/90">
                                {{ translate('patient_login') }}
                            </h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ translate('enter_email_password') }}
                            </p>
                        </div>
                        <div>
                            <form method="POST" action="{{ route('patient.login') }}">
                                @csrf
                                <div class="space-y-5">
                                    <div>
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            {{ translate('email') }}<span class="text-error-500">*</span>
                                        </label>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="{{ translate('email_placeholder') }}"
                                            class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 @error('email') border-error-500 @enderror" required autofocus />
                                        @error('email')
                                            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                            {{ translate('password') }}<span class="text-error-500">*</span>
                                        </label>
                                        <div x-data="{ showPassword: false }" class="relative">
                                            <input :type="showPassword ? 'text' : 'password'" name="password" id="password"
                                                placeholder="{{ translate('enter_your_password') }}"
                                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 @error('password') border-error-500 @enderror" required />
                                            <span @click="showPassword = !showPassword" class="absolute top-1/2 right-4 z-30 -translate-y-1/2 cursor-pointer text-gray-500 dark:text-gray-400">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3  0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </span>
                                        </div>
                                        @error('password')
                                            <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="flex items-center">
                                        <label class="flex cursor-pointer items-center text-sm text-gray-700 dark:text-gray-400">
                                            <input type="checkbox" id="remember" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500" />
                                            <span class="ml-2">{{ translate('remember_me') }}</span>
                                        </label>
                                    </div>
                                    <div>
                                        <button type="submit" class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                                            {{ translate('login') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <p class="mt-5 text-center text-sm text-gray-700 dark:text-gray-400">
                                {{ translate('dont_have_account') }}
                                <a href="{{ route('patient.register') }}" class="text-brand-500 hover:text-brand-600 dark:text-brand-400">{{ translate('register') }}</a>
                            </p>
                        </div>
            </div>
        </div>
    </div>
@endsection
