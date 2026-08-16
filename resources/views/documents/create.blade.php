@extends('layouts.app')

@section('title', 'Ajouter un document')

@section('content')
<h2 class="mb-4">Ajouter un document</h2>

<form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Choisir --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fichier</label>
        <input type="file" name="file" class="form-control" required>
        <small class="text-muted">PDF, Word, Excel ou image, 10 Mo max.</small>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_public" value="1" class="form-check-input" id="is_public" checked>
        <label class="form-check-label" for="is_public">
            Document public (visible par tous les utilisateurs)
        </label>
        <small class="d-block text-muted">Décochez pour garder ce document privé (visible uniquement par vous et les administrateurs).</small>
    </div>

    <button type="submit" class="btn btn-primary">Ajouter</button>
    <a href="{{ route('documents.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
