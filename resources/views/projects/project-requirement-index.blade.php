@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{__("Software Requirement")}}</h2>
        @forelse($version->requirement()->get() as $req)
            <a href="{{route('project.requirement.show', ['id' => $project->id, 'version' => $version->id, 'requirementId' => $req->id])}}">
                <div
                    class="m-2 {{$req->approved ? 'bg-blue-50' : 'bg-gray-50'}} p-4 border-gray-100 border-b flex hover:bg-gray-200 hover:border-b-blue-800">
                    <div class="w-2/5 pr-2">
                        <p class="text-xs">{{$req->formatted_progressive_id}}</p>
                        <p class="font-bold">{{$req->name}}</p>
                        <p class="text-gray-800">{{$req->description}}</p>
                    </div>
                    <p class="w-1/5 pr-2">{{$req->status}}</p>
                    <div class="w-2/5 text-center">
                        <p class="{{$req->active ? 'text-green-800' : 'text-red-800'}}">{{$req->active ? __('Active') : __('Not Active')}}</p>
                    </div>
                </div>
            </a>
        @empty
            <p class="text-xl">There aren't requirements yet</p>
        @endforelse
    </div>

@endsection
