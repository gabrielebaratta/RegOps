<?php

namespace App\Http\Controllers;

use App\Models\Project; // Aggiungi questa riga
use App\Models\SoftwareSystem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SoftwareSystemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id, $version = null): View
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
        if(!is_null($version))
            $version = $project->version()->findOrFail($version);
        else
            $version = $project->version()->latest()->first();
        return view('projects.project-software-system', [
            'project' => $project,
            'version' => $version
        ]);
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
    public function store(Request $request, $id)
    {
        $project = $request->user()->project()->findOrFail($id);
    
        // Valida i dati della richiesta
        $validated = $request->validate([
            'name.*' => 'required|string|max:255',
            'description.*' => 'required|string',
            'color.*' => 'required|string|max:7', // Aggiungi la validazione per il campo color
        ]);
    
        // Ottieni tutti gli ID dei software system esistenti per questo progetto
        $existingSystemIds = $project->softwareSystem()->pluck('id')->toArray();
    
        // Array per memorizzare gli ID dei software system che vengono mantenuti
        $updatedSystemIds = [];
    
        // Itera attraverso i software systems e salvali
        if (isset($validated['name'])) {
            foreach ($validated['name'] as $index => $name) {
                // Assicurati che esista una descrizione corrispondente
                if (isset($validated['description'][$index])) {
                    // Cerca un software system esistente con lo stesso nome
                    $system = $project->softwareSystem()->updateOrCreate(
                        [
                            'name' => $name,
                        ],
                        [
                            'description' => $validated['description'][$index],
                            'color' => $validated['color'][$index], // Salva il colore
                        ]
                    );
    
                    // Aggiungi l'ID del software system all'array degli ID mantenuti
                    $updatedSystemIds[] = $system->id;
                }
            }
        }
    
        // Trova i software system che non sono più presenti nella richiesta
        $systemsToDelete = array_diff($existingSystemIds, $updatedSystemIds);
    
        // Elimina i software system che non sono più necessari
        if (!empty($systemsToDelete)) {
            $project->softwareSystem()->whereIn('id', $systemsToDelete)->delete();
        }
    
        // Ritorna una risposta di successo
        return redirect()->route('project.software.system', [$project->id])
            ->with('status', 'software-system-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(SoftwareSystem $softwareSystem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SoftwareSystem $softwareSystem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SoftwareSystem $softwareSystem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SoftwareSystem $softwareSystem)
    {
        //
    }
}
