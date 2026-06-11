@props(['items' => []])

@if(count($items) > 0)
    <nav class="text-sm font-medium text-gray-500 mb-8 overflow-x-auto">
        <ol class="list-none p-0 inline-flex whitespace-nowrap">
            @foreach($items as $index => $item)
                @if($loop->last || empty($item['url']))
                    <li>
                        <span class="text-gray-900 font-semibold" aria-current="page">{{ $item['name'] }}</span>
                    </li>
                @else
                    <li class="flex items-center">
                        <a href="{{ $item['url'] }}" class="hover:text-primary transition">{{ $item['name'] }}</a>
                        <svg class="fill-current w-3 h-3 mx-3 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 320 512">
                            <path
                                d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z" />
                        </svg>
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif