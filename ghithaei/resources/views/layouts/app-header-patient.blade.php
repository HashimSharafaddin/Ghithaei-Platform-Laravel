<header
    class="sticky top-0 z-40 w-full border-b border-gray-200 bg-white/95 backdrop-blur dark:border-gray-800 dark:bg-gray-900/95"
    x-data="{
        isApplicationMenuOpen: false,
        toggleApplicationMenu() {
            this.isApplicationMenuOpen = !this.isApplicationMenuOpen;
        }
    }">
    @php
        $isRTL = app()->getLocale() === 'ar';
    @endphp
    <div class="mx-auto flex max-w-(--breakpoint-2xl) items-center justify-between gap-3 px-3 py-2 sm:px-4 sm:py-3 lg:px-6">
        <!-- Logo + title -->
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('patient.dashboard') }}" class="shrink-0 inline-block max-w-[140px]">
                <img class="dark:hidden max-w-[140px] max-h-[36px] w-[140px] h-[36px] object-contain block"
                     src="/images/logo/logo.png" alt="Logo" width="140" height="36" />
                <img class="hidden dark:block max-w-[140px] max-h-[36px] w-[140px] h-[36px] object-contain block"
                     src="/images/logo/logo-dark.png" alt="Logo" width="140" height="36" />
            </a>
            <div class="hidden sm:flex flex-col">


            </div>
        </div>

        <!-- Patient navbar -->
            @php
                $isDashboard = request()->routeIs('patient.dashboard');
                $isReadings = request()->routeIs('patient.readings.*');
                $isFoods = request()->routeIs('patient.foods.*');
                $isArticles = request()->routeIs('patient.articles.*');
                $isTips = request()->routeIs('patient.tips.*');
            @endphp
            <nav class="hidden items-center justify-center text-xs sm:flex sm:text-sm">
                <div class="flex items-center space-x-2 sm:space-x-3 {{ $isRTL ? 'space-x-reverse' : '' }} overflow-x-auto scrollbar-hide pb-1">
                    <a href="{{ route('patient.dashboard') }}"
                       aria-current="{{ $isDashboard ? 'page' : 'false' }}"
                       class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium whitespace-nowrap transform hover:scale-105 {{ $isDashboard ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ translate('dashboard') ?: 'Dashboard' }}
                    </a>
                    <a href="{{ route('patient.readings.index') }}"
                       aria-current="{{ $isReadings ? 'page' : 'false' }}"
                       class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium whitespace-nowrap transform hover:scale-105 {{ $isReadings ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ translate('health_readings') ?: 'Health Readings' }}
                    </a>
                    <a href="{{ route('patient.foods.index') }}"
                       aria-current="{{ $isFoods ? 'page' : 'false' }}"
                       class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium whitespace-nowrap transform hover:scale-105 {{ $isFoods ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ translate('food_guide') ?: 'Food Guide' }}
                    </a>
                    <a href="{{ route('patient.articles.index') }}"
                       aria-current="{{ $isArticles ? 'page' : 'false' }}"
                       class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium whitespace-nowrap transform hover:scale-105 {{ $isArticles ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ translate('health_articles') ?: 'Health Articles' }}
                    </a>
                    <a href="{{ route('patient.tips.index') }}"
                       aria-current="{{ $isTips ? 'page' : 'false' }}"
                       class="px-3 sm:px-4 md:px-5 py-2 sm:py-2.5 rounded-lg transition-all duration-300 font-medium whitespace-nowrap transform hover:scale-105 {{ $isTips ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ translate('health_tips') ?: 'Health Tips' }}
                    </a>
                </div>
            </nav>

            <!-- Mobile compact nav (welcome-like pills) -->
            <nav class="flex flex-1 items-center justify-center space-x-2 {{ $isRTL ? 'space-x-reverse' : '' }} overflow-x-auto scrollbar-hide sm:hidden pb-1">
                <a href="{{ route('patient.dashboard') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-300 font-medium text-[11px] whitespace-nowrap transform hover:scale-105 {{ $isDashboard ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    {{ translate('dashboard') ?: 'Dashboard' }}
                </a>
                <a href="{{ route('patient.readings.index') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-300 font-medium text-[11px] whitespace-nowrap transform hover:scale-105 {{ $isReadings ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    {{ translate('readings_short') ?: 'Readings' }}
                </a>
                <a href="{{ route('patient.foods.index') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-300 font-medium text-[11px] whitespace-nowrap transform hover:scale-105 {{ $isFoods ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    {{ translate('foods') ?: 'Foods' }}
                </a>
                <a href="{{ route('patient.articles.index') }}"
                   class="px-3 py-2 rounded-lg transition-all duration-300 font-medium text-[11px] whitespace-nowrap transform hover:scale-105 {{ $isArticles ? 'bg-brand-500 text-white shadow-lg' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    {{ translate('articles') ?: 'Articles' }}
                </a>
            </nav>

        <div class="flex items-center gap-2 2xsm:gap-3">



            <x-header.notification-dropdown />




            @php
            $patient = auth('patient')->user();
            $userName = $patient?->name ?? '';
            $userEmail = $patient?->email ?? '';
            $userAvatar = null;
            $profileRoute = route('patient.profile.edit');
            $logoutRoute = route('patient.logout');
            @endphp
            <x-header.user-dropdown
                :userName="$userName"
                :userEmail="$userEmail"
                :userAvatar="$userAvatar"
                :profileRoute="$profileRoute"
                :logoutRoute="$logoutRoute"
            />
        </div>

    </div>
</header>

