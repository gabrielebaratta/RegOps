@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl">{{__("GIT System Variables")}}</h2>
        <p class="font-bold text-red-800">These variables must be considered personal and is forbidden share these information. You have to put this variable in GIT system as secret!</p>
        <div class="mx-2 my-8">
            <div class="my-8">
                <p class="font-bold text-emerald-800">Personal Secret Token: </p>
                <p class="font-light text-gray-700">
                    @if(is_null($project_token))
                        To generate a new token please fill form below, all previous tokens will be invalidated. Please keep in mind to save, you won't be able to see token again!
                    @else
                        {{$project_token}}
                    @endif
                </p>
            </div>
            <div class="my-4">
                <p class="font-bold text-indigo-800">{{ config('app.name', 'Laravel') }} API URL: </p>
                <p class="font-light text-gray-700">{{route('api.git.v1.tag', [$project->id])}}</p>
            </div>
        </div>
    </div>

    <div class="p-4 mt-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl">{{__("GIT Token")}}</h2>
        <form method="post" action="{{ route('project.git.token', [$project->id]) }}" class="mt-6 space-y-6">
            @csrf

            <!-- Access Token -->
            <div>
                <x-input-label for="access_token" :value="__('Your GitLab Personal Access Token')" />
                <x-text-input id="access_token" name="access_token" type="password" class="mt-1 block w-full" :value="old('access_token')" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('access_token')" />
            </div>

            <!-- Address URL -->
            <div>
                <x-input-label for="address_url" :value="__('Address URL, istanza di GitLab es: http://localhost:10')" />
                <x-text-input id="address_url" name="address_url" type="url" class="mt-1 block w-full" :value="old('address_url')" required />
                <x-input-error class="mt-2" :messages="$errors->get('address_url')" />
            </div>
            <div>
                <x-input-label for="Project ID in GitLab" :value="__('Project ID in GitLab')" />
                <x-text-input id="external_id" name="external_id" type="number" min="0" class="mt-1 block w-full" :value="old('external_id')" required />
                <x-input-error class="mt-2" :messages="$errors->get('external_id')"/>
            </div>

            <!-- Bottoni di azione -->
            <div class="flex items-center gap-4 mt-6">
                <x-primary-button>{{ __('Generate Token') }}</x-primary-button>

                @if (session('status') === 'configuration-saved')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-gray-600"
                    >{{ __('Configuration saved successfully.') }}</p>
                @endif
            </div>
        </form>
    </div>
@endsection
