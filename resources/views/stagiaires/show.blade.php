@extends('layouts.app')
@section('title','Détail stagiaire')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>{{ $stagiaire->nom_complet }}</h3><a href="{{ route('stagiaires.index') }}" class="btn btn-secondary">Retour</a></div>
<div class="card mb-3"><div class="card-body">
<p><strong>Email:</strong> {{ $stagiaire->email }}</p>
<p><strong>Téléphone:</strong> {{ $stagiaire->telephone ?? '-' }}</p>
<p><strong>Filière:</strong> {{ $stagiaire->filiere ?? '-' }}</p>
<p class="mb-0"><strong>Établissement:</strong> {{ $stagiaire->etablissement ?? '-' }}</p>
</div></div>
<div class="card"><div class="card-header">Stages</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Sujet</th><th>Encadrant</th><th>Période</th><th>Statut</th></tr></thead><tbody>
@forelse($stagiaire->stages as $st)
<tr><td>{{ $st->sujet }}</td><td>{{ $st->encadrant->nom_complet ?? '-' }}</td><td>{{ $st->date_debut->format('d/m/Y') }} - {{ $st->date_fin->format('d/m/Y') }}</td><td>{{ $st->statut }}</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">Aucun stage</td></tr>@endforelse
</tbody></table></div></div>
@endsection
