@extends('layouts.project')

@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{$requirement->formatted_progressive_id}}: {{$requirement->name}}</h2>
        <div class="m-2 flex space-x-5">
            <p class="text-blue-800">Pull Request:  </p>
            <p class="font-bold text-blue-800">#{{$requirement->pullRequest->external_id}} - {{$requirement->pullRequest->title}}</p>
            <p class="text-blue-500 italic">({{$requirement->pullRequest->status}})</p>
        </div>
        <div class="m-2 flex space-x-5">
            <p class="text-blue-800">File Path:  </p>
            <p class="font-bold text-blue-800">{{$requirement->file_path}}</p>
        </div>
    </div>

    <div class="p-4 mt-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">Update and Activate</h2>
        <form method="post" action="{{route('project.requirement.update', ['id' => $project->id, 'version' => $version->id, 'requirementId' => $requirement->id])}}" class="mt-6 space-y-6">
            @csrf
            @method('post')

            <div>
                <x-input-label for="software_system" :value="__('Software System')" />
                <select id="software_system" name="software_system" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200" required>
                    <option value="">{{ __('Scegli il Software System') }}</option>
                        @foreach($project->softwareSystem()->get() as $ss)
                            <option value="{{$ss->id}}" {{ old('software_system', $requirement->software_system_id) == $ss->id ? 'selected' : '' }}>{{$ss->name}}</option>
                        @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('software_system')" />
            </div>

            <!-- Nome -->
            <div>
                <x-input-label for="name" :value="__('Nome')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $requirement->name)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Descrizione -->
            <div>
                <x-input-label for="Description" :value="__('Description')" />
                <textarea name="Description" rows="3" required
                          class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $requirement->description }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <!-- Tipo -->
            <div>
                <x-input-label for="type" :value="__('Requirement Category')" />
                <x-text-input id="type" name="type" type="text" class="mt-1 block w-full" :value="old('name', $requirement->type)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('type')" />
            </div>


            <!-- Attivo -->
            <div class="flex items-center mt-4">
                <x-input-label for="active" :value="__('Mark as active requirement:')" class="mr-4" />
                <input type="checkbox" id="active" name="active" class="rounded text-indigo-600 focus:ring focus:ring-indigo-200" {{ old('active', $requirement->active) ? 'checked' : '' }}>
                <label for="active" class="ml-2 text-gray-700">{{ __('Mark as active') }}</label>
                <x-input-error class="mt-2" :messages="$errors->get('active')" />
            </div>


            <!-- Bottoni di azione -->
            <div class="flex items-center gap-4 mt-6">
                <x-primary-button>{{ __('Save') }}</x-primary-button>

                @if (session('status') === 'test-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600"
                    >{{ __('Modifiche salvate.') }}</p>
                @endif
            </div>
        </form>
    </div>
@endsection
