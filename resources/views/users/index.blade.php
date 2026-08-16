@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<p class="stamp stamp-accent mb-2">Registre du personnel</p>
<h2 class="mb-4">Utilisateurs</h2>

<div class="card-paper p-4">
    <table class="table table-registry align-middle mb-0">
        <thead>
            <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Documents</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="stamp {{ $user->role === 'admin' ? 'stamp-rust' : 'stamp-ink' }}">{{ $user->role }}</span></td>
                    <td>{{ $user->documents_count }}</td>
                    <td>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary">Modifier</a>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Supprimer cet utilisateur ? Ses documents seront supprimés aussi.');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
