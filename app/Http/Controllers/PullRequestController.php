<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\PullRequest;
use Illuminate\Http\Request;

class PullRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id, $version)
    {
        $project = Project::findOrFail($id);
        $version = $project->version()->findOrFail($version);
        return View('projects.project-pull-request-index', ['project' => $project, 'version' => $version]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PullRequest $pullRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PullRequest $pullRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PullRequest $pullRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PullRequest $pullRequest)
    {
        //
    }
}
