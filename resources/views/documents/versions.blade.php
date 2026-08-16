@extends('layouts.app')

@section('title', 'Historique des versions')

@section('content')
<h2 class="mb-4">Historique des versions — {{ $document->title }}</h2>

<p><strong>Version actuelle :</strong> {{ $document->original_name }}
    (<a href="{{ route('documents.download', $document) }}">télécharger</a>)</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Version</th>
            <th>Nom du fichier</th>
            <th>Taille</th>
            <th>Modifié par</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($document->versions as $version)
            <tr>
                <td>v{{ $version->version_number }}</td>
                <td>{{ $version->original_name }}</td>
                <td>{{ number_format($version->file_size / 1024, 2) }} KB</td>
                <td>{{ $version->editor->name }}</td>
                <td>{{ $version->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('document-versions.download', $version) }}" class="btn btn-sm btn-secondary">Télécharger</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Aucune version précédente.</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('documents.show', $document) }}" class="btn btn-secondary">Retour au document</a>
@endsection
