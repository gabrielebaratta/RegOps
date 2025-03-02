<x-app-layout>
    <div class="sm:ml-48 ml-0 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Edit Project Members') }}
                </h2>
            </div>

            <!-- Menu a tendina per selezionare il progetto -->
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-between items-center">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Selected Project') }}
                    </h2>
                    <label for="project-select" class="sr-only">Select Project</label>
                    <select id="project-select" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Select a project</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tabelle dei team dei progetti -->
            @foreach ($projects as $project)
                <div id="project-{{ $project->id }}" class="project-table max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8" style="display: none;">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                        <div class="px-6 py-3 flex justify-between items-center">
                            <h3 class="text-left text-lg font-medium text-gray-900 dark:text-gray-200">
                                {{ $project->name }}
                            </h3>
                            <!-- Pulsante "Aggiungi membro" -->
                            @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists())
                                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    {{ __('Add Member') }}
                                </button>
                            @endif
                        </div>
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        User Name
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Role
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($project->team as $member)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-200">
                                            {{ $member->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $member->role ?? 'No role assigned' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <!-- Icona di modifica -->
                                            @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists())
                                                <button class="text-red-500 hover:text-red-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('No team members found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        // Gestione del menu a tendina per selezionare il progetto
        document.getElementById('project-select').addEventListener('change', function() {
            // Nascondi tutte le tabelle dei progetti
            document.querySelectorAll('.project-table').forEach(function(table) {
                table.style.display = 'none';
            });

            // Mostra solo la tabella del progetto selezionato
            const selectedProjectId = this.value;
            if (selectedProjectId) {
                document.getElementById('project-' + selectedProjectId).style.display = 'block';
            }
        });
    </script>
</x-app-layout>