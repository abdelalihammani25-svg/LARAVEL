<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StagiaireController extends Controller
{
    public function index()
    {
        $stagiaires = Stagiaire::latest()->paginate(10);
        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        return view('stagiaires.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:stagiaires,email'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'filiere' => ['nullable', 'string', 'max:255'],
            'etablissement' => ['nullable', 'string', 'max:255'],
            'create_user' => ['nullable', 'boolean'],
        ]);

        $userId = null;
        if ($request->boolean('create_user')) {
            $user = User::create([
                'name' => $data['prenom'] . ' ' . $data['nom'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'stagiaire',
            ]);
            $userId = $user->id;
        }

        Stagiaire::create(array_merge($data, ['user_id' => $userId]));
        return redirect()->route('stagiaires.index')->with('success', 'Stagiaire créé.');
    }

    public function show(Stagiaire $stagiaire)
    {
        $stagiaire->load('stages.encadrant');
        return view('stagiaires.show', compact('stagiaire'));
    }

    public function edit(Stagiaire $stagiaire)
    {
        return view('stagiaires.edit', compact('stagiaire'));
    }

    public function update(Request $request, Stagiaire $stagiaire)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:stagiaires,email,' . $stagiaire->id],
            'telephone' => ['nullable', 'string', 'max:30'],
            'filiere' => ['nullable', 'string', 'max:255'],
            'etablissement' => ['nullable', 'string', 'max:255'],
        ]);

        $stagiaire->update($data);
        return redirect()->route('stagiaires.index')->with('success', 'Stagiaire mis à jour.');
    }

    public function destroy(Stagiaire $stagiaire)
    {
        $stagiaire->delete();
        return redirect()->route('stagiaires.index')->with('success', 'Stagiaire supprimé.');
    }
}
