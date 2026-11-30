@extends('layouts.app')
@section('title','Inscription')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow-sm"><div class="card-body">
<h4 class="mb-3">Inscription</h4>
<form method="POST" action="{{ url('/register') }}">@csrf
<div class="mb-3"><label class="form-label">Nom</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Confirmation</label><input type="password" name="password_confirmation" class="form-control" required></div>
<button class="btn btn-primary w-100">Créer le compte</button>
</form>
<p class="mt-3 mb-0">Déjà inscrit ? <a href="{{ route('login') }}">Connexion</a></p>
</div></div></div></div>
@endsection
