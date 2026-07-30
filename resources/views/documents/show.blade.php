@extends('layouts.app')

@section('title', $document->title)

@section('content')
<h2 class="mb-4">{{ $document->title }}</h2>

<table class="table table-bordered w-50">
    <tr>
        <th>Catégorie</th>
        <td>{{ $document->category->name }}</td>
    </tr>
    <tr>
        <th>Auteur</th>
        <td>{{ $document->user->name }}</td>
    </tr>
    <tr>
        <th>Date d'ajout</th>
        <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
    </tr>
    <tr>
        <th>Type de fichier</th>
        <td>{{ $document->mime_type }}</td>
    </tr>
    <tr>
        <th>Taille</th>
        <td>{{ number_format($document->file_size / 1024, 2) }} KB</td>
    </tr>
</table>

<a href="{{ route('documents.download', $document) }}" class="btn btn-primary">Télécharger</a>
<a href="{{ route('documents.index') }}" class="btn btn-secondary">Retour</a>
@endsection
