<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AttestationController extends Controller
{
    public function index()
    {
        $attestations = Attestation::with('stage.stagiaire')->latest()->paginate(10);
        return view('attestations.index', compact('attestations'));
    }

    public function create()
    {
        $stages = Stage::with('stagiaire')->whereDoesntHave('attestation')->get();
        return view('attestations.create', compact('stages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:stages,id', 'unique:attestations,stage_id'],
            'date_delivrance' => ['required', 'date'],
            'commentaire' => ['nullable', 'string'],
        ]);

        $data['numero'] = 'ATT-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
        Attestation::create($data);
        return redirect()->route('attestations.index')->with('success', 'Attestation générée.');
    }

    public function show(Attestation $attestation)
    {
        $attestation->load('stage.stagiaire', 'stage.encadrant');
        return view('attestations.show', compact('attestation'));
    }

    public function destroy(Attestation $attestation)
    {
        $attestation->delete();
        return redirect()->route('attestations.index')->with('success', 'Attestation supprimée.');
    }
}
