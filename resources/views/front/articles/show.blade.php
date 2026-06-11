<x-layouts.app>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Artikel', 'url' => route('articles.index')],
        ['name' => Str::limit($article->title, 40), 'url' => null]
    ]" />

            <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
                <div class="h-64 sm:h-80 md:h-[400px] relative bg-gray-100">
                    @if($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    @elseif($article->hasMedia())
                        <img src="{{ $article->getFirstMediaUrl('default', 'banner') }}" alt="{{ $article->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&h=800&fit=crop"
                            class="w-full h-full object-cover">
                    @endif
                </div>

                <div class="p-8 lg:p-12">
                    <div class="flex items-center text-sm text-gray-500 mb-6 gap-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            {{ number_format($article->views_count) }} kali dibaca
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-8 leading-tight">
                        {{ $article->title }}</h1>

                    <div class="prose prose-lg max-w-none text-gray-700 prose-a:text-primary prose-img:rounded-xl">
                        {!! $article->content !!}
                    </div>

                    <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center font-bold text-gray-400">
                                AF
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Ade Fatchurochman</p>
                                <p class="text-xs text-gray-500">Sales Executive</p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <!-- Share buttons -->
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                                target="_blank"
                                class="w-10 h-10 rounded-full bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 21.166h-.012c-1.802 0-3.568-.484-5.115-1.401l-5.694 1.494 1.521-5.55c-1.006-1.571-1.536-3.407-1.536-5.289 0-5.513 4.488-10.003 10.005-10.003 2.67 0 5.179 1.04 7.066 2.93 1.886 1.889 2.926 4.398 2.926 7.07.001 5.515-4.487 10.006-10.001 10.006h-.001l-.153.003z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            <x-sales-contact />
        </div>
    </div>
</x-layouts.app>