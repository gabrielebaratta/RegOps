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
                            <x-slot name="content">@include('projects.partials.create-project-system-form', ['project' => $project])</x-slot>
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
                            <x-slot name="content">@include('projects.partials.create-project-design-phases', ['project' => $project])</x-slot>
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
                            <x-slot name="content">@include('projects.partials.create-project-team-form', ['project' => $project])</x-slot>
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
                            <x-slot name="content">@include('projects.partials.create-project-programming-languages-form', ['project' => $project])</x-slot>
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
