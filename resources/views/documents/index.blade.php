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
        <select name="mime_type" class="form-select">
            <option value="">Tous les types</option>
            @foreach($mimeTypes as $type)
                <option value="{{ $type }}" @selected(request('mime_type') == $type)>
                    {{ \App\Support\MimeTypes::label($type) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 form-check mt-2">
        <input type="checkbox" name="favorites" value="1" class="form-check-input" id="favorites" @checked(request('favorites'))>
        <label class="form-check-label" for="favorites">Mes favoris uniquement</label>
    </div>

    {{-- Keep the current sort when submitting a new search --}}
    <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">

    <div class="col-md-3 mt-2">
        <button class="btn btn-outline-primary">Rechercher</button>
        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
    </div>
</form>

<div class="mb-3">
    <a href="{{ route('documents.export.excel', request()->query()) }}" class="btn btn-success btn-sm">Exporter en Excel (CSV)</a>
    <a href="{{ route('documents.export.pdf', request()->query()) }}" class="btn btn-danger btn-sm">Exporter en PDF</a>
</div>

@php
    // Helper to build a sort link that keeps the current filters
    $sortLink = function ($sortValue) {
        return route('documents.index', array_merge(request()->query(), ['sort' => $sortValue]));
    };
@endphp

<table class="table table-bordered documents-table">
    <colgroup>
        <col style="width: 3%">
        <col style="width: 19%">
        <col style="width: 11%">
        <col style="width: 11%">
        <col style="width: 8%">
        <col style="width: 8%">
        <col style="width: 9%">
        <col style="width: 9%">
        <col style="width: 22%">
    </colgroup>
    <thead>
        <tr>
            <th></th>
            <th>
                Titre
                <a href="{{ $sortLink('title_asc') }}" title="A → Z">↑</a>
                <a href="{{ $sortLink('title_desc') }}" title="Z → A">↓</a>
            </th>
            <th>Catégorie</th>
            <th>Auteur</th>
            <th>Type</th>
            <th>
                Taille
                <a href="{{ $sortLink('size_asc') }}" title="Plus petit d'abord">↑</a>
                <a href="{{ $sortLink('size_desc') }}" title="Plus grand d'abord">↓</a>
            </th>
            <th>Visibilité</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $document)
            <tr>
                <td>
                    <form action="{{ route('documents.favorite.toggle', $document) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Favori">
                            {{ in_array($document->id, $favoriteIds) ? '★' : '☆' }}
                        </button>
                    </form>
                </td>
                <td class="wrap-cell" title="{{ $document->title }}">{{ $document->title }}</td>
                <td title="{{ $document->category->name }}">{{ $document->category->name }}</td>
                <td title="{{ $document->user->name }}">{{ $document->user->name }}</td>
                <td>
                    <span class="badge bg-secondary">{{ \App\Support\MimeTypes::label($document->mime_type) }}</span>
                </td>
                <td>{{ number_format($document->file_size / 1024, 2) }} KB</td>
                <td>
                    <span class="badge {{ $document->is_public ? 'bg-success' : 'bg-secondary' }}">
                        {{ $document->is_public ? 'Public' : 'Privé' }}
                    </span>
                </td>
                <td>{{ $document->created_at->format('d/m/Y') }}</td>
                <td class="wrap-cell">
                    <div class="actions-cell">
                        <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-info">Voir</a>
                        <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-secondary">Télécharger</a>

                        @if(auth()->id() === $document->user_id || auth()->user()->isAdmin())
                            <a href="{{ route('documents.edit', $document) }}" class="btn btn-sm btn-warning">Modifier</a>

                            <form action="{{ route('documents.destroy', $document) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce document ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
