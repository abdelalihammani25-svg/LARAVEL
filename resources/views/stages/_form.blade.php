<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Stagiaire</label>
<select name="stagiaire_id" class="form-select" required><option value="">-- Choisir --</option>
@foreach($stagiaires as $s)<option value="{{ $s->id }}" @selected(old('stagiaire_id',$stage->stagiaire_id ?? '')==$s->id)>{{ $s->nom_complet }}</option>@endforeach
</select></div>
<div class="col-md-6 mb-3"><label class="form-label">Encadrant</label>
<select name="encadrant_id" class="form-select"><option value="">-- Non affecté --</option>
@foreach($encadrants as $e)<option value="{{ $e->id }}" @selected(old('encadrant_id',$stage->encadrant_id ?? '')==$e->id)>{{ $e->nom_complet }}</option>@endforeach
</select></div>
</div>
<div class="mb-3"><label class="form-label">Sujet</label><input name="sujet" class="form-control" value="{{ old('sujet',$stage->sujet ?? '') }}" required></div>
<div class="row">
<div class="col-md-4 mb-3"><label class="form-label">Type</label><input name="type" class="form-control" value="{{ old('type',$stage->type ?? '') }}"></div>
<div class="col-md-4 mb-3"><label class="form-label">Date début</label><input type="date" name="date_debut" class="form-control" value="{{ old('date_debut', isset($stage)?$stage->date_debut->format('Y-m-d'):'') }}" required></div>
<div class="col-md-4 mb-3"><label class="form-label">Date fin</label><input type="date" name="date_fin" class="form-control" value="{{ old('date_fin', isset($stage)?$stage->date_fin->format('Y-m-d'):'') }}" required></div>
</div>
<div class="mb-3"><label class="form-label">Statut</label>
<select name="statut" class="form-select">@foreach(['en_attente'=>'En attente','en_cours'=>'En cours','termine'=>'Terminé','refuse'=>'Refusé'] as $k=>$v)<option value="{{$k}}" @selected(old('statut',$stage->statut ?? 'en_attente')==$k)>{{$v}}</option>@endforeach</select>
</div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description',$stage->description ?? '') }}</textarea></div>
