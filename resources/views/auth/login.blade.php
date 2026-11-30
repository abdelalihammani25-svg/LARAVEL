@extends('layouts.app')
@section('title','Connexion')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<div class="card shadow-sm"><div class="card-body">
<h4 class="mb-3">Connexion</h4>
<form method="POST" action="{{ url('/login') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Mot de passe</label><input type="password" name="password" class="form-control" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Se souvenir</label></div>
<button class="btn btn-primary w-100">Se connecter</button>
</form>
<p class="mt-3 mb-0">Pas de compte ? <a href="{{ route('register') }}">Inscription</a></p>
</div></div></div></div>
@endsection
