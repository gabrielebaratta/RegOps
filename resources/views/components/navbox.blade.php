<!-- Section with Stylish Boxes -->
@php
    $title = $title ?? 'Default Title';
    $description = $description ?? 'Default Description';
    $boxes = $boxes ?? [];
    $itemsPerPage = $itemsPerPage ?? 3;
    $totalItems = count($boxes);
@endphp

<div class="py-16 bg-white" x-data="{ currentIndex: 0, itemsPerPage: {{ $itemsPerPage }}, totalItems: {{ $totalItems }} }" x-init="$nextTick(() => currentIndex = 0)" x-cloak>
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">{{ $title }}</h2>
        <p class="text-lg text-gray-700 mb-8">{{ $description }}</p>
        <div class="relative">
            <div id="scrollContainer" class="flex justify-center space-x-8 transition-transform duration-500 ease-in-out">
                @foreach ($boxes as $index => $box)
                    <div x-show="currentIndex === {{ $itemsPerPage > 0 ? floor($index / $itemsPerPage) : 0 }}" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                        <img src="{{ asset($box['image']) }}" alt="{{ $box['title'] }}" class="w-24 h-24 mx-auto mb-4">
                        <h3 class="text-xl font-bold mb-2">{{ $box['title'] }}</h3>
                        <p class="text-gray-700">{{ $box['description'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Scroll Left Button -->
            <button @click="currentIndex = Math.max(currentIndex - 1, 0)" class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-6 py-3 rounded-full shadow-lg hover:bg-gray-700 transition-colors duration-300">
                &#9664;
            </button>

            <!-- Scroll Right Button -->
            <button @click="currentIndex = Math.min(currentIndex + 1, Math.floor(totalItems / itemsPerPage) - 1)" class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-6 py-3 rounded-full shadow-lg hover:bg-gray-700 transition-colors duration-300">
                &#9654;
            </button>
        </div>
    </div>
</div>
