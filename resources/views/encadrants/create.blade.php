@extends('layouts.app')
@section('title','Ajouter encadrant')
@section('content')
<h3 class="mb-3">Ajouter un encadrant</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('encadrants.store') }}">@csrf
@include('encadrants._form')
<button class="btn btn-primary">Enregistrer</button> <a href="{{ route('encadrants.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
