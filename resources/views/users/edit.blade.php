@extends('layouts.app')

@section('title', "Modifier l'utilisateur")

@section('content')
<div class="card-paper p-4 col-md-8">
    <p class="stamp stamp-brass mb-2">Modification</p>
    <h2 class="mb-4">Modifier l'utilisateur</h2>

    <form method="POST" action="{{ route('users.update', $user) }}">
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
            <select name="role" class="form-select" required @if($user->id === auth()->id()) disabled @endif>
                <option value="user" @selected(old('role', $user->role) === 'user')>Utilisateur</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrateur</option>
            </select>
            @if($user->id === auth()->id())
                <input type="hidden" name="role" value="{{ $user->role }}">
                <small class="text-muted">Vous ne pouvez pas changer votre propre rôle.</small>
            @endif
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
