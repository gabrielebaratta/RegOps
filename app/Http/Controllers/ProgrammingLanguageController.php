<?php

namespace App\Http\Controllers;

use App\Models\ProgrammingLanguage;
use Illuminate\Http\Request;

class ProgrammingLanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $projectId = $request->input("project_id");
        $versionId = $request->input("version_id");

        $request->validate([
            'name.*' => 'nullable|string|max:255',
            'description.*' => 'nullable|string',
            'version.*' => 'nullable|string|max:255',
        ]);

        $system = $request->user()->project()->findOrFail($projectId)->system()->where('version_id', $versionId)->latest()->first();;
        $system->programmingLanguage()->delete();

        if (empty($request->name)) {
            return redirect()->route('project.show', [$projectId, $versionId])
                ->with('info', 'No programming languages were added.');
        }

        foreach ($request->name as $index => $name) {
            if (!empty($name)) {
                $system->programmingLanguage()->create([
                    'name' => $name,
                    'description' => $request->description[$index] ?? null,
                    'version' => $request->version[$index] ?? null,
                ]);
            }
        }

        return redirect()->route('project.show', [$projectId, $versionId])
            ->with('success', 'Programming languages saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProgrammingLanguage $programmingLanguage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProgrammingLanguage $programmingLanguage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProgrammingLanguage $programmingLanguage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProgrammingLanguage $programmingLanguage)
    {
        //
    }
}
