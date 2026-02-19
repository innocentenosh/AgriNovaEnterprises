<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('meta_title', \App\Models\Setting::get('seo.meta_title', 'AgriNova Enterprises Limited'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('seo.meta_description', ''))">
    <meta property="og:title" content="@yield('meta_title', 'AgriNova Enterprises Limited')">
    <meta property="og:description" content="@yield('meta_description', '')">
    <meta property="og:type" content="website">

    {{-- ✅ Apply dark class INSTANTLY before page renders — prevents white flash --}}
    <script>
        (function () {
            const stored = localStorage.getItem('darkMode');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'true' || (stored === null && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white dark:bg-gray-950 text-gray-800 dark:text-gray-100 font-sans antialiased transition-colors duration-200">

    {{-- ── NAVBAR ─────────────────────────────────────────────── --}}
    <header x-data="navbar()"
            @scroll.window="scrolled = window.scrollY > 20"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
            :class="scrolled ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm shadow-md' : 'bg-transparent'">

        <div class="container mx-auto px-4 lg:px-6">
            <div class="flex items-center justify-between h-16 lg:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="AgriNova Enterprises Limited"
                         class="h-10 w-auto object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div style="display:none" class="w-10 h-10 bg-primary-600 rounded-xl items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-sm">AN</span>
                    </div>
                    <div>
                        <span class="font-bold text-lg text-gray-900 dark:text-white leading-none block">AgriNova</span>
                        <span class="text-xs text-primary-600 dark:text-primary-400 leading-none">Enterprises Limited</span>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden lg:flex items-center space-x-1">
                    @foreach([
                        ['route' => 'home',               'label' => 'Home'],
                        ['route' => 'services.index',     'label' => 'Services'],
                        ['route' => 'projects.index',     'label' => 'Projects'],
                        ['route' => 'blog.index',         'label' => 'Blog'],
                        ['route' => 'about',              'label' => 'About'],
                        ['route' => 'testimonials.index', 'label' => 'Testimonials'],
                    ] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'*')
                                 ? 'text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/20'
                                 : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                        {{ $item['label'] }}
                    </a>
                    @endforeach
                    <a href="{{ route('contact.index') }}"
                       class="ml-2 px-5 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                        Contact Us
                    </a>
                </nav>

                {{-- Dark mode toggle + Mobile hamburger --}}
                <div class="flex items-center space-x-2">

                    {{-- ✅ Toggle button --}}
                    <button @click="toggleDark()"
                            class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800 transition-colors"
                            :title="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                        {{-- Moon — visible in light mode --}}
                        <svg x-show="!isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        {{-- Sun — visible in dark mode --}}
                        <svg x-show="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>

                    {{-- Mobile hamburger --}}
                    <button @click="mobileOpen = !mobileOpen"
                            class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 transition-colors">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="mobileOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="lg:hidden pb-4 border-t border-gray-100 dark:border-gray-800 mt-1 bg-white dark:bg-gray-900 rounded-b-2xl shadow-lg">
                <nav class="flex flex-col space-y-1 pt-3 px-2">
                    @foreach([
                        ['route' => 'home',               'label' => 'Home'],
                        ['route' => 'services.index',     'label' => 'Services'],
                        ['route' => 'projects.index',     'label' => 'Projects'],
                        ['route' => 'blog.index',         'label' => 'Blog'],
                        ['route' => 'about',              'label' => 'About'],
                        ['route' => 'testimonials.index', 'label' => 'Testimonials'],
                        ['route' => 'contact.index',      'label' => 'Contact Us'],
                    ] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-4 py-3 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-primary-50 dark:hover:bg-primary-900/20 hover:text-primary-600 transition-colors">
                        {{ $item['label'] }}
                    </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </header>

    {{-- Spacer for fixed nav --}}
    <div class="h-16 lg:h-20"></div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="fixed top-20 left-1/2 -translate-x-1/2 z-50 flex items-center space-x-3 px-6 py-3 bg-green-600 text-white rounded-xl shadow-xl text-sm font-medium whitespace-nowrap">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('success') }}</span>
        <button @click="show = false" class="ml-2 opacity-70 hover:opacity-100">✕</button>
    </div>
    @endif

    {{-- Main content --}}
    <main>@yield('content')</main>

    {{-- ── FOOTER ──────────────────────────────────────────────── --}}
    <footer class="bg-gray-900 dark:bg-gray-950 text-gray-300">
        <div class="container mx-auto px-4 lg:px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('images/logo.png') }}"
                             alt="AgriNova"
                             class="h-10 w-auto object-contain brightness-0 invert"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div style="display:none" class="w-10 h-10 bg-primary-600 rounded-xl items-center justify-center">
                            <span class="text-white font-bold text-sm">AN</span>
                        </div>
                        <span class="font-bold text-xl text-white">AgriNova Enterprises</span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-sm mb-6">
                        {{ \App\Models\Setting::get('footer.about_text', 'AgriNova Enterprises Limited is a Malawian agribusiness NGO dedicated to sustainable agriculture and farmer empowerment in Rumphi District.') }}
                    </p>
                    <div class="flex items-center space-x-3">
                        @if($fb = \App\Models\Setting::get('social.facebook'))
                        <a href="{{ $fb }}" target="_blank" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        @endif
                        @if($tw = \App\Models\Setting::get('social.twitter'))
                        <a href="{{ $tw }}" target="_blank" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        @endif
                        @if($li = \App\Models\Setting::get('social.linkedin'))
                        <a href="{{ $li }}" target="_blank" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Quick Links</h4>
                    <ul class="space-y-2">
                        @foreach([
                            ['route' => 'home',           'label' => 'Home'],
                            ['route' => 'services.index', 'label' => 'Our Services'],
                            ['route' => 'projects.index', 'label' => 'Projects'],
                            ['route' => 'blog.index',     'label' => 'Blog & News'],
                            ['route' => 'about',          'label' => 'About Us'],
                            ['route' => 'contact.index',  'label' => 'Contact'],
                        ] as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-sm text-gray-400 hover:text-primary-400 transition-colors">
                                {{ $link['label'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Contact Info --}}
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Contact</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start space-x-3">
                            <svg class="w-4 h-4 text-primary-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-sm text-gray-400">{{ \App\Models\Setting::get('site.address', 'Rumphi District, Malawi') }}</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-4 h-4 text-primary-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ \App\Models\Setting::get('site.email', 'info@agrinova.mw') }}" class="text-sm text-gray-400 hover:text-primary-400 transition-colors">
                                {{ \App\Models\Setting::get('site.email', 'info@agrinova.mw') }}
                            </a>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="w-4 h-4 text-primary-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:{{ \App\Models\Setting::get('site.phone') }}" class="text-sm text-gray-400 hover:text-primary-400 transition-colors">
                                {{ \App\Models\Setting::get('site.phone', '+265 999 000 000') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-800">
            <div class="container mx-auto px-4 lg:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-xs text-gray-500">{{ \App\Models\Setting::get('footer.copyright', '© 2025 AgriNova Enterprises Limited. All rights reserved.') }}</p>
                <p class="text-xs text-gray-600">Built with ❤ for Malawian farmers</p>
            </div>
        </div>
    </footer>

{{-- ✅ Alpine component — reads/writes the same localStorage key as the inline script above --}}
<script>
function navbar() {
    return {
        mobileOpen: false,
        scrolled: false,
        isDark: document.documentElement.classList.contains('dark'),

        toggleDark() {
            this.isDark = !this.isDark;
            if (this.isDark) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('darkMode', 'true');
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('darkMode', 'false');
            }
        }
    }
}
</script>

</body>
</html>