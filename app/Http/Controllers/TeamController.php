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

        $user = $request->user();
        $project = Project::where('id', $projectId)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('team', function ($query) use ($user) {
                        $query->where('email', $user->email);
                    });
            })
            ->firstOrFail();

        $request->validate([
            'name.*' => 'nullable|string|max:255', // Consentire l'input 
            'email.*' => 'nullable|email|max:255', // Consentire l'input vuoto
            'role.*' => 'nullable|string|max:255', // Consentire l'input vuoto
            'responsibilities.*' => 'nullable|string', // Consentire l'input vuoto
        ]);
    
        // Verifica se l'utente autenticato è un "Master"
        if ($project->team()->where('email', auth()->user()->email)->where('role', 'Master')->exists()) {
        
    
            // Recupera gli ID dei membri esistenti
            $existingMembers = $project->team()->pluck('id', 'email')->toArray();
        
            // Controlla se ci sono membri da aggiungere
            if (empty($request->name)) {
                return redirect()->route('roles.settings', [$projectId, $versionId])
                    ->with('info', 'No team members were added.'); // Messaggio informativo
            }
        
            // Aggiungi i nuovi membri del team e aggiorna quelli esistenti
            foreach ($request->name as $index => $name) {
                // Verifica che il nome non sia vuoto
                if (!empty($name)) {
                    // Verifica se il membro del team esiste già
                    $existingMember = $project->team()->where('email', $request->email[$index])->first();
                    if ($existingMember) {
                        // Aggiorna il membro esistente
                        $existingMember->update([
                            'name' => $name,
                            'role' => $request->role[$index] ?? null,
                            'responsibilities' => $request->responsibilities[$index] ?? null,
                        ]);
                        // Rimuovi l'email dall'array degli esistenti per evitare la cancellazione
                        unset($existingMembers[$request->email[$index]]);
                    } else {
                        // Crea un nuovo membro del team
                        $project->team()->create([
                            'name' => $name,
                            'role' => $request->role[$index] ?? null,
                            'email' => $request->email[$index] ?? null,
                            'responsibilities' => $request->responsibilities[$index] ?? null,
                        ]);
                    }
                }
        
                // Crea un nuovo utente e invia una notifica con una password temporanea
                if (!empty($request->email[$index])) {
                    $temporaryPassword = Str::random(10);
                    $user = User::where('email', $request->email[$index])->first();
                    if (!$user) {
                        // Crea un nuovo utente
                        $user = User::create([
                            'name' => $name,
                            'email' => $request->email[$index],
                            'password' => bcrypt($temporaryPassword),
                        ]);
                        // Invia notifica email temporanea
                        $user->notify(new TemporaryPasswordNotification($temporaryPassword));
                    }
                }
            }
        
            // Rimuovi i membri del team che non sono più presenti nella richiesta
            foreach ($existingMembers as $email => $id) {
                $project->team()->where('id', $id)->delete();
            }
        
            return redirect()->route('roles.settings', [$projectId, $versionId])
                ->with('success', 'Team members saved successfully.');
        } else {
            return redirect()->route('roles.settings', [$projectId, $versionId])
            ->with('error', 'You do not have permission to modify team members.');
        }
        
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