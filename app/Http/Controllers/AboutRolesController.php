<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutRolesController extends Controller
{
    public function index()
    {
        return view('projects.about-roles');
    }
}