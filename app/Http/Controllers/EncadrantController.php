<?php

namespace App\Http\Controllers;

use App\Models\Encadrant;
use Illuminate\Http\Request;

class EncadrantController extends Controller
{
    public function index()
    {
        $encadrants = Encadrant::latest()->paginate(10);
        return view('encadrants.index', compact('encadrants'));
    }

    public function create()
    {
        return view('encadrants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:encadrants,email'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ]);

        Encadrant::create($data);
        return redirect()->route('encadrants.index')->with('success', 'Encadrant créé.');
    }

    public function show(Encadrant $encadrant)
    {
        $encadrant->load('stages.stagiaire');
        return view('encadrants.show', compact('encadrant'));
    }

    public function edit(Encadrant $encadrant)
    {
        return view('encadrants.edit', compact('encadrant'));
    }

    public function update(Request $request, Encadrant $encadrant)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:encadrants,email,' . $encadrant->id],
            'telephone' => ['nullable', 'string', 'max:30'],
            'specialite' => ['nullable', 'string', 'max:255'],
        ]);

        $encadrant->update($data);
        return redirect()->route('encadrants.index')->with('success', 'Encadrant mis à jour.');
    }

    public function destroy(Encadrant $encadrant)
    {
        $encadrant->delete();
        return redirect()->route('encadrants.index')->with('success', 'Encadrant supprimé.');
    }
}
