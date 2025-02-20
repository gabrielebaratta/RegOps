@props(['projectId'])

<a href="{{ route('project.show', ['id' => $projectId]) }}"
   class="inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:outline-none focus:bg-blue-700 focus:ring focus:ring-blue-300">
    {{ __('Go to Project') }}
</a>
