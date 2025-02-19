<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Notifications\TemporaryPasswordNotification;

class TeamController extends Controller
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
            'name.*' => 'nullable|string|max:255', // Consentire l'input 
            'email.*' => 'nullable|email|max:255', // Consentire l'input vuoto
            'role.*' => 'nullable|string|max:255', // Consentire l'input vuoto
            'responsibilities.*' => 'nullable|string', // Consentire l'input vuoto
        ]);
    
        $project = $request->user()->project()->findOrFail($projectId);
    
        // Elimina tutti i membri esistenti del team
        $project->team()->delete();
    
        // Controlla se ci sono membri da aggiungere
        if (empty($request->name)) {
            return redirect()->route('project.show', [$projectId, $versionId])
                ->with('info', 'No team members were added.'); // Messaggio informativo
        }
    
        // Aggiungi i nuovi membri del team
        foreach ($request->name as $index => $name) {
            // Verifica che il nome non sia vuoto
            if (!empty($name)) {
                $project->team()->create([
                    'name' => $name,
                    'role' => $request->role[$index] ?? null, // Assegna il ruolo, se disponibile
                    'email' => $request->email[$index] ?? null, // Assegna l'email, se disponibile
                    'responsibilities' => $request->responsibilities[$index] ?? null, // Assegna responsabilità, se disponibile
                ]);
            }
    
            
            // Crea un nuovo utente e invia una notifica con una password temporanea
            if (!empty($request->email[$index])) {
                $temporaryPassword = Str::random(10);
                $user = User::where('email', $request->email[$index])->first();
                if ($user) {
                  //se il membro è già user non fare nulla
                } else {
                    // Crea un nuovo utente
                    $user = User::create([
                        'name' => $name,
                        'email' => $request->email[$index],
                        'password' => bcrypt($temporaryPassword),
                    ]);
                }
                //invia notifica email temporanea
                $user->notify(new TemporaryPasswordNotification($temporaryPassword));
            }
        }
    
        return redirect()->route('project.show', [$projectId, $versionId])
            ->with('success', 'Team members saved successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        //
    }
}