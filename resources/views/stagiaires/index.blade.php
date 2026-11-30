@extends('layouts.app')
@section('title','Stagiaires')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Stagiaires</h3><a href="{{ route('stagiaires.create') }}" class="btn btn-primary">Ajouter</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nom</th><th>Email</th><th>Filière</th><th>Établissement</th><th></th></tr></thead><tbody>
@forelse($stagiaires as $s)
<tr><td>{{ $s->nom_complet }}</td><td>{{ $s->email }}</td><td>{{ $s->filiere }}</td><td>{{ $s->etablissement }}</td>
<td class="text-end">
<a href="{{ route('stagiaires.show',$s) }}" class="btn btn-sm btn-outline-secondary">Voir</a>
<a href="{{ route('stagiaires.edit',$s) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
<form action="{{ route('stagiaires.destroy',$s) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted">Aucun stagiaire</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $stagiaires->links() }}</div>
@endsection
