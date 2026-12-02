<?php

namespace App\Http\Controllers;

use App\Models\Hazard;
use App\Models\Project;
use App\Models\Requirement;
use App\Models\System;
use App\Models\Test;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        return view('projects.project-index', [
            'user' => $request->user(),
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'required|string|max:700',
        ]);

        $project = new Project();
        $project->name = $request->input("name");
        $project->description = $request->input("description");
        $project->user_id = $request->user()->id;
        $project->save();

        $project->version()->create([
            'name' => '1.0.0.0'
        ]);

        // Aggiungi l'utente come "master" nei membri del team
        $project->team()->create([
            'firstname' => $request->user()->firstname,
            'lastname' => $request->user()->lastname,
            'role' => 'Master',
            'email' => $request->user()->email,
            'responsibilities' => 'Project Master',
        ]);

        return Redirect::route('project.index')->with('status', 'project-creation');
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
    public function show(Request $request, $id, $version = null): View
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

        $version = is_null($version)
            ? $project->version()->latest()->firstOrFail()
            : $project->version()->findOrFail($version);

        return view('projects.project-show', [
            'project' => $project,
            'version' => $version
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }

    public function printSDMP(Request $request, $id, $version): Response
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

        $pdf = Pdf::loadView('pdf-template.Software-Development-Maintenance-Plan', ['project' => Project::findOrFail($id), 'version' => $version]);
        return $pdf->download('Software-Development-Maintenance-Plan.pdf');
    }

    public function printSRL(Request $request, $id, $version): Response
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

        $pdf = Pdf::loadView('pdf-template.Software-Requirement-List', ['project' => Project::findOrFail($id), 'version' => $version]);
        return $pdf->download('Software-Requirement-List.pdf');
    }

    public function printSAD(Request $request, $id, $version): Response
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

        $pdf = Pdf::loadView('pdf-template.Software-Architecture-Description', ['project' => Project::findOrFail($id), 'version' => $version]);
        return $pdf->download('Software-Architecture-Description.pdf');
    }

    public function gitShow(Request $request, $id, $version = null)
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
    
        if (!is_null($version)) {
            $version = $project->version()->findOrFail($version);
        } else {
            $version = $project->version()->latest()->first();
        }
    
        return view('projects.project-git-variables', ['project' => $project, 'project_token' => null, 'version' => $version]);
    }
    
    public function generateToken(Request $request, $id, $version = null)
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
    
        $validatedData = $request->validate([
            'access_token' => ['required', 'string', 'max:255'],
            'address_url' => ['required', 'url', 'max:255'],
            'external_id' => ['required'],
        ]);
    
        $project->git()->updateOrCreate([
           'access_token' => $validatedData['access_token'],
           'platform' => 'GitLab',
           'external_id' => $validatedData['external_id'],
           'address' => $validatedData['address_url']
        ]);
    
        if (!is_null($version)) {
            $version = $project->version()->findOrFail($version);
        } else {
            $version = $project->version()->latest()->first();
        }
    
        $user->tokens()->where('name', $project->name)->delete();
        $project_token = $user->createToken($project->name)->plainTextToken;
    
        return view('projects.project-git-variables', ['project' => $project, 'project_token' => $project_token, 'version' => $version]);
    }

    public function audit(Request $request, $id, $version)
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
    
        return view('projects.audit-index', ['project' => $project, 'version' => $version]);
    }

    public function getItemFromProgressive($project, $progressive, $version = null)
    {
        if(is_null($version))
            $version = $project->version()->latest()->first();

        $arr = explode("-", $progressive);
        switch ($arr[0]) {
            case 'SWR':
                $r = $version->requirement()->where('progressive_id', $arr[1])->first();
                break;

            case 'TEST':
                $r = $version->test()->where('progressive_id', $arr[1])->first();
                break;

            case 'HAZ':
                $r = $version->hazard()->where('progressive_id', $arr[1])->first();
                break;

            default:
                throw new \Exception("Tipo di modello non supportato");
        }

        return $r;

    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $projects = Project::all();
        $projectNames = $projects->pluck('name');
        $teamMembersCount = $projects->map(function ($project) {
            return $project->team()->count();
        });

        $userCount = $user->count();
        $projectsCount = Project::where('user_id', $user->id)
            ->orWhereHas('team', function ($query) use ($user) {
                $query->where('email', $user->email);
            })
            ->count(); // progetti di cui l'utente è membro
        $favoriteProjects = $user->favoriteProjects;

        return view('dashboard', [
            'user' => $user,
            'projectNames' => $projectNames,
            'teamMembersCount' => $teamMembersCount,
            'userCount' => $userCount,
            'projectsCount' => $projectsCount, // variabile passata alla vista
            'projects' => $projects,
            'favoriteProjects' => $favoriteProjects
        ]);
    }

    public function toggleFavorite(Project $project)
    {
        $user = Auth::user();
        if ($user->favoriteProjects->contains($project->id)) {
            $user->favoriteProjects()->detach($project->id);
        } else {
            $user->favoriteProjects()->attach($project->id);
        }

        return response()->json(['success' => true]);
    }

    public function favoriteProject(Request $request)
    {
        $request->validate([
            'favoriteProjects' => 'required|array',
            'favoriteProjects.*' => 'exists:projects,id',
        ]);

        $user = Auth::user();
        $user->favoriteProjects()->sync($request->favoriteProjects);

        return redirect()->route('dashboard')->with('status', 'Favorite projects updated!');
    }
}
