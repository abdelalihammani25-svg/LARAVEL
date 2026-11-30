@extends('layouts.app')
@section('title','Ajouter stage')
@section('content')
<h3 class="mb-3">Ajouter un stage</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('stages.store') }}">@csrf
@include('stages._form')
<button class="btn btn-primary">Enregistrer</button> <a href="{{ route('stages.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
