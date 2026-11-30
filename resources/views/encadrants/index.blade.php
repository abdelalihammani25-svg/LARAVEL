@extends('layouts.app')
@section('title','Encadrants')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Encadrants</h3><a href="{{ route('encadrants.create') }}" class="btn btn-primary">Ajouter</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nom</th><th>Email</th><th>Spécialité</th><th></th></tr></thead><tbody>
@forelse($encadrants as $e)
<tr><td>{{ $e->nom_complet }}</td><td>{{ $e->email }}</td><td>{{ $e->specialite }}</td>
<td class="text-end">
<a href="{{ route('encadrants.show',$e) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
<a href="{{ route('encadrants.edit',$e) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
<form action="{{ route('encadrants.destroy',$e) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">Aucun encadrant</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $encadrants->links() }}</div>
@endsection
