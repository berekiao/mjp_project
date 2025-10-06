@extends('layouts.app')

@section('title', 'Contact - MJP')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1>Contactez-nous</h1>
        <p class="lead">Nous sommes là pour vous accompagner dans votre parcours spirituel. N'hésitez pas à nous contacter !</p>
    </div>

    <div class="row">
        <!-- Informations de contact -->
        <div class="col-lg-4 mb-5">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="card-title mb-4">Nos Coordonnées</h3>
                    
                    <div class="mb-3">
                        <h5><i class="fas fa-map-marker-alt text-primary me-2"></i>Adresse</h5>
                        <p>123 Avenue de la Jeunesse<br>Cocody, Abidjan<br>Côte d'Ivoire</p>
                    </div>

                    <div class="mb-3">
                        <h5><i class="fas fa-phone text-primary me-2"></i>Téléphone</h5>
                        <p><a href="tel:+225XXXX" class="text-decoration-none">+225 07 XX XX XX</a></p>
                    </div>

                    <div class="mb-3">
                        <h5><i class="fas fa-envelope text-primary me-2"></i>Email</h5>
                        <p><a href="mailto:contact@mouvementjp.org" class="text-decoration-none">contact@mouvementjp.org</a></p>
                    </div>

                    <div class="mb-3">
                        <h5><i class="fas fa-clock text-primary me-2"></i>Horaires</h5>
                        <p>Lundi - Vendredi: 9h - 18h<br>Samedi: 9h - 15h<br>Dimanche: Fermé</p>
                    </div>

                    <div class="mt-4">
                        <h5>Suivez-nous</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-primary fs-4"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-primary fs-4"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="text-primary fs-4"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="text-primary fs-4"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de contact -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-4">Envoyez-nous un message</h3>
                    
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" class="form-control" id="nom" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="telephone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sujet" class="form-label">Sujet *</label>
                                <select class="form-select" id="sujet" required>
                                    <option value="">Choisissez un sujet</option>
                                    <option value="information">Demande d'information</option>
                                    <option value="inscription">Inscription aux activités</option>
                                    <option value="temoignage">Partager un témoignage</option>
                                    <option value="priere">Demande de prière</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" rows="6" required placeholder="Écrivez votre message ici..."></textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="newsletter">
                            <label class="form-check-label" for="newsletter">
                                Je souhaite recevoir la newsletter du MJP
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Section FAQ rapide -->
    <div class="mt-5">
        <h2 class="text-center mb-4">Questions Fréquentes</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Comment rejoindre le MJP ?</h5>
                        <p class="card-text">Il suffit de participer à l'une de nos activités ou de nous contacter directement. Toutes nos activités sont ouvertes à tous les jeunes.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Y a-t-il des frais d'inscription ?</h5>
                        <p class="card-text">La plupart de nos activités sont gratuites. Seuls certains événements spéciaux peuvent nécessiter une participation aux frais.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection