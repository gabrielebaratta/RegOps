<form method="POST" action="{{ route('project.design-phases.store', [$project->id, $version->id]) }}">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">
    <input type="hidden" name="version_id" id="version_id" value="{{is_null($version)? $project->version()->latest()->first()->id : $version->id}}">

    <div id="designPhasesContainer">
        @forelse ($project->system()->latest()->first()->designPhase()->get() as $index => $phase)
            <div class="design-phase-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
                <div class="mb-4">
                    <x-input-label for="title_{{ $index }}" :value="__('Phase Title')" />
                    <input type="text" name="title[{{ $index }}]" value="{{ $phase->title }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('title.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="description_{{ $index }}" :value="__('Description')" />
                    <textarea name="description[{{ $index }}]" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $phase->description }}</textarea>
                    <x-input-error :messages="$errors->get('description.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="review_method_{{ $index }}" :value="__('Review Method')" />
                    <textarea name="review_method[{{ $index }}]" rows="3" required
                              class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $phase->review_method }}</textarea>
                    <x-input-error :messages="$errors->get('review_method.'.$index)" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="estimated_completion_date_{{ $index }}" :value="__('Estimated Completion Date')" />
                    <input type="date" name="estimated_completion_date[{{ $index }}]" value="{{ $phase->estimated_completion_date }}" required
                           class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
                    <x-input-error :messages="$errors->get('estimated_completion_date.'.$index)" class="mt-2" />
                </div>

                <button type="button" onclick="removeDesignPhase(this)"
                        class="text-red-500 hover:text-red-700 font-semibold">
                    {{ __('Remove') }}
                </button>
            </div>
        @empty
            <p class="my-2">{{ __('No design phases added.') }}</p>
        @endforelse
    </div>

    <button type="button" onclick="addDesignPhase()"
            class="mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Add More') }}
    </button>

    <button type="submit" class="ms-4 mt-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
        {{ __('Save Design Phases') }}
    </button>
</form>

<div id="newDesignPhaseTemplate" style="display: none;">
    <div class="design-phase-entry p-4 bg-gray-100 rounded-lg mb-4 shadow-sm border border-gray-200">
        <div class="mb-4">
            <x-input-label for="title_new" :value="__('Phase Title')" />
            <input type="text" name="title[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div class="mb-4">
            <x-input-label for="description_new" :value="__('Description')" />
            <textarea name="description[]" rows="3" required
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <div class="mb-4">
            <x-input-label for="review_method_new" :value="__('Review Method')" />
            <textarea name="review_method[]" rows="3" required
                      class="block w-full mt-1 border-gray-300 rounded-md shadow-sm"></textarea>
        </div>

        <div class="mb-4">
            <x-input-label for="estimated_completion_date_new" :value="__('Estimated Completion Date')" />
            <input type="date" name="estimated_completion_date[]" required
                   class="block w-full mt-1 border-gray-300 rounded-md shadow-sm" />
        </div>

        <button type="button" onclick="removeDesignPhase(this)"
                class="text-red-500 hover:text-red-700 font-semibold">
            {{ __('Remove') }}
        </button>
    </div>
</div>

<script>
    let newDesignPhaseIndex = {{ $project->system()->latest()->first()->designPhase()->count() }};

    function addDesignPhase() {
        const container = document.getElementById('designPhasesContainer');
        const template = document.getElementById('newDesignPhaseTemplate').children[0].cloneNode(true);

        template.querySelector('input[name="title[]"]').setAttribute('name', `title[${newDesignPhaseIndex}]`);
        template.querySelector('textarea[name="description[]"]').setAttribute('name', `description[${newDesignPhaseIndex}]`);
        template.querySelector('textarea[name="review_method[]"]').setAttribute('name', `review_method[${newDesignPhaseIndex}]`);
        template.querySelector('input[name="estimated_completion_date[]"]').setAttribute('name', `estimated_completion_date[${newDesignPhaseIndex}]`);

        container.appendChild(template);
        newDesignPhaseIndex++;
    }

    function removeDesignPhase(button) {
        button.closest('.design-phase-entry').remove();
    }
</script>
