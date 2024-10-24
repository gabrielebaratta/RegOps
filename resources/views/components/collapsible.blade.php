<div x-data="{ isOpen: false }" class="container mx-auto p-5">
    <!-- Bottone per espandere/contrarre -->
    <button @click="isOpen = !isOpen" class="flex items-center py-2 focus:outline-none border-b-2 border-b-blue-950">
        {{$button}}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transition-transform duration-300" :class="isOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Sezione collapsible -->
    <div x-show="isOpen" x-transition class="mt-2 p-2 bg-white sm:rounded-lg">
        {{$content}}
    </div>
</div>
