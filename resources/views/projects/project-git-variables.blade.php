@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl">{{__("GIT System Variables")}}</h2>
        <p>These variables must be considered personal and is forbidden share these information. You have to put this variable in GIT system as secret!</p>
        <div class="mx-2 my-8">
            <div class="my-4">
                <p class="font-bold text-emerald-800">Personal Secret Token: </p>
                <p class="font-light text-gray-700">{{$project_token}}</p>
            </div>
            <div class="my-4">
                <p class="font-bold text-indigo-800">Project ID: </p>
                <p class="font-light text-gray-700">{{$project->id}}</p>
            </div>
        </div>
    </div>
@endsection
