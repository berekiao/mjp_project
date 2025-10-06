@extends('layouts.app')

@section('title', 'Événements - MJP')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>Nos Événements</h1>
        <p class="lead">Découvrez nos prochains événements et rejoignez-nous pour des moments de communion et de croissance spirituelle.</p>
    </div>

    <!-- Événements à venir -->
    <div class="mb-5">
        <h2 class="mb-4">Événements à venir</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="{{ asset('assets/image/events/event1.jpg') }}" class="card-img-top" alt="Conférence Jeunesse">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">À venir</span>
                            <small class="text-muted">15 Mars 2025</small>
                        </div>
                        <h5 class="card-title">Conférence Jeunesse 2025</h5>
                        <p class="card-text">Une conférence de trois jours sur le thème "Jeunesse, lève-toi et brille".</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>Palais de la Culture</small>
                            <small class="text-muted"><i class="fas fa-clock me-1"></i>3 jours</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="{{ asset('assets/image/events/event2.jpg') }}" class="card-img-top" alt="Retraite Spirituelle">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">À venir</span>
                            <small class="text-muted">22 Mars 2025</small>
                        </div>
                        <h5 class="card-title">Retraite Spirituelle</h5>
                        <p class="card-text">Week-end de retraite pour approfondir notre relation avec Dieu.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>Centre de retraite</small>
                            <small class="text-muted"><i class="fas fa-clock me-1"></i>2 jours</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <img src="{{ asset('assets/image/events/event3.jpg') }}" class="card-img-top" alt="Concert de Louange">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">À venir</span>
                            <small class="text-muted">5 Avril 2025</small>
                        </div>
                        <h5 class="card-title">Concert de Louange</h5>
                        <p class="card-text">Soirée de louange et d'adoration avec des artistes chrétiens.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>Stade Félix Houphouët</small>
                            <small class="text-muted"><i class="fas fa-clock me-1"></i>Soirée</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Événements passés -->
    <div class="mb-5">
        <h2 class="mb-4">Événements passés</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">Terminé</span>
                            <small class="text-muted">20 Janvier 2025</small>
                        </div>
                        <h5 class="card-title">Séminaire Leadership</h5>
                        <p class="card-text">Formation intensive sur le leadership chrétien authentique.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-users me-1"></i>150 participants</small>
                            <small class="text-muted"><i class="fas fa-star me-1"></i>Excellent</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">Terminé</span>
                            <small class="text-muted">10 Février 2025</small>
                        </div>
                        <h5 class="card-title">Journée d'Évangélisation</h5>
                        <p class="card-text">Grande sortie d'évangélisation dans les quartiers populaires.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-users me-1"></i>200 participants</small>
                            <small class="text-muted"><i class="fas fa-heart me-1"></i>500 touchés</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">Terminé</span>
                            <small class="text-muted">14 Février 2025</small>
                        </div>
                        <h5 class="card-title">Soirée Saint-Valentin</h5>
                        <p class="card-text">Soirée spéciale sur l'amour selon Dieu pour les couples et célibataires.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><i class="fas fa-users me-1"></i>80 participants</small>
                            <small class="text-muted"><i class="fas fa-heart me-1"></i>Inspirant</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <h3>Restez informés !</h3>
        <p>Suivez-nous sur nos réseaux sociaux pour ne manquer aucun événement.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">S'inscrire à la newsletter</a>
    </div>
</div>
@endsection