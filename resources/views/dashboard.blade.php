@extends('layouts.app')
@section('title','Tableau de bord')
@section('content')
<h3 class="mb-4">Tableau de bord</h3>
<div class="row g-3 mb-4">
@foreach([['Stagiaires',$stats['stagiaires'],'primary'],['Stages',$stats['stages'],'success'],['Encadrants',$stats['encadrants'],'info'],['Attestations',$stats['attestations'],'warning']] as [$label,$val,$color])
<div class="col-md-3"><div class="card text-bg-{{$color}}"><div class="card-body"><div class="small">{{$label}}</div><div class="fs-3 fw-bold">{{$val}}</div></div></div></div>
@endforeach
</div>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card"><div class="card-body">En attente: <strong>{{ $stats['en_attente'] }}</strong></div></div></div>
<div class="col-md-4"><div class="card"><div class="card-body">En cours: <strong>{{ $stats['en_cours'] }}</strong></div></div></div>
<div class="col-md-4"><div class="card"><div class="card-body">Terminés: <strong>{{ $stats['termines'] }}</strong></div></div></div>
</div>
<div class="card"><div class="card-header">Dernières demandes de stage</div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Stagiaire</th><th>Sujet</th><th>Encadrant</th><th>Statut</th></tr></thead><tbody>
@forelse($recentStages as $stage)
<tr><td>{{ $stage->stagiaire->nom_complet ?? '-' }}</td><td>{{ $stage->sujet }}</td><td>{{ $stage->encadrant->nom_complet ?? 'Non affecté' }}</td><td><span class="badge bg-secondary">{{ $stage->statut }}</span></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">Aucune donnée</td></tr>@endforelse
</tbody></table></div></div>
@endsection
