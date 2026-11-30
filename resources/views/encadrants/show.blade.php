@extends('layouts.app')
@section('title','Détail encadrant')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>{{ $encadrant->nom_complet }}</h3><a href="{{ route('encadrants.index') }}" class="btn btn-secondary">Retour</a></div>
<div class="card mb-3"><div class="card-body">
<p><strong>Email:</strong> {{ $encadrant->email }}</p>
<p><strong>Téléphone:</strong> {{ $encadrant->telephone ?? '-' }}</p>
<p class="mb-0"><strong>Spécialité:</strong> {{ $encadrant->specialite ?? '-' }}</p>
</div></div>
<div class="card"><div class="card-header">Stagiaires affectés</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Stagiaire</th><th>Sujet</th><th>Statut</th></tr></thead><tbody>
@forelse($encadrant->stages as $st)
<tr><td>{{ $st->stagiaire->nom_complet ?? '-' }}</td><td>{{ $st->sujet }}</td><td>{{ $st->statut }}</td></tr>
@empty<tr><td colspan="3" class="text-center text-muted">Aucun stage</td></tr>@endforelse
</tbody></table></div></div>
@endsection
