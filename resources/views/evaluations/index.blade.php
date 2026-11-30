@extends('layouts.app')
@section('title','Évaluations')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Évaluations</h3><a href="{{ route('evaluations.create') }}" class="btn btn-primary">Ajouter</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Stagiaire</th><th>Stage</th><th>Note</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($evaluations as $ev)
<tr><td>{{ $ev->stage->stagiaire->nom_complet ?? '-' }}</td><td>{{ $ev->stage->sujet ?? '-' }}</td><td>{{ $ev->note }}/20</td><td>{{ $ev->date_evaluation->format('d/m/Y') }}</td>
<td class="text-end">
<a href="{{ route('evaluations.edit',$ev) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
<form action="{{ route('evaluations.destroy',$ev) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted">Aucune évaluation</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $evaluations->links() }}</div>
@endsection
