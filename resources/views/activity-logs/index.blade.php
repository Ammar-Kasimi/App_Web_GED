@extends('layouts.app')

@section('title', 'Journal des actions')

@section('content')
<p class="stamp stamp-accent mb-2">Historique</p>
<h2 class="mb-4">Journal des actions</h2>

<div class="card-paper p-4">
    <table class="table table-registry align-middle mb-0">
        <thead>
            <tr><th>Utilisateur</th><th>Action</th><th>Date</th></tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td><span class="stamp stamp-brass">{{ $log->user->name ?? 'Utilisateur supprimé' }}</span></td>
                    <td>{{ $log->description }}</td>
                    <td class="font-monospace">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Aucune activité enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $logs->links() }}</div>
@endsection
