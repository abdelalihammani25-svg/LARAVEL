@extends('layouts.app')
@section('title','Modifier évaluation')
@section('content')
<h3 class="mb-3">Modifier l'évaluation</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('evaluations.update',$evaluation) }}">@csrf @method('PUT')
@include('evaluations._form')
<button class="btn btn-primary">Mettre à jour</button> <a href="{{ route('evaluations.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
