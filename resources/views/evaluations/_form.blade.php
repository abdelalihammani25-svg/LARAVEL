<div class="mb-3"><label class="form-label">Stage</label>
<select name="stage_id" class="form-select" required><option value="">-- Choisir --</option>
@foreach($stages as $s)<option value="{{ $s->id }}" @selected(old('stage_id',$evaluation->stage_id ?? '')==$s->id)>{{ $s->stagiaire->nom_complet ?? '' }} - {{ $s->sujet }}</option>@endforeach
</select></div>
<div class="row">
<div class="col-md-4 mb-3"><label class="form-label">Note (/20)</label><input type="number" name="note" min="0" max="20" class="form-control" value="{{ old('note',$evaluation->note ?? '') }}" required></div>
<div class="col-md-8 mb-3"><label class="form-label">Date d'évaluation</label><input type="date" name="date_evaluation" class="form-control" value="{{ old('date_evaluation', isset($evaluation)?$evaluation->date_evaluation->format('Y-m-d'):date('Y-m-d')) }}" required></div>
</div>
<div class="mb-3"><label class="form-label">Appréciation</label><textarea name="appreciation" class="form-control" rows="3">{{ old('appreciation',$evaluation->appreciation ?? '') }}</textarea></div>
