@extends('layouts.app')
@section('title','Attestations')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Attestations</h3><a href="{{ route('attestations.create') }}" class="btn btn-primary">Générer</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Numéro</th><th>Stagiaire</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($attestations as $a)
<tr><td>{{ $a->numero }}</td><td>{{ $a->stage->stagiaire->nom_complet ?? '-' }}</td><td>{{ $a->date_delivrance->format('d/m/Y') }}</td>
<td class="text-end">
<a href="{{ route('attestations.show',$a) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Imprimer</a>
<form action="{{ route('attestations.destroy',$a) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">Supprimer</button></form>
</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">Aucune attestation</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $attestations->links() }}</div>
@endsection
