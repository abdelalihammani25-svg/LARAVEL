<?php

namespace App\Http\Controllers;

use App\Models\Encadrant;
use App\Models\Stage;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function index()
    {
        $stages = Stage::with(['stagiaire', 'encadrant'])->latest()->paginate(10);
        return view('stages.index', compact('stages'));
    }

    public function create()
    {
        return view('stages.create', [
            'stagiaires' => Stagiaire::orderBy('nom')->get(),
            'encadrants' => Encadrant::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'stagiaire_id' => ['required', 'exists:stagiaires,id'],
            'encadrant_id' => ['nullable', 'exists:encadrants,id'],
            'sujet' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:en_attente,en_cours,termine,refuse'],
            'description' => ['nullable', 'string'],
        ]);

        Stage::create($data);
        return redirect()->route('stages.index')->with('success', 'Stage créé.');
    }

    public function show(Stage $stage)
    {
        $stage->load(['stagiaire', 'encadrant', 'attestation', 'evaluation']);
        return view('stages.show', compact('stage'));
    }

    public function edit(Stage $stage)
    {
        return view('stages.edit', [
            'stage' => $stage,
            'stagiaires' => Stagiaire::orderBy('nom')->get(),
            'encadrants' => Encadrant::orderBy('nom')->get(),
        ]);
    }

    public function update(Request $request, Stage $stage)
    {
        $data = $request->validate([
            'stagiaire_id' => ['required', 'exists:stagiaires,id'],
            'encadrant_id' => ['nullable', 'exists:encadrants,id'],
            'sujet' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:en_attente,en_cours,termine,refuse'],
            'description' => ['nullable', 'string'],
        ]);

        $stage->update($data);
        return redirect()->route('stages.index')->with('success', 'Stage mis à jour.');
    }

    public function destroy(Stage $stage)
    {
        $stage->delete();
        return redirect()->route('stages.index')->with('success', 'Stage supprimé.');
    }
}
