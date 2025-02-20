<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-10">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Hi ") }} <strong>{{ Auth::user()->name }}</strong>{{ __("!") }}
                </div>
            </div>

            <!-- Project and Team Members Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg relative">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4">{{ __('Project Details') }}</h3>
                    @if($project = Auth::user()->project()->first())
                        <p class="mb-4"><strong>{{ __('Project Name:') }}</strong> {{ $project->name }}</p>
                        <h4 class="text-lg font-semibold mb-2">{{ __('Team Members') }}</h4>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b border-gray-200 text-left">{{ __('Name') }}</th>
                                    <th class="py-2 px-4 border-b border-gray-200 text-left">{{ __('Role') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->team as $member)
                                    <tr>
                                        <td class="py-2 px-4 border-b border-gray-200">
                                            {{ $member->name }}
                                            @if($member->email === Auth::user()->email)
                                                <span class="text-sm text-gray-500">(<strong>{{ __('You') }}</strong>)</span>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 border-b border-gray-200">{{ $member->role }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="absolute top-4 right-4">
                            <x-go-to-project-button :projectId="$project->id" />
                        </div>
                    @else
                        <p>{{ __('You are not part of any project.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
