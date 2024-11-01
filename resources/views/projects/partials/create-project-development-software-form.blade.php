<form method="POST" action="{{ route('project.development-software.store', [$project->id, $version->id]) }}">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">
    <input type="hidden" name="version_id" id="version_id" value="{{is_null($version)? $project->version()->latest()->first()->id : $version->id}}">

    <div id="developingSoftwareContainer">
        @forelse ($project->system()->latest()->first()->developmentSoftware()->get() as $index => $software)
            <div class="software-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
                <div class="mb-4">
                    <x-input-label for="name_{{ $index }}" :value="__('Software Name')" />
                    <input type="text" name="name[{{ $index }}]" value="{{ $software->name }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('name.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="version_{{ $index }}" :value="__('Version')" />
                    <input type="text" name="version[{{ $index }}]" value="{{ $software->version }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('version.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="description_{{ $index }}" :value="__('Description')" />
                    <textarea name="description[{{ $index }}]" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $software->description }}</textarea>
                    <x-input-error :messages="$errors->get('description.'.$index)" class="mt-2" />
                </div>

                <button type="button" onclick="removeSoftware(this)"
                        class="text-red-500 hover:text-red-700 font-semibold">
                    {{ __('Remove') }}
                </button>
            </div>
        @empty
            <p class="my-2">{{ __('No developing software added.') }}</p>
        @endforelse
    </div>

    <button type="button" onclick="addSoftware()"
            class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Add More') }}
    </button>

    <button type="submit" class="ms-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Save Developing Software') }}
    </button>
</form>

<div id="newSoftwareTemplate" style="display: none;">
    <div class="software-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
        <div class="mb-4">
            <x-input-label for="name_new" :value="__('Software Name')" />
            <input type="text" name="name[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div class="mb-4">
            <x-input-label for="version_new" :value="__('Version')" />
            <input type="text" name="version[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div class="mb-4">
            <x-input-label for="description_new" :value="__('Description')" />
            <textarea name="description[]" rows="3" required
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <button type="button" onclick="removeSoftware(this)"
                class="text-red-500 hover:text-red-700 font-semibold">
            {{ __('Remove') }}
        </button>
    </div>
</div>

<script>
    let newSoftwareIndex = {{ $project->system()->latest()->first()->developmentSoftware()->count() }};

    function addSoftware() {
        const container = document.getElementById('developingSoftwareContainer');
        const template = document.getElementById('newSoftwareTemplate').children[0].cloneNode(true);

        template.querySelector('input[name="name[]"]').setAttribute('name', `name[${newSoftwareIndex}]`);
        template.querySelector('input[name="version[]"]').setAttribute('name', `version[${newSoftwareIndex}]`);
        template.querySelector('textarea[name="description[]"]').setAttribute('name', `description[${newSoftwareIndex}]`);

        container.appendChild(template);
        newSoftwareIndex++;
    }

    function removeSoftware(button) {
        button.closest('.software-entry').remove();
    }
</script>
