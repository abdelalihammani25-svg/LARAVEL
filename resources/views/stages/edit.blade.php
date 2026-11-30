@extends('layouts.app')
@section('title','Modifier stage')
@section('content')
<h3 class="mb-3">Modifier le stage</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('stages.update',$stage) }}">@csrf @method('PUT')
@include('stages._form')
<button class="btn btn-primary">Mettre à jour</button> <a href="{{ route('stages.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
