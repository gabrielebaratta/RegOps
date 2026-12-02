@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{ __('Software Hazards') }}</h2>
        @forelse($hazards as $hazard)
            <div class="m-2 bg-gray-50 p-4 border-gray-100 border-b">
                <p class="text-xs">{{ $hazard->formatted_progressive_id }}</p>
                <p class="font-bold">{{ $hazard->name }}</p>
                <p class="text-gray-800">{{ $hazard->description }}</p>
            </div>
        @empty
            <p class="text-xl">{{ __('No hazards have been recorded for this version.') }}</p>
        @endforelse
    </div>
@endsection
