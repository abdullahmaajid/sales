<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Promo', 'url' => route('promos.index')],
        ['name' => $promo->title, 'url' => null]
    ]" />

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
                <div class="h-64 sm:h-80 md:h-96 relative bg-gray-100">
                    @if($promo->image_url)
                        <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="w-full h-full object-cover">
                    @elseif($promo->hasMedia())
                        <img src="{{ $promo->getFirstMediaUrl('default', 'banner') }}" alt="{{ $promo->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-red-600 to-red-900"></div>
                    @endif
                </div>

                <div class="p-8 lg:p-12">
                    @if($promo->end_date)
                        <div
                            class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold mb-4">
                            Berlaku hingga {{ \Carbon\Carbon::parse($promo->end_date)->format('d M Y') }}
                        </div>
                    @endif
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">{{ $promo->title }}</h1>

                    <div class="prose prose-red max-w-none mb-8 text-gray-600">
                        {!! nl2br(e($promo->description)) !!}
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-3">Ingin Mengambil Promo Ini?</h3>
                        <p class="text-sm text-gray-600 mb-4">Klik tombol di bawah untuk langsung terhubung dengan Sales
                            Executive kami melalui WhatsApp untuk klaim dan proses lebih lanjut.</p>
                        <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya tertarik mengambil ' . $promo->title) }}"
                            target="_blank"
                            class="inline-flex items-center justify-center bg-[#25D366] hover:bg-[#128C7E] text-white px-6 py-3 rounded-lg font-bold transition shadow-lg hover:shadow-green-500/30 gap-2 w-full sm:w-auto">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 21.166h-.012c-1.802 0-3.568-.484-5.115-1.401l-5.694 1.494 1.521-5.55c-1.006-1.571-1.536-3.407-1.536-5.289 0-5.513 4.488-10.003 10.005-10.003 2.67 0 5.179 1.04 7.066 2.93 1.886 1.889 2.926 4.398 2.926 7.07.001 5.515-4.487 10.006-10.001 10.006h-.001l-.153.003z" />
                            </svg>
                            Klaim Promo via WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <x-sales-contact />
        </div>
    </div>
</x-layouts.app>