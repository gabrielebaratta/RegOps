@props(['type' => null])
@php
    // Definisci i colori in base al tipo di alert
    $alertClasses = [
        'success' => 'bg-green-100 border border-green-300 text-green-800',
        'error'   => 'bg-red-100 border border-red-300 text-red-800',
        'info'    => 'bg-blue-100 border border-blue-300 text-blue-800',
        'warning' => 'bg-yellow-100 border border-yellow-300 text-yellow-800',
    ];

    // Usa la classe corrispondente al tipo passato
    $classes = $alertClasses[$type] ?? $alertClasses['info'];
@endphp

<div class="flex items-center justify-between px-4 py-3 rounded-lg {{ $classes }}" role="alert">
    <div class="flex items-center">
        <!-- Icona per l'alert (puoi cambiarla a seconda del tipo) -->
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            @if($type === 'success')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m1-4a9 9 0 11-6.586 15.586A9 9 0 1114 4z"></path>
            @elseif($type === 'error')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6m6 6V6m0 12v-6"></path>
            @elseif($type === 'warning')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m2-4h.01M12 18h.01M19 9l-7-7-7 7h14z"></path>
            @else
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m2-4h.01M12 18h.01M19 9l-7-7-7 7h14z"></path>
            @endif
        </svg>
        <!-- Slot per il contenuto dell'alert -->
        <p>{{ $slot }}</p>
    </div>
    <!-- Bottone di chiusura (opzionale) -->
    <button class="text-gray-500 focus:outline-none hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>
