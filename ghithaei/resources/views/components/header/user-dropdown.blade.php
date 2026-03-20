@php
    $isRTL = app()->getLocale() === 'ar';
    $avatarMargin = $isRTL ? 'ml-3' : 'mr-3';
    $nameMargin = $isRTL ? 'ml-1' : 'mr-1';

    // Fallback routes if not explicitly passed (e.g. patient header)
    if (!isset($profileRoute) || empty($profileRoute)) {
        if (auth('patient')->check()) {
            $profileRoute = route('patient.profile.edit');
        }
    }
@endphp
<div class="relative" x-data="{
    dropdownOpen: false,
    dropdownTop: 0,
    dropdownLeft: 0,
    dropdownRight: null,
    useRight: false,
    dropdownWidth: 260,
    syncPosition() {
        if (!this.$refs.trigger) return;
        const rect = this.$refs.trigger.getBoundingClientRect();
        const width = this.dropdownWidth || 260;
        const pad = 8;
        const isRTL = document.documentElement.getAttribute('dir') === 'rtl';
        if (isRTL) {
            this.useRight = false;
            let left = rect.left;
            left = Math.max(pad, Math.min(left, window.innerWidth - width - pad));
            this.dropdownLeft = left;
            this.dropdownRight = null;
        } else {
            this.useRight = true;
            let right = window.innerWidth - rect.right;
            right = Math.min(right, window.innerWidth - width - pad);
            this.dropdownRight = Math.max(pad, right);
            this.dropdownLeft = null;
        }
        this.dropdownTop = rect.bottom + 8;
    },
    toggleDropdown() {
        this.dropdownOpen = !this.dropdownOpen;
        if (this.dropdownOpen) {
            this.$nextTick(() => this.syncPosition());
        }
    },
    closeDropdown() {
        this.dropdownOpen = false;
    }
}" @click.away="closeDropdown()">
    <!-- User Button -->
    <button
        class="flex items-center text-gray-700 dark:text-gray-400"
        @click.prevent="toggleDropdown()"
        type="button"
        x-ref="trigger"
    >
        <span class="{{ $avatarMargin }} overflow-hidden rounded-full h-11 w-11 flex items-center justify-center bg-gray-100 dark:bg-gray-800">
            @if($userAvatar)
                <img src="{{ $userAvatar }}" alt="User" class="w-full h-full object-cover" />
            @else
                <!-- User Icon SVG (for Admin) -->
                <svg class="w-6 h-6 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            @endif
        </span>

       <span class="block {{ $nameMargin }} font-medium text-theme-sm">{{ $userName }}</span>

        <!-- Chevron Icon -->
        <svg
            class="w-5 h-5 transition-transform duration-200"
            :class="{ 'rotate-180': dropdownOpen }"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Dropdown Start -->
    <div
        x-show="dropdownOpen"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="fixed flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark z-50"
        x-bind:style="useRight ? { top: dropdownTop + 'px', right: dropdownRight + 'px', left: 'auto' } : { top: dropdownTop + 'px', left: dropdownLeft + 'px', right: 'auto' }"
    >
        <!-- User Info -->
        <div>
            <span class="block font-medium text-gray-700 text-theme-sm dark:text-gray-400">{{ $userName }}</span>
            <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">{{ $userEmail }}</span>
        </div>

        <!-- Menu Items -->
        <ul class="flex flex-col gap-1 pt-4 pb-3 border-b border-gray-200 dark:border-gray-800">
            <li>
                <a
                    href="{{ $profileRoute }}"
                    class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                >
                    <span class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5ZM17.0246 18.8566V18.8455C17.0246 16.7744 15.3457 15.0955 13.2746 15.0955H10.7246C8.65354 15.0955 6.97461 16.7744 6.97461 18.8455V18.856C8.38223 19.8895 10.1198 20.5 12 20.5C13.8798 20.5 15.6171 19.8898 17.0246 18.8566ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM11.9991 7.25C10.8847 7.25 9.98126 8.15342 9.98126 9.26784C9.98126 10.3823 10.8847 11.2857 11.9991 11.2857C13.1135 11.2857 14.0169 10.3823 14.0169 9.26784C14.0169 8.15342 13.1135 7.25 11.9991 7.25ZM8.48126 9.26784C8.48126 7.32499 10.0563 5.75 11.9991 5.75C13.9419 5.75 15.5169 7.32499 15.5169 9.26784C15.5169 11.2107 13.9419 12.7857 11.9991 12.7857C10.0563 12.7857 8.48126 11.2107 8.48126 9.26784Z"
                                fill="currentColor"
                            />
                        </svg>
                    </span>
                    {{ translate('edit_profile') }}
                </a>
            </li>

            <li>
                <div class="flex items-center gap-2 2xsm:gap-3 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                    <x-header.language-switcher />


                    <span class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300">
                       {{ translate('change_language') }}
                    </span>

                </div>
            </li>


            <li>

                <!-- Theme Toggle Button -->
                <div class="gap-2 2xsm:gap-3 flex items-center  font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">


                <button
                    class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-dark-900 h-11 w-11 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                    @click="$store.theme.toggle()">
                    {{-- Moon icon in dark mode --}}
                    <svg class="hidden dark:block" width="20" height="20" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M21 12.79C20.293 13.017 19.544 13.143 18.769 13.143C13.807 13.143 9.785 9.121 9.785 4.159C9.785 3.384 9.911 2.635 10.138 1.928C6.48 2.992 4 6.366 4 10.214C4 15.176 8.022 19.198 12.984 19.198C16.832 19.198 20.206 16.718 21 12.79Z" />
                    </svg>
                    {{-- Sun icon in light mode --}}
                    <svg class="dark:hidden" width="20" height="20" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                              d="M12 3V5.5M12 18.5V21M4.22 4.22L5.88 5.88M18.12 18.12L19.78 19.78M3 12H5.5M18.5 12H21M4.22 19.78L5.88 18.12M18.12 5.88L19.78 4.22"/>
                    </svg>
                </button>

                    <button @click="$store.theme.toggle()">


                        <span class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300">
                            {{ translate('change_theme') ?: 'Change Theme' }}
                        </span>


                    </button>


                </div>
            </li>





        </ul>

        <!-- Sign Out -->
        <form method="POST" action="{{ $logoutRoute }}" class="mt-3">
            @csrf
            <button
                type="submit"
                class="flex items-center w-full gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                @click="closeDropdown()"
            >
                <span class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </span>
                {{ translate('sign_out') }}
            </button>
        </form>
    </div>
    <!-- Dropdown End -->
</div>
