@extends('layouts.project')

@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">Crea Nuovi Software Systems</h2>

        <form method="POST" action="{{ route('project.software.system.store', ['id' => $project->id]) }}" class="mt-6 space-y-6">
            @csrf

            <!-- Campi nascosti per project_id e version_id -->
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="hidden" name="version_id" id="version_id" value="{{ is_null($version) ? $project->version()->latest()->first()->id : $version->id }}">

            <div id="softwareSystemsContainer">
                @forelse ($project->softwareSystem()->get() as $index => $system)
                    <div class="software-system-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
                        <!-- Nome -->
                        <div class="mb-4">
                            <x-input-label for="name_{{ $index }}" :value="__('Nome')" />
                            <input type="text" name="name[{{ $index }}]" value="{{ $system->name }}" required
                                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                            <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2" />
                        </div>

                        <!-- Descrizione -->
                        <div class="mb-4">
                            <x-input-label for="description_{{ $index }}" :value="__('Descrizione')" />
                            <textarea name="description[{{ $index }}]" rows="3" required
                                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $system->description }}</textarea>
                            <x-input-error :messages="$errors->get('description.'.$index)" class="mt-2" />
                        </div>

                        <!-- Pulsante Rimuovi -->
                        <button type="button" onclick="removeSoftwareSystem(this)"
                                class="text-red-500 hover:text-red-700 font-semibold">
                            {{ __('Rimuovi') }}
                        </button>
                    </div>
                @empty
                    <p class="my-2">{{ __('Nessun Software System aggiunto.') }}</p>
                @endforelse
            </div>

            <!-- Pulsante Aggiungi Software System -->
            <button type="button" onclick="addSoftwareSystem()"
                    class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
                {{ __('Aggiungi Software System') }}
            </button>

            <!-- Pulsanti di Azione -->
            <div class="flex items-center gap-4 mt-6">
                <button type="submit" name="action" value="save"
                        class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:outline-none focus:bg-green-700 focus:ring focus:ring-green-300">
                    {{ __('Salva') }}
                </button>

                @if (session('status') === 'software-system-created')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600"
                    >{{ __('Software System creato con successo.') }}</p>
                @endif
            </div>
        </form>
    </div>

    <!-- Template per Nuovi Software Systems -->
    <div id="newSoftwareSystemTemplate" style="display: none;">
        <div class="software-system-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
            <!-- Nome -->
            <div class="mb-4">
                <x-input-label for="name_new" :value="__('Nome')" />
                <input type="text" name="name[]" required
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                <x-input-error :messages="$errors->get('name.*')" class="mt-2" />
            </div>

            <!-- Descrizione -->
            <div class="mb-4">
                <x-input-label for="description_new" :value="__('Descrizione')" />
                <textarea name="description[]" rows="3" required
                          class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
                <x-input-error :messages="$errors->get('description.*')" class="mt-2" />
            </div>

            <!-- Pulsante Rimuovi -->
            <button type="button" onclick="removeSoftwareSystem(this)"
                    class="text-red-500 hover:text-red-700 font-semibold">
                {{ __('Rimuovi') }}
            </button>
        </div>
    </div>

    <script>
        let newSoftwareSystemIndex = {{ $project->softwareSystem()->count() }};

        function addSoftwareSystem() {
            const container = document.getElementById('softwareSystemsContainer');
            const template = document.getElementById('newSoftwareSystemTemplate').children[0].cloneNode(true);

            // Aggiorna i nomi degli input con l'indice
            template.querySelectorAll('input[name="name[]"]').forEach(input => {
                input.name = `name[${newSoftwareSystemIndex}]`;
            });
            template.querySelectorAll('textarea[name="description[]"]').forEach(textarea => {
                textarea.name = `description[${newSoftwareSystemIndex}]`;
            });

            container.appendChild(template);
            newSoftwareSystemIndex++;
        }

        function removeSoftwareSystem(button) {
            button.closest('.software-system-entry').remove();
        }
    </script>
@endsection
