<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Requirement;
use App\Models\Test;
use App\Models\Version;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id, $version, Request $request)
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
        return View('projects.project-requirement-index', ['project' => $project, 'version' => $version]);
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
    public function show($id, $version, $requirementId, Request $request)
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
        $requirement = $version->requirement()->findOrFail($requirementId);
        return View('projects.project-requirement-show', ['project' => $project, 'version' => $version, 'requirement' => $requirement]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Requirement $requirement)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id, $versionId, $requirementId): RedirectResponse
    {
        $project = Project::findOrFail($id);
        $version = Version::findOrFail($versionId);
        $requirement = Requirement::findOrFail($requirementId);


        // Valida i dati della richiesta
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'Description' => 'required|string',
            'type' => 'required|string|max:255',
            'active' => 'nullable',
            'software_system' => 'required',
        ]);

        $requirement->name = $validated['name'];
        $requirement->description = $validated['Description'];
        $requirement->type = $validated['type'];
        $requirement->software_system_id = $validated['software_system'];
        $requirement->active = $request->has('active');

        // Salva il modello aggiornato
        $requirement->save();


        // Ritorna una risposta di successo
        return redirect()->route('project.requirement.show', [
            'id' => $project->id,
            'version' => $version->id,
            'requirementId' => $requirement->id,
        ])->with('success', 'requirement-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Requirement $requirement)
    {
        //
    }
}
