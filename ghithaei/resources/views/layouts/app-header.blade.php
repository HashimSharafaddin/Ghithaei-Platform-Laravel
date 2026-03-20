<header class="app-header-shell sticky top-0 flex w-full z-99999 xl:border-b bg-white/80 backdrop-blur border-b border-gray-200 dark:border-gray-800 dark:bg-gray-900/80"
        x-data="{
               isApplicationMenuOpen: false,
               toggleApplicationMenu() {
                   this.isApplicationMenuOpen = !this.isApplicationMenuOpen;
                }
            }">
            <div class="flex flex-col items-center justify-between grow xl:flex-row xl:px-6">
                <div class="flex items-center justify-between w-full gap-2 px-3 py-3 border-b border-gray-200 dark:border-gray-800 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 lg:py-4 ">

                    <!-- Desktop Sidebar Toggle Button (visible on xl and up) -->
                    <button
                        class="hidden xl:flex items-center justify-center w-10 h-10 text-gray-500 border border-gray-200 rounded-lg dark:border-gray-800 dark:text-gray-400 lg:h-11 lg:w-11"
                        :class="{ 'bg-gray-100 dark:bg-white/[0.03]': !$store.sidebar.isExpanded }"
                        @click="$store.sidebar.toggleExpanded()" aria-label="Toggle Sidebar">
                        <svg x-show="!$store.sidebar.isMobileOpen" width="16" height="12" viewBox="0 0 16 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0.583252 1C0.583252 0.585788 0.919038 0.25 1.33325 0.25H14.6666C15.0808 0.25 15.4166 0.585786 15.4166 1C15.4166 1.41421 15.0808 1.75 14.6666 1.75L1.33325 1.75C0.919038 1.75 0.583252 1.41422 0.583252 1ZM0.583252 11C0.583252 10.5858 0.919038 10.25 1.33325 10.25L14.6666 10.25C15.0808 10.25 15.4166 10.5858 15.4166 11C15.4166 11.4142 15.0808 11.75 14.6666 11.75L1.33325 11.75C0.919038 11.75 0.583252 11.4142 0.583252 11ZM1.33325 5.25C0.919038 5.25 0.583252 5.58579 0.583252 6C0.583252 6.41421 0.919038 6.75 1.33325 6.75L7.99992 6.75C8.41413 6.75 8.74992 6.41421 8.74992 6C8.74992 5.58579 8.41413 5.25 7.99992 5.25L1.33325 5.25Z"
                                fill="currentColor"></path>
                        </svg>
                        <svg x-show="$store.sidebar.isMobileOpen" class="fill-current" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M6.21967 7.28131C5.92678 6.98841 5.92678 6.51354 6.21967 6.22065C6.51256 5.92775 6.98744 5.92775 7.28033 6.22065L11.999 10.9393L16.7176 6.22078C17.0105 5.92789 17.4854 5.92788 17.7782 6.22078C18.0711 6.51367 18.0711 6.98855 17.7782 7.28144L13.0597 12L17.7782 16.7186C18.0711 17.0115 18.0711 17.4863 17.7782 17.7792C17.4854 18.0721 17.0105 18.0721 16.7176 17.7792L11.999 13.0607L7.28033 17.7794C6.98744 18.0722 6.51256 18.0722 6.21967 17.7794C5.92678 17.4865 5.92678 17.0116 6.21967 16.7187L10.9384 12L6.21967 7.28131Z"
                                fill="" />
                        </svg>
                    </button>

                    <!-- Mobile Menu Toggle Button (visible below xl) -->
                    <button
                        class="flex xl:hidden items-center justify-center w-10 h-10 text-gray-500 rounded-lg dark:text-gray-400 lg:h-11 lg:w-11"
                        :class="{ 'bg-gray-100 dark:bg-white/[0.03]': $store.sidebar.isMobileOpen }"
                        @click="$store.sidebar.toggleMobileOpen()" aria-label="Toggle Mobile Menu">
                        <svg x-show="!$store.sidebar.isMobileOpen" width="16" height="12" viewBox="0 0 16 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0.583252 1C0.583252 0.585788 0.919038 0.25 1.33325 0.25H14.6666C15.0808 0.25 15.4166 0.585786 15.4166 1C15.4166 1.41421 15.0808 1.75 14.6666 1.75L1.33325 1.75C0.919038 1.75 0.583252 1.41422 0.583252 1ZM0.583252 11C0.583252 10.5858 0.919038 10.25 1.33325 10.25L14.6666 10.25C15.0808 10.25 15.4166 10.5858 15.4166 11C15.4166 11.4142 15.0808 11.75 14.6666 11.75L1.33325 11.75C0.919038 11.75 0.583252 11.4142 0.583252 11ZM1.33325 5.25C0.919038 5.25 0.583252 5.58579 0.583252 6C0.583252 6.41421 0.919038 6.75 1.33325 6.75L7.99992 6.75C8.41413 6.75 8.74992 6.41421 8.74992 6C8.74992 5.58579 8.41413 5.25 7.99992 5.25L1.33325 5.25Z"
                                fill="currentColor"></path>
                        </svg>
                        <svg x-show="$store.sidebar.isMobileOpen" class="fill-current" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M6.21967 7.28131C5.92678 6.98841 5.92678 6.51354 6.21967 6.22065C6.51256 5.92775 6.98744 5.92775 7.28033 6.22065L11.999 10.9393L16.7176 6.22078C17.0105 5.92789 17.4854 5.92788 17.7782 6.22078C18.0711 6.51367 18.0711 6.98855 17.7782 7.28144L13.0597 12L17.7782 16.7186C18.0711 17.0115 18.0711 17.4863 17.7782 17.7792C17.4854 18.0721 17.0105 18.0721 16.7176 17.7792L11.999 13.0607L7.28033 17.7794C6.98744 18.0722 6.51256 18.0722 6.21967 17.7794C5.92678 17.4865 5.92678 17.0116 6.21967 16.7187L10.9384 12L6.21967 7.28131Z"
                                fill="" />
                        </svg>
                    </button>

                    <!-- Logo (mobile only) -->
                    <a href="/" class="xl:hidden shrink-0 inline-block max-w-[150px]">
                        <img class="dark:hidden max-w-[150px] max-h-[40px] w-[150px] h-[40px] object-contain block" src="/images/logo/logo.png" alt="Logo" width="150" height="40" />
                        <img class="hidden dark:block max-w-[150px] max-h-[40px] w-[150px] h-[40px] object-contain block" src="/images/logo/logo-dark.png" alt="Logo" width="150" height="40" />
                    </a>

                    <!-- Application Menu Toggle (mobile only) -->
                    <button @click="toggleApplicationMenu()"
                        class="flex items-center justify-center w-10 h-10 text-gray-700 rounded-lg z-99999 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 xl:hidden">
                        <!-- Dots Icon -->
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M5.99902 10.4951C6.82745 10.4951 7.49902 11.1667 7.49902 11.9951V12.0051C7.49902 12.8335 6.82745 13.5051 5.99902 13.5051C5.1706 13.5051 4.49902 12.8335 4.49902 12.0051V11.9951C4.49902 11.1667 5.1706 10.4951 5.99902 10.4951ZM17.999 10.4951C18.8275 10.4951 19.499 11.1667 19.499 11.9951V12.0051C19.499 12.8335 18.8275 13.5051 17.999 13.5051C17.1706 13.5051 16.499 12.8335 16.499 12.0051V11.9951C16.499 11.1667 17.1706 10.4951 17.999 10.4951ZM13.499 11.9951C13.499 11.1667 12.8275 10.4951 11.999 10.4951C11.1706 10.4951 10.499 11.1667 10.499 11.9951V12.0051C10.499 12.8335 11.1706 13.5051 11.999 13.5051C12.8275 13.5051 13.499 12.8335 13.499 12.0051V11.9951Z"
                                fill="currentColor" />
                        </svg>
                    </button>

                    @php
                        $isRTL = app()->getLocale() === 'ar';
                    @endphp

                    @if(auth('admin')->check())
                        <!-- Search Bar (admin only) -->
                        <div class="hidden xl:flex flex-1 items-center justify-end min-w-[420px] px-2">
                    <div class="relative w-full max-w-[620px]" x-data="{
                        q: '',
                        open: false,
                        dropdownTop: 0,
                        dropdownLeft: 0,
                        dropdownWidth: 0,
                        syncPosition() {
                            if (!this.$refs.trigger) return;
                            const rect = this.$refs.trigger.getBoundingClientRect();
                            const width = Math.min(rect.width, window.innerWidth - 16);
                            const left = Math.max(8, Math.min(rect.left, window.innerWidth - width - 8));
                            this.dropdownWidth = width;
                            this.dropdownLeft = left;
                            this.dropdownTop = rect.bottom + 8;
                        }
                    }">
                                <span class="absolute -translate-y-1/2 pointer-events-none {{ $isRTL ? 'right-4' : 'left-4' }} top-1/2 flex items-center">
                                    <svg class="h-4 w-4 text-gray-400 dark:text-gray-500" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.58333 15.4167C12.795 15.4167 15.4167 12.795 15.4167 9.58335C15.4167 6.37169 12.795 3.75002 9.58333 3.75002C6.37167 3.75002 3.75 6.37169 3.75 9.58335C3.75 12.795 6.37167 15.4167 9.58333 15.4167Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M16.25 16.25L14.5833 14.5833" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>

                                <input
                                    type="text"
                            x-ref="trigger"
                                    x-model="q"
                            @input="open = q && q.length > 0; if (open) syncPosition()"
                            @focus="open = q && q.length > 0; syncPosition()"
                                    @keydown.enter.prevent="open = true"
                                    @keydown.escape.window="open = false"
                                    @click.away="open = false"
                                    placeholder="{{ translate('search') }} ({{ translate('patients') }}/{{ translate('articles') }}/{{ translate('foods') }}/{{ translate('health_tips') }})..."
                                    class="w-full rounded-xl border border-gray-200 bg-white/70 py-2.5 px-4 pl-11 pr-11 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900/60 dark:text-white/90 dark:placeholder:text-gray-500"
                                />

                                <div
                                    x-show="open"
                                    x-cloak
                            class="fixed z-50 rounded-2xl border border-gray-200 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900/95 overflow-y-visible"
                                    x-transition
                            x-bind:style="{ top: dropdownTop + 'px', left: dropdownLeft + 'px', width: dropdownWidth + 'px' }"
                                >
                                    <div class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">
                                        {{ translate('quick_search') }}
                                    </div>
                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.patients.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('patients') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.articles.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('articles') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.foods.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('foods') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.tips.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('health_tips') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                    </div>
                                    <div class="px-4 py-2 text-xs text-gray-500 dark:text-gray-400">
                                        {{ translate('pick_type_to_navigate') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                <!-- Application Menu (mobile) and Right Side Actions (desktop) -->
                <div :class="isApplicationMenuOpen ? 'flex' : 'hidden'"
                    class="flex-col items-stretch justify-between w-full gap-4 px-5 py-4 overflow-visible xl:flex xl:flex-row xl:items-center xl:justify-end xl:px-0 xl:shadow-none">

                    @if(auth('admin')->check())
                        <div class="w-full xl:hidden">
                    <div class="relative w-full" x-data="{
                        q: '',
                        open: false,
                        dropdownTop: 0,
                        dropdownLeft: 0,
                        dropdownWidth: 0,
                        syncPosition() {
                            if (!this.$refs.trigger) return;
                            const rect = this.$refs.trigger.getBoundingClientRect();
                            const width = Math.min(rect.width, window.innerWidth - 16);
                            const left = Math.max(8, Math.min(rect.left, window.innerWidth - width - 8));
                            this.dropdownWidth = width;
                            this.dropdownLeft = left;
                            this.dropdownTop = rect.bottom + 8;
                        }
                    }">
                                <input
                                    type="text"
                            x-ref="trigger"
                                    x-model="q"
                            @input="open = q && q.length > 0; if (open) syncPosition()"
                            @focus="open = q && q.length > 0; syncPosition()"
                                    @keydown.enter.prevent="open = true"
                                    @keydown.escape.window="open = false"
                                    @click.away="open = false"
                                    placeholder="{{ translate('search') }}..."
                                    class="w-full rounded-xl border border-gray-200 bg-white/80 py-2.5 px-4 pr-4 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900/60 dark:text-white/90 dark:placeholder:text-gray-500"
                                />

                                <div
                                    x-show="open"
                                    x-cloak
                            class="fixed z-50 rounded-2xl border border-gray-200 bg-white shadow-lg dark:border-gray-800 dark:bg-gray-900/95 overflow-y-visible"
                                    x-transition
                            x-bind:style="{ top: dropdownTop + 'px', left: dropdownLeft + 'px', width: dropdownWidth + 'px' }"
                                >
                                    <div class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">
                                        {{ translate('quick_search') }}
                                    </div>
                                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.patients.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('patients') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.articles.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('articles') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.foods.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('foods') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="window.location='{{ route('admin.tips.index') }}?q='+encodeURIComponent(q)"
                                            class="w-full px-4 py-3 text-left text-sm text-gray-800 hover:bg-gray-50 dark:text-gray-100 dark:hover:bg-white/[0.03]"
                                        >
                                            {{ translate('health_tips') }}: <span class="font-semibold" x-text="q"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-2 2xsm:gap-3">



                        <!-- Notification Dropdown -->
                        <x-header.notification-dropdown/>
                    </div>

                    <!-- User Dropdown -->
                    <x-header.user-dropdown />
                </div>
            </div>
            </div>
</header>
