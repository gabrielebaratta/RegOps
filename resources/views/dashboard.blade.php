<x-app-layout>
    <div class="sm:ml-48 ml-0 py-12"> <!-- margine sinistro per adattare il contenuto -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Hi ") }} <strong>{{ Auth::user()->name }}</strong>{{ __("!") }}
                </div>
            </div>

            <!-- Project Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative" style="width: 200px; height: 200px;">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4">{{ __('Project') }}</h3>
                    @if($project = Auth::user()->project()->first())
                        <p class="mb-4"> {{ $project->name }}</p>
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2">
                            <x-go-to-project-button :projectId="$project->id" />
                        </div>
                    @else
                        <p>{{ __('You are not part of any project.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
