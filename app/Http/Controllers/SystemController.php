<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentSoftware;
use App\Models\ProgrammingLanguage;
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
        // Validazione dei dati
        $validatedData = $request->validate([
            'software_safety_classification' => 'nullable|string|max:255',
            'measuring_function' => 'nullable|string|max:255',
            'combination_with_other_products' => 'nullable|string|max:255',
            'product_lifetime' => 'nullable|string|max:255',
            'system_requirements' => 'nullable|string|max:255',
            'avoid_common_software_defects' => 'nullable|string|max:255',
            'configuration_management_and_version_control' => 'nullable|string|max:255',
            'documentation_activities' => 'nullable|string|max:255',
            'implementation_verification_activities' => 'nullable|string|max:255',
            'software_system_test_activities' => 'nullable|string|max:255',
            'validation_activities' => 'nullable|string|max:255',
            'maintenance_activities' => 'nullable|string|max:255',
            'languages' => 'array', // Assumendo che sia un array di linguaggi di programmazione
            'development_software' => 'array', // Assumendo che sia un array di software
        ]);

        // Creazione del sistema
        $system = new System();
        $system->fill($validatedData);
        $system->project_id = $request->input("projectId"); // Associare il sistema al progetto
        $system->save();

        // Memorizzazione dei linguaggi di programmazione
        if (isset($validatedData['languages'])) {
            foreach ($validatedData['languages'] as $languageData) {
                if (isset($languageData['name']) && isset($languageData['version'])) {
                    $programmingLanguage = new ProgrammingLanguage();
                    $programmingLanguage->name = $languageData['name'];
                    $programmingLanguage->version = $languageData['version'];
                    $programmingLanguage->description = $languageData['description'] ?? null;
                    $programmingLanguage->system()->associate($system); // Associare al sistema
                    $programmingLanguage->save();
                }
            }
        }

        // Memorizzazione dei software di sviluppo
        if (isset($validatedData['development_software'])) {
            foreach ($validatedData['development_software'] as $softwareData) {
                if (isset($softwareData['name']) && isset($softwareData['version'])) {
                    $developmentSoftware = new DevelopmentSoftware();
                    $developmentSoftware->name = $softwareData['name'];
                    $developmentSoftware->version = $softwareData['version'];
                    $developmentSoftware->description = $softwareData['description'] ?? null;
                    $developmentSoftware->system()->associate($system); // Associare al sistema
                    $developmentSoftware->save();
                }
            }
        }

        // Redirect o risposta JSON
        return redirect()->route('project.show', $request->input("projectId"))->with('success', 'Sistema creato con successo!');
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
