@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<p class="stamp stamp-accent mb-2">Boîte de réception</p>
<h2 class="mb-4">Notifications</h2>

<div class="card-paper p-4">
    @if($notifications->isEmpty())
        <p class="text-muted mb-0">Aucune notification.</p>
    @else
        <ul class="list-group list-group-flush">
            @foreach($notifications as $notification)
                <li class="list-group-item {{ $notification->read_at ? '' : 'fw-semibold' }}" style="background: transparent;">
                    {{ $notification->data['message'] }}
                    <small class="text-muted d-block font-monospace">{{ $notification->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
