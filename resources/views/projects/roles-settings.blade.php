<x-app-layout>
    <!-- template aggiunta nuovi membri del team -->
    <template id="newMemberTemplate">
        <tr class="team-entry hover:bg-gray-50 transition duration-200">
            <td class="border px-4 py-2 rounded-l-lg">
                <input type="text" name="firstname[]" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" required />
                <x-input-error :messages="$errors->get('name[]')" class="mt-2 text-red-500 text-sm" />
            </td>
            <td class="border px-4 py-2 rounded-l-lg">
                <input type="text" name="lastname[]" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" required />
                <x-input-error :messages="$errors->get('name[]')" class="mt-2 text-red-500 text-sm" />
            </td>
            <td class="border px-4 py-2">
                <input type="email" name="email[]" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" required />
                <x-input-error :messages="$errors->get('email[]')" class="mt-2 text-red-500 text-sm" />
            </td>
            <td class="border px-4 py-2">
                <select name="role[]" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" onchange="showRoleDescription(event)" required>
                    <option value="" data-description="">{{ __('Select a role') }}</option>
                    <option value="Software Engineer" data-description="Designs, develops, and maintains software applications, ensuring their functionality, security, and efficiency.">Software Engineer</option>
                    <option value="System Architect" data-description="Designs and oversees the architecture of software systems, ensuring scalability, security, and alignment with technical requirements.">System Architect</option>
                    <option value="Regulatory Affairs Specialist" data-description="Ensures compliance with medical device regulations, managing submissions and certifications for product approval.">Regulatory Affairs Specialist</option>
                    <option value="Quality Assurance (QA) Engineer" data-description="Develops and executes tests to ensure software meets the highest standards of quality, functionality, and safety.">Quality Assurance (QA) Engineer</option>
                    <option value="Risk Manager" data-description="Identifies, assesses, and mitigates potential risks related to product development and usage, ensuring safety and regulatory compliance.">Risk Manager</option>
                    <option value="Product Manager" data-description="Leads product development, defines product strategy, prioritizes features, and ensures the product aligns with market needs and regulatory requirements.">Product Manager</option>
                    <option value="Clinical Validation Specialist" data-description="Validates the clinical performance and safety of software products, ensuring their effectiveness through real-world data and trials.">Clinical Validation Specialist</option>
                    <option value="Cybersecurity Specialist" data-description="Protects the software from cyber threats, ensuring data integrity, privacy, and compliance with security regulations such as HIPAA or GDPR.">Cybersecurity Specialist</option>
                </select>
                <p class="roleDescription mt-2 text-gray-600"></p>
            </td>
            <td class="border px-4 py-2">
                <textarea name="responsibilities[]" rows="2" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" required style="max-height: 300px; overflow-y: auto;"></textarea>
                <x-input-error :messages="$errors->get('responsibilities[]')" class="mt-2 text-red-500 text-sm" />
            </td>
            <td class="border px-4 py-2 rounded-r-lg">
                <button type="button" onclick="confirmRemoveTeamMember(this)" class="text-red-500 hover:text-red-700 font-semibold flex items-center space-x-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ __('Remove') }}</span>
                </button>
            </td>
        </tr>
    </template>
    <div class="sm:ml-48 ml-0 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Messaggio di successo -->
            @if(session('success'))
                <div id="successMessage" class="bg-green-500 text-white p-4 rounded-lg shadow-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Intestazione e pulsante per creare un nuovo progetto -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg flex justify-between items-center">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Manage Team Members') }}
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
                        @foreach ($user->project()->orWhereHas('team', function ($query) use ($user) {
                            $query->where('email', $user->email);
                        })->orderBy('created_at', 'desc')->get() as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tabelle dei team dei progetti -->
            @foreach ($user->project()->orWhereHas('team', function ($query) use ($user) {
                $query->where('email', $user->email);
            })->orderBy('created_at', 'desc')->get() as $project)
                <div id="project-{{ $project->id }}" class="project-table max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8" style="display: none;">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                        <form method="POST" action="{{ route('project.team.store', [$project->id]) }}">
                            @csrf
                            <input type="hidden" name="project_id" value="{{ $project->id }}">
                            <input type="hidden" name="versionId" id="projectId" value="{{ isset($version) ? $version : $project->version()->latest()->first()->id }}">
                            <div class="px-6 py-3 flex justify-between items-center bg-gray-800 text-white rounded-md">
                                <h3 class="text-left text-lg font-medium">
                                    {{ $project->name }}
                                </h3>
                                @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists())
                                <!-- Button per salvare -->
                                <div class="flex space-x-2">
                                    <span id="confirmationMessage" class="hidden text-green-500 p-2 mt-3">
                                        {{ __('Save the changes ->') }}
                                    </span>
                                    <button type="submit" class="ml-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
                                        {{ __('Save Team Members') }}
                                    </button>
                                
                                    <button type="button" onclick="addTeamMember({{ $project->id }})" class="ml-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
                                        {{ __('Add Member') }}
                                    </button>
                                </div>
                                @endif
                            </div>

                            <div id="teamContainer-{{ $project->id }}">
                                <!-- Loop per i membri del team esistenti -->
                                <table class="min-w-full bg-white">
                                    <thead>
                                        <tr>
                                            <th class="py-2 w-1/6">{{ __('First Name') }}</th>
                                            <th class="py-2 w-1/6">{{ __('Last Name') }}</th>
                                            <th class="py-2 w-1/6">{{ __('Email') }}</th>
                                            <th class="py-2 w-1/6">{{ __('Role') }}</th>
                                            <th class="py-2 w-1/6">{{ __('Responsibilities') }}</th>
                                            <th class="py-2 w-1/6">{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($project->team()->get() as $index => $member)
                                        <tr class="team-entry hover:bg-gray-50 transition duration-200">
                                             <td class="border px-4 py-2 rounded-l-lg w-1/5">
                                                <span id="firstname-{{ $project->id }}-{{ $index }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-100 p-2 text-gray-700">{{ $member->firstname }}</span>
                                                <input type="hidden" name="firstname[{{ $index }}]" value="{{ $member->firstname }}" />
                                                <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2 text-red-500 text-sm" />
                                            </td>
                                            <td class="border px-4 py-2 rounded-l-lg w-1/5">
                                                <span id="lastname-{{ $project->id }}-{{ $index }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-100 p-2 text-gray-700">{{ $member->lastname }}</span>
                                                <input type="hidden" name="lastname[{{ $index }}]" value="{{ $member->lastname }}" />
                                                <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2 text-red-500 text-sm" />
                                            </td>
                                            <td class="border px-4 py-2 w-1/5">
                                                <span id="email-{{ $project->id }}-{{ $index }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-100 p-2 text-gray-700">{{ $member->email }}</span>
                                                <input type="hidden" name="email[{{ $index }}]" value="{{ $member->email }}" />
                                                <x-input-error :messages="$errors->get('email.'.$index)" class="mt-2 text-red-500 text-sm" />
                                            </td>
                                            <td class="border px-4 py-2 w-1/5">
                                                <span id="role-{{ $project->id }}-{{ $index }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-100 p-2 text-gray-700">{{ $member->role }}</span>
                                                <input type="hidden" name="role[{{ $index }}]" value="{{ $member->role }}" />
                                                <p id="roleDescription-{{ $project->id }}-{{ $index }}" class="roleDescription mt-2 text-gray-600 text-sm">{{ $member->role_description }}</p>
                                            </td>
                                            <td class="border px-4 py-2 w-1/5">
                                                <span id="responsibilities-{{ $project->id }}-{{ $index }}" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-100 p-2 text-gray-700" data-full-responsibilities="{{ $member->responsibilities }}">{{ Str::limit($member->responsibilities, 20) }}</span>
                                                <button type="button" onclick="openResponsibilitiesModal('{{ $project->id }}-{{ $index }}')" class="text-blue-500 hover:text-blue-700">
                                                    {{ __('View More') }}
                                                </button>
                                                <input type="hidden" name="responsibilities[{{ $index }}]" value="{{ $member->responsibilities }}" />
                                                <x-input-error :messages="$errors->get('responsibilities.'.$index)" class="mt-2 text-red-500 text-sm" />
                                            </td>
                                            <td class="border px-4 py-2 rounded-r-lg w-1/5">
                                                @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() &&  $member->role != 'Master' )
                                                    <div class="flex justify-between">
                                                        <div class="flex space-x-2">
                                                            <button type="button" onclick="openEditModal('{{ $project->id }}-{{ $index }}')" class="text-gray-700 hover:text-gray-900">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                                </svg>
                                                            </button>
                                                            <button type="button" onclick="confirmRemoveTeamMember(this)" class="text-red-500 hover:text-red-700">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <button type="button" onclick="confirmMakeMaster(this)" class="text-yellow-500 hover:text-yellow-700">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">{{ __('No team members added.') }}</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

