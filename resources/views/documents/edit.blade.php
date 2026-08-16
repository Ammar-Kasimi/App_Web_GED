@extends('layouts.app')

@section('title', 'Modifier le document')

@section('content')
<h2 class="mb-4">Modifier le document</h2>

<form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $document->title) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected($document->category_id == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Remplacer le fichier (optionnel)</label>
        <input type="file" name="file" class="form-control">
        <small class="text-muted">
            Fichier actuel : {{ $document->original_name }}.
            @if($document->versions->count() > 0)
                <a href="{{ route('documents.versions', $document) }}">Voir l'historique des versions ({{ $document->versions->count() }})</a>
            @endif
        </small>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="is_public" value="1" class="form-check-input" id="is_public" @checked(old('is_public', $document->is_public))>
        <label class="form-check-label" for="is_public">
            Document public (visible par tous les utilisateurs)
        </label>
        <small class="d-block text-muted">Décochez pour garder ce document privé (visible uniquement par vous et les administrateurs).</small>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('documents.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
