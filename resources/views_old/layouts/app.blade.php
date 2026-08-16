<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GED - @yield('title', 'Accueil')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">GED</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('dashboard') }}">Tableau de bord</a>
                <a class="nav-link" href="{{ route('documents.index') }}">Documents</a>
                @if(auth()->user()->isAdmin())
                    <a class="nav-link" href="{{ route('categories.index') }}">Catégories</a>
                    <a class="nav-link" href="{{ route('users.index') }}">Utilisateurs</a>
                    <a class="nav-link" href="{{ route('activity-logs.index') }}">Journal</a>
                @endif
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('notifications.index') }}" class="text-light me-3 text-decoration-none">
                    🔔
                    @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                    @if($unread > 0)
                        <span class="badge bg-danger">{{ $unread }}</span>
                    @endif
                </a>
                <span class="text-light me-3">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    @guest
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('login') }}">GED</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                <a class="nav-link" href="{{ route('register') }}">Inscription</a>
            </div>
        </div>
    </nav>
    @endguest

    <div class="container">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </div>

</body>
</html>
