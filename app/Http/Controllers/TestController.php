<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Test;
use App\Models\Version;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestController extends Controller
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
        return View('projects.project-test-index', ['project' => $project, 'version' => $version]);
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
    public function show($id, $version, $testId, Request $request)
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
        $test = $version->test()->findOrFail($testId);
        return View('projects.project-test-show', ['project' => $project, 'version' => $version, 'test' => $test]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Test $test)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id, $versionId, $testId): RedirectResponse
    {
        // Trova il progetto, la versione e il test associato
        $project = Project::findOrFail($id);
        $version = Version::findOrFail($versionId);
        $test = Test::findOrFail($testId);


        // Valida i dati della richiesta
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'Description' => 'required|string',
            'type' => 'required|string|max:255',
            'testing' => 'required|string',
            'active' => 'nullable',
            'approved' => 'nullable',
        ]);

        $test->name = $validated['name'];
        $test->description = $validated['Description'];
        $test->type = $validated['type'];
        $test->active = $request->has('active');
        $test->approved = $request->has('approved');

        $test->testing = $validated['testing'];

        // Salva il modello aggiornato
        $test->save();


        // Ritorna una risposta di successo
        return redirect()->route('project.test.show', [
            'id' => $project->id,
            'version' => $version->id,
            'testId' => $test->id,
        ])->with('success', 'test-updated');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Test $test)
    {
        //
    }
}
