@extends('layouts.app')
@section('title','Stages')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Stages / Demandes</h3><a href="{{ route('stages.create') }}" class="btn btn-primary">Ajouter</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Stagiaire</th><th>Sujet</th><th>Encadrant</th><th>Période</th><th>Statut</th><th></th></tr></thead><tbody>
@forelse($stages as $st)
<tr>
<td>{{ $st->stagiaire->nom_complet ?? '-' }}</td><td>{{ $st->sujet }}</td><td>{{ $st->encadrant->nom_complet ?? 'Non affecté' }}</td>
<td>{{ $st->date_debut->format('d/m/Y') }} - {{ $st->date_fin->format('d/m/Y') }}</td><td><span class="badge bg-secondary">{{ $st->statut }}</span></td>
<td class="text-end">
<a href="{{ route('stages.show',$st) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
<a href="{{ route('stages.edit',$st) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
<form action="{{ route('stages.destroy',$st) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted">Aucun stage</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $stages->links() }}</div>
@endsection
