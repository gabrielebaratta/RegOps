<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->name}}
        </h2>
    </x-slot>


    <div class="py-12">

        <div class="container mx-auto">
            @if($project->system()->get()->isEmpty())
                <x-alert type="warning">
                    {{__("WARNING: You didn't set project details!")}}
                </x-alert>
            @endif
            @isset($succes)
                <x-alert type="warning">
                    {{__("SUCCESS: System Details Created")}}
                </x-alert>
                @endisset

            <div class="flex flex-col md:flex-row">
                <!-- Colonna 1/4 -->
                <div class="w-full md:w-1/4 p-2">
                    <div class="p-4 bg-white shadow sm:rounded-lg">

                    </div>
                </div>
                <!-- Colonna 3/4 -->
                <div class="w-full md:w-3/4 p-2">

                    <div class="p-4 bg-white shadow sm:rounded-lg">
                        <h2 class="text-2xl">{{__("Project System")}}</h2>
                        @if($project->system()->get()->isNotEmpty())
                            <x-collapsible>
                                <x-slot name="button">
                                    <h2 class="font-bold text-lg">
                                        {{__("Software System Versions")}}
                                    </h2>
                                </x-slot>
                                <x-slot name="content">
                                    @foreach($project->system()->get() as $system)
                                        <div class="flex justify-between items-center p-4 border shadow-md mt-2 rounded-lg">
                                            <!-- Parte Sinistra: Nome e Data di Creazione -->
                                            <div>
                                                <p class="text-lg font-semibold">{{ $system->created_at->format('d-m-Y H:m') }}</p>
                                            </div>

                                            <!-- Parte Destra: Icona con il link -->
                                            <div>
                                                <a href="{{ route('project.system.show', [$project->id, $system->id]) }}" class="text-blue-500 hover:text-blue-700">
                                                    <!-- Usa un'icona tipo "visualizza" (un occhio) -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm7-3.5s-1.5 3.5-7 3.5-7-3.5-7-3.5S5 8 12 8s7-3.5 7-3.5z" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach

                                </x-slot>
                            </x-collapsible>
                        @endif
                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Define new version of project details")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-system-form', ['project' => $project])</x-slot>
                        </x-collapsible>
                    </div>
                </div>
            </div>
        </div>


        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">

                </div>
                <div class="max-w-xl">

                </div>
            </div>
            @empty($project->system()->get())
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">


                    </div>
                </div>
            @endempty
        </div>
    </div>
</x-app-layout>
