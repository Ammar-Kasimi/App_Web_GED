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
                <option value="{{ $category->id }}" @selected($document->category_id == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Remplacer le fichier (optionnel)</label>
        <input type="file" name="file" class="form-control">
        <small class="text-muted">Fichier actuel : {{ $document->original_name }}</small>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('documents.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
