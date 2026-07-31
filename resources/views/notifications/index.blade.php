@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<h2 class="mb-4">Notifications</h2>

@if($notifications->isEmpty())
    <p class="text-muted">Aucune notification.</p>
@else
    <ul class="list-group">
        @foreach($notifications as $notification)
            <li class="list-group-item {{ $notification->read_at ? '' : 'list-group-item-light fw-bold' }}">
                {{ $notification->data['message'] }}
                <small class="text-muted d-block">{{ $notification->created_at->diffForHumans() }}</small>
            </li>
        @endforeach
    </ul>

    {{ $notifications->links() }}
@endif
@endsection
