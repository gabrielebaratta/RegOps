<?php

namespace App\Http\Controllers;

use App\Models\DesignPhase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DesignPhaseController extends Controller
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
    public function store(Request $request): RedirectResponse
    {
        $projectId = $request->input("project_id");
        $versionId = $request->input("version_id");

        $request->validate([
            'title.*' => 'nullable|string|max:255',
            'description.*' => 'nullable|string',
            'review_method.*' => 'nullable|string',
            'estimated_completion_date.*' => 'nullable|date',
        ]);

        $system = $request->user()->project()->findOrFail($projectId)->system()->where('version_id', $versionId)->latest()->first();;
        $system->designPhase()->delete();

        if (empty($request->title)) {
            return redirect()->route('project.show', [$projectId, $versionId])
                ->with('info', 'No design phases were added.');
        }

        foreach ($request->title as $index => $title) {
            $system->designPhase()->create([
                'title' => $title,
                'description' => $request->description[$index],
                'review_method' => $request->review_method[$index],
                'estimated_completion_date' => $request->estimated_completion_date[$index],
            ]);
        }

        return redirect()->route('project.show', [$projectId, $versionId])
            ->with('success', 'Design phases saved successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(DesignPhase $designPhase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DesignPhase $designPhase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DesignPhase $designPhase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DesignPhase $designPhase)
    {
        //
    }
}
