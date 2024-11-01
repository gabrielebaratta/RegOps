<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentSoftware;
use App\Models\ProgrammingLanguage;
use App\Models\Project;
use App\Models\System;
use Illuminate\Http\Request;

class SystemController extends Controller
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
        $project = Project::findOrFail($projectId);

        $validatedData = $request->validate([
            'software_safety_classification' => 'required|string',
            'measuring_function' => 'required|string',
            'combination_with_other_products' => 'required|string',
            'product_lifetime' => 'required|string',
            'system_requirements' => 'required|string',
            'avoid_common_software_defects' => 'required|string',
            'configuration_management_and_version_control' => 'required|string',
            'documentation_activities' => 'required|string',
            'implementation_verification_activities' => 'required|string',
            'software_system_test_activities' => 'required|string',
            'validation_activities' => 'required|string',
            'maintenance_activities' => 'required|string',
        ]);

        $latestSystem = $project->system()->where('version_id', $versionId)->latest()->first();

        if ($latestSystem) {
            // Update the latest system
            $latestSystem->update($validatedData);
        } else {
            // Create a new system
            $system = $project->system()->create($validatedData);
            $system->project_id = $projectId;
            $system->version_id = $versionId;
            $system->save();
        }

        return redirect()->route('project.show', [$project->id, $versionId])
            ->with('success', 'System information saved successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(System $system)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(System $system)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, System $system)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(System $system)
    {
        //
    }
}
