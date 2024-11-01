<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentSoftware;
use Illuminate\Http\Request;

class DevelopmentSoftwareController extends Controller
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
            'version.*' => 'nullable|string|max:255',
            'description.*' => 'nullable|string',
        ]);

        $system = $request->user()->project()->findOrFail($projectId)->system()->where('version_id', $versionId)->latest()->first();;

        $system->developmentSOftware()->delete();

        if (empty($request->name)) {
            return redirect()->route('project.show', [$projectId, $versionId])
                ->with('info', 'No developing software were added.');
        }

        foreach ($request->name as $index => $name) {
            $system->developmentSOftware()->create([
                'name' => $name,
                'version' => $request->version[$index],
                'description' => $request->description[$index],
            ]);
        }

        return redirect()->route('project.show', [$projectId, $versionId])
            ->with('success', 'Developing software saved successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(DevelopmentSoftware $developmentSoftware)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DevelopmentSoftware $developmentSoftware)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DevelopmentSoftware $developmentSoftware)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DevelopmentSoftware $developmentSoftware)
    {
        //
    }
}
