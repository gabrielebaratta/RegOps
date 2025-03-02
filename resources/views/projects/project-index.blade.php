<x-app-layout>
    <div class="sm:ml-48 ml-0 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Created projects') }}
                </h2>
                <button id="new-project-button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('New Project') }}
                </button>
            </div>
            
            <div id="create-project-form" class="hidden mt-4 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-white shadow sm:rounded-lg p-6">
                @include('projects.partials.create-project-form')
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Project Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Description
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Created At
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Master
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Go to Project
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($user->project()->get() as $project)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
                                        {{ $project->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $project->description }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $project->created_at->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $project->team()->where('role', 'Master')->pluck('name')->implode(', ') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <x-go-to-project-button :projectId="$project->id" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('No projects found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <script>
                document.getElementById('new-project-button').addEventListener('click', function() {
                    var form = document.getElementById('create-project-form');
                    var button = document.getElementById('new-project-button');
                    if (form.classList.contains('hidden')) {
                        form.classList.remove('hidden');
                        button.textContent = 'Close';
                        button.classList.remove('bg-blue-500', 'hover:bg-blue-700');
                        button.classList.add('bg-red-500', 'hover:bg-red-700');
                    } else {
                        form.classList.add('hidden');
                        button.textContent = 'New Project';
                        button.classList.remove('bg-red-500', 'hover:bg-red-700');
                        button.classList.add('bg-blue-500', 'hover:bg-blue-700');
                    }
                });
            </script>
</x-app-layout>