@extends('layouts.app')
@section('title','Détail stage')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Stage: {{ $stage->sujet }}</h3><a href="{{ route('stages.index') }}" class="btn btn-secondary">Retour</a></div>
<div class="card mb-3"><div class="card-body">
<p><strong>Stagiaire:</strong> {{ $stage->stagiaire->nom_complet ?? '-' }}</p>
<p><strong>Encadrant:</strong> {{ $stage->encadrant->nom_complet ?? 'Non affecté' }}</p>
<p><strong>Type:</strong> {{ $stage->type ?? '-' }}</p>
<p><strong>Période:</strong> {{ $stage->date_debut->format('d/m/Y') }} au {{ $stage->date_fin->format('d/m/Y') }}</p>
<p><strong>Statut:</strong> {{ $stage->statut }}</p>
<p class="mb-0"><strong>Description:</strong> {{ $stage->description ?? '-' }}</p>
</div></div>
<div class="row g-3">
<div class="col-md-6"><div class="card"><div class="card-header">Attestation</div><div class="card-body">
@if($stage->attestation)<p class="mb-1">N° {{ $stage->attestation->numero }}</p><p class="mb-0">Délivrée le {{ $stage->attestation->date_delivrance->format('d/m/Y') }}</p>
@else<p class="text-muted mb-0">Aucune attestation</p>@endif
</div></div></div>
<div class="col-md-6"><div class="card"><div class="card-header">Évaluation</div><div class="card-body">
@if($stage->evaluation)<p class="mb-1">Note: {{ $stage->evaluation->note }}/20</p><p class="mb-0">{{ $stage->evaluation->appreciation ?? '-' }}</p>
@else<p class="text-muted mb-0">Aucune évaluation</p>@endif
</div></div></div>
</div>
@endsection
