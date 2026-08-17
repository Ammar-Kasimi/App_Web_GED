@extends('layouts.app')

@section('title', $document->title)

@section('content')
@php
    $isImage = in_array($document->mime_type, ['image/png', 'image/jpeg', 'image/jpg']);
    $isPdf = $document->mime_type === 'application/pdf';
    $isFavorited = auth()->user()->favoriteDocuments()->where('documents.id', $document->id)->exists();
@endphp

<div class="d-flex justify-content-between align-items-start mb-4">
    <h2>{{ $document->title }}</h2>

    <form action="{{ route('documents.favorite.toggle', $document) }}" method="POST">
        @csrf
        <button type="submit" class="btn {{ $isFavorited ? 'btn-warning' : 'btn-outline-warning' }} btn-sm">
            {{ $isFavorited ? '★ Favori' : '☆ Ajouter aux favoris' }}
        </button>
    </form>
</div>

<table class="table table-bordered mb-4">
    <tr><th style="width: 200px;">Catégorie</th><td>{{ $document->category->name }}</td></tr>
    <tr><th>Auteur</th><td>{{ $document->user->name }}</td></tr>
    <tr><th>Date d'ajout</th><td>{{ $document->created_at->format('d/m/Y H:i') }}</td></tr>
    <tr><th>Type de fichier</th><td>{{ \App\Support\MimeTypes::label($document->mime_type) }}</td></tr>
    <tr><th>Taille</th><td>{{ number_format($document->file_size / 1024, 2) }} KB</td></tr>
    <tr>
        <th>Visibilité</th>
        <td>
            <span class="badge {{ $document->is_public ? 'bg-success' : 'bg-secondary' }}">
                {{ $document->is_public ? 'Public' : 'Privé' }}
            </span>
        </td>
    </tr>
</table>

@if($isImage)
    <div class="mb-3">
        <img src="{{ route('documents.preview', $document) }}" alt="{{ $document->title }}" class="img-fluid" style="max-height: 500px;">
    </div>
@endif

@if($isPdf)
    <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-info">Aperçu</a>
@endif
<a href="{{ route('documents.download', $document) }}" class="btn btn-primary">Télécharger</a>

@if(auth()->id() === $document->user_id || auth()->user()->isAdmin())
    @if($document->versions->count() > 0)
        <a href="{{ route('documents.versions', $document) }}" class="btn btn-outline-secondary">Historique des versions ({{ $document->versions->count() }})</a>
    @endif
@endif

<a href="{{ route('documents.index') }}" class="btn btn-secondary">Retour</a>
@endsection
