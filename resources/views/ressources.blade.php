@extends('layouts.app')

@section('title', 'Ressources - MJP')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>Ressources Spirituelles</h1>
        <p class="lead">Découvrez nos ressources pour nourrir votre croissance spirituelle au quotidien.</p>
    </div>

    <div class="row g-4">
        <!-- Blog -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-blog fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Blog</h5>
                    <p class="card-text">Articles inspirants et enseignements pour votre croissance spirituelle.</p>
                    <a href="#" class="btn btn-primary">Lire les articles</a>
                </div>
            </div>
        </div>

        <!-- Méditations quotidiennes -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-pray fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Méditations Quotidiennes</h5>
                    <p class="card-text">Méditations bibliques pour commencer chaque jour avec Dieu.</p>
                    <a href="#" class="btn btn-primary">Méditer aujourd'hui</a>
                </div>
            </div>
        </div>

        <!-- Matériel d'étude biblique -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-book-open fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Études Bibliques</h5>
                    <p class="card-text">Guides d'étude et supports pour approfondir votre connaissance de la Bible.</p>
                    <a href="#" class="btn btn-primary">Télécharger</a>
                </div>
            </div>
        </div>

        <!-- Vidéos d'enseignement -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-video fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Vidéos d'Enseignement</h5>
                    <p class="card-text">Enseignements vidéo de nos pasteurs et leaders spirituels.</p>
                    <a href="#" class="btn btn-primary">Regarder</a>
                </div>
            </div>
        </div>

        <!-- Podcasts -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-podcast fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Podcasts</h5>
                    <p class="card-text">Émissions audio sur la foi, la vie chrétienne et le développement personnel.</p>
                    <a href="#" class="btn btn-primary">Écouter</a>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-question-circle fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">FAQ</h5>
                    <p class="card-text">Réponses aux questions fréquemment posées sur la foi et la vie chrétienne.</p>
                    <a href="#" class="btn btn-primary">Consulter</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section ressources récentes -->
    <div class="mt-5">
        <h2 class="text-center mb-4">Ressources Récentes</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Article - 2 Mars 2025</h6>
                        <h5 class="card-title">La puissance de la prière</h5>
                        <p class="card-text">Découvrez comment développer une vie de prière efficace...</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Lire la suite</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Vidéo - 28 Février 2025</h6>
                        <h5 class="card-title">Vivre selon l'Esprit</h5>
                        <p class="card-text">Enseignement sur la marche par l'Esprit dans la vie quotidienne...</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Regarder</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Podcast - 25 Février 2025</h6>
                        <h5 class="card-title">Le leadership serviteur</h5>
                        <p class="card-text">Discussion sur les caractéristiques d'un leader selon le cœur de Dieu...</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">Écouter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection