<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MJP - Mouvement des Jeunes Prodiges')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="header shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand fw-bold fs-3 text-primary" href="{{ route('home') }}">
                    <img src="{{ asset('assets/image/accueil img/DIV-5.png') }}" alt="Logo" width="50" class="me-2">
                </a>

                <!-- Burger menu pour mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Liens de navigation -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto d-flex justify-content-center mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('apropos') ? 'active' : '' }}" href="{{ route('apropos') }}">À propos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('activite') ? 'active' : '' }}" href="{{ route('activite') }}">Activité</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('temoignages') ? 'active' : '' }}" href="{{ route('temoignages') }}">Témoignages</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('evenements') ? 'active' : '' }}" href="{{ route('evenements') }}">Événements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('ressources') ? 'active' : '' }}" href="{{ route('ressources') }}">Ressources</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                        </li>
                    </ul>

                    <!-- Bouton d'action -->
                    <a href="{{ route('espace-membre') }}" class="btn btn-primary ms-lg-3">Espace membre</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Contenu principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <!-- Section 1 : À propos -->
                <div class="col-md-4 mb-4">
                    <h5>Mouvement des Jeunes Prodiges</h5>
                    <p>Une organisation chrétienne dédiée à l'édification spirituelle et à l'engagement missionnaire des jeunes.</p>
                    <div class="mt-3">
                        <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-whatsapp fs-5"></i></a>
                    </div>
                </div>

                <!-- Section 2 : Liens rapides -->
                <div class="col-md-4 mb-4">
                    <h5>Liens rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light">Accueil</a></li>
                        <li><a href="{{ route('apropos') }}" class="text-light">À propos</a></li>
                        <li><a href="{{ route('activite') }}" class="text-light">Activités</a></li>
                        <li><a href="{{ route('temoignages') }}" class="text-light">Témoignages</a></li>
                        <li><a href="{{ route('evenements') }}" class="text-light">Événements</a></li>
                        <li><a href="{{ route('contact') }}" class="text-light">Contact</a></li>
                    </ul>
                </div>

                <!-- Section 3 + 4 : Ressources & Contact -->
                <div class="col-md-4 mb-4">
                    <div class="row">
                        <!-- Ressources -->
                        <div class="col-6">
                            <h5>Ressources</h5>
                            <ul class="list-unstyled">
                                <li><a href="#" class="text-light">Blog</a></li>
                                <li><a href="#" class="text-light">Méditations quotidiennes</a></li>
                                <li><a href="#" class="text-light">Matériel d'étude biblique</a></li>
                                <li><a href="#" class="text-light">Vidéos d'enseignement</a></li>
                                <li><a href="#" class="text-light">Podcasts</a></li>
                                <li><a href="#" class="text-light">FAQ</a></li>
                            </ul>
                        </div>
                        <!-- Contact -->
                        <div class="col-6">
                            <h5>Contactez-nous</h5>
                            <p class="mb-1">123 Avenue de la Jeunesse,<br> Cocody, Abidjan</p>
                            <p class="mb-1"><a href="tel:+225XXXX" class="text-light">+225 07 XX XX XX</a></p>
                            <p><a href="mailto:contact@mouvementjp.org" class="text-light">contact@mouvementjp.org</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ligne séparatrice -->
            <hr class="mt-3 mb-2" style="border-color: rgba(255,255,255,0.2);"> 

            <!-- Bas du footer -->
            <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
                <p class="mb-0">&copy; 2025 Mouvement des Jeunes Prodiges. Tous droits réservés.</p>
                <div>
                    <a href="#" class="text-light me-3">Politique de confidentialité</a>
                    <a href="#" class="text-light me-3">Conditions d'utilisation</a>
                    <a href="#" class="text-light">Mentions légales</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/fr.global.min.js"></script>
    
    @stack('scripts')
</body>
</html>