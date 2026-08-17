@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<h2 class="mb-4">Tableau de bord</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">{{ $totalDocuments }}</h5>
                <p class="card-text">Documents au total</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">{{ $totalCategories }}</h5>
                <p class="card-text">Catégories</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">{{ $myDocuments }}</h5>
                <p class="card-text">Mes documents</p>
            </div>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">{{ $totalUsers }}</h5>
                <p class="card-text">Utilisateurs</p>
            </div>
        </div>
    </div>
    @endif
</div>

<h4>Derniers documents ajoutés</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Auteur</th>
            <th>Type</th>
            <th>Taille</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recentDocuments as $doc)
            <tr>
                <td>{{ $doc->title }}</td>
                <td>{{ $doc->category->name }}</td>
                <td>{{ $doc->user->name }}</td>
                <td>{{ \App\Support\MimeTypes::label($doc->mime_type) }}</td>
                <td>{{ number_format($doc->file_size / 1024, 2) }} KB</td>
                <td>{{ $doc->created_at->format('d/m/Y') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
