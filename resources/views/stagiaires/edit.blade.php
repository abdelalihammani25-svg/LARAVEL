@extends('layouts.app')
@section('title','Modifier stagiaire')
@section('content')
<h3 class="mb-3">Modifier le stagiaire</h3>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('stagiaires.update',$stagiaire) }}">@csrf @method('PUT')
@include('stagiaires._form')
<button class="btn btn-primary">Mettre à jour</button> <a href="{{ route('stagiaires.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
