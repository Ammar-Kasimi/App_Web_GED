{{-- This REPLACES the login.blade.php that laravel/ui generated. --}}
{{-- laravel/ui's version uses Bootstrap 4 classes (col-md-offset-2, panel...) --}}
{{-- which don't exist in Bootstrap 5, causing the unstyled look. --}}

@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mt-4">
            <div class="card-header">Connexion</div>
            <div class="card-body">

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Se connecter</button>

                    @if (Route::has('password.request'))
                        <a class="btn btn-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                    @endif
                </form>

                <p class="mt-3 mb-0">Pas encore de compte ? <a href="{{ route('register') }}">S'inscrire</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
