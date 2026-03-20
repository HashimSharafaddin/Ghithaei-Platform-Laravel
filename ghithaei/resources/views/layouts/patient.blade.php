<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? (translate('patient_dashboard') ?: 'Patient Dashboard') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/logo-icon.svg') }}?v=2">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/logo/logo-icon.png') }}?v=2">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', { init() { const t = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'); this.theme = t; this.updateTheme(); }, theme: 'light', toggle() { this.theme = this.theme === 'light' ? 'dark' : 'light'; localStorage.setItem('theme', this.theme); this.updateTheme(); }, updateTheme() { const html = document.documentElement, body = document.body; if (this.theme === 'dark') { html.classList.add('dark'); body.classList.add('dark', 'bg-gray-900'); } else { html.classList.remove('dark'); body.classList.remove('dark', 'bg-gray-900'); } } });
            Alpine.store('sidebar', { isExpanded: window.innerWidth >= 1280, isMobileOpen: false, isHovered: false, toggleExpanded() { this.isExpanded = !this.isExpanded; this.isMobileOpen = false; }, toggleMobileOpen() { this.isMobileOpen = !this.isMobileOpen; }, setMobileOpen(val) { this.isMobileOpen = val; }, setHovered(val) { if (window.innerWidth >= 1280 && !this.isExpanded) this.isHovered = val; } });
        });
    </script>
    <script>(function(){const h=document.documentElement,b=document.body,t=localStorage.getItem('theme')||(window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');if(t==='dark'){h.classList.add('dark');b.classList.add('dark','bg-gray-900');}})();</script>
</head>
<body class="app-shell-bg" x-data="{ loaded: true }">
    <x-common.preloader/>
    @include('layouts.backdrop')
    @include('layouts.app-header-patient')
    <div class="app-main-panel mx-auto max-w-(--breakpoint-2xl) px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </div>
</body>
@stack('scripts')
</html>
