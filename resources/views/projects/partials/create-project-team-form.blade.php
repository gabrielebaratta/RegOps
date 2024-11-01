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
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="role_{{ $index }}" :value="__('Role')" />
                    <input type="text" name="role[{{ $index }}]" value="{{ $member->role }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('role.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="responsibilities_{{ $index }}" :value="__('Responsibilities')" />
                    <textarea name="responsibilities[{{ $index }}]" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $member->responsibilities }}</textarea>
                    <x-input-error :messages="$errors->get('responsibilities.'.$index)" class="mt-2" />
                </div>

                <button type="button" onclick="removeTeamMember(this)"
                        class="text-red-500 hover:text-red-700 font-semibold">
                    {{ __('Remove') }}
                </button>
            </div>
        @empty
            <p class="my-2">{{ __('No team members added.') }}</p>
        @endforelse
    </div>

    <!-- Button per aggiungere nuovi membri -->
    <button type="button" onclick="addTeamMember()"
            class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Add More') }}
    </button>

    <!-- Button per salvare -->
    <button type="submit" class="ms-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Save Team Members') }}
    </button>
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
            <x-input-label for="role_new" :value="__('Role')" />
            <input type="text" name="role[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div class="mb-4">
            <x-input-label for="responsibilities_new" :value="__('Responsibilities')" />
            <textarea name="responsibilities[]" rows="3" required
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <button type="button" onclick="removeTeamMember(this)"
                class="text-red-500 hover:text-red-700 font-semibold">
            {{ __('Remove') }}
        </button>
    </div>
</div>

<script>
    let newIndex = {{ $project->team()->count() }}; // Start new index after existing members

    function addTeamMember() {
        const container = document.getElementById('teamContainer');
        const template = document.getElementById('newMemberTemplate').children[0].cloneNode(true);

        // Assign new index to the inputs
        template.querySelector('input[name="name[]"]').setAttribute('name', `name[${newIndex}]`);
        template.querySelector('input[name="role[]"]').setAttribute('name', `role[${newIndex}]`);
        template.querySelector('textarea[name="responsibilities[]"]').setAttribute('name', `responsibilities[${newIndex}]`);

        // Show the template
        container.appendChild(template);

        newIndex++; // Increment index for the next member
    }

    function removeTeamMember(button) {
        button.closest('.team-entry').remove();
    }
</script>
