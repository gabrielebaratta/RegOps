
@extends('layouts.project')
    @section('rightcontent')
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
    @endsection

