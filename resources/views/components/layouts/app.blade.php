<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ($siteSettings['site_title'] ?? 'Daihatsu') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased" x-data="{ mobileMenuOpen: false, scrolled: false }"
    @scroll.window="scrolled = (window.pageYOffset > 300)">
    <div class="min-h-screen flex flex-col">
        <!-- Minimal Navbar -->
        <nav class="bg-white/90 backdrop-blur-md shadow-sm border-b sticky top-0 z-50 transition-all duration-300"
            :class="{ 'shadow-md': scrolled }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}"
                            class="text-2xl font-black text-primary tracking-tight">{{ $siteSettings['site_title'] ?? 'Daihatsu' }}</a>
                    </div>
                    <!-- Desktop Menu -->
                    <div class="hidden sm:flex space-x-8 items-center">
                        <a href="{{ route('home') }}"
                            class="font-medium transition {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-gray-700 hover:text-primary' }}">Home</a>
                        <a href="{{ route('cars.index') }}"
                            class="font-medium transition {{ request()->routeIs('cars.*') ? 'text-primary font-bold' : 'text-gray-700 hover:text-primary' }}">Produk</a>
                        <a href="{{ route('promos.index') }}"
                            class="font-medium transition {{ request()->routeIs('promos.*') ? 'text-primary font-bold' : 'text-gray-700 hover:text-primary' }}">Promo</a>
                        <a href="{{ route('articles.index') }}"
                            class="font-medium transition {{ request()->routeIs('articles.*') ? 'text-primary font-bold' : 'text-gray-700 hover:text-primary' }}">Artikel</a>
                        <a href="{{ route('simulasi') }}"
                            class="bg-primary text-white px-5 py-2.5 rounded-xl font-bold hover:bg-red-700 transition shadow-[0_4px_14px_0_rgba(230,0,18,0.39)] hover:shadow-[0_6px_20px_rgba(230,0,18,0.23)] hover:-translate-y-0.5">Simulasi
                            Kredit</a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="flex items-center sm:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                            class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary transition-colors">
                            <span class="sr-only">Open main menu</span>
                            <svg x-show="!mobileMenuOpen" class="block h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="mobileMenuOpen" style="display: none;" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" style="display: none;" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="sm:hidden bg-white border-b border-gray-200 shadow-lg absolute w-full left-0 z-40">
                <div class="px-4 pt-2 pb-6 space-y-2">
                    <a href="{{ route('home') }}"
                        class="block px-3 py-3 rounded-xl text-base font-medium {{ request()->routeIs('home') ? 'bg-red-50 text-primary font-bold' : 'text-gray-900 hover:bg-gray-50 hover:text-primary' }}">Home</a>
                    <a href="{{ route('cars.index') }}"
                        class="block px-3 py-3 rounded-xl text-base font-medium {{ request()->routeIs('cars.*') ? 'bg-red-50 text-primary font-bold' : 'text-gray-900 hover:bg-gray-50 hover:text-primary' }}">Produk</a>
                    <a href="{{ route('promos.index') }}"
                        class="block px-3 py-3 rounded-xl text-base font-medium {{ request()->routeIs('promos.*') ? 'bg-red-50 text-primary font-bold' : 'text-gray-900 hover:bg-gray-50 hover:text-primary' }}">Promo</a>
                    <a href="{{ route('articles.index') }}"
                        class="block px-3 py-3 rounded-xl text-base font-medium {{ request()->routeIs('articles.*') ? 'bg-red-50 text-primary font-bold' : 'text-gray-900 hover:bg-gray-50 hover:text-primary' }}">Artikel</a>
                    <div class="pt-4 mt-2 border-t border-gray-100">
                        <a href="{{ route('simulasi') }}"
                            class="block w-full text-center px-4 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-primary hover:bg-red-700 transition-colors">Simulasi
                            Kredit</a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-grow {{ request()->routeIs('home') ? '' : 'py-10' }}">
            {{ $slot }}
        </main>

        <footer class="bg-gray-900 pt-16 pb-8 border-t border-gray-800 text-sm text-gray-400">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-12 border-b border-gray-800 pb-12">
                    <!-- Brand & Social -->
                    <div class="md:col-span-4">
                        <a href="{{ route('home') }}"
                            class="text-2xl font-bold text-white mb-4 block">{{ $siteSettings['site_title'] ?? 'Daihatsu' }}</a>
                        <p class="mb-6 leading-relaxed">{{ $siteSettings['footer_description'] ?? '' }}</p>

                        <div class="flex space-x-4">
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-primary text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#1877F2] text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#E4405F] text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="md:col-span-2 md:col-start-6">
                        <h4 class="text-white font-bold mb-4 uppercase tracking-wider">Navigasi</h4>
                        <ul class="space-y-3">
                            <li><a href="{{ route('home') }}" class="hover:text-primary transition">Home</a></li>
                            <li><a href="{{ route('cars.index') }}" class="hover:text-primary transition">Produk
                                    Mobil</a></li>
                            <li><a href="{{ route('promos.index') }}" class="hover:text-primary transition">Promo
                                    Daihatsu</a></li>
                            <li><a href="{{ route('simulasi') }}" class="hover:text-primary transition">Simulasi
                                    Kredit</a></li>
                            <li><a href="{{ route('articles.index') }}" class="hover:text-primary transition">News
                                    Update</a></li>
                        </ul>
                    </div>

                    <!-- Visitor Counter -->
                    <div class="md:col-span-4 md:col-start-9 bg-gray-800/50 rounded-2xl p-6 border border-gray-800">
                        <h4 class="text-white font-bold mb-4 uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            Statistik Pengunjung
                        </h4>
                        @php
                            // Mockup Tracker logic based on date to show realistic numbers
                            $dayOfYear = date('z');
                            $todayVisits = ($dayOfYear % 15) + 24;
                            $yesterdayVisits = (($dayOfYear - 1) % 15) + 32;
                            $monthVisits = date('j') * 35 + 120;
                            $yearVisits = date('z') * 32 + 5400;
                            $online = rand(1, 4);
                        @endphp
                        <ul class="space-y-3 font-mono text-sm">
                            <li class="flex justify-between items-center"><span class="text-gray-500">Visit Today</span>
                                <span class="text-white bg-gray-900 px-2 py-0.5 rounded">{{ $todayVisits }}</span></li>
                            <li class="flex justify-between items-center"><span class="text-gray-500">Visit
                                    Yesterday</span> <span
                                    class="text-white bg-gray-900 px-2 py-0.5 rounded">{{ $yesterdayVisits }}</span>
                            </li>
                            <li class="flex justify-between items-center"><span class="text-gray-500">This Month</span>
                                <span
                                    class="text-white bg-gray-900 px-2 py-0.5 rounded">{{ number_format($monthVisits) }}</span>
                            </li>
                            <li class="flex justify-between items-center"><span class="text-gray-500">This Year</span>
                                <span
                                    class="text-white bg-gray-900 px-2 py-0.5 rounded">{{ number_format($yearVisits) }}</span>
                            </li>
                            <li class="flex justify-between items-center pt-3 mt-3 border-t border-gray-800"><span
                                    class="text-green-500 flex items-center gap-2"><span
                                        class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Who's
                                    Online</span> <span class="text-white font-bold">{{ $online }}</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-gray-500 text-sm">
                    <div>&copy; {{ date('Y') }} {{ $siteSettings['site_title'] ?? 'Daihatsu' }}. Supported by
                        Farihtech.com</div>
                    <div class="flex space-x-4">
                        <a href="#" class="hover:text-white transition">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition">Terms of Service</a>
                    </div>
                </div>

                <!-- Extended SEO Area Links (Visually subtle) -->
                <div
                    class="mt-16 pt-8 border-t border-gray-800 text-[10px] leading-relaxed text-gray-700/50 text-justify">
                    <strong>Coverage Area & Search Terms:</strong> {{ $siteSettings['seo_coverage'] ?? '' }} <br>
                    <strong>Automotive Network:</strong> {{ $siteSettings['seo_network'] ?? '' }} (Daftar ini disediakan
                    sebagai rujukan area operasional dan visibilitas pencarian).
                </div>
            </div>
        </footer>
        <!-- Scroll to Top Button -->
        <button x-show="scrolled" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-10"
            class="fixed bottom-8 right-8 z-50 p-3 bg-primary text-white rounded-full shadow-[0_8px_30px_rgb(230,0,18,0.4)] hover:bg-red-700 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all group"
            aria-label="Scroll to top" style="display: none;">
            <svg class="w-6 h-6 group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>

    </div>

    @livewireScripts
</body>

</html>