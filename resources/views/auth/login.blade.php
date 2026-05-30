@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height:85vh; background: linear-gradient(180deg,#eef2ff 0%, #f8fafc 100%);">
  <div class="card shadow-sm" style="max-width:500px; width:100%;">
    <div class="card-body p-5">
      <div class="text-center mb-4">
        <h1 class="h3 fw-bold" style="color:#0d6efd;">Connexion administrateur</h1>
        <p class="text-muted mb-0">Entrez votre nom, email et mot de passe.</p>
      </div>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nom</label>
          <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        @if($errors->has('email'))
        <div class="alert alert-danger">{{ $errors->first('email') }}</div>
        @endif

        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-primary btn-lg">Se connecter</button>
        </div>

        <div class="text-center">
          <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection