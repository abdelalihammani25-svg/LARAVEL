<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Stage;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with('stage.stagiaire')->latest()->paginate(10);
        return view('evaluations.index', compact('evaluations'));
    }

    public function create()
    {
        $stages = Stage::with('stagiaire')->whereDoesntHave('evaluation')->get();
        return view('evaluations.create', compact('stages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:stages,id', 'unique:evaluations,stage_id'],
            'note' => ['required', 'integer', 'min:0', 'max:20'],
            'appreciation' => ['nullable', 'string'],
            'date_evaluation' => ['required', 'date'],
        ]);

        Evaluation::create($data);
        return redirect()->route('evaluations.index')->with('success', 'Évaluation enregistrée.');
    }

    public function edit(Evaluation $evaluation)
    {
        $stages = Stage::with('stagiaire')->get();
        return view('evaluations.edit', compact('evaluation', 'stages'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $data = $request->validate([
            'stage_id' => ['required', 'exists:stages,id', 'unique:evaluations,stage_id,' . $evaluation->id],
            'note' => ['required', 'integer', 'min:0', 'max:20'],
            'appreciation' => ['nullable', 'string'],
            'date_evaluation' => ['required', 'date'],
        ]);

        $evaluation->update($data);
        return redirect()->route('evaluations.index')->with('success', 'Évaluation mise à jour.');
    }

    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();
        return redirect()->route('evaluations.index')->with('success', 'Évaluation supprimée.');
    }
}
