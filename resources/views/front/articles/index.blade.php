<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Artikel', 'url' => null]
    ]" />

            <div class="text-center mb-12">
                <span class="text-primary font-semibold text-sm uppercase tracking-wider">Berita & Informasi</span>
                <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mt-2">Artikel Seputar Daihatsu</h1>
                <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">Dapatkan tips perawatan, info produk, dan berita
                    terkini dari Dealer Daihatsu Wonosobo.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @forelse($articles as $article)
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col">
                        <div class="h-48 bg-gray-200 relative overflow-hidden">
                            @if($article->image_url)
                                <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                                    class="w-full h-full object-cover">
                            @elseif($article->hasMedia())
                                <img src="{{ $article->getFirstMediaUrl('default', 'thumb') }}"
                                    class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&h=400&fit=crop"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <span class="text-xs font-semibold text-primary mb-2">
                                {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}
                            </span>
                            <h2 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2">{{ $article->title }}</h2>
                            <p class="text-sm text-gray-500 mb-4 line-clamp-3">
                                {{ Str::limit(strip_tags($article->content), 150) }}</p>

                            <a href="{{ route('articles.show', $article->slug) }}"
                                class="mt-auto inline-flex items-center text-primary font-bold text-sm hover:text-red-700 transition">
                                Baca Selengkapnya <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full flex flex-col items-center justify-center p-16 bg-white rounded-3xl border border-dashed border-gray-300 shadow-sm">
                        <svg class="w-20 h-20 text-gray-300 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20a2 2 0 012 2v10a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Artikel</h3>
                        <p class="text-gray-500 font-medium text-center">Mohon maaf, saat ini belum ada artikel atau berita
                            yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if(method_exists($articles, 'links'))
                <div class="mt-8 flex justify-center">
                    {{ $articles->links() }}
                </div>
            @endif

            <x-sales-contact />
        </div>
    </div>
</x-layouts.app>