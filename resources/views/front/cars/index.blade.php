<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Produk Mobil', 'url' => null]
    ]" />

            <div class="text-center mb-12">
                <span class="text-primary font-semibold text-sm uppercase tracking-wider">Katalog Produk</span>
                <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mt-2">Daftar Mobil Daihatsu</h1>
                <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">Pilih mobil Daihatsu impian Anda dengan harga
                    terbaik di Wonosobo & Banjarnegara. Melayani Cash & Credit.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($cars as $car)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col">
                        <div class="h-52 bg-gray-100 relative overflow-hidden">
                            @if($car->image_url)
                                <img src="{{ $car->image_url }}" alt="{{ $car->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    loading="lazy">
                            @elseif($car->hasMedia())
                                <img src="{{ $car->getFirstMediaUrl('default', 'thumb') }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Image</div>
                            @endif
                            <div
                                class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow">
                                {{ $car->category }}
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-xl font-bold text-gray-900 mb-1">Daihatsu {{ $car->name }}</h3>
                            <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $car->description }}</p>

                            @php $startingPrice = $car->variants->min('price'); @endphp

                            <div class="flex items-end justify-between border-t pt-4 mt-auto">
                                <div>
                                    <span class="block text-xs text-gray-400 uppercase font-semibold">Harga Mulai</span>
                                    <span class="text-lg font-extrabold text-primary">Rp
                                        {{ number_format($startingPrice ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('cars.show', $car->slug) }}"
                                    class="bg-gray-900 hover:bg-black text-white text-sm font-semibold py-2 px-5 rounded-lg transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full flex flex-col items-center justify-center p-16 bg-white rounded-3xl border border-dashed border-gray-300 shadow-sm">
                        <svg class="w-20 h-20 text-gray-300 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Produk</h3>
                        <p class="text-gray-500 font-medium text-center">Mohon maaf, saat ini belum ada data mobil yang
                            tersedia.</p>
                    </div>
                @endforelse
            </div>

            <x-sales-contact />
        </div>
    </div>
</x-layouts.app>