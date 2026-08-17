<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registre — @yield('title', 'Accueil')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1F2A24;
            --paper: #EFEBDD;
            --paper-2: #E4DFCB;
            --card: #FBFAF5;
            --accent: #2F6F5E;
            --accent-dark: #234F42;
            --brass: #B98527;
            --rust: #A6483A;
            --border: #D3CDB8;
            --font-display: 'Fraunces', Georgia, serif;
            --font-body: 'Inter', -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }
        body {
            font-family: var(--font-body);
            background-color: var(--paper);
            background-image:
                radial-gradient(circle at 20% 10%, rgba(47, 111, 94, 0.04), transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(185, 133, 39, 0.04), transparent 40%);
            color: var(--ink);
            min-height: 100vh;
        }
        h1, h2, h3, h4, .navbar-brand {
            font-family: var(--font-display);
            font-weight: 600;
            color: var(--ink);
        }
        .navbar-registry {
            background-color: var(--ink) !important;
            border-bottom: 3px solid var(--accent);
        }
        .navbar-registry .navbar-brand {
            color: var(--paper) !important;
            font-style: italic;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .navbar-registry .navbar-brand::before { content: "📖 "; }
        .navbar-registry .nav-link {
            color: rgba(239, 235, 221, 0.75) !important;
            font-size: 0.92rem;
            letter-spacing: 0.02em;
            transition: color 0.15s ease;
        }
        .navbar-registry .nav-link:hover, .navbar-registry .nav-link.active {
            color: var(--paper) !important;
        }
        .stamp {
            display: inline-block;
            font-family: var(--font-mono);
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 3px 9px;
            border: 1px dashed currentColor;
            border-radius: 3px;
            transform: rotate(-1.5deg);
            transition: transform 0.15s ease;
            white-space: nowrap;
        }
        .stamp:hover { transform: rotate(0deg); }
        .stamp-accent { color: var(--accent-dark); background: rgba(47, 111, 94, 0.07); }
        .stamp-brass  { color: var(--brass); background: rgba(185, 133, 39, 0.08); }
        .stamp-rust   { color: var(--rust); background: rgba(166, 72, 58, 0.07); }
        .stamp-ink    { color: var(--ink); background: rgba(31, 42, 36, 0.05); }
        .card-paper {
            background: var(--card);
            border: 1px solid var(--border);
            border-top: 3px solid var(--accent);
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(31, 42, 36, 0.06);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card-paper:hover { box-shadow: 0 6px 16px rgba(31, 42, 36, 0.08); }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 6px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(31, 42, 36, 0.1);
        }
        .stat-card .stat-number {
            font-family: var(--font-display);
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--accent-dark);
        }
        .stat-card .stat-label {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b6250;
        }
        .btn-primary { background-color: var(--accent); border-color: var(--accent); }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--accent-dark); border-color: var(--accent-dark); }
        .btn { transition: transform 0.12s ease, box-shadow 0.12s ease; }
        .btn:hover { transform: translateY(-1px); }
        .btn-danger { background-color: var(--rust); border-color: var(--rust); }
        .btn-danger:hover { background-color: #8a3a2f; border-color: #8a3a2f; }
        .table-registry thead {
            background-color: var(--ink);
            color: var(--paper);
            font-family: var(--font-mono);
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .table-registry thead th { border: none; vertical-align: middle; }
        .table-registry thead a { color: var(--paper); text-decoration: none; opacity: 0.8; }
        .table-registry thead a:hover { opacity: 1; }
        .table-registry tbody tr { transition: background-color 0.12s ease; }
        .table-registry tbody tr:hover { background-color: rgba(47, 111, 94, 0.05); }
        .table-registry td, .table-registry th { border-color: var(--border); }
        /* Fixed layout for the documents table so long content can't push
           columns around or make action buttons overlap. */
        .documents-table { table-layout: fixed; }
        .documents-table th, .documents-table td {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .documents-table td.wrap-cell { white-space: normal; }
        .documents-table .actions-cell {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            white-space: normal;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(47, 111, 94, 0.15);
        }
        .form-label {
            font-family: var(--font-mono);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b6250;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up { animation: fadeInUp 0.45s ease both; }
        @media (prefers-reduced-motion: reduce) {
            .fade-in-up, .stamp, .btn, .stat-card, .card-paper { animation: none !important; transition: none !important; }
        }
        a { color: var(--accent-dark); }
        a:hover { color: var(--accent); }
        .alert-success { background-color: rgba(47, 111, 94, 0.1); border-color: var(--accent); color: var(--accent-dark); }
        .alert-danger { background-color: rgba(166, 72, 58, 0.08); border-color: var(--rust); color: var(--rust); }
    </style>
</head>
<body>

    @auth
    <nav class="navbar navbar-expand-lg navbar-registry mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Registre</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Tableau de bord</a>
                <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">Documents</a>
                @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Catégories</a>
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Utilisateurs</a>
                    <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}">Journal</a>
                @endif
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('notifications.index') }}" class="text-decoration-none me-3" style="color: rgba(239,235,221,0.85);">
                    🔔
                    @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                    @if($unread > 0)
                        <span class="badge bg-danger">{{ $unread }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.edit') }}" class="text-decoration-none me-3">
                    <span class="stamp stamp-brass">{{ auth()->user()->name }}</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    @guest
    <nav class="navbar navbar-expand-lg navbar-registry mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('login') }}">Registre</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                <a class="nav-link" href="{{ route('register') }}">Inscription</a>
            </div>
        </div>
    </nav>
    @endguest

    <div class="container fade-in-up pb-5">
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
