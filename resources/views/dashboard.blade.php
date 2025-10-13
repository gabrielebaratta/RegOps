<x-app-layout>
    <div class="sm:ml-48 ml-0 py-12"> <!-- margine sinistro per adattare il contenuto -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Welcome back ") }} <strong>{{ Auth::user()->firstname }}</strong>{{ __("!") }}
                </div>
            </div> 
            <!-- Contenitore Principale -->
            <div class="flex flex-col sm:flex-row gap-6 mt-6">
                <!-- Sinistra (Grafico) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg w-full sm:w-1/2 p-6 flex-grow flex flex-col justify-end mt-auto sm:mt-0 h-full">
                    <div class="relative h-full w-full">
                        <canvas id="teamMembersChart" class="h-full w-full"></canvas> 
                    </div>
                </div>

                <!-- Destro (Quadrati) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg w-full sm:w-1/2 p-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-blue-200 h-40 sm:h-48 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center justify-center p-4 text-center">
                            <!-- Icona -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 sm:h-10 sm:w-10 text-blue-800 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                            <span class="text-4xl sm:text-5xl font-bold text-blue-800">{{ $userCount }}</span>
                            <!-- Testo Descrittivo -->
                            <span class="text-sm sm:text-base text-blue-900 mt-2">{{ __("Registered users on the platform") }}</span>
                        </div>
                        <div class="bg-green-200 h-40 sm:h-48 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center justify-center p-4 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 sm:h-10 sm:w-10 text-green-800 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span class="text-4xl sm:text-5xl font-bold text-green-800">{{ $projectsCount }}</span>
                            <span class="text-sm sm:text-base text-green-900 mt-2">{{ __("Projects you are part of") }}</span>
                        </div>
                        <div class="bg-yellow-200 h-40 sm:h-48 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center justify-center p-4 text-center">
                            <label for="favoriteProjects" class="block text-sm font-medium text-gray-700"> <strong>{{ __("Your Favorite Projects") }}<strong> </label>
                            <ul id="favoriteProjects" class="mt-1 block w-full text-base border-gray-300 focus:outline-none sm:text-sm rounded-md overflow-y-auto max-h-32 sm:max-h-40">
                                @foreach($user->favoriteProjects as $project)
                                    <li class="mt-2">
                                        <a href="{{ route('project.show', $project->id) }}" class="text-blue-500 hover:text-blue-700 transition-colors duration-200 font-bold text-lg">
                                            {{ $project->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="bg-red-200 h-40 sm:h-48 rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300 flex flex-col items-center justify-center p-4 text-center">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var projectNames = {!! json_encode($projectNames) !!};
            var teamMembersCount = {!! json_encode($teamMembersCount) !!};

            var ctx = document.getElementById('teamMembersChart').getContext('2d');
            var teamMembersChart = new Chart(ctx, {
                type: 'bar', // tipo grafico 
                data: {
                    labels: projectNames, // Array di nomi dei progetti
                    datasets: [{
                        label: 'Team Members',
                        data: teamMembersCount, // Array di conteggi dei membri del team per progetto
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.5)', // Colore più vivace
                        borderWidth: 1,
                        borderRadius: 5, // Bordi arrotondati per le barre
                        hoverBackgroundColor: 'rgba(75, 192, 192, 0.8)', // Colore al passaggio del mouse
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 50, // massimo della scala a 50
                            grid: {
                                color: 'rgba(200, 200, 200, 0.2)', // Griglia  leggera
                            },
                            title: {
                                display: true,
                                text: 'Number of Members',
                                font: {
                                    weight: 'bold'
                                }
                                
                            }
                        },
                        x: {
                            grid: {
                                display: false, // no griglia asse X
                            },
                            title: {
                                display: true,
                                text: 'Projects',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
