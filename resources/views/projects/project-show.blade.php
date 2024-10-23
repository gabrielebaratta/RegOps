<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->name}}
        </h2>
    </x-slot>



    <div class="py-12">

        <div class="container mx-auto">
            <div class="flex flex-col md:flex-row">
                <!-- Colonna 1/4 -->
                <div class="w-full md:w-1/4 p-2">
                    <div class="p-4 bg-white shadow sm:rounded-lg">
                        Contenuto della colonna 1/4
                    </div>
                </div>
                <!-- Colonna 3/4 -->
                <div class="w-full md:w-3/4 p-2">
                    <div class="p-4 bg-white shadow sm:rounded-lg">
                        Contenuto della colonna 3/4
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

                    @include('projects.partials.create-project-system')
                </div>
            </div>
            @endempty
        </div>
    </div>
</x-app-layout>
