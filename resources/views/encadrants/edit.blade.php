@extends('layouts.app')
@section('title','Modifier encadrant')
@section('content')
<h3 class="mb-3">Modifier l'encadrant</h3>
<div class="card"><div class="card-body"><form method="POST" action="{{ route('encadrants.update',$encadrant) }}">@csrf @method('PUT')
@include('encadrants._form')
<button class="btn btn-primary">Mettre à jour</button> <a href="{{ route('encadrants.index') }}" class="btn btn-secondary">Annuler</a>
</form></div></div>
@endsection
