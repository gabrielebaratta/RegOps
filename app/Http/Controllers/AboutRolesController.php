<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AboutRolesController extends Controller
{
    public function index()
    {   
        return view('projects.roles-overview');
    }

    public function settings()
    {
        $user = auth()->user(); // Ottieni l'utente autenticato
        $projects = $user ? $user->project()->get() : collect();
        return view('projects.roles-settings', compact('projects', 'user'));
    }
}