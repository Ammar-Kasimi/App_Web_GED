@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Documents</h2>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">Ajouter un document</a>
</div>

<form method="GET" action="{{ route('documents.index') }}" class="row g-2 mb-4">
    <div class="col-md-3">
        <input type="text" name="title" class="form-control" placeholder="Titre" value="{{ request('title') }}">
    </div>

    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <input type="text" name="author" class="form-control" placeholder="Auteur" value="{{ request('author') }}">
    </div>

    <div class="col-md-3">
        <button class="btn btn-outline-primary">Rechercher</button>
        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Auteur</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $document)
            <tr>
                <td>{{ $document->title }}</td>
                <td>{{ $document->category->name }}</td>
                <td>{{ $document->user->name }}</td>
                <td>{{ $document->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-secondary">Télécharger</a>

                    @if(auth()->id() === $document->user_id || auth()->user()->isAdmin())
                        <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-warning">Modifier</a>

                        <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce document ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
