<form method="POST" action="{{ route('project.team.store', [$project->id]) }}">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">
    <input type="hidden" name="versionId" id="projectId" value="{{is_null($version)? $project->version()->latest()->first()->id : $version}}">

    <div id="teamContainer">
        <!-- Loop per i membri del team esistenti -->
        @forelse ($project->team()->get() as $index => $member)
            <div class="team-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
                <div class="mb-4">
                    <x-input-label for="name_{{ $index }}" :value="__('Team Member Name')" />
                    <input type="text" name="name[{{ $index }}]" value="{{ $member->name }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" {{ !$project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() ? 'readonly' : '' }} />
                    <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="email_{{ $index }}" :value="__('Email')" />
                    <input type="email" name="email[{{ $index }}]" value="{{ $member->email }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" {{ !$project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() ? 'readonly' : '' }} />
                    <x-input-error :messages="$errors->get('email.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="role_{{ $index }}" :value="__('Role')" />
                    @if ($member->role == 'Master')
                        <input type="text" name="role[{{ $index }}]" value="{{ $member->role }}" readonly
                               class="block w-full mt-1 border-gray-300 rounded-md shadow-sm bg-gray-200" />
                    @else
                        <select name="role[{{ $index }}]" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" onchange="showRoleDescription(event)" {{ !$project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() ? 'disabled' : '' }}>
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
                    @endif
                </div>

                <div class="mb-4">
                    <x-input-label for="responsibilities_{{ $index }}" :value="__('Responsibilities')" />
                    <textarea name="responsibilities[{{ $index }}]" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" {{ !$project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() ? 'readonly' : '' }}>{{ $member->responsibilities }}</textarea>
                    <x-input-error :messages="$errors->get('responsibilities.'.$index)" class="mt-2" />
                </div>

                @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists() &&  $member->role != 'Master')
                    <button type="button" onclick="confirmRemoveTeamMember(this)"
                            class="text-red-500 hover:text-red-700 font-semibold">
                        {{ __('Remove') }}
                    </button>
                    <!-- Button make master -->
                    <button type="button" onclick="confirmMakeMaster(this)"
                            class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 hover:text-black hover:font-bold focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300 float-right">
                        {{ __('Make Master') }}
                    </button>
                @endif
            </div>
        @empty
            <p class="my-2">{{ __('No team members added.') }}</p>
        @endforelse
    </div>
    
    @if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists())
        <!-- Button per aggiungere nuovi membri -->
        <button type="button" onclick="addTeamMember()"
                class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
            {{ __('Add More') }}
        </button>
        <!-- Button per salvare -->
        <button type="submit" class="ml-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
            {{ __('Save Team Members') }}
        </button>
        <span id="confirmationMessage" class="ml-4 text-green-500 font-semibold hidden">{{ __('Confirm the changes') }}</span>
    @endif
</form>

<!-- Template per nuovi membri (fuori dal form) -->
<div id="newMemberTemplate" style="display: none;">
    <div class="team-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
        <div class="mb-4">
            <x-input-label for="name_new" :value="__('Team Member Name')" />
            <input type="text" name="name[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div class="mb-4">
            <x-input-label for="email_new" :value="__('Email')" />
            <input type="email" name="email[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>
        
        <div class="mb-4">
            <x-input-label for="role_new" :value="__('Role')" />
            <select name="role[]" required class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" onchange="showRoleDescription(event)">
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
        </div>

        <div class="mb-4">
            <x-input-label for="responsibilities_new" :value="__('Responsibilities')" />
            <textarea name="responsibilities[]" rows="3" required
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <button type="button" onclick="confirmRemoveTeamMember(this)"
                class="text-red-500 hover:text-red-700 font-semibold">
            {{ __('Remove') }}
        </button>
    </div>
</div>

<!-- Include il componente del modal di conferma -->
<x-confirm-modal />

<script>
    let newIndex = {{ $project->team()->count() }}; // Start new index after existing members
    let teamMemberToRemove = null;
    let confirmActionCallback = null;

    function addTeamMember() {
        const container = document.getElementById('teamContainer');
        const template = document.getElementById('newMemberTemplate').children[0].cloneNode(true);

        // Assign new index to the inputs
        template.querySelector('input[name="name[]"]').setAttribute('name', `name[${newIndex}]`);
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

    function confirmMakeMaster(button) {
    teamMemberToRemove = button.closest('.team-entry');
    document.getElementById('confirmModalText').textContent = '{{ __('Attention! Are you sure you want to make this team member a master?') }}';
    confirmActionCallback = makeMaster;
    document.getElementById('confirmModal').classList.remove('hidden');
    }

    function makeMaster(button) {
        if (teamMemberToRemove) {
            const roleSelect = teamMemberToRemove.querySelector('select[name^="role"]');
            if (roleSelect) {
                let masterOption = Array.from(roleSelect.options).find(option => option.value === 'Master');
                
                // Se l'opzione 'Master' non esiste, la aggiungiamo
                if (!masterOption) {
                    masterOption = new Option('Master', 'Master');
                    roleSelect.appendChild(masterOption);
                    roleSelect.closest('.team-entry').querySelector('.roleDescription').style.display = 'none';
                    closeConfirmModal();
                }

                roleSelect.value = 'Master';
                
                const responsibilities = teamMemberToRemove.querySelector('textarea[name^="responsibilities"]');
                if (responsibilities) {
                    responsibilities.textContent = 'Project Master';
                }
            }
            teamMemberToRemove = null;
        }
    }

    function removeConfirmedTeamMember() {
        if (teamMemberToRemove) {
            teamMemberToRemove.remove();
            teamMemberToRemove = null;
        }
        closeConfirmModal();
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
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

</script>