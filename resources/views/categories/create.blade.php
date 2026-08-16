@extends('layouts.app')

@section('title', 'Nouvelle catégorie')

@section('content')
<div class="card-paper p-4 col-md-8">
    <p class="stamp stamp-accent mb-2">Nouvelle fiche</p>
    <h2 class="mb-4">Nouvelle catégorie</h2>

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
