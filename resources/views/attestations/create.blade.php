@extends('layouts.app')
@section('title','Générer attestation')
@section('content')
<h3 class="mb-3">Générer une attestation</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('attestations.store') }}">@csrf
<div class="mb-3"><label class="form-label">Stage</label><select name="stage_id" class="form-select" required><option value="">-- Choisir --</option>
@foreach($stages as $s)<option value="{{ $s->id }}" @selected(old('stage_id')==$s->id)>{{ $s->stagiaire->nom_complet ?? '' }} - {{ $s->sujet }}</option>@endforeach
</select></div>
<div class="mb-3"><label class="form-label">Date de délivrance</label><input type="date" name="date_delivrance" class="form-control" value="{{ old('date_delivrance', date('Y-m-d')) }}" required></div>
<div class="mb-3"><label class="form-label">Commentaire</label><textarea name="commentaire" class="form-control">{{ old('commentaire') }}</textarea></div>
<button class="btn btn-primary">Générer</button> <a href="{{ route('attestations.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
