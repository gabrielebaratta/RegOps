<x-app-layout>
<x-slot name="header">
    <div class="sm:ml-48 ml-0 py-1 flex justify-between items-center py-1 px-6 w-full">
        <!-- Titolo del progetto allineato a sinistra -->
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->name }}
        </h2>

        <!-- Dropdown versione allineato a destra -->
        <div class="flex-shrink-0">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button id="project-version-selector" type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                        <div>Version: {{$version->name}}</div>
                        <div class="ms-1">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>
                </x-slot>
                <x-slot name="content">
                    @foreach($project->version()->get() as $v)
                        <x-dropdown-link :href="route('project.show', [$project->id, $v->id])">
                            {{ $v->name }}
                        </x-dropdown-link>
                    @endforeach
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</x-slot>


    <div class="sm:ml-48 ml-0 py-12">
        <div class="container mx-auto">
            @if($project->system()->get()->isEmpty())
                <x-alert type="warning">
                    {{__("WARNING: You didn't set project details!")}}
                </x-alert>
            @endif
            @if (session('success'))
                <x-alert type="success">
                    {{__("SUCCESS: ").session('success')}}
                </x-alert>
            @endif
                @if (session('error'))
                <x-alert type="error">
                    {{__("ERROR: ").session('error')}}
                </x-alert>
            @endif

            <div class="flex flex-col md:flex-row">
                @if(!$project->system()->get()->isEmpty())
                    <div class="w-full md:w-1/4 p-2">
                        @include('projects.partials.left-menu', ['project' => $project, 'version' => $version])
                    </div>
                @endif

                <!-- Colonna 3/4 -->
                <div class="w-full {{$project->system()->get()->isEmpty() ? '' : 'md:w-3/4'}} p-2">
                    @yield('rightcontent')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