<!--Modale per la conferma dell'azione-->
<x-confirm-modal />

<script>
    @if ($user->project()->orWhereHas('team', function ($query) use ($user) {
        $query->where('email', $user->email);
    })->count() > 0)
        let newIndex = {{ $project->team()->count() }}; // Start new index after existing members
    @endif
    let teamMemberToRemove = null;
    let confirmActionCallback = null;

    function addTeamMember(projectId) {
        const container = document.getElementById('teamContainer-' + projectId).querySelector('tbody');
        const template = document.getElementById('newMemberTemplate').content.cloneNode(true);

        // Assign new index to the inputs
        template.querySelector('input[name="firstname[]"]').setAttribute('name', `firstname[${newIndex}]`);
        template.querySelector('input[name="lastname[]"]').setAttribute('name', `lastname[${newIndex}]`);
        template.querySelector('select[name="role[]"]').setAttribute('name', `role[${newIndex}]`);
        template.querySelector('input[name="email[]"]').setAttribute('name', `email[${newIndex}]`);
        template.querySelector('textarea[name="responsibilities[]"]').setAttribute('name', `responsibilities[${newIndex}]`);

        // Show the template
        container.appendChild(template);

        newIndex++; // Increment index for the next member
    }

    function confirmRemoveTeamMember(button) {
        teamMemberToRemove = button.closest('.team-entry');
        document.getElementById('confirmModalText').textContent = '{{ __('Attention! Are you sure you want to remove this team member?') }}';
        confirmActionCallback = removeConfirmedTeamMember;
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function removeConfirmedTeamMember() {
        if (teamMemberToRemove) {
            teamMemberToRemove.remove();
            teamMemberToRemove = null;
        }
        closeConfirmModal();
    }

    function confirmMakeMaster(button) {
        teamMemberToRemove = button.closest('.team-entry');
        document.getElementById('confirmModalText').textContent = '{{ __('Attention! Are you sure you want to make this team member a master?') }}';
        confirmActionCallback = makeMaster;
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function makeMaster() {
        if (teamMemberToRemove) {
            const roleSpan = teamMemberToRemove.querySelector('span[id^="role"]');
            const roleInput = teamMemberToRemove.querySelector('input[name^="role"]');
            const responsibilitiesSpan = teamMemberToRemove.querySelector('span[id^="responsibilities"]');
            const responsibilitiesInput = teamMemberToRemove.querySelector('input[name^="responsibilities"]');

            if (roleSpan && roleInput) {
                roleSpan.textContent = 'Master';
                roleInput.value = 'Master';
            }

            if (responsibilitiesSpan && responsibilitiesInput) {
                responsibilitiesSpan.textContent = 'Project Master';
                responsibilitiesInput.value = 'Project Master';
            }

            teamMemberToRemove = null;
        }
        closeConfirmModal();
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        showConfirmationMessage();
    }

    function confirmAction() {
        if (confirmActionCallback) {
            confirmActionCallback();
            document.getElementById('confirmationMessage').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('confirmationMessage').classList.add('hidden');
            }, 6000);
        }
    }

    function showRoleDescription(event) {
        const selectedOption = event.target.options[event.target.selectedIndex];
        const description = selectedOption.getAttribute('data-description');
        const descriptionElement = event.target.closest('.team-entry').querySelector('.roleDescription');
        descriptionElement.textContent = description;
    }

    // Mostra la descrizione del ruolo per i membri esistenti
    document.querySelectorAll('select[name^="role"]').forEach(select => {
        const selectedOption = select.options[select.selectedIndex];
        const description = selectedOption.getAttribute('data-description');
        const descriptionElement = select.closest('.team-entry').querySelector('.roleDescription');
        descriptionElement.textContent = description;
    });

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

    // Nascondi il messaggio di successo dopo 20 secondi
    document.addEventListener('DOMContentLoaded', function() {
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 20000);
        }
    });

    function openEditModal(projectIdIndex) {
        const modal = document.getElementById(`editModal-${projectIdIndex}`);
        modal.classList.remove('hidden');
    }

    function closeEditModal(projectIdIndex) {
        const modal = document.getElementById(`editModal-${projectIdIndex}`);
        modal.classList.add('hidden');
        showConfirmationMessage();
    }

    function saveChanges(projectIdIndex) {
        const modal = document.getElementById(`editModal-${projectIdIndex}`);
        const form = modal.querySelector('form');
        const inputs = form.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            const name = input.getAttribute('name');
            const value = input.value;
            const originalInput = document.querySelector(`[name="${name}"]`);
            if (originalInput) {
                originalInput.value = value;
            }

            // Aggiorna i valori nella tabella
            const idParts = name.match(/\[(\d+)\]/);
            if (idParts) {
                const index = idParts[1];
                const field = name.split('[')[0];
                const span = document.getElementById(`${field}-${projectIdIndex.split('-')[0]}-${index}`);
                if (span) {
                    if (field === 'responsibilities') {
                        span.textContent = value.length > 20 ? value.substring(0, 20) + '...' : value;
                        span.setAttribute('data-full-responsibilities', value);
                    } else {
                        span.textContent = value;
                    }
                }
            }
        });

        closeEditModal(projectIdIndex);
    }

    function openResponsibilitiesModal(projectIdIndex) {
        const modal = document.getElementById(`responsibilitiesModal-${projectIdIndex}`);
        const responsibilitiesSpan = document.getElementById(`responsibilities-${projectIdIndex}`);
        const responsibilitiesContent = responsibilitiesSpan.getAttribute('data-full-responsibilities');

        // Aggiorna il contenuto della modale con le responsabilità aggiornate
        const modalContent = modal.querySelector('p');
        modalContent.textContent = responsibilitiesContent;

        modal.classList.remove('hidden');
    }

    function closeResponsibilitiesModal(projectIdIndex) {
        const modal = document.getElementById(`responsibilitiesModal-${projectIdIndex}`);
        modal.classList.add('hidden');
    }

    function toggleDropdown(id) {
        const dropdown = document.getElementById(`dropdown-menu-${id}`);
        dropdown.classList.toggle('hidden');
    }
    
    function showConfirmationMessage() {
        const confirmationMessage = document.getElementById('confirmationMessage');
        confirmationMessage.classList.remove('hidden');
        setTimeout(() => {
            confirmationMessage.classList.add('hidden');
        }, 6000);
    }
