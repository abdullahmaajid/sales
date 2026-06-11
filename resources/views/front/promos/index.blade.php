<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Promo', 'url' => null]
    ]" />

            <div class="text-center mb-12">
                <span class="text-primary font-semibold text-sm uppercase tracking-wider">Promosi Daihatsu</span>
                <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mt-2">Promo Spesial Bulan Ini</h1>
                <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">Manfaatkan berbagai promo menarik dan kemudahan
                    kredit untuk membawa pulang Daihatsu impian Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                @forelse($promos as $promo)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300">
                        <div class="h-64 relative overflow-hidden">
                            @if($promo->image_url)
                                <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @elseif($promo->hasMedia())
                                <img src="{{ $promo->getFirstMediaUrl('default', 'banner') }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-red-600 to-red-900"></div>
                            @endif
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $promo->title }}</h2>
                            <p class="text-gray-600 mb-6 line-clamp-3">{{ $promo->description }}</p>

                            <div class="flex gap-4">
                                <a href="{{ route('promos.show', $promo->slug) }}"
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 text-center py-3 rounded-lg font-bold transition">Detail
                                    Promo</a>
                                <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya tertarik dengan ' . $promo->title) }}"
                                    target="_blank"
                                    class="flex-1 bg-primary hover:bg-red-700 text-white text-center py-3 rounded-lg font-bold transition shadow-lg shadow-red-500/30">Klaim
                                    Promo</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full flex flex-col items-center justify-center p-16 bg-white rounded-3xl border border-dashed border-gray-300 shadow-sm">
                        <svg class="w-20 h-20 text-gray-300 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Promo</h3>
                        <p class="text-gray-500 font-medium text-center">Mohon maaf, saat ini belum ada promo aktif. Silakan
                            kembali lagi nanti.</p>
                    </div>
                @endforelse
            </div>

            <x-sales-contact />
        </div>
    </div>
</x-layouts.app>