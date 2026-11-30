<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Prénom</label><input name="prenom" class="form-control" value="{{ old('prenom', $stagiaire->prenom ?? '') }}" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Nom</label><input name="nom" class="form-control" value="{{ old('nom', $stagiaire->nom ?? '') }}" required></div>
</div>
<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $stagiaire->email ?? '') }}" required></div>
<div class="col-md-6 mb-3"><label class="form-label">Téléphone</label><input name="telephone" class="form-control" value="{{ old('telephone', $stagiaire->telephone ?? '') }}"></div>
</div>
<div class="row">
<div class="col-md-6 mb-3"><label class="form-label">Filière</label><input name="filiere" class="form-control" value="{{ old('filiere', $stagiaire->filiere ?? '') }}"></div>
<div class="col-md-6 mb-3"><label class="form-label">Établissement</label><input name="etablissement" class="form-control" value="{{ old('etablissement', $stagiaire->etablissement ?? '') }}"></div>
</div>
