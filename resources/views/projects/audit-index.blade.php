@extends('layouts.project')

@section('rightcontent')
    <div class="p-4 bg-white shadow sm:rounded-lg">
        <h2 class="text-2xl mb-4">Audit Export: Documents</h2>
        <div class="flex space-x-6 p-12">
            <div class="">
                <p class="text-2xl font-bold">Software Development and Maintenance Plan</p>
                <p class="text-gray-700">This document summarizes development and maintenance activities</p>
            </div>
            <a target="_blank" href="{{route('project.SDMP.print', ['id' => $project->id, 'version' => $version])}}">
                <button class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Download
                </button>
            </a>
        </div>

        <div class="flex space-x-6 p-12">
            <div class="">
                <p class="text-2xl font-bold">Software Requirement List</p>
                <p class="text-gray-700">This document contains all software requirements </p>
            </div>
            <a target="_blank" href="{{route('project.SRL.print', ['id' => $project->id, 'version' => $version])}}">
                <button class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Download
                </button>
            </a>
        </div>
        <div class="flex space-x-6 p-12">
            <div class="">
                <p class="text-2xl font-bold">Software Architecture Description</p>
                <p class="text-red-800">Must be completed by write content</p>
            </div>
            <a target="_blank" href="{{route('project.SAD.print',['id' => $project->id, 'version' => $version])}}">
            <button class="px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Download
            </button>
            </a>
        </div>
    </div>
@endsection
