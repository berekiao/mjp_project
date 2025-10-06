@extends('layouts.app')

@section('title', 'Espace Membre - MJP')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>Espace Membre</h1>
        <p class="lead">Connectez-vous pour accéder à votre espace personnel et aux ressources exclusives.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Connexion</h3>
                    
                    <form>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Se connecter</button>
                        
                        <div class="text-center">
                            <a href="#" class="text-decoration-none">Mot de passe oublié ?</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p>Pas encore membre ?</p>
                <a href="#" class="btn btn-outline-primary">Créer un compte</a>
            </div>
        </div>
    </div>

    <!-- Avantages de l'espace membre -->
    <div class="mt-5">
        <h2 class="text-center mb-4">Avantages de l'Espace Membre</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                <h5>Inscription aux événements</h5>
                <p>Inscrivez-vous facilement à nos événements et activités.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-download fa-3x text-primary mb-3"></i>
                <h5>Ressources exclusives</h5>
                <p>Accédez à des contenus et ressources réservés aux membres.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h5>Communauté</h5>
                <p>Échangez avec d'autres membres de la communauté MJP.</p>
            </div>
        </div>
    </div>
</div>
@endsection