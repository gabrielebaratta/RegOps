<div class="p-4 mb-4 bg-white shadow sm:rounded-lg">
    <h2 class="text-2xl mb-2">{{$project->name}}</h2>
    <div class="w-full block">
        <button type="button" class="pl-6 w-full block py-2 text-start text-blue-800 hover:font-bold hover:bg-gray-50"
                x-data @click.stop="document.getElementById('project-version-selector').focus(); document.getElementById('project-version-selector').click()">
            Selected version: {{$version->name}}
        </button>
        <x-elemento-nav href="{{route('project.software.system', [$project->id])}}" color="text-blue-800">
            Software System
        </x-elemento-nav>
        <x-elemento-nav href="{{route('project.git', [$project->id])}}" color="text-blue-800">
            Configure GIT
        </x-elemento-nav>
    </div>
</div>

<div class="p-4 mb-4 bg-white shadow sm:rounded-lg">
    <h2 class="text-2xl mb-4">Version {{$version->name}}</h2>
    <x-elemento-nav href="{{route('project.pullRequest.index', [$project->id, $version->id])}}" color="text-green-800" margin="mb-4">
        Pull Requests
    </x-elemento-nav>

    <x-elemento-nav href="{{route('project.requirement.index', [$project->id, $version->id])}}" color="text-blue-800">
        Software Requirements
    </x-elemento-nav>
    <x-elemento-nav href="{{route('project.test.index', [$project->id, $version->id])}}" color="text-blue-800" margin="mb-4">
        Software Tests
    </x-elemento-nav>

    <x-elemento-nav href="{{ route('project.hazard.index', ['id' => $project->id, 'version' => $version->id]) }}" color="text-blue-800">
        Software Hazards
    </x-elemento-nav>
    <x-elemento-nav href="#" color="text-red-800">
        Risk Table
    </x-elemento-nav>
    <x-elemento-nav href="#" color="text-red-800" margin="mb-4">
        Risk Matrix
    </x-elemento-nav>

    <x-elemento-nav href="#" color="text-amber-800">
        SOUP's List
    </x-elemento-nav>
</div>

<div class="p-4 mb-4 bg-white shadow sm:rounded-lg">
    <h2 class="text-2xl mb-4">Audits</h2>
    <x-elemento-nav href="{{route('project.audit', [$project->id, $version->id])}}" color="text-blue-800" margin="mb-4">
        Generate Documents
    </x-elemento-nav>
</div>
