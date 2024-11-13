@extends('layouts.project')

@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{$test->formatted_progressive_id}}: {{$test->name}}</h2>
        <div class="m-2 flex space-x-5">
            <p class="text-blue-800">Pull Request:  </p>
            <p class="font-bold text-blue-800">#{{$test->pullRequest->external_id}} - {{$test->pullRequest->title}}</p>
            <p class="text-blue-500 italic">({{$test->pullRequest->status}})</p>
        </div>
        <div class="m-2 flex space-x-5">
            <p class="text-blue-800">File Path:  </p>
            <p class="font-bold text-blue-800">{{$test->file_path}}</p>
        </div>
        <div class="m-2 flex space-x-5">
            <p class="text-black">Test Status:  </p>
            <p class="font-bold">{{$test->status}}</p>
        </div>


    </div>

    <div class="p-4 mt-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">Update and Approve</h2>
        <form method="post" action="{{route('project.test.update', ['id' => $project->id, 'version' => $version->id, 'testId' => $test->id])}}" class="mt-6 space-y-6">
            @csrf
            @method('post')

            <!-- Nome -->
            <div>
                <x-input-label for="name" :value="__('Nome')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $test->name)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Descrizione -->
            <div>
                <x-input-label for="Description" :value="__('Description')" />
                <textarea name="Description" rows="3" required
                          class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ $test->description }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <!-- Tipo -->
            <div>
                <x-input-label for="type" :value="__('Test Type')" />
                <x-text-input id="type" name="type" type="text" class="mt-1 block w-full" :value="old('name', $test->type)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('type')" />
            </div>

            <!-- Target -->
            <div>
                <x-input-label for="testing" :value="__('Target')" />
                <select id="testing" name="testing" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                    <option value="">{{ __('Scegli il target') }}</option>
                    <optgroup label="Requirement">
                        @foreach($version->requirement()->get() as $req)
                            <option value="{{$req->formatted_progressive_id}}" {{ old('testing', $test->testing) == $req->formatted_progressive_id ? 'selected' : '' }}>{{$req->formatted_progressive_id}} - {{$req->name}}</option>
                        @endforeach

                    </optgroup>
                    <optgroup label="Hazard">
                        @foreach($version->hazard()->get() as $haz)
                            <option value="{{$haz->formatted_progressive_id}}" {{ old('testing', $test->testing) == $haz->formatted_progressive_id ? 'selected' : '' }}>{{$haz->formatted_progressive_id}} - {{$haz->name}}</option>
                        @endforeach
                    </optgroup>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('testing')" />
            </div>

            <!-- Attivo -->
            <div class="flex items-center mt-4">
                <x-input-label for="active" :value="__('Mark as active test:')" class="mr-4" />
                <input type="checkbox" id="active" name="active" class="rounded text-indigo-600 focus:ring focus:ring-indigo-200" {{ old('active', $test->active) ? 'checked' : '' }}>
                <label for="active" class="ml-2 text-gray-700">{{ __('Mark as active') }}</label>
                <x-input-error class="mt-2" :messages="$errors->get('active')" />
            </div>

            <div class="flex items-center mt-4">
                <x-input-label for="approved" :value="__('Mark as approved test:')" class="mr-4" />
                <input type="checkbox" id="approved" name="approved" class="rounded text-indigo-600 focus:ring focus:ring-indigo-200" {{ old('approved', $test->approved) ? 'checked' : '' }}>
                <label for="approved" class="ml-2 text-gray-700">{{ __('Mark as approved') }}</label>
                <x-input-error class="mt-2" :messages="$errors->get('approved')" />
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
