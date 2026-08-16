@extends('layouts.app')

@section('title', 'Journal des actions')

@section('content')
<h2 class="mb-4">Journal des actions</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Utilisateur</th>
            <th>Action</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->user->name ?? 'Utilisateur supprimé' }}</td>
                <td>{{ $log->description }}</td>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $logs->links() }}
@endsection
