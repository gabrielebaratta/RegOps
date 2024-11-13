
@props([
    'href' => '#',           // Link di default
    'color' => 'text-blue-500', // Colore di default
    'margin' => ''
])

<div class="border-blue-950 w-full {{$margin}}">
<a href="{{ $href }}" class="pl-6 w-full block py-2 {{ $color }} hover:font-bold hover:bg-gray-50">
    {{ $slot }}
</a>
    </div>
