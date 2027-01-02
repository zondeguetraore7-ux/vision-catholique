<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision_Catholique - Trésorerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0d6efd">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">✝️ Vision_Catholique</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('donations.index') }}">Dons & Offrandes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('accounts.index') }}">Comptes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('transactions.index') }}">Transactions</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}">Rapports</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('bilan.index') }}">Bilan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('suppliers.index') }}">Fournisseurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('invoices.index') }}">Factures</a></li>
                    @if(in_array(Auth::user()->role, ['cure', 'econome', 'auditeur']))
                        <li class="nav-item"><a class="nav-link" href="{{ route('audit.index') }}">Audit</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }} ({{ Auth::user()->role ?? 'Utilisateur' }})
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
                @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                </ul>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').then(function(registration) {
                console.log('ServiceWorker registration successful');
            }, function(err) {
                console.log('ServiceWorker registration failed: ', err);
            });
        });
    }
</script>

<script>
// Masquer le bouton si l'application est déjà installée (mode standalone)
if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone) {
    // L'application est déjà installée : ne rien afficher
} else {
    let deferredPrompt;
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        const btn = document.createElement('button');
        btn.id = 'installBtn';
        btn.textContent = '📲 Installer Vision_Catholique';
        btn.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:12px 20px;background:#0d6efd;color:#fff;border:none;border-radius:8px;font-weight:bold;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.2);';
        btn.onclick = async () => {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                deferredPrompt = null;
                btn.remove();
            }
        };
        document.body.appendChild(btn);
    });

    // Supprimer le bouton après installation réussie
    window.addEventListener('appinstalled', () => {
        const btn = document.getElementById('installBtn');
        if (btn) btn.remove();
    });
}
</script>

</body>
</html>