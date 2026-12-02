<?php

namespace App\Http\Controllers;

use App\Models\Hazard;
use App\Models\Project;
use Illuminate\Http\Request;

class HazardController extends Controller
{
   /**
     * Recupera e visualizza i rischi software associati
     * a una specifica versione del progetto.
     */
    public function index($id, $version, Request $request)
    {
        /**Recupera l'utente autenticato */ 
        
        $user = $request->user();
          /**
     * Recupera e visualizza i rischi software associati
     * a una specifica versione del progetto.
     */
        $project = Project::where('id', $id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('team', function ($query) use ($user) {
                        $query->where('email', $user->email);
                    });
            })
            ->firstOrFail();

        $version = $project->version()->findOrFail($version);
        $hazards = $version->hazard()->orderBy('progressive_id')->get();

        return view('projects.project-hazard-index', compact('project', 'version', 'hazards'));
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
    public function show(Hazard $hazard)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hazard $hazard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hazard $hazard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hazard $hazard)
    {
        //
    }
}
