@extends('layouts.app')
@section('title','Ajouter évaluation')
@section('content')
<h3 class="mb-3">Évaluer un stagiaire</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('evaluations.store') }}">@csrf
@include('evaluations._form')
<button class="btn btn-primary">Enregistrer</button> <a href="{{ route('evaluations.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
