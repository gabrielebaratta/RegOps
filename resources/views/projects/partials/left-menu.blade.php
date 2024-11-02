<div class="p-4 mb-4 bg-white shadow sm:rounded-lg">
    <h2 class="text-2xl">{{$project->name}}</h2>
    <div class="ml-1">
        <p class="my-2">Selected version: {{$version->name}}</p>
        <a class="text-blue-500 hover:text-blue-700 font-semibold" href="{{route('project.git', [$project->id])}}"><p>Get GIT variables</p></a>
    </div>
</div>

<div class="p-4 mb-4 bg-white shadow sm:rounded-lg">

</div>
