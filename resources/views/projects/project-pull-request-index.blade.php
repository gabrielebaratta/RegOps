@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{__("GIT Pull Requests")}}</h2>
        @forelse($version->pullRequest()->get() as $pr)
            <a href="{{strcmp('pending', $pr->status) ? '#' : route('project.pullRequest.approve', ['id' => $project->id, 'version' => $version->id, 'pullRequestId' => $pr->id])}}">
                <div class="m-2 {{!strcmp('pending', $pr->status) ? 'bg-amber-50' : 'bg-emerald-50'}} p-4 border-gray-100 border-b flex hover:bg-gray-200 hover:border-b-blue-800">
                    <div class="w-2/5 pr-2">
                        <p class="text-xs">#{{$pr->external_id}}</p>
                        <p class="font-bold">{{$pr->title}}</p>
                        <p class="text-gray-800">{{$pr->description}}</p>
                    </div>

                    @if(strcmp('pending', $pr->status))
                        <p class="w-3/5 text-center align-middle font-bold text-blue-400 text-3xl pr-2">{{strtoupper($pr->status)}}</p>
                    @else
                        <p class="w-1/5 text-center align-middle font-bold text-gray-400 text-xl pr-2">{{strtoupper($pr->status)}}</p>
                        <p class="w-2/5 text-center align-middle font-bold text-gray-800-400 text-3xl pr-2">Click to Approve ></p>
                    @endif

                </div>
            </a>
        @empty
            <p class="text-xl">There aren't pull requests yet</p>
        @endforelse
    </div>

@endsection
