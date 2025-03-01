<x-app-layout>

    <div class="sm:ml-48 ml-0 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Created projects') }}
                </h2>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div class="flex flex-wrap gap-4">
                    @forelse ($user->project()->get() as $project)
                        <div class="bg-white dark:bg-blue-300 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 ease-in-out overflow-hidden flex items-stretch w-48 h-48">
                            <div class="p-6 flex flex-col justify-between w-full">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-900">
                                        {{ $project->name }}
                                    </h3>
                                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-900">
                                        {{ $project->description }}
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <x-go-to-project-button :projectId="$project->id" />
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8">
                            <p class="text-lg text-gray-600 dark:text-gray-400">
                                {{ __('No projects found.') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('projects.partials.create-project-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
