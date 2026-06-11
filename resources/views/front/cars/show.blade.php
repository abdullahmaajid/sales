<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Produk Mobil', 'url' => route('cars.index')],
        ['name' => $car->name, 'url' => null]
    ]" />

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- MAIN CONTENT -->
                <div class="lg:col-span-8 space-y-8">
                    <!-- Title & Image -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="h-64 md:h-[400px] bg-gray-100 relative">
                            @if($car->image_url)
                                <img src="{{ $car->image_url }}" alt="{{ $car->name }}"
                                    class="w-full h-full object-cover absolute inset-0">
                            @elseif($car->hasMedia())
                                <img src="{{ $car->getFirstMediaUrl('default', 'banner') }}" alt="{{ $car->name }}"
                                    class="w-full h-full object-cover absolute inset-0">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">No Image Available
                                </div>
                            @endif
                            <div
                                class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow">
                                {{ $car->category }}
                            </div>
                        </div>
                        <div class="p-6 md:p-8">
                            <h1 class="text-3xl font-extrabold text-gray-900 mb-1">{{ $car->name }}</h1>
                            <p class="text-primary font-bold text-lg mb-6">{{ $car->variants->count() }} Type</p>

                            <div class="flex gap-4">
                                <a href="{{ route('simulasi') }}?car={{ $car->id }}"
                                    class="flex-1 bg-gray-900 hover:bg-black text-white text-center py-3 px-4 rounded-xl font-bold transition shadow-lg">
                                    Simulasi Kredit
                                </a>
                                <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya tertarik dengan mobil ' . $car->name . '. Boleh minta e-brosur?') }}"
                                    target="_blank"
                                    class="flex-1 bg-white border border-gray-200 hover:border-primary text-gray-900 hover:text-primary text-center py-3 px-4 rounded-xl font-bold transition">
                                    E-Brosur
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Table Variants -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 overflow-hidden">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-4">Daftar Harga & Tipe</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th
                                            class="px-4 py-3 bg-gray-50 text-left text-xs font-bold text-gray-500 uppercase">
                                            Type</th>
                                        <th
                                            class="px-4 py-3 bg-gray-50 text-left text-xs font-bold text-gray-500 uppercase">
                                            Harga</th>
                                        <th
                                            class="px-4 py-3 bg-gray-50 text-right text-xs font-bold text-gray-500 uppercase">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($car->variants as $variant)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-4 text-sm font-bold text-gray-900">{{ $variant->name }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-900 whitespace-nowrap">
                                                {{ number_format($variant->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-4 text-right">
                                                <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Admin') . ', saya tertarik dengan mobil ' . $car->name . ' tipe ' . $variant->name . '. Boleh tanya-tanya dulu?') }}"
                                                    target="_blank"
                                                    class="inline-flex items-center justify-center px-4 py-2 bg-[#25D366] hover:bg-[#128C7E] text-white text-xs font-bold rounded-lg transition shadow-sm hover:shadow-md">
                                                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 21.166h-.012c-1.802 0-3.568-.484-5.115-1.401l-5.694 1.494 1.521-5.55c-1.006-1.571-1.536-3.407-1.536-5.289 0-5.513 4.488-10.003 10.005-10.003 2.67 0 5.179 1.04 7.066 2.93 1.886 1.889 2.926 4.398 2.926 7.07.001 5.515-4.487 10.006-10.001 10.006h-.001l-.153.003z" />
                                                    </svg>
                                                    Chat
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Tipe</h3>
                                                    <p class="text-gray-500 text-sm">Informasi tipe dan harga untuk mobil
                                                        ini sedang diperbarui.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Descriptions -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-6">
                        <h2 class="text-xl font-bold text-gray-900 border-b pb-4">Special Features & Descriptions</h2>

                        <div class="prose prose-sm md:prose-base max-w-none text-gray-600">
                            {!! nl2br(e($car->description)) !!}
                        </div>

                        <div
                            class="flex items-center text-sm font-semibold text-gray-500 mt-8 pt-6 border-t border-gray-100">
                            <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Dilihat : {{ number_format($car->views_count) }} kali
                        </div>
                    </div>

                    <x-sales-contact />
                </div>

                <!-- SIDEBAR -->
                <div class="lg:col-span-4 space-y-8">
                    <!-- Contact Info -->
                    <div class="bg-gray-900 text-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20 22.621l-3.521-6.795c-.008.004-1.974.97-2.064 1.011-2.24 1.086-6.799-7.82-4.609-8.994l2.083-1.022-3.498-6.82-2.106 1.039c-1.639.855-2.313 2.666-2.289 4.916.075 6.948 6.809 18.071 16.922 18.071.054 0 .108 0 .162-.001 2.302-.047 3.99-1.293 4.887-2.932l-2.072-1.023h.001z" />
                            </svg>
                            Stay Connected
                        </h3>
                        <div class="space-y-3 text-sm">
                            <a href="tel:{{ $siteSettings['sales_phone'] ?? '085227888956' }}"
                                class="flex items-center gap-3 hover:text-primary transition">
                                <span class="bg-white/10 w-8 h-8 rounded-full flex items-center justify-center"><svg
                                        class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg></span>
                                {{ $siteSettings['sales_phone'] ?? '0852 2788 8956' }}
                            </a>
                            <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}"
                                target="_blank" class="flex items-center gap-3 hover:text-primary transition">
                                <span class="bg-white/10 w-8 h-8 rounded-full flex items-center justify-center"><svg
                                        class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z" />
                                    </svg></span>
                                {{ $siteSettings['sales_phone'] ?? '0852 2788 8956' }}
                            </a>
                            <a href="mailto:{{ $siteSettings['sales_email'] ?? 'daihatsubanjarnegara@gmail.com' }}"
                                class="flex items-center gap-3 hover:text-primary transition">
                                <span class="bg-white/10 w-8 h-8 rounded-full flex items-center justify-center"><svg
                                        class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg></span>
                                {{ $siteSettings['sales_email'] ?? 'daihatsubanjarnegara@gmail.com' }}
                            </a>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Recent Posts</h3>
                        <div class="space-y-4">
                            @php $recentArticles = App\Models\Article::latest()->take(5)->get(); @endphp
                            @forelse($recentArticles as $article)
                                <a href="{{ route('articles.show', $article->slug) }}" class="flex items-start gap-3 group">
                                    <svg class="w-4 h-4 text-primary mt-0.5 flex-shrink-0" fill="currentColor"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <h4
                                        class="text-sm font-semibold text-gray-600 group-hover:text-primary transition leading-tight">
                                        {{ $article->title }}</h4>
                                </a>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada artikel.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Popular Models -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Model Terpopuler
                        </h3>
                        <div class="space-y-4">
                            @php $popularCars = App\Models\Car::where('is_active', true)->orderBy('views_count', 'desc')->take(4)->get(); @endphp
                            @foreach($popularCars as $pCar)
                                <a href="{{ route('cars.show', $pCar->slug) }}"
                                    class="flex gap-4 group hover:bg-gray-50 p-2 -mx-2 rounded-xl transition">
                                    <div
                                        class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                        @if($pCar->image_url)
                                            <img src="{{ $pCar->image_url }}" alt="{{ $pCar->name }}"
                                                class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4
                                            class="font-bold text-gray-900 text-sm group-hover:text-primary transition line-clamp-1">
                                            {{ $pCar->name }}</h4>
                                        <p class="text-xs text-primary font-semibold mt-0.5">
                                            {{ $pCar->variants()->count() }} Type</p>
                                        <p class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Dilihat: {{ number_format($pCar->views_count) }}x
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>