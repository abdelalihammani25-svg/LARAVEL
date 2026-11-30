<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><title>Attestation {{ $attestation->numero }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>@media print{.no-print{display:none}} .cert{max-width:800px;margin:40px auto;padding:50px;border:2px solid #333;}</style>
</head><body>
<div class="cert bg-white">
<h1 class="text-center mb-4">Attestation de Stage</h1>
<p class="text-center text-muted">N° {{ $attestation->numero }}</p>
<hr>
<p>Nous attestons que <strong>{{ $attestation->stage->stagiaire->nom_complet ?? '' }}</strong> a effectué un stage au sein de notre organisation.</p>
<p><strong>Sujet :</strong> {{ $attestation->stage->sujet }}</p>
<p><strong>Période :</strong> du {{ $attestation->stage->date_debut->format('d/m/Y') }} au {{ $attestation->stage->date_fin->format('d/m/Y') }}</p>
<p><strong>Encadrant :</strong> {{ $attestation->stage->encadrant->nom_complet ?? '—' }}</p>
@if($attestation->commentaire)<p><strong>Observation :</strong> {{ $attestation->commentaire }}</p>@endif
<p class="mt-5">Fait le {{ $attestation->date_delivrance->format('d/m/Y') }}.</p>
<div class="text-end mt-5"><em>Signature et cachet</em></div>
</div>
<div class="text-center no-print mb-4"><button onclick="window.print()" class="btn btn-primary">Imprimer</button> <a href="{{ route('attestations.index') }}" class="btn btn-secondary">Retour</a></div>
</body></html>
