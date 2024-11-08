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
                        By generating a new token, all previous tokens will be invalidated. Please keep in mind to save, you won't be able to see token again!
                        <x-secondary-button>
                                <a href="{{route('project.git.token', [$project->id]) }}">Generate</a>
                        </x-secondary-button>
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
        <h2 class="text-2xl">{{__("GIT example codes")}}</h2>
        <div class="mx-2 my-8">
            <div class="my-4">
                <p class="font-bold text-emerald-800">Personal Secret Token: </p>
                <p class="font-light text-gray-700"></p>
            </div>
            <div class="my-4">
                <p class="font-bold text-indigo-800">Project ID: </p>
                <p class="font-light text-gray-700">{{$project->id}}</p>
            </div>
        </div>
    </div>
@endsection
