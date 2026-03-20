<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ translate('welcome') }} - {{ setting('platform_name', translate('platform_name')) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/logo-icon.svg') }}?v=2">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Theme Store -->
    <script>
            document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (!html || !body) return;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });
        });
    </script>

    <script>
        (function() {
            const html = document.documentElement;
            const body = document.body;
            if (!html || !body) return;
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                html.classList.add('dark');
                body.classList.add('dark', 'bg-gray-900');
            } else {
                html.classList.remove('dark');
                body.classList.remove('dark', 'bg-gray-900');
            }
        })();
    </script>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        .animate-slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }
        .animate-slide-in-right {
            animation: slideInRight 0.6s ease-out forwards;
        }
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        /* خلفية Hero و CTA بألوان المشروع (brand) حسب الثيم */
        html:not(.dark) .hero-theme-bg {
            background: linear-gradient(to bottom right, #4f46e5, #4338ca);
        }
        html.dark .hero-theme-bg {
            background: linear-gradient(to bottom right, #111827, #1e1b4b);
        }
        html:not(.dark) .cta-theme-bg {
            background: linear-gradient(to right, #4f46e5, #4338ca);
        }
        html.dark .cta-theme-bg {
            background: linear-gradient(to right, #111827, #111827);
        }
    </style>
</head>
<body class="font-outfit bg-gray-50 dark:bg-gray-900" x-data="{
    activeTab: 'home',
    signInDropdownOpen: false,
    mobileMenuOpen: false
}">
    @php
        $isRTL = app()->getLocale() === 'ar';
    @endphp

    <!-- Header Navigation -->
    <header class="bg-white dark:bg-gray-800 shadow-md sticky top-0 z-50 backdrop-blur-sm bg-white/95 dark:bg-gray-800/95">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center py-3 lg:py-0 lg:h-20 xl:h-24 gap-3 lg:gap-0">
                <!-- Logo and Actions Row -->
                <div class="flex justify-between items-center w-full lg:w-auto">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3 md:space-x-4 {{ $isRTL ? 'space-x-reverse' : '' }}">
                        <a href="{{ route('welcome') }}" class="flex items-center space-x-3 md:space-x-4 {{ $isRTL ? 'space-x-reverse' : '' }} group">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 bg-gradient-to-br  from-brand-50 to-brand-100 dark:from-gray-300 dark:to-gray-500 rounded-xl md:rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 transform group-hover:scale-105">
                                @if(file_exists(public_path('images/logo/logo-icon.png')))
                                    <img src="/images/logo/logo-icon.png" alt="Trust Tender" class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12" />
                                @else
                                    <svg class="w-8 h-8 sm:w-9 sm:h-9 md:w-11 md:h-11 text-white dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <span style="margin-right: 10px; margin-left: 10px; " class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-bold bg-gradient-to-r text-gray-800 dark:text-white from-brand-600 to-brand-700 dark:from-brand-400 dark:to-brand-500 bg-clip-text ">
                                    {{ setting('platform_name', translate('platform_name')) }}
                                </span>
                            </div>
                        </a>
                    </div>

                    <!-- Actions -->

                </div>

                <!-- Navigation Tabs - Always Visible -->
                <div class="flex items-center space-x-2 sm:space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} overflow-x-auto scrollbar-hide w-full lg:w-auto pb-2 lg:pb-0">
                    <button @click="activeTab = 'home'; window.scrollTo({ top: 0, behavior: 'smooth' })"
                            :class="activeTab === 'home' ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                            class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm sm:text-base whitespace-nowrap transform hover:scale-105">
                        {{ translate('home') }}
                    </button>
                    <button @click="activeTab = 'features'; document.getElementById('features').scrollIntoView({ behavior: 'smooth' })"
                            :class="activeTab === 'features' ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                            class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm sm:text-base whitespace-nowrap transform hover:scale-105">
                        {{ translate('features') }}
                    </button>
                    <button @click="activeTab = 'how_it_works'; document.getElementById('how-it-works').scrollIntoView({ behavior: 'smooth' })"
                            :class="activeTab === 'how_it_works' ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                            class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm sm:text-base whitespace-nowrap transform hover:scale-105">
                        {{ translate('how_it_works') }}
                    </button>
                    <button @click="activeTab = 'about'; document.getElementById('about').scrollIntoView({ behavior: 'smooth' })"
                            :class="activeTab === 'about' ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                            class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium text-sm sm:text-base whitespace-nowrap transform hover:scale-105">
                        {{ translate('about') }}
                    </button>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2  space-x-2 sm:space-x-3 md:space-x-4 {{ $isRTL ? 'space-x-reverse' : '' }}">



                    <!-- Language Switcher -->
                    <div>
                        <x-header.language-switcher />
                </div>

                    <!-- Theme Toggle -->
                    <button
                        class="relative  flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-dark-900 h-11 w-11 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                        @click="$store.theme.toggle()">
                        <svg class="hidden dark:block" width="20" height="20" viewBox="0 0 20 20" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M9.99998 1.5415C10.4142 1.5415 10.75 1.87729 10.75 2.2915V3.5415C10.75 3.95572 10.4142 4.2915 9.99998 4.2915C9.58577 4.2915 9.24998 3.95572 9.24998 3.5415V2.2915C9.24998 1.87729 9.58577 1.5415 9.99998 1.5415ZM10.0009 6.79327C8.22978 6.79327 6.79402 8.22904 6.79402 10.0001C6.79402 11.7712 8.22978 13.207 10.0009 13.207C11.772 13.207 13.2078 11.7712 13.2078 10.0001C13.2078 8.22904 11.772 6.79327 10.0009 6.79327ZM5.29402 10.0001C5.29402 7.40061 7.40135 5.29327 10.0009 5.29327C12.6004 5.29327 14.7078 7.40061 14.7078 10.0001C14.7078 12.5997 12.6004 14.707 10.0009 14.707C7.40135 14.707 5.29402 12.5997 5.29402 10.0001ZM15.9813 5.08035C16.2742 4.78746 16.2742 4.31258 15.9813 4.01969C15.6884 3.7268 15.2135 3.7268 14.9207 4.01969L14.0368 4.90357C13.7439 5.19647 13.7439 5.67134 14.0368 5.96423C14.3297 6.25713 14.8045 6.25713 15.0974 5.96423L15.9813 5.08035ZM18.4577 10.0001C18.4577 10.4143 18.1219 10.7501 17.7077 10.7501H16.4577C16.0435 10.7501 15.7077 10.4143 15.7077 10.0001C15.7077 9.58592 16.0435 9.25013 16.4577 9.25013H17.7077C18.1219 9.25013 18.4577 9.58592 18.4577 10.0001ZM14.9207 15.9806C15.2135 16.2735 15.6884 16.2735 15.9813 15.9806C16.2742 15.6877 16.2742 15.2128 15.9813 14.9199L15.0974 14.036C14.8045 13.7431 14.3297 13.7431 14.0368 14.036C13.7439 14.3289 13.7439 14.8038 14.0368 15.0967L14.9207 15.9806ZM9.99998 15.7088C10.4142 15.7088 10.75 16.0445 10.75 16.4588V17.7088C10.75 18.123 10.4142 18.4588 9.99998 18.4588C9.58577 18.4588 9.24998 18.123 9.24998 17.7088V16.4588C9.24998 16.0445 9.58577 15.7088 9.99998 15.7088ZM5.96356 15.0972C6.25646 14.8043 6.25646 14.3295 5.96356 14.0366C5.67067 13.7437 5.1958 13.7437 4.9029 14.0366L4.01902 14.9204C3.72613 15.2133 3.72613 15.6882 4.01902 15.9811C4.31191 16.274 4.78679 16.274 5.07968 15.9811L5.96356 15.0972ZM4.29224 10.0001C4.29224 10.4143 3.95645 10.7501 3.54224 10.7501H2.29224C1.87802 10.7501 1.54224 10.4143 1.54224 10.0001C1.54224 9.58592 1.87802 9.25013 2.29224 9.25013H3.54224C3.95645 9.25013 4.29224 9.58592 4.29224 10.0001ZM4.9029 5.9637C5.1958 6.25659 5.67067 6.25659 5.96356 5.9637C6.25646 5.6708 6.25646 5.19593 5.96356 4.90303L5.07968 4.01915C4.78679 3.72626 4.31191 3.72626 4.01902 4.01915C3.72613 4.31204 3.72613 4.78692 4.01902 5.07981L4.9029 5.9637Z"
                                  fill="currentColor" />
                        </svg>
                        <svg class="dark:hidden" width="20" height="20" viewBox="0 0 20 20" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17.4547 11.97L18.1799 12.1611C18.265 11.8383 18.1265 11.4982 17.8401 11.3266C17.5538 11.1551 17.1885 11.1934 16.944 11.4207L17.4547 11.97ZM8.0306 2.5459L8.57989 3.05657C8.80718 2.81209 8.84554 2.44682 8.67398 2.16046C8.50243 1.8741 8.16227 1.73559 7.83948 1.82066L8.0306 2.5459ZM12.9154 13.0035C9.64678 13.0035 6.99707 10.3538 6.99707 7.08524H5.49707C5.49707 11.1823 8.81835 14.5035 12.9154 14.5035V13.0035ZM16.944 11.4207C15.8869 12.4035 14.4721 13.0035 12.9154 13.0035V14.5035C14.8657 14.5035 16.6418 13.7499 17.9654 12.5193L16.944 11.4207ZM16.7295 11.7789C15.9437 14.7607 13.2277 16.9586 10.0003 16.9586V18.4586C13.9257 18.4586 17.2249 15.7853 18.1799 12.1611L16.7295 11.7789ZM10.0003 16.9586C6.15734 16.9586 3.04199 13.8433 3.04199 10.0003H1.54199C1.54199 14.6717 5.32892 18.4586 10.0003 18.4586V16.9586ZM3.04199 10.0003C3.04199 6.77289 5.23988 4.05695 8.22173 3.27114L7.83948 1.82066C4.21532 2.77574 1.54199 6.07486 1.54199 10.0003H3.04199ZM6.99707 7.08524C6.99707 5.52854 7.5971 4.11366 8.57989 3.05657L7.48132 2.03522C6.25073 3.35885 5.49707 5.13487 5.49707 7.08524H6.99707Z"
                                fill="currentColor" />
                        </svg>
                    </button>


                    <!-- Sign In Dropdown -->
                    <div class="relative" x-data="{ dropdownOpen: false }" @click.away="dropdownOpen = false">
                        <button @click="dropdownOpen = !dropdownOpen"
                                class="px-4 md:px-5 py-2 md:py-2.5 text-gray-700 dark:text-gray-300 hover:text-brand-500 dark:hover:text-brand-400 font-medium transition-all duration-300 flex items-center space-x-2 {{ $isRTL ? 'space-x-reverse' : '' }}">
                            <span class="text-sm md:text-base">{{ translate('get_started') }}</span>
                        <svg class="w-4 h-4 md:w-5 md:h-5 transition-transform duration-300 text-gray-700 dark:text-gray-300" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        </button>
                        <div x-show="dropdownOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95 translate-y-[-10px]"
                             x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 transform scale-95 translate-y-[-10px]"
                             class="absolute {{ $isRTL ? 'left-0' : 'right-0' }} mt-2 w-56 rounded-lg border border-gray-200 bg-white dark:bg-gray-800 dark:border-gray-700 shadow-xl z-50"
                             style="display: none;">
                            <div class="py-2">
                    <a href="{{ route('patient.login') }}"
                                   class="flex items-center space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-gray-700 transition-colors">
                                    <svg class="w-6 h-6 text-brand-500 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span class="font-medium">{{ translate('sign_in_as_patient') }}</span>
                                </a>
                                <a href="{{ route('admin.login') }}"
                                   class="flex items-center space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-brand-50 dark:hover:bg-gray-700 transition-colors">
                                    <svg class="w-6 h-6 text-brand-500 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span class="font-medium">{{ translate('admin_login') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>



                    <!-- Mobile Menu Button (Get Started) -->
                    <a href="{{ route('patient.register') }}"
                       class="lg:hidden px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white rounded-lg font-semibold text-sm transition-all duration-300 transform hover:scale-105 shadow-lg">
                        {{ translate('get_started') }}
                    </a>
                </div>
            </div>

            <!-- Mobile Menu (Additional Actions) -->
            <div x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-4"
                 class="lg:hidden py-4 border-t border-gray-200 dark:border-gray-700"
                 style="display: none;">
                <div class="flex flex-col space-y-2">
                    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('patient.register') }}"
                           class="block px-4 py-2 bg-brand-500 text-white rounded-lg text-center font-semibold">
                            {{ translate('get_started') }}
                    </a>
                </div>
            </div>
        </div>
    </nav>
    </header>

    <!-- Hero Section: خلفية متدرجة في الفاتح، داكنة في الداكن -->
    <section id="home" class="relative overflow-hidden bg-brand-600 bg-gradient-to-br from-brand-600 to-brand-700 dark:bg-gray-900 dark:from-gray-900 dark:to-brand-950 hero-theme-bg">
        <div class="absolute inset-0 opacity-30 dark:opacity-20 bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.35)_0px,transparent_55%)] dark:bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.08)_0px,transparent_55%)]"></div>
        <div class="absolute inset-0 opacity-20 dark:opacity-15 bg-[radial-gradient(circle_at_80%_10%,rgba(255,255,255,0.25)_0px,transparent_60%)] dark:bg-[radial-gradient(circle_at_80%_10%,rgba(255,255,255,0.06)_0px,transparent_60%)]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 md:py-28 lg:py-36">
            <div class="flex flex-col lg:flex-row {{ $isRTL ? 'lg:flex-row-reverse' : '' }} items-center gap-10">
                <div class="{{ $isRTL ? 'text-right' : 'text-left' }} w-full lg:w-1/2 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 {{ $isRTL ? 'flex-row-reverse' : '' }} rounded-full bg-white/15 border border-white/25 px-4 py-2 text-sm font-medium text-white/90 shadow-lg">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/10">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <span>{{ translate('welcome_hero_badge') }}</span>
                    </div>

                    <h1 class="mt-6 text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                        {{ translate('welcome_hero_title') }}
                    </h1>

                    <p class="mt-4 text-base sm:text-lg md:text-xl text-white/80 max-w-2xl leading-relaxed">
                        {{ translate('platform_tagline') }}
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row {{ $isRTL ? 'sm:flex-row-reverse' : '' }} items-stretch gap-3 sm:gap-4">
                        <a href="{{ route('patient.register') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:py-4 bg-brand-500 hover:bg-brand-600 text-white rounded-2xl font-semibold shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                            <span>{{ translate('get_started') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>

                        <a href="{{ route('patient.foods.index') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 sm:py-4 bg-white/10 hover:bg-white/15 border border-white/20 text-white rounded-2xl font-semibold transition-all duration-300 transform hover:-translate-y-0.5">
                            <span>{{ translate('browse_foods') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </a>
                    </div>

                    <div class="mt-6 text-sm sm:text-base text-white/75">
                        {{ translate('or') }}<a href="{{ route('patient.articles.index') }}" class="font-semibold text-white hover:text-white/90 underline decoration-white/40 underline-offset-4 transition-colors">{{ translate('read_articles') }}</a>
                    </div>
                </div>

                <div class="w-full lg:w-1/2 animate-fade-in-up delay-100">
                    <div class="relative rounded-2xl shadow-lg bg-white/10 border border-white/20 p-6 sm:p-8 overflow-hidden">
                        <div class="absolute -top-16 -right-16 w-56 h-56 rounded-full bg-brand-400/20 blur-2xl"></div>
                        <div class="absolute -bottom-20 -left-20 w-56 h-56 rounded-full bg-brand-400/20 blur-2xl"></div>

                        <div class="relative flex flex-col gap-6">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 inline-flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-white font-semibold">{{ translate('smart_suggestions') }}</p>
                                        <p class="text-white/70 text-sm">{{ translate('food_tips_articles') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-white/5 border border-white/10 p-4 sm:p-6">
                                <!-- Simple illustrative SVG (no external assets) -->
                                <svg class="w-full h-auto" viewBox="0 0 520 340" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="illustration">
                                    <path d="M82 252C82 199 124 157 177 157H239C265 157 287 135 287 109V92" stroke="rgba(255,255,255,0.55)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M287 92C287 52 319 20 359 20H424C458 20 486 48 486 82V100" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>
                                    <rect x="68" y="184" width="160" height="130" rx="24" fill="rgba(255,255,255,0.08)" stroke="rgba(255,255,255,0.18)" stroke-width="2"/>
                                    <rect x="248" y="92" width="204" height="222" rx="26" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.16)" stroke-width="2"/>
                                    <circle cx="132" cy="222" r="28" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.22)" stroke-width="2"/>
                                    <path d="M118 224c7 10 18 10 28 0" stroke="rgba(255,255,255,0.6)" stroke-width="4" stroke-linecap="round"/>
                                    <path d="M292 140h120" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M292 175h90" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M292 210h110" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M292 245h76" stroke="rgba(255,255,255,0.35)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M410 110l22 22" stroke="rgba(255,255,255,0.45)" stroke-width="6" stroke-linecap="round"/>
                                    <path d="M432 110l-22 22" stroke="rgba(255,255,255,0.45)" stroke-width="6" stroke-linecap="round"/>
                                </svg>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                                    <p class="text-white font-bold">{{ translate('tracking_label') }}</p>
                                    <p class="text-white/70 text-sm">{{ translate('easy_and_clear') }}</p>
                                </div>
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                                    <p class="text-white font-bold">{{ translate('foods') }}</p>
                                    <p class="text-white/70 text-sm">{{ translate('suggested_for_you') }}</p>
                                </div>
                                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                                    <p class="text-white font-bold">{{ translate('articles') }}</p>
                                    <p class="text-white/70 text-sm">{{ translate('reliable_label') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="mt-7 py-16 sm:py-20 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16 md:mb-20">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-3 animate-fade-in-up px-2">
                    {{ translate('what_does_system_offer') }}
                </h2>
                <p class="text-base sm:text-lg text-gray-600 dark:text-white/70 max-w-2xl mx-auto animate-fade-in-up delay-100 px-4">
                    {{ translate('welcome_features_intro') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 md:gap-8">
                <!-- Feature 1 -->
                <div class="group rounded-2xl p-6 bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg shadow-gray-900/5 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <div class="w-14 h-14 rounded-2xl bg-brand-500/10 dark:bg-brand-400/10 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">{{ translate('feature_health_tracking_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-white/70">{{ translate('feature_health_tracking_description') }}</p>
                </div>

                <!-- Feature 2 -->
                <div class="group rounded-2xl p-6 bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg shadow-gray-900/5 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <div class="w-14 h-14 rounded-2xl bg-amber-500/10 dark:bg-amber-400/10 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-amber-600 dark:text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">{{ translate('feature_alerts_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-white/70">{{ translate('feature_alerts_description') }}</p>
                </div>

                <!-- Feature 3 -->
                <div class="group rounded-2xl p-6 bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg shadow-gray-900/5 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <div class="w-14 h-14 rounded-2xl bg-green-500/10 dark:bg-green-400/10 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">{{ translate('feature_food_guide_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-white/70">{{ translate('feature_food_guide_description') }}</p>
                </div>

                <!-- Feature 4 -->
                <div class="group rounded-2xl p-6 bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg shadow-gray-900/5 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-xl">
                    <div class="w-14 h-14 rounded-2xl bg-violet-500/10 dark:bg-violet-400/10 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7 text-violet-600 dark:text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">{{ translate('feature_articles_title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-white/70">{{ translate('feature_articles_description') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Preview Section -->
    <section id="preview" class="py-16 sm:py-20 bg-gray-50 dark:bg-gray-900/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="max-w-xl">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">{{ translate('quick_glance') }}</h2>
                    <p class="mt-3 text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('preview_section_description') }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 {{ $isRTL ? 'sm:flex-row-reverse' : '' }}">
                    <a href="{{ route('patient.foods.index') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-2xl font-semibold bg-brand-500 hover:bg-brand-600 text-white shadow-lg transition-all duration-300">
                        {{ translate('foods') }}
                    </a>
                    <a href="{{ route('patient.articles.index') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-2xl font-semibold bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 text-gray-800 dark:text-white hover:bg-white/70 dark:hover:bg-white/10 transition-all duration-300">
                        {{ translate('articles') }}
                    </a>
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <!-- Foods preview -->
                <div class="rounded-2xl bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="w-11 h-11 rounded-2xl bg-brand-500/10 dark:bg-brand-400/10 flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ translate('suggested_foods') }}</p>
                                <p class="text-sm text-gray-600 dark:text-white/70">{{ translate('small_cards_preview') }}</p>
                            </div>
                        </div>

                        <a href="{{ route('patient.foods.index') }}" class="text-sm font-semibold text-brand-600 dark:text-brand-400 hover:underline underline-offset-4 transition-colors">
                            {{ translate('view_more') }}
                        </a>
                    </div>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php $foodPreviewKeys = ['sample_food_1', 'sample_food_2', 'sample_food_3', 'sample_food_4']; @endphp
                        @foreach($foodPreviewKeys as $key)
                            <a href="{{ route('patient.foods.index') }}" class="group rounded-2xl border border-gray-200/70 dark:border-white/10 bg-gray-50/50 dark:bg-white/5 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 h-10 rounded-2xl bg-brand-500/10 dark:bg-brand-400/10 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                            </svg>
                                        </span>
                                        <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ translate($key) }}</p>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-gray-600 dark:text-white/70">{{ translate('fits_your_plan') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Articles preview -->
                <div class="rounded-2xl bg-white dark:bg-white/5 border border-gray-200/70 dark:border-white/10 shadow-lg p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="w-11 h-11 rounded-2xl bg-violet-500/10 dark:bg-violet-400/10 flex items-center justify-center">
                                <svg class="w-6 h-6 text-violet-600 dark:text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ translate('featured_articles') }}</p>
                                <p class="text-sm text-gray-600 dark:text-white/70">{{ translate('quick_read') }}</p>
                            </div>
                        </div>

                        <a href="{{ route('patient.articles.index') }}" class="text-sm font-semibold text-brand-600 dark:text-brand-400 hover:underline underline-offset-4 transition-colors">
                            {{ translate('view_more') }}
                        </a>
                    </div>

                    <div class="mt-5 space-y-3">
                        @php $articlePreviewKeys = ['sample_article_1', 'sample_article_2', 'sample_article_3']; @endphp
                        @foreach($articlePreviewKeys as $key)
                            <a href="{{ route('patient.articles.index') }}"
                               class="group flex items-start justify-between gap-4 rounded-2xl border border-gray-200/70 dark:border-white/10 bg-gray-50/50 dark:bg-white/5 p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white text-sm leading-relaxed group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
                                        {{ translate($key) }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-600 dark:text-white/70">{{ translate('read_time_minutes') }}</p>
                                </div>
                                <svg class="w-5 h-5 text-brand-600 dark:text-brand-400 transform {{ $isRTL ? 'rotate-180' : '' }} transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="mt-7 py-16 sm:py-20 md:py-24 lg:py-28 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 sm:mb-16 md:mb-20">
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-3 sm:mb-4 px-2">
                    {{ translate('how_it_works') }}
                </h2>
                <p class="text-base sm:text-lg md:text-xl text-gray-600 dark:text-white/70 max-w-2xl mx-auto px-4">
                    {{ translate('how_it_works_description') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 md:gap-10">
                <!-- Step 1 -->
                <div class="text-center group animate-fade-in-up delay-100">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 bg-gradient-to-br from-brand-500 to-brand-600 rounded-full flex items-center justify-center mx-auto text-3xl sm:text-4xl font-bold text-white shadow-xl group-hover:scale-110 transition-transform duration-300">
                            1
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 sm:mb-4">
                        {{ translate('step_register_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('step_register_description') }}
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center group animate-fade-in-up delay-200">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 bg-gradient-to-br from-brand-500 to-brand-600 rounded-full flex items-center justify-center mx-auto text-3xl sm:text-4xl font-bold text-white shadow-xl group-hover:scale-110 transition-transform duration-300">
                            2
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 sm:mb-4">
                        {{ translate('step_enter_readings_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('step_enter_readings_description') }}
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center group animate-fade-in-up delay-300">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 bg-gradient-to-br from-amber-500 to-amber-600 rounded-full flex items-center justify-center mx-auto text-3xl sm:text-4xl font-bold text-white shadow-xl group-hover:scale-110 transition-transform duration-300">
                            3
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 sm:mb-4">
                        {{ translate('step_get_tips_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('step_get_tips_description') }}
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center group animate-fade-in-up delay-400">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 md:w-28 md:h-28 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto text-3xl sm:text-4xl font-bold text-white shadow-xl group-hover:scale-110 transition-transform duration-300">
                            4
                        </div>
                    </div>
                    <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 sm:mb-4">
                        {{ translate('step_healthy_living_title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('step_healthy_living_description') }}
                    </p>
                </div>
            </div>
        </div>
    </section>


    <!-- About Section -->
    <section id="about" class="mt-7 py-16 sm:py-20 md:py-24 lg:py-28 bg-white dark:bg-gray-900">
        <div class=" mt-7 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 lg:gap-16 items-center">
                <div class="animate-slide-in-left">
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-6">
                        {{ translate('about_platform_title') }}
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-white/70 mb-6 leading-relaxed">
                        {{ translate('about_platform_description') }}
                    </p>
                    <p class="text-lg text-gray-600 dark:text-white/70 mb-8 leading-relaxed">
                        {{ translate('about_platform_mission') }}
                    </p>
                    <div class="space-y-4">

                        <div class="flex items-center space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} animate-fade-in-up delay-100">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <span style="margin: 10px;" class="text-gray-900 dark:text-white font-medium text-lg">{{ translate('benefit_transparency') }}</span>
                        </div>

                        <div class="flex items-center space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} animate-fade-in-up delay-200">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span style="margin: 10px;" class="text-gray-900 dark:text-white font-medium text-lg">{{ translate('benefit_efficiency') }}</span>
                        </div>

                        <div class="flex items-center space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} animate-fade-in-up delay-300">

                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>

                            <span style="margin: 10px;" class="text-gray-900 dark:text-white font-medium text-lg">{{ translate('benefit_security') }}</span>
                        </div>
                    </div>
                </div>
                <div class="animate-slide-in-right mt-7">
                    <div class="bg-gradient-to-br from-brand-700 via-brand-800 to-gray-900 rounded-3xl p-8 md:p-12 text-white shadow-2xl transform hover:scale-105 transition-transform duration-300">
                        <h3 class="text-3xl sm:text-4xl md:text-5xl font-bold text-white mb-6">
                            {{ translate('platform_statistics') }}
                        </h3>



                        <div class="space-y-6">
                            <div class="rounded-xl border border-white/10 bg-white/12 backdrop-blur-sm p-6">
                                <div class="mb-2 text-5xl font-bold text-white">{{ number_format($stats['patients_count'] ?? 0) }}</div>
                                <div class="text-lg text-white/80">{{ translate('stat_patients_label') }}</div>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-white/12 backdrop-blur-sm p-6">
                                <div class="mb-2 text-5xl font-bold text-white">{{ number_format($stats['articles_count'] ?? 0) }}</div>
                                <div class="text-lg text-white/80">{{ translate('stat_articles_label') }}</div>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-white/12 backdrop-blur-sm p-6">
                                <div class="mb-2 text-5xl font-bold text-white">{{ number_format($stats['readings_count'] ?? 0) }}</div>
                                <div class="text-lg text-white/80">{{ translate('stat_readings_label') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section: ألوان تلقائية حسب الثيم -->
    <section class="cta-theme-bg mt-7 py-16 sm:py-20 md:py-24 lg:py-28 relative overflow-hidden bg-brand-600 bg-gradient-to-r from-brand-600 to-brand-700 dark:bg-gray-900 dark:from-gray-900 dark:to-gray-900">
        <div class="absolute inset-0 opacity-30 dark:opacity-25 bg-[radial-gradient(circle_at_20%_20%,rgba(59,130,246,0.45)_0px,transparent_55%)] dark:bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.12)_0px,transparent_55%)]"></div>
        <div class="absolute inset-0 opacity-20 dark:opacity-20 bg-[radial-gradient(circle_at_80%_10%,rgba(124,58,237,0.35)_0px,transparent_60%)] dark:bg-[radial-gradient(circle_at_80%_10%,rgba(255,255,255,0.08)_0px,transparent_60%)]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-4 sm:mb-6 animate-fade-in-up px-2">
                {{ translate('cta_heading') }}
            </h2>

            <p class="text-base sm:text-lg md:text-xl text-white/80 mb-8 sm:mb-10 max-w-2xl mx-auto animate-fade-in-up delay-100 px-4">
                {{ translate('cta_subtitle') }}
            </p>

            <div class="flex flex-col sm:flex-row {{ $isRTL ? 'sm:flex-row-reverse' : '' }} items-stretch justify-center gap-3 sm:gap-4 animate-fade-in-up delay-200 px-4">
                <a href="{{ route('patient.register') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-3.5 sm:py-4 bg-brand-500 hover:bg-brand-600 text-white rounded-2xl font-semibold text-base sm:text-lg shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <span>{{ translate('create_account') }}</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>

                <a href="{{ route('patient.login') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center px-6 sm:px-8 py-3.5 sm:py-4 bg-white/10 hover:bg-white/15 border border-white/20 text-white rounded-2xl font-semibold text-base sm:text-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <span>{{ translate('sign_in') }}</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-50 dark:bg-gray-900 border-t border-gray-200/70 dark:border-gray-800 py-10 sm:py-12 md:py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-10">
                <div class="max-w-md">
                    <div class="flex items-center gap-3 {{ $isRTL ? 'flex-row-reverse' : '' }} mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-brand-50 to-brand-100 dark:from-gray-300 dark:to-gray-500 rounded-lg flex items-center justify-center">
                            @if(file_exists(public_path('images/logo/logo-icon.png')))
                                <img src="/images/logo/logo-icon.png" alt="Logo" class="w-8 h-8" />
                            @else
                                <svg class="w-6 h-6 text-white dark:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            @endif
                        </div>
                        <span class="font-bold text-xl text-gray-900 dark:text-white">{{ setting('platform_name', translate('platform_name')) }}</span>
                    </div>
                    <p class="text-gray-600 dark:text-white/70 leading-relaxed">
                        {{ translate('footer_company_description') }}
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-x-6 gap-y-4 w-full md:w-auto">
                    <div class="space-y-3">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ translate('footer_links') }}</p>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('home') }}</a></li>
                            <li><a href="#features" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('features_section_title') }}</a></li>
                            <li><a href="{{ route('patient.foods.index') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('foods') }}</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ translate('for_visitors') }}</div>
                        <ul class="space-y-2">
                            <li><a href="{{ route('patient.articles.index') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('articles') }}</a></li>
                            <li><a href="{{ route('patient.login') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('sign_in') }}</a></li>
                            <li><a href="{{ route('patient.register') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('create_account') }}</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ translate('for_admin') }}</div>
                        <ul class="space-y-2">
                            <li><a href="{{ route('admin.login') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ translate('admin_login') }}</a></li>
                        </ul>
                    </div>

                    <div class="space-y-3">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ translate('contact_us') ?: 'Contact us' }}</p>
                        <ul class="space-y-2">
                            @if(setting('platform_email'))
                                <li class="flex items-center gap-2 {{ $isRTL ? 'flex-row-reverse' : '' }}">
                                    <svg class="w-4 h-4 text-brand-500 dark:text-brand-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    <a href="mailto:{{ setting('platform_email') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ setting('platform_email') }}</a>
                                </li>
                            @endif
                            @if(setting('contact_phone'))
                                <li class="flex items-center gap-2 {{ $isRTL ? 'flex-row-reverse' : '' }}">
                                    <svg class="w-4 h-4 text-brand-500 dark:text-brand-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    <a href="tel:{{ setting('contact_phone') }}" class="text-sm text-gray-600 dark:text-white/70 hover:text-brand-600 dark:hover:text-brand-400 transition-colors">{{ setting('contact_phone') }}</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-gray-200/70 dark:border-gray-800 text-center text-sm text-gray-600 dark:text-gray-400">
                &copy; {{ date('Y') }} {{ setting('platform_name', translate('platform_name')) }}. {{ translate('all_rights_reserved') }}.
            </div>
        </div>
    </footer>
</body>
</html>
