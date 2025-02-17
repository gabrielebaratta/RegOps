<!-- Section with Stylish Boxes -->
<div class="py-16 bg-white" x-data="{ currentIndex: 0, itemsPerPage: 3, totalItems: 6 }" x-init="$nextTick(() => currentIndex = 0)" x-cloak>
    <div class="max-w-7xl mx-auto px-6 text-center">
        <div class="relative">
            <div id="scrollContainer" class="flex justify-center space-x-8 transition-transform duration-500 ease-in-out">
                <!-- Box 1 -->
                <div x-show="currentIndex === 0" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service1.png') }}" alt="Service 1" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 1</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>

                <!-- Box 2 -->
                <div x-show="currentIndex === 0" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service2.png') }}" alt="Service 2" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 2</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>

                <!-- Box 3 -->
                <div x-show="currentIndex === 0" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service3.png') }}" alt="Service 3" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 3</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>

                <!-- Box 4 -->
                <div x-show="currentIndex === 1" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service4.png') }}" alt="Service 4" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 4</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>

                <!-- Box 5 -->
                <div x-show="currentIndex === 1" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service5.png') }}" alt="Service 5" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 5</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>

                <!-- Box 6 -->
                <div x-show="currentIndex === 1" x-transition:enter="transition transform duration-500 ease-in-out opacity-0 translate-x-10" x-transition:leave="transition transform duration-500 ease-in-out opacity-0 translate-x-10" class="bg-white p-8 rounded-lg shadow-md flex-none w-64">
                    <img src="{{ asset('images/service6.png') }}" alt="Service 6" class="w-24 h-24 mx-auto mb-4">
                    <h3 class="text-xl font-bold mb-2">Service 6</h3>
                    <p class="text-gray-700">Coming Soon</p>
                </div>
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
