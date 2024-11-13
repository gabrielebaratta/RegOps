@extends('layouts.project')
@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">{{__("Software Tests")}}</h2>
        @forelse($version->test()->get() as $test)
            <a href="{{route('project.test.show', ['id' => $project->id, 'version' => $version->id, 'testId' => $test->id])}}">
                <div class="m-2 {{$test->approved ? 'bg-blue-50' : 'bg-gray-50'}} p-4 border-gray-100 border-b flex hover:bg-gray-200 hover:border-b-blue-800">
                    <div class="w-2/5 pr-2">
                        <p class="text-xs">{{$test->formatted_progressive_id}}</p>
                        <p class="font-bold">{{$test->name}}</p>
                        <p class="text-gray-800">{{$test->description}}</p>
                    </div>
                    <p class="w-1/5 pr-2">{{$test->status}}</p>
                    <div class="w-2/5 text-center">
                        <p class="{{$test->active ? 'text-green-800' : 'text-red-800'}}">{{$test->active ? __('Active') : __('Not Active')}}</p>
                        <p class="{{$test->approved ? 'text-green-800' : 'text-red-800'}}">{{$test->approved ? __('Approved') : __('Not Approved')}}</p>
                    </div>
                </div>
            </a>
        @empty
            <p class="text-xl">There aren't tests yet</p>
        @endforelse
    </div>

@endsection
