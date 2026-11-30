<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use App\Models\Encadrant;
use App\Models\Stage;
use App\Models\Stagiaire;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'stagiaires' => Stagiaire::count(),
            'stages' => Stage::count(),
            'encadrants' => Encadrant::count(),
            'attestations' => Attestation::count(),
            'en_attente' => Stage::where('statut', 'en_attente')->count(),
            'en_cours' => Stage::where('statut', 'en_cours')->count(),
            'termines' => Stage::where('statut', 'termine')->count(),
            'utilisateurs' => User::count(),
        ];

        $recentStages = Stage::with(['stagiaire', 'encadrant'])->latest()->limit(5)->get();

        return view('dashboard', compact('stats', 'recentStages'));
    }
}