</script>
<!--HAZ-1::001::PROVA::PROVA::END-->
<!-- Modale per la modifica del membro del team -->
@foreach ($user->project()->orWhereHas('team', function ($query) use ($user) {
    $query->where('email', $user->email);
})->orderBy('created_at', 'desc')->get() as $project)
    @foreach ($project->team()->get() as $index => $member)
        <div id="editModal-{{ $project->id }}-{{ $index }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Team Member</h3>
                    <div class="mt-2 px-7 py-3">
                        <form>
                            <input type="hidden" name="project_id" value="{{ $project->id }}">
                            <input type="hidden" name="versionId" id="projectId" value="{{ isset($version) ? $version : $project->version()->latest()->first()->id }}">
                            <div class="mb-4">
                                <label for="firstname" class="block text-sm font-medium text-gray-700">First Name</label>
                                <input type="text" name="firstname[{{ $index }}]" value="{{ $member->firstname }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div class="mb-4">
                                <label for="lastname" class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text" name="lastname[{{ $index }}]" value="{{ $member->lastname }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email[{{ $index }}]" value="{{ $member->email }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div class="mb-4">
                                <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                                <select name="role[{{ $index }}]" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" onchange="showRoleDescription(event)">
                                    <option value="" data-description="">{{ __('Select a role') }}</option>
                                    <option value="Software Engineer" data-description="Designs, develops, and maintains software applications, ensuring their functionality, security, and efficiency." {{ $member->role == 'Software Engineer' ? 'selected' : '' }}>Software Engineer</option>
                                    <option value="System Architect" data-description="Designs and oversees the architecture of software systems, ensuring scalability, security, and alignment with technical requirements." {{ $member->role == 'System Architect' ? 'selected' : '' }}>System Architect</option>
                                    <option value="Regulatory Affairs Specialist" data-description="Ensures compliance with medical device regulations, managing submissions and certifications for product approval." {{ $member->role == 'Regulatory Affairs Specialist' ? 'selected' : '' }}>Regulatory Affairs Specialist</option>
                                    <option value="Quality Assurance (QA) Engineer" data-description="Develops and executes tests to ensure software meets the highest standards of quality, functionality, and safety." {{ $member->role == 'Quality Assurance (QA) Engineer' ? 'selected' : '' }}>Quality Assurance (QA) Engineer</option>
                                    <option value="Risk Manager" data-description="Identifies, assesses, and mitigates potential risks related to product development and usage, ensuring safety and regulatory compliance." {{ $member->role == 'Risk Manager' ? 'selected' : '' }}>Risk Manager</option>
                                    <option value="Product Manager" data-description="Leads product development, defines product strategy, prioritizes features, and ensures the product aligns with market needs and regulatory requirements." {{ $member->role == 'Product Manager' ? 'selected' : '' }}>Product Manager</option>
                                    <option value="Clinical Validation Specialist" data-description="Validates the clinical performance and safety of software products, ensuring their effectiveness through real-world data and trials." {{ $member->role == 'Clinical Validation Specialist' ? 'selected' : '' }}>Clinical Validation Specialist</option>
                                    <option value="Cybersecurity Specialist" data-description="Protects the software from cyber threats, ensuring data integrity, privacy, and compliance with security regulations such as HIPAA or GDPR." {{ $member->role == 'Cybersecurity Specialist' ? 'selected' : '' }}>Cybersecurity Specialist</option>
                                </select>
                                <p class="roleDescription mt-2 text-gray-600"></p>
                            </div>
                            <div class="mb-4">
                                <label for="responsibilities" class="block text-sm font-medium text-gray-700">Responsibilities</label>
                                <textarea name="responsibilities[{{ $index }}]" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required >{{ $member->responsibilities }} </textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="button" onclick="closeEditModal('{{ $project->id }}-{{ $index }}')" class="mr-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Close
                                </button>
                                <button type="button" onclick="saveChanges('{{ $project->id }}-{{ $index }}')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modale per visualizzare le responsabilità -->
        <div id="responsibilitiesModal-{{ $project->id }}-{{ $index }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Responsibilities</h3>
                    <div class="mt-2 px-7 py-3 max-h-96 overflow-y-auto">
                        <p class="whitespace-pre-line break-words overflow-y-auto max-h-48">{{ $member->responsibilities }}</p>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" onclick="closeResponsibilitiesModal('{{ $project->id }}-{{ $index }}')" class="mr-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endforeach