@extends('layouts.project')

@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl">Create New Software Systems</h2>
            <div class="flex space-x-2">
                <!-- Pulsante Aggiungi Software System -->
                <button type="button" onclick="addSoftwareSystem()"
                        class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
                    {{ __('Add Software System') }}
                </button>

                <!-- Pulsante Salva Modifiche -->
                <button type="submit" form="softwareSystemForm" name="action" value="save"
                        class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:outline-none focus:bg-green-700 focus:ring focus:ring-green-300">
                    {{ __('Save Changes') }}
                </button>
            </div>
        </div>

        <form id="softwareSystemForm" method="POST" action="{{ route('project.software.system.store', ['id' => $project->id]) }}" class="mt-6 space-y-6">
            @csrf

            <!-- Campi nascosti per project_id e version_id -->
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <input type="hidden" name="version_id" id="version_id" value="{{ is_null($version) ? $project->version()->latest()->first()->id : $version->id }}">

            <div id="softwareSystemsContainer" class="grid grid-cols-4 gap-4">
                @forelse ($project->softwareSystem()->get() as $index => $system)
                    <div class="software-system-entry p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center cursor-pointer w-full"
                         style="background-color: {{ $system->color ?? '#f3f4f6' }};"
                         onclick="toggleDetails(this)">
                        <input type="hidden" name="name[{{ $index }}]" value="{{ $system->name }}">
                        <input type="hidden" name="description[{{ $index }}]" value="{{ $system->description }}">
                        <input type="hidden" name="color[{{ $index }}]" value="{{ $system->color ?? '#f3f4f6' }}">
                        <input type="checkbox" name="selected_systems[]" class="hidden" value="{{ $index }}">
                        <span>{{ $system->name }}</span>
                    </div>
                @empty
                    <p class="my-2">{{ __('No Software Systems added.') }}</p>
                @endforelse
            </div>
        </form>
    </div>

    <!-- Template per Nuovi Software Systems -->
    <div id="newSoftwareSystemTemplate" style="display: none;">
        <div class="software-system-entry p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center cursor-pointer w-full"
             style="background-color: #f3f4f6;"
             onclick="toggleDetails(this)">
            <input type="hidden" name="name[]" value="">
            <input type="hidden" name="description[]" value="">
            <input type="hidden" name="color[]" value="#f3f4f6">
            <input type="checkbox" name="selected_systems[]" class="hidden" value="">
            <span>Nuovo Software System</span>
        </div>
    </div>

    <!-- Popup per Modifica Software System -->
    <div id="softwareSystemPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-lg w-1/3">
            <h3 class="text-lg font-semibold mb-4">Modifica Software System</h3>
            <form id="softwareSystemPopupForm">
                <!-- Nome -->
                <div class="mb-4">
                    <x-input-label for="popup_name" :value="__('Name')" />
                    <input type="text" id="popup_name" name="popup_name" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                </div>

                <!-- Descrizione -->
                <div class="mb-4">
                    <x-input-label for="popup_description" :value="__('Description')" />
                    <textarea id="popup_description" name="popup_description" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
                </div>

                <!-- Messaggio di errore -->
                <div id="error_message" class="text-red-500 mb-4 hidden">Name and Description are required fields.</div>

                <!-- Selezione Colore -->
                <div class="mb-4">
                    <x-input-label :value="__('Color')" />
                    <div class="flex space-x-2 mt-1">
                        <button type="button" onclick="selectColor('#ffcccc')" class="w-8 h-8 rounded-full bg-red-200 hover:bg-red-300 color-button" data-color="#ffcccc"></button>
                        <button type="button" onclick="selectColor('#fff3cc')" class="w-8 h-8 rounded-full bg-yellow-200 hover:bg-yellow-300 color-button" data-color="#fff3cc"></button>
                        <button type="button" onclick="selectColor('#ccffcc')" class="w-8 h-8 rounded-full bg-green-200 hover:bg-green-300 color-button" data-color="#ccffcc"></button>
                        <button type="button" onclick="selectColor('#f3f4f6')" class="w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 color-button" data-color="#f3f4f6"></button>
                    </div>
                    <input type="hidden" id="popup_color" name="popup_color" value="#f3f4f6">
                </div>

                <!-- Pulsanti -->
                <div class="flex justify-end space-x-4">
                    <button type="button" id="removeButton" onclick="removeCurrentSystem()"
                            class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 hidden">
                        Delete
                    </button>
                    <button type="button" onclick="closePopup()"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Close
                    </button>
                    <button type="button" onclick="savePopupChanges()"
                            class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                        Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Messaggio di avviso -->
    <div id="saveReminder" class="fixed bottom-4 right-4 bg-yellow-200 text-yellow-800 p-4 rounded-lg shadow-lg hidden">
        Remember to save your changes!
    </div>

    <script>
        let newSoftwareSystemIndex = {{ $project->softwareSystem()->count() }};
        let currentEditingSystem = null;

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
            template.querySelectorAll('input[name="color[]"]').forEach(input => {
                input.name = `color[${newSoftwareSystemIndex}]`;
            });
            template.querySelectorAll('input[name="selected_systems[]"]').forEach(input => {
                input.value = newSoftwareSystemIndex;
            });

            container.appendChild(template);
            newSoftwareSystemIndex++;
        }

        function removeSelectedSystems() {
            const selectedCheckboxes = document.querySelectorAll('input[name="selected_systems[]"]:checked');
            selectedCheckboxes.forEach(checkbox => {
                checkbox.closest('.software-system-entry').remove();
            });
        }

        function toggleCheckboxes() {
            const checkboxes = document.querySelectorAll('input[name="selected_systems[]"]');
            checkboxes.forEach(checkbox => {
                checkbox.classList.toggle('hidden');
            });
        }

        function toggleDetails(input) {
            const systemEntry = input.closest('.software-system-entry');
            openPopup(systemEntry);
        }

        function openPopup(systemEntry) {
            const popup = document.getElementById('softwareSystemPopup');
            const nameInput = popup.querySelector('#popup_name');
            const descriptionInput = popup.querySelector('#popup_description');
            const colorInput = popup.querySelector('#popup_color');
            const removeButton = document.getElementById('removeButton');

            // Recupera i valori correnti
            const name = systemEntry.querySelector('input[name^="name"]').value;
            const description = systemEntry.querySelector('input[name^="description"]').value;
            const color = systemEntry.querySelector('input[name^="color"]').value;

            // Imposta i valori nel popup
            nameInput.value = name;
            descriptionInput.value = description;
            colorInput.value = color;

            // Aggiorna la visualizzazione del colore selezionato
            const colorButtons = document.querySelectorAll('.color-button');
            colorButtons.forEach(button => {
                button.classList.remove('selected');
            });
            document.querySelector(`.color-button[data-color="${color}"]`).classList.add('selected');

            // Mostra il popup
            popup.classList.remove('hidden');

            // Mostra il pulsante Rimuovi
            removeButton.classList.remove('hidden');

            // Memorizza l'elemento corrente in modifica
            currentEditingSystem = systemEntry;
        }

        function closePopup() {
            const popup = document.getElementById('softwareSystemPopup');
            const removeButton = document.getElementById('removeButton');
            popup.classList.add('hidden');
            removeButton.classList.add('hidden');
            currentEditingSystem = null;

            // Mostra il messaggio di avviso
            const saveReminder = document.getElementById('saveReminder');
            saveReminder.classList.remove('hidden');

            // Nascondi il messaggio di avviso dopo 3 secondi
            setTimeout(() => {
                saveReminder.classList.add('hidden');
            }, 3000);
        }

        function selectColor(color) {
            const colorInput = document.getElementById('popup_color');
            colorInput.value = color;

            // Aggiorna la visualizzazione del colore selezionato
            const colorButtons = document.querySelectorAll('.color-button');
            colorButtons.forEach(button => {
                button.classList.remove('selected', 'border-4', 'border-blue-500');
            });
            const selectedButton = document.querySelector(`.color-button[data-color="${color}"]`);
            selectedButton.classList.add('selected', 'border-4', 'border-blue-500');
        }

        function savePopupChanges() {
            const popup = document.getElementById('softwareSystemPopup');
            const nameInput = popup.querySelector('#popup_name');
            const descriptionInput = popup.querySelector('#popup_description');
            const colorInput = popup.querySelector('#popup_color');
            const errorMessage = document.getElementById('error_message');

            // Verifica che i campi richiesti siano compilati
            if (!nameInput.value || !descriptionInput.value) {
                errorMessage.classList.remove('hidden');
                return;
            } else {
                errorMessage.classList.add('hidden');
            }

            if (currentEditingSystem) {
                // Aggiorna i valori nel form principale
                currentEditingSystem.querySelector('input[name^="name"]').value = nameInput.value;
                currentEditingSystem.querySelector('input[name^="description"]').value = descriptionInput.value;
                currentEditingSystem.querySelector('input[name^="color"]').value = colorInput.value;

                // Aggiorna il testo visualizzato e il colore di sfondo
                currentEditingSystem.querySelector('span').textContent = nameInput.value;
                currentEditingSystem.style.backgroundColor = colorInput.value;

                // Chiudi il popup
                closePopup();
            }
        }

        function removeCurrentSystem() {
            if (currentEditingSystem) {
                currentEditingSystem.remove();
                closePopup();
            }
        }
    </script>
@endsection