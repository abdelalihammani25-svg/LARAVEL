<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Prénom</label><input name="prenom" class="form-control" value="{{ old('prenom', $encadrant->prenom ?? '') }}" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Nom</label><input name="nom" class="form-control" value="{{ old('nom', $encadrant->nom ?? '') }}" required></div>
</div>
<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $encadrant->email ?? '') }}" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Téléphone</label><input name="telephone" class="form-control" value="{{ old('telephone', $encadrant->telephone ?? '') }}"></div>
</div>
<div class="mb-3"><label class="form-label">Spécialité</label><input name="specialite" class="form-control" value="{{ old('specialite', $encadrant->specialite ?? '') }}"></div>
