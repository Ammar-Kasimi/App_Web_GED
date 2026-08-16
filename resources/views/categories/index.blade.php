@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="stamp stamp-accent mb-2">Classement</p>
        <h2 class="mb-0">Catégories</h2>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Nouvelle catégorie</a>
</div>

<div class="card-paper p-4">
    <table class="table table-registry align-middle mb-0">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Documents</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td><span class="stamp stamp-ink">{{ $category->documents_count }}</span></td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-secondary">Modifier</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette catégorie ?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Aucune catégorie pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
