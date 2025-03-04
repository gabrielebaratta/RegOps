<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\PullRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PullRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id, $version)
    {
        $user = $request->user();
        $project = Project::where('id', $id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('team', function ($query) use ($user) {
                          $query->where('email', $user->email);
                      });
            })
            ->firstOrFail();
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
     * @throws ConnectionException
     */
    public function approve(Request $request, $id, $version, $pullRequestId)
    {
        $user = $request->user();
        $project = $user->project()->findOrFail($id);
        $version = $project->findOrFail($version);
        $pullRequest = $project->pullRequest()->findOrFail($pullRequestId);
        $git = $project->git()->latest()->first();

        // Costruisci l'URL per approvare la Merge Request
        $url = "{$git->address}/api/v4/projects/{$git->external_id}/merge_requests/{$pullRequest->external_id}/approve";

        // Invia la richiesta POST
        $response = Http::withToken($git->access_token)->post($url);

        if ($response->successful()) {
            $pullRequest->status = 'approved'; $pullRequest->save();
            return redirect()->route('project.pullRequest.index', [$project->id, $version])
                ->with('success', 'Pull Request Approved with success');

        }

        return redirect()->route('project.pullRequest.index', [$project->id, $version])
            ->with('error', 'Pull Request Not Approved: ' . $response->body());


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
