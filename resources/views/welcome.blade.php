<x-layouts.app>
    <!-- HERO SECTION -->
    <section class="relative bg-gray-900 text-white min-h-[90vh] flex items-center pt-20 pb-32 overflow-hidden">
        <!-- Dynamic Background Elements -->
        <div class="absolute inset-0 z-0">
            <img src="{{ $siteSettings['hero_image'] ?? 'https://picsum.photos/id/1071/1920/1080' }}"
                alt="Daihatsu Hero"
                class="w-full h-full object-cover opacity-40 scale-105 animate-[pulse_20s_ease-in-out_infinite]">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-50 via-transparent to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="max-w-3xl">
                <!-- Badge -->
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-8 animate-[fade-in-down_1s_ease-out]">
                    <span class="flex h-2 w-2 rounded-full bg-red-500 animate-ping"></span>
                    <span
                        class="text-xs font-semibold tracking-wider text-white uppercase">{{ $siteSettings['site_title'] ?? 'Dealer Resmi Daihatsu' }}</span>
                </div>

                <!-- Main Title -->
                <h1
                    class="text-5xl md:text-7xl font-black tracking-tight mb-6 leading-[1.1] text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-400">
                    {!! $siteSettings['hero_title'] ?? 'Wujudkan Impian <br><span class="text-primary bg-none bg-clip-border drop-shadow-lg">Mobil Daihatsu</span> Anda' !!}
                </h1>

                <!-- Subtitle -->
                <p class="text-lg md:text-2xl text-gray-300 mb-10 font-light leading-relaxed max-w-2xl">
                    {!! $siteSettings['hero_subtitle'] ?? 'Dapatkan harga terbaik, proses kredit mudah, dan layanan purna jual terpercaya.' !!}
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-5">
                    <a href="{{ route('cars.index') }}"
                        class="group relative px-8 py-4 bg-primary text-white font-bold rounded-2xl overflow-hidden transition-all hover:scale-105 hover:shadow-[0_0_40px_-10px_rgba(230,0,18,0.7)]">
                        <div
                            class="absolute inset-0 w-0 bg-white/20 transition-all duration-300 ease-out group-hover:w-full">
                        </div>
                        <span class="relative flex items-center justify-center gap-2">
                            Lihat Semua Mobil
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('simulasi') }}"
                        class="group px-8 py-4 bg-white/5 backdrop-blur-lg border border-white/10 text-white font-bold rounded-2xl transition-all hover:bg-white/10 hover:border-white/20 hover:scale-105">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-white transition-colors" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Simulasi Kredit
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK ACTIONS (Floating Glassmorphism) -->
    <section class="relative z-20 -mt-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div
                class="bg-white/80 backdrop-blur-xl border border-white rounded-3xl shadow-2xl shadow-gray-200/50 p-6 md:p-8">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
                    <!-- Action Cards -->
                    <a href="{{ route('simulasi') }}"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-red-50 border border-transparent hover:border-red-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-red-500 group-hover:scale-110 transition-transform group-hover:shadow-red-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Simulasi<br>Kredit</span>
                    </a>

                    <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya mau minta penawaran harga Daihatsu') }}"
                        target="_blank"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-green-50 border border-transparent hover:border-green-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-green-500 group-hover:scale-110 transition-transform group-hover:shadow-green-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Minta<br>Penawaran</span>
                    </a>

                    <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya ingin Booking Service') }}"
                        target="_blank"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-blue-50 border border-transparent hover:border-blue-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-blue-500 group-hover:scale-110 transition-transform group-hover:shadow-blue-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Booking<br>Service</span>
                    </a>

                    <a href="{{ route('cars.index') }}"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-amber-50 border border-transparent hover:border-amber-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-amber-500 group-hover:scale-110 transition-transform group-hover:shadow-amber-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Daftar<br>Harga</span>
                    </a>

                    <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya ingin Test Drive mobil Daihatsu') }}"
                        target="_blank"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-purple-50 border border-transparent hover:border-purple-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-purple-500 group-hover:scale-110 transition-transform group-hover:shadow-purple-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Test<br>Drive</span>
                    </a>

                    <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya mau tanya informasi Spare Part Daihatsu') }}"
                        target="_blank"
                        class="flex flex-col items-center justify-center p-4 rounded-2xl bg-gray-50/50 hover:bg-orange-50 border border-transparent hover:border-orange-100 transition-all group hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-3 text-orange-500 group-hover:scale-110 transition-transform group-hover:shadow-orange-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700 text-center">Spare<br>Part</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUK SECTION -->
    <section id="produk" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 text-primary font-bold text-xs uppercase tracking-widest mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        Lineup Terlengkap
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight">Rekomendasi Terbaik</h2>
                    <p class="mt-4 text-xl text-gray-500 font-light">Temukan kendaraan yang paling pas untuk Anda.</p>
                </div>
                <a href="{{ route('cars.index') }}"
                    class="group hidden md:inline-flex items-center font-bold text-gray-900 hover:text-primary transition-colors">
                    Lihat Semua <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($cars->take(6) as $car)
                    <div
                        class="group bg-white rounded-[2rem] p-3 shadow-sm border border-gray-100 hover:shadow-2xl hover:shadow-gray-200/50 transition-all duration-500 hover:-translate-y-2">
                        <div class="relative h-64 rounded-3xl overflow-hidden bg-gray-100 mb-6">
                            @if($car->image_url)
                                <img src="{{ $car->image_url }}" alt="{{ $car->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out"
                                    loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 font-medium">No Image
                                </div>
                            @endif
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-gray-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>

                            <div class="absolute top-4 left-4">
                                <span
                                    class="bg-white/90 backdrop-blur text-gray-900 text-xs font-black px-4 py-2 rounded-full uppercase tracking-widest shadow-sm">
                                    {{ $car->category }}
                                </span>
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <h3 class="text-2xl font-black text-gray-900 mb-2 group-hover:text-primary transition-colors">
                                {{ $car->name }}</h3>
                            <p class="text-gray-500 line-clamp-2 mb-6 font-light leading-relaxed">{{ $car->description }}
                            </p>

                            @php $startingPrice = $car->variants->min('price'); @endphp

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div>
                                    <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Harga
                                        Mulai</span>
                                    <span class="text-xl font-black text-primary">Rp
                                        {{ number_format($startingPrice ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('cars.show', $car->slug) }}"
                                    class="w-12 h-12 rounded-full bg-gray-50 flex items-center justify-center text-gray-900 group-hover:bg-primary group-hover:text-white transition-all duration-300 shadow-sm">
                                    <svg class="w-5 h-5 -rotate-45 group-hover:rotate-0 transition-transform duration-300"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center md:hidden">
                <a href="{{ route('cars.index') }}"
                    class="inline-flex items-center justify-center w-full py-4 rounded-xl font-bold bg-gray-100 text-gray-900 hover:bg-gray-200 transition-colors">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- PROMO SECTION -->
    <section id="promo" class="py-24 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-red-50 rounded-full blur-3xl opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 text-primary font-bold text-xs uppercase tracking-widest mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    Program Spesial
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight">Manfaatkan Promo Terbaru</h2>
                <p class="mt-6 text-xl text-gray-500 font-light">Dapatkan penawaran istimewa dan kemudahan memiliki
                    mobil Daihatsu impian Anda bulan ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                @forelse($promos->take(2) as $promo)
                    <a href="{{ route('promos.show', $promo->slug) }}"
                        class="group block relative rounded-[2.5rem] overflow-hidden aspect-[4/3] md:aspect-[3/2] shadow-xl hover:shadow-2xl hover:shadow-red-500/20 transition-all duration-500 hover:-translate-y-2">
                        @if($promo->image_url)
                            <img src="{{ $promo->image_url }}"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                        @elseif($promo->hasMedia())
                            <img src="{{ $promo->getFirstMediaUrl('default', 'banner') }}"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-red-600 to-gray-900"></div>
                        @endif
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-300">
                        </div>

                        <div class="absolute inset-0 p-8 md:p-12 flex flex-col justify-end">
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white font-bold text-xs uppercase tracking-widest mb-4 w-fit border border-white/30">
                                Promo Terbatas
                            </div>
                            <h3
                                class="text-3xl md:text-4xl font-black text-white mb-4 leading-tight group-hover:text-red-300 transition-colors">
                                {{ $promo->title }}</h3>
                            <div
                                class="flex items-center text-white font-medium group-hover:gap-3 transition-all duration-300 gap-2">
                                Lihat Detail <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full relative rounded-[2.5rem] overflow-hidden aspect-[21/9] shadow-xl">
                        <img src="https://picsum.photos/id/183/1200/600" alt="Promo Daihatsu"
                            class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
                        <div class="absolute inset-0 p-8 md:p-16 flex flex-col justify-center max-w-2xl">
                            <h3 class="text-4xl md:text-5xl font-black text-white mb-6 leading-tight">Program Penjualan
                                Spesial Daihatsu</h3>
                            <p class="text-xl text-gray-300 mb-8 font-light">Nikmati program penjualan Daihatsu sekarang
                                juga. DP ringan dan cicilan terjangkau.</p>
                            <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text=Halo, saya mau tanya promo Daihatsu terbaru"
                                target="_blank"
                                class="inline-flex items-center justify-center px-8 py-4 bg-primary text-white font-bold rounded-xl hover:bg-red-700 transition w-fit">
                                Hubungi Sales
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($promos->count() > 0)
                <div class="mt-16 text-center">
                    <a href="{{ route('promos.index') }}"
                        class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-bold bg-gray-50 border border-gray-200 text-gray-900 hover:bg-gray-100 hover:border-gray-300 transition-all gap-2 group">
                        Eksplor Semua Promo <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- SALES PROFILE (Premium Dark Section) -->
    <section class="py-24 bg-gray-950 text-white relative overflow-hidden">
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] rounded-full bg-primary/10 blur-[100px] pointer-events-none">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-gray-300 font-bold text-xs uppercase tracking-widest mb-6 border border-white/10">
                        Konsultasi Gratis
                    </div>
                    <h2 class="text-4xl md:text-5xl font-black mb-6 leading-tight">
                        {{ $siteSettings['sales_title'] ?? 'Sales Executive' }} <br><span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-primary">Terbaik
                            Daihatsu</span></h2>
                    <p class="text-xl text-gray-400 mb-8 font-light leading-relaxed">
                        {{ $siteSettings['sales_description'] ?? 'Saya siap membantu Anda mendapatkan penawaran terbaik, proses cepat, dan pengiriman unit tepat waktu ke garasi Anda.' }}
                    </p>

                    <div class="space-y-4 mb-10">
                        <div class="flex items-center gap-4 text-gray-300">
                            <div
                                class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium">Melayani Pembelian Cash & Kredit</span>
                        </div>
                        <div class="flex items-center gap-4 text-gray-300">
                            <div
                                class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium">Tukar Tambah Segala Merk (Trade-in)</span>
                        </div>
                        <div class="flex items-center gap-4 text-gray-300">
                            <div
                                class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center border border-white/10 text-primary">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium">Proses Data Dibantu Sampai Approve</span>
                        </div>
                    </div>
                </div>

                <div class="relative max-w-md mx-auto lg:ml-auto w-full">
                    <div
                        class="absolute -inset-4 bg-gradient-to-r from-red-500 to-purple-600 rounded-[3rem] blur-2xl opacity-20 animate-pulse">
                    </div>
                    <div
                        class="relative bg-gray-900/80 backdrop-blur-2xl rounded-[2.5rem] p-8 border border-white/10 shadow-2xl">
                        <div class="flex items-center gap-6 mb-8">
                            <div
                                class="w-24 h-24 bg-gradient-to-br from-primary to-red-400 rounded-3xl flex items-center justify-center text-white font-black text-4xl shadow-lg shadow-red-500/30 rotate-3">
                                {{ strtoupper(substr($siteSettings['sales_name'] ?? 'S', 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-3xl font-black text-white">
                                    {{ explode(' ', $siteSettings['sales_name'] ?? 'Sales')[0] }}<br>{{ explode(' ', $siteSettings['sales_name'] ?? 'Executive')[1] ?? '' }}
                                </h3>
                                <p class="text-primary font-bold mt-1 uppercase tracking-wider text-sm">
                                    {{ $siteSettings['sales_title'] ?? 'Senior Sales Exec.' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8">
                            <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}"
                                target="_blank"
                                class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#20bd5a] text-white py-4 px-6 rounded-2xl font-bold transition-all shadow-lg hover:shadow-green-500/30 hover:-translate-y-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                                WhatsApp
                            </a>
                            <a href="tel:{{ $siteSettings['sales_phone'] ?? '085227888956' }}"
                                class="flex items-center justify-center gap-2 bg-white/5 hover:bg-white/10 text-white py-4 px-6 rounded-2xl font-bold transition-all border border-white/10 hover:border-white/20 hover:-translate-y-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Telepon
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWS / ARTICLES & POPULAR MODELS -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

                <!-- Main Articles -->
                <div class="lg:col-span-8">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-10 gap-4">
                        <div>
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-blue-700 font-bold text-xs uppercase tracking-widest mb-4">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-700"></span>
                                News Update
                            </div>
                            <h2 class="text-4xl font-black text-gray-900 tracking-tight">Informasi Terbaru</h2>
                        </div>
                        @if($articles->count() > 0)
                            <a href="{{ route('articles.index') }}"
                                class="group inline-flex items-center font-bold text-gray-600 hover:text-blue-700 transition-colors">
                                Semua Berita <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @forelse($articles->take(4) as $article)
                            <article
                                class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-500 hover:-translate-y-1">
                                <div class="relative h-56 bg-gray-100 overflow-hidden">
                                    @if($article->image_url)
                                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                            loading="lazy">
                                    @elseif($article->hasMedia())
                                        <img src="{{ $article->getFirstMediaUrl('default', 'thumb') }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                            loading="lazy">
                                    @else
                                        <img src="https://picsum.photos/id/133/600/400"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                            loading="lazy">
                                    @endif
                                </div>
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span
                                            class="text-xs font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded-md">{{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}</span>
                                    </div>
                                    <h3
                                        class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-700 transition-colors">
                                        <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="text-gray-500 line-clamp-2 text-sm leading-relaxed">
                                        {{ Str::limit(strip_tags($article->content), 100) }}</p>
                                </div>
                            </article>
                        @empty
                            <div
                                class="col-span-full flex flex-col items-center justify-center p-12 bg-white rounded-3xl border border-dashed border-gray-200">
                                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20a2 2 0 012 2v10a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-gray-500 font-medium">Belum ada artikel terbaru.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Sidebar: Popular Models -->
                <div class="lg:col-span-4">
                    <div
                        class="bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100 p-8 sticky top-28">
                        <div class="flex items-center gap-3 mb-8">
                            <div
                                class="w-10 h-10 rounded-xl bg-orange-100 text-orange-500 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-black text-gray-900 tracking-tight">Terpopuler</h3>
                        </div>

                        <div class="space-y-6">
                            @php
                                $popularCars = App\Models\Car::where('is_active', true)->orderBy('views_count', 'desc')->take(4)->get();
                            @endphp

                            @foreach($popularCars as $index => $pCar)
                                <a href="{{ route('cars.show', $pCar->slug) }}"
                                    class="flex items-center gap-5 group transition-all p-2 -m-2 rounded-2xl hover:bg-gray-50">
                                    <div class="relative w-24 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($pCar->image_url)
                                            <img src="{{ $pCar->image_url }}" alt="{{ $pCar->name }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        @endif
                                        <div
                                            class="absolute -top-2 -left-2 w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-xs border-4 border-white shadow-sm z-10">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <h4
                                            class="font-bold text-lg text-gray-900 group-hover:text-primary transition-colors line-clamp-1">
                                            {{ $pCar->name }}</h4>
                                        <p class="text-sm text-gray-500 mb-1">{{ $pCar->variants()->count() }} Type Tersedia
                                        </p>
                                        <div class="flex items-center text-xs font-medium text-gray-400">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            {{ number_format($pCar->views_count) }} Dilihat
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- LEASING SUPPORT -->
    <section class="py-16 bg-white border-t border-gray-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-gray-400 font-bold text-sm uppercase tracking-widest">Didukung Oleh Leasing
                    Terpercaya</span>
            </div>

            <div
                class="flex flex-wrap justify-center items-center gap-10 md:gap-20 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
                @php 
                    $partners = explode(',', $siteSettings['leasing_partners'] ?? 'BCA Finance,Adira Finance,MANDIRI TUNAS,ACC Finance,Clipan Finance,OTO Kredit'); 
                @endphp

                                    @foreach($partners as $partner)
                                        <div class="text-2xl font-black tracking-tighter hover:scale-110 transition-transform cursor-pointer">{{ trim($partner) }}</div>
                                    @endforeach
            </div>
        </div>
    </section>

</x-layouts.app>
