@extends('layouts.app')

@section('title', 'Témoignages - MJP')

@section('content')

    <section id="hero-overlay">
        <div class="hero-content my-5">
            <h1>Témoignages</h1>
            <p>Découvrez comment les activités du Mouvement des Jeunes Prodige ont transformé la vie de nombreux
                participants à travers leurs histoires inspirantes.</p>
            <div class="d-flex gap-3">
                <a href="#" class="btn btn-primary btn-lg">Lire les témoignages</a>
                <a href="#" class="btn btn-outline-light btn-lg">Partager votre expérience</a>
            </div>
        </div>
    </section>

    <section class="impact-section my-5">
        <div class="container">
            <h2>L'impact des témoignages dans notre communauté</h2>
            <p class="lead">
                Au sein du Mouvement des Jeunes Prodige, nous croyons en la puissance des histoires personnelles.
                Chaque témoignage est une preuve vivante de l'œuvre de Dieu dans nos vies et une source d'encouragement pour
                les autres.
            </p>
            <p class="mb-5">
                Ces récits authentiques nous permettent de célébrer ensemble les victoires, de partager les leçons apprises
                et de renforcer notre foi collective. Ils créent des ponts entre nos expériences individuelles et notre
                cheminement commun.
            </p>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="impact-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Témoignages partagés</div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="impact-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Activités représentées</div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="impact-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Impact positif rapporté</div>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonial-section my-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 1.png') }}" class="card-img-top"
                            alt="Activité 1">
                        <div class="card-body">
                            <h5 class="card-title">Études Bibliques</h5>
                            <p class="card-text mb-3">Des sessions d'étude approfondie de la Parole de Dieu pour
                                fortifier votre foi.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carte 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 2.png') }}" class="card-img-top"
                            alt="Activité 2">
                        <div class="card-body">
                            <h5 class="card-title">Évangélisation</h5>
                            <p class="card-text mb-3">Missions d'évangélisation pour partager l'amour du Christ dans nos
                                communautés.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carte 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 5.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 6.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carte 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 1.png') }}" class="card-img-top"
                            alt="Activité 1">
                        <div class="card-body">
                            <h5 class="card-title">Études Bibliques</h5>
                            <p class="card-text mb-3">Des sessions d'étude approfondie de la Parole de Dieu pour
                                fortifier votre foi.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carte 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 2.png') }}" class="card-img-top"
                            alt="Activité 2">
                        <div class="card-body">
                            <h5 class="card-title">Évangélisation</h5>
                            <p class="card-text mb-3">Missions d'évangélisation pour partager l'amour du Christ dans nos
                                communautés.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carte 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 5.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 6.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top"
                            alt="Activité 3">
                        <div class="card-body">
                            <h5 class="card-title">Formation Leadership</h5>
                            <p class="card-text mb-3">Programmes de formation pour développer des leaders chrétiens
                                authentiques.</p>
                            <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>


            </div>

            <div class="text-center btn-load">
                <button class="btn btn-outline-secondary">Charger plus de témoignages →</button>
            </div>
    </section>

    <section class="video-section container">
        <h2>Témoignages Vidéo</h2>
        <p>Écoutez directement les participants partager leurs expériences transformatrices au sein du Mouvement des Jeunes
            Prodiges.</p>

        <div class="row g-4">

            <!-- Vidéo 1 -->
            <div class="col-md-6">
                <div class="card video-card" data-bs-toggle="modal" data-bs-target="#videoModal"
                    data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
                    <div class="video-thumb">
                        <img src="https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg" alt="Vidéo 1">
                        <span class="badge badge-custom badge-spirituel">Spirituel</span>
                    </div>
                    <div class="video-card-body">
                        <h5>L'impact des cultes hebdomadaires</h5>
                        <p>Nadège partage comment les cultes du MJP ont transformé sa vie spirituelle et lui ont permis de
                            surmonter une période difficile.</p>
                        <div class="profile-info">
                            <img src="https://i.pravatar.cc/100?img=11" alt="Profil">
                            <div>
                                <strong>Nadège Konan</strong><br>
                                Juin 2025 • 4:32
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vidéo 2 -->
            <div class="col-md-6">
                <div class="card video-card" data-bs-toggle="modal" data-bs-target="#videoModal"
                    data-video="https://www.youtube.com/embed/ysz5S6PUM-U">
                    <div class="video-thumb">
                        <img src="https://img.youtube.com/vi/ysz5S6PUM-U/hqdefault.jpg" alt="Vidéo 2">
                        <span class="badge badge-custom badge-mission">Mission</span>
                    </div>
                    <div class="video-card-body">
                        <h5>Mon expérience missionnaire à Bouaké</h5>
                        <p>Jean-Marc raconte sa première expérience missionnaire et comment elle a changé sa perception de
                            l'évangélisation.</p>
                        <div class="profile-info">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Profil">
                            <div>
                                <strong>Jean-Marc Bédié</strong><br>
                                Mai 2025 • 17:47
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vidéo 3 -->
            <div class="col-md-4">
                <div class="card video-card" data-bs-toggle="modal" data-bs-target="#videoModal"
                    data-video="https://www.youtube.com/embed/jNQXAC9IVRw">
                    <div class="video-thumb">
                        <img src="https://img.youtube.com/vi/jNQXAC9IVRw/hqdefault.jpg" alt="Vidéo 3">
                        <span class="badge badge-custom badge-social">Social</span>
                    </div>
                    <div class="video-card-body">
                        <h5>L'action sociale qui transforme</h5>
                        <div class="profile-info">
                            <img src="https://i.pravatar.cc/100?img=13" alt="Profil">
                            <div>
                                Avril 2025 • 3:18
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vidéo 4 -->
            <div class="col-md-4">
                <div class="card video-card" data-bs-toggle="modal" data-bs-target="#videoModal"
                    data-video="https://www.youtube.com/embed/tgbNymZ7vqY">
                    <div class="video-thumb">
                        <img src="https://img.youtube.com/vi/tgbNymZ7vqY/hqdefault.jpg" alt="Vidéo 4">
                        <span class="badge badge-custom badge-formation">Formation</span>
                    </div>
                    <div class="video-card-body">
                        <h5>Grandir par l'étude biblique</h5>
                        <div class="profile-info">
                            <img src="https://i.pravatar.cc/100?img=14" alt="Profil">
                            <div>
                                Mars 2025 • 4:05
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vidéo 5 -->
            <div class="col-md-4">
                <div class="card video-card" data-bs-toggle="modal" data-bs-target="#videoModal"
                    data-video="https://www.youtube.com/embed/oHg5SJYRHA0">
                    <div class="video-thumb">
                        <img src="https://img.youtube.com/vi/oHg5SJYRHA0/hqdefault.jpg" alt="Vidéo 5">
                        <span class="badge badge-custom badge-spirituel">Spirituel</span>
                    </div>
                    <div class="video-card-body">
                        <h5>Ma retraite spirituelle</h5>
                        <div class="profile-info">
                            <img src="https://i.pravatar.cc/100?img=15" alt="Profil">
                            <div>
                                Février 2025 • 6:22
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center">
            <button class="btn btn-blue">Voir toutes les vidéos →</button>
        </div>
    </section>


    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Partagez Votre Témoignage</h2>
                <p class="text-muted">
                    Votre histoire peut encourager et inspirer d'autres personnes. Prenez un moment pour partager
                    comment les activités du MJP ont impacté votre vie.
                </p>
            </div>

            <div class="card shadow-sm p-4 mx-auto" style="max-width: 700px;">
                <form>
                    <!-- Ligne 1 : Nom + Email -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom complet</label>
                            <input type="text" class="form-control" placeholder="Votre nom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="exemple@email.com">
                        </div>
                    </div>

                    <!-- Ligne 2 : Occupation + Activité -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Occupation</label>
                            <input type="text" class="form-control" placeholder="Votre occupation">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Activité concernée</label>
                            <select class="form-select">
                                <option selected>Sélectionnez une activité</option>
                                <option>Conférence</option>
                                <option>Atelier</option>
                                <option>Événement spécial</option>
                            </select>
                        </div>
                    </div>

                    <!-- Témoignage -->
                    <div class="mb-3">
                        <label class="form-label">Votre témoignage</label>
                        <textarea class="form-control" rows="4"
                            placeholder="Partagez votre expérience et comment elle a impacté votre vie..."></textarea>
                    </div>

                    <!-- Évaluation -->
                    <div class="mb-3">
                        <label class="form-label d-block">Évaluez votre expérience</label>
                        <div class="star-rating">
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                        </div>
                    </div>

                    <!-- Upload -->
                    <div class="mb-3">
                        <label class="form-label">Ajouter une photo ou une vidéo (optionnel)</label>
                        <div class="upload-box border rounded-3 p-4 text-center">
                            <p class="mb-2"><i class="bi bi-cloud-upload fs-1 text-primary"></i></p>
                            <p class="text-muted">Cliquez pour télécharger ou glissez-déposez<br>
                                <small>PNG, JPG, GIF ou MP4 (max. 10 Mo)</small>
                            </p>
                            <input type="file" class="form-control mt-2">
                        </div>
                    </div>

                    <!-- Autorisation -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="autorisation">
                        <label class="form-check-label" for="autorisation">
                            J’autorise le MJP à utiliser mon témoignage<br>
                            <small class="text-muted">En cochant cette case, vous autorisez le Mouvement des Jeunes Prodigie
                                à utiliser
                                votre témoignage sur son site web, ses réseaux sociaux et autres supports de
                                communication.</small>
                        </label>
                    </div>

                    <!-- Bouton -->
                    <button type="submit" class="btn btn-primary w-100">Soumettre mon témoignage</button>
                </form>
            </div>
        </div>
    </section>


    <section class="py-5">
        <div class="container">
            <!-- Titre et sous-titre -->
            <div class="text-center mb-5">
                <h2 class="fw-bold">Questions Fréquentes</h2>
                <p class="text-muted">
                    Tout ce que vous devez savoir sur le partage de témoignages au sein du MJP.
                </p>
            </div>

            <!-- Bloc FAQ -->
            <div class="faq-list mx-auto" style="max-width: 800px;">
                <div class="card shadow-sm border-0 mb-3 p-4">
                    <h5 class="fw-semibold">Pourquoi partager mon témoignage est-il important&nbsp;?</h5>
                    <p class="text-muted mb-0">
                        Votre témoignage peut encourager d'autres personnes qui traversent des situations similaires.
                        Il glorifie également Dieu en reconnaissant Son œuvre dans votre vie et aide à renforcer la
                        communauté du MJP en partageant des expériences communes.
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-3 p-4">
                    <h5 class="fw-semibold">Mon témoignage sera-t-il publié immédiatement&nbsp;?</h5>
                    <p class="text-muted mb-0">
                        Non, tous les témoignages sont d'abord examinés par notre équipe pour s'assurer qu'ils respectent
                        nos directives communautaires. Une fois approuvé, votre témoignage sera publié sur notre site web
                        et potentiellement partagé sur nos réseaux sociaux.
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-3 p-4">
                    <h5 class="fw-semibold">Puis-je rester anonyme&nbsp;?</h5>
                    <p class="text-muted mb-0">
                        Oui, vous pouvez choisir de partager votre témoignage de manière anonyme. Dans ce cas,
                        nous n'afficherons pas votre nom ni votre photo. Veuillez simplement l'indiquer dans le champ
                        «&nbsp;Nom&nbsp;» en écrivant «&nbsp;Anonyme&nbsp;».
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-3 p-4">
                    <h5 class="fw-semibold">Puis-je modifier ou supprimer mon témoignage après l'avoir soumis&nbsp;?</h5>
                    <p class="text-muted mb-0">
                        Oui, vous pouvez nous contacter à tout moment pour modifier ou supprimer votre témoignage.
                        Envoyez simplement un email à <a href="mailto:temoignages@mouvementjp.org"
                            class="link-primary">temoignages@mouvementjp.org</a>
                        avec votre demande et nous nous en occuperons dans les plus brefs délais.
                    </p>
                </div>

                <div class="card shadow-sm border-0 mb-3 p-4">
                    <h5 class="fw-semibold">Quels types de témoignages recherchez-vous&nbsp;?</h5>
                    <p class="text-muted mb-0">
                        Nous accueillons tous les témoignages authentiques liés à votre expérience au sein du MJP.
                        Qu'il s'agisse d'une transformation spirituelle, d'une guérison, d'une réponse à la prière,
                        d'un apprentissage significatif ou d'une expérience de service, votre histoire est importante.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container text-center mb-5">
            <h2 class="fw-bold">Besoin d'Aide&nbsp;?</h2>
            <p class="text-muted">
                Si vous avez des questions sur le partage de témoignages ou si vous souhaitez en savoir plus sur nos
                activités,
                n'hésitez pas à nous contacter.
            </p>
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-0 bg-white shadow rounded-4 overflow-hidden">

                        <!-- Colonne gauche : Infos de contact -->
                        <div class="col-md-5 p-4 p-md-5 bg-white">
                            <h5 class="fw-semibold mb-4">Contactez-nous</h5>

                            <div class="d-flex mb-4">
                                <div class="me-3 text-primary fs-3">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <div>
                                    <p class="mb-1 fw-semibold">Responsable des témoignages</p>
                                    <p class="mb-1">Sarah Kouassi</p>
                                    <p class="mb-1">Email: <a href="mailto:temoignages@mouvementjp.org"
                                            class="link-primary">temoignages@mouvementjp.org</a></p>
                                    <p class="mb-0">Tél: +225 07 XX XX XX XX</p>
                                </div>
                            </div>

                            <div class="d-flex mb-4">
                                <div class="me-3 text-primary fs-3">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <p class="mb-1 fw-semibold">Notre adresse</p>
                                    <p class="mb-0">
                                        Centre MJP, 123 Avenue de la Jeunesse<br>
                                        Cocody, Abidjan, Côte d'Ivoire
                                    </p>
                                </div>
                            </div>

                            <h6 class="fw-semibold mb-3">Suivez-nous</h6>
                            <div class="d-flex gap-3">
                                <a href="#" class="text-dark fs-4"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="text-dark fs-4"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="text-dark fs-4"><i class="bi bi-youtube"></i></a>
                                <a href="#" class="text-dark fs-4"><i class="bi bi-whatsapp"></i></a>
                            </div>
                        </div>

                        <!-- Colonne droite : Formulaire -->
                        <div class="col-md-7 p-4 p-md-5 bg-light">
                            <h5 class="fw-semibold mb-4">Envoyez-nous un message</h5>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Nom" required>
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Email" required>
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Sujet" required>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="4" placeholder="Message" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Envoyer</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection