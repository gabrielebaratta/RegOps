<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->name}}
        </h2>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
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
    </x-slot>


    <div class="py-12">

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

                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Define new version of project details")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-system-form', ['project' => $project, 'version' => $version])</x-slot>
                        </x-collapsible>
                    </div>

                    @if($project->system()->get()->isNotEmpty())
                    <div class="p-4 bg-white shadow sm:rounded-lg mt-4">
                        <h2 class="text-2xl">{{__("Project Design Phases")}}</h2>

                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Design Phases")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-design-phases', ['project' => $project, 'version' => $version])</x-slot>
                        </x-collapsible>
                    </div>

                    <div class="p-4 bg-white shadow sm:rounded-lg mt-4">
                        <h2 class="text-2xl">{{__("Project Team")}}</h2>

                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Project Team Members")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-team-form', ['project' => $project, 'version' => $version])</x-slot>
                        </x-collapsible>
                    </div>

                        <div class="p-4 bg-white shadow sm:rounded-lg mt-4">
                        <h2 class="text-2xl">{{__("Used Programming Languages")}}</h2>
                            <p class="py-2">{{__("List the languages you’ll be using, including compiler and language versions")}}</p>
                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Programming Languages")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-programming-languages-form', ['project' => $project, 'version' => $version])</x-slot>
                        </x-collapsible>
                    </div>

                        <div class="p-4 bg-white shadow sm:rounded-lg mt-4">
                        <h2 class="text-2xl">{{__("Used Development Software")}}</h2>
                            <p class="py-2">{{__("List software used to support development, e.g., IDEs")}}</p>
                        <x-collapsible>
                            <x-slot name="button">
                                <h2 class="font-bold text-lg">
                                    {{__("Development Software")}}
                                </h2>
                            </x-slot>
                            <x-slot name="content">@include('projects.partials.create-project-development-software-form', ['project' => $project])</x-slot>
                        </x-collapsible>
                    </div>

                    @endif

                </div>
            </div>
        </div>


    </div>
</x-app-layout>
