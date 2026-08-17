@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="card-paper p-4 col-md-8">
    <p class="stamp stamp-brass mb-2">Mon compte</p>
    <h2 class="mb-4">Mon profil</h2>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <p class="mb-0">
                <span class="stamp {{ $user->isAdmin() ? 'stamp-rust' : 'stamp-ink' }}">{{ $user->role }}</span>
            </p>
            <small class="text-muted">Seul un administrateur peut modifier votre rôle.</small>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
