@extends('layouts.app')
@section('title','Ajouter stagiaire')
@section('content')
<h3 class="mb-3">Ajouter un stagiaire</h3>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('stagiaires.store') }}">@csrf
@include('stagiaires._form')
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="create_user" value="1" id="cu" {{ old('create_user') ? 'checked':'' }}><label class="form-check-label" for="cu">Créer un compte utilisateur (mot de passe: password)</label></div>
<button class="btn btn-primary">Enregistrer</button> <a href="{{ route('stagiaires.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
