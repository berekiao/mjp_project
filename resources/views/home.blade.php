@extends('layouts.app')

@section('title', 'Accueil - MJP')

@section('content')
    <div class="">
        <!-- SECTION HERO -->
        <section id="hero">
            <div class="hero-content my-5">
                <h1>Une jeunesse embrasée pour Christ</h1>
                <p>Rejoignez le Mouvement des Jeunes Prodige et participez à transformer des vies à travers la puissance du
                    Christ.</p>
                <div class="hero-buttons">
                    <a class="btn btn-primary">Rejoindre le mouvement</a>
                    <a href="#en-savoir-plus" class="btn btn-outline-light">En savoir plus</a>
                </div>
            </div>
        </section>

        <!-- SECTION QUI SOMMES-NOUS -->
        <section class="py-5 bg-white my-5">
            <div class="container">
                <!-- Titre Section -->
                <div class="text-center mb-5">
                    <h2 class="section-title">Qui sommes-nous ?</h2>
                    <p class="section-subtitle">
                        Le Mouvement des Jeunes Prodige est une organisation chrétienne dédiée à l'édification spirituelle
                        et à l'engagement missionnaire des jeunes.
                    </p>
                </div>

                <!-- Cartes Vision / Valeurs / Mission -->
                <div class="row g-4 justify-content-center">
                    <!-- Carte Vision -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card feature-card h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-eye fa-2x text-primary"></i>
                            </div>
                            <h3 class="feature-title">Notre Vision</h3>
                            <p class="feature-text">
                                Former une génération de jeunes passionnés par Christ et engagés dans la mission
                                d'évangélisation.
                            </p>
                        </div>
                    </div>

                    <!-- Carte Valeurs -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card feature-card h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-heart fa-2x text-primary"></i>
                            </div>
                            <h3 class="feature-title">Nos Valeurs</h3>
                            <p class="feature-text">
                                Intégrité, excellence, service, compassion et engagement dans la Parole de Dieu.
                            </p>
                        </div>
                    </div>

                    <!-- Carte Mission -->
                    <div class="col-md-6 col-lg-4">
                        <div class="card feature-card h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="fas fa-bullseye fa-2x text-primary"></i>
                            </div>
                            <h3 class="feature-title">Notre Mission</h3>
                            <p class="feature-text">
                                Équiper les jeunes pour qu'ils deviennent des disciples efficaces et des leaders serviteurs
                                dans leurs communautés.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION NOS ACTIVITÉS -->
        <section class="section-activites my-5">
            <div class="container text-center">
                <!-- Titre -->
                <h2>Nos Activités</h2>
                <p class="lead">
                    Découvrez les différentes activités que nous organisons pour la croissance spirituelle et l'engagement
                    missionnaire.
                </p>

                <!-- Ligne des cartes -->
                <div class="row g-4">
                    <!-- Carte 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 1.png') }}" class="card-img-top"
                                alt="Activité 1">
                            <div class="card-body">
                                <h5 class="card-title">Études Bibliques</h5>
                                <p class="card-text mb-3">Des sessions d'étude approfondie de la Parole de Dieu pour
                                    fortifier votre foi.</p>
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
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
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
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
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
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
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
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
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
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
                                <a href="{{ route('activite') }}" class="mt-2">En savoir plus <i
                                        class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </section>

        <!-- SECTION TÉMOIGNAGES -->
        <section class="section-temoignages">
            <div class="container text-center">
                <!-- Titre -->
                <h2 data-aos="fade-up">Témoignages</h2>
                <p class="lead" data-aos="fade-up" data-aos-delay="200">
                    Découvrez comment le MJP a transformé la vie de nombreux jeunes à travers leurs témoignages inspirants.
                </p>

                <!-- CARROUSEL -->
                <div id="temoignagesCarousel" class="carousel slide" data-bs-ride="carousel">

                    <!-- Indicateurs -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#temoignagesCarousel" data-bs-slide-to="0" class="active"
                            aria-current="true" aria-label="Témoignage 1"></button>
                        <button type="button" data-bs-target="#temoignagesCarousel" data-bs-slide-to="1"
                            aria-label="Témoignage 2"></button>
                        <button type="button" data-bs-target="#temoignagesCarousel" data-bs-slide-to="2"
                            aria-label="Témoignage 3"></button>
                    </div>

                    <!-- Témoignages -->
                    <div class="carousel-inner">
                        <!-- Témoignage 1 -->
                        <div class="carousel-item active">
                            <div class="testimonial-card mx-auto" style="max-width: 700px;" data-aos="fade-up">
                                <div class="d-flex align-items-center">
                                    <img src="assets\image\accueil img\profil1.jpg" alt="Thomas Kouassi"
                                        class="testimonial-avatar">
                                    <div>
                                        <p class="testimonial-name">Thomas Kouassi</p>
                                        <p class="testimonial-role">Étudiant en médecine</p>
                                    </div>
                                </div>
                                <p class="testimonial-quote">
                                    "Avant de rejoindre le MJP, ma vie manquait de direction et de sens. Grâce aux
                                    enseignements et à l'accompagnement reçus, j'ai découvert ma vocation et je sers
                                    maintenant avec passion dans l'équipe d'évangélisation. Ma relation avec Dieu s'est
                                    approfondie et j'ai trouvé une famille spirituelle."
                                </p>
                            </div>
                        </div>

                        <!-- Témoignage 2 -->
                        <div class="carousel-item">
                            <div class="testimonial-card mx-auto" style="max-width: 700px;" data-aos="fade-up">
                                <div class="d-flex align-items-center">
                                    <img src="assets\image\accueil img\profil2.jpg" alt="Sarah N'Guessan"
                                        class="testimonial-avatar">
                                    <div>
                                        <p class="testimonial-name">Sarah N'Guessan</p>
                                        <p class="testimonial-role">Étudiante en droit</p>
                                    </div>
                                </div>
                                <p class="testimonial-quote">
                                    "Le MJP m'a permis de renouer avec ma foi. J'ai trouvé des amis, des mentors et une
                                    famille spirituelle qui m'a soutenue dans les moments difficiles. Je suis reconnaissante
                                    pour tout ce que j'ai appris."
                                </p>
                            </div>
                        </div>

                        <!-- Témoignage 3 -->
                        <div class="carousel-item">
                            <div class="testimonial-card mx-auto" style="max-width: 700px;" data-aos="fade-up">
                                <div class="d-flex align-items-center">
                                    <img src="assets\image\accueil img\profil3.jpg" alt="David Koffi"
                                        class="testimonial-avatar">
                                    <div>
                                        <p class="testimonial-name">David Koffi</p>
                                        <p class="testimonial-role">Jeune entrepreneur</p>
                                    </div>
                                </div>
                                <p class="testimonial-quote">
                                    "Le MJP m'a appris à marcher dans la foi et à vivre pleinement ma relation avec Dieu.
                                    J'ai découvert mes dons et appris à les utiliser pour servir les autres."
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Contrôles -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#temoignagesCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#temoignagesCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </section>

        <section class="event-section my-5">
            <div class="container">
                <h2>Événements à venir</h2>
                <p>Participez à nos prochains événements pour grandir spirituellement et faire partie de notre communauté
                    dynamique.</p>

                <div class="row g-4">
                    <!-- Événement 1 -->
                    <div class="col-md-4">
                        <div class="card position-relative">
                            <img src="assets\image\accueil img\évenement 1.png" class="card-img-top" alt="Conférence">
                            <span class="tag">À venir</span>
                            <div class="card-body text-start">
                                <h5 class="card-title">Conférence Annuelle</h5>
                                <p class="card-text text-muted">Une génération qui transforme le monde</p>
                                <p><i class="bi bi-calendar-event"></i> 15-17 Juillet 2025</p>
                                <p><i class="bi bi-clock"></i> 09:00 - 18:00</p>
                                <p><i class="bi bi-geo-alt"></i> Centre de Conférences International, Abidjan</p>
                                <a href="#" class="btn btn-primary w-100 text-white ">S'inscrire</a>
                            </div>
                        </div>
                    </div>

                    <!-- Événement 2 -->
                    <div class="col-md-4">
                        <div class="card position-relative">
                            <img src="assets\image\accueil img\évenement 2.png" class="card-img-top" alt="Retraite">
                            <span class="tag">À venir</span>
                            <div class="card-body text-start">
                                <h5 class="card-title">Retraite de Jeûne et Prière</h5>
                                <p class="card-text text-muted">Raviver la flamme spirituelle</p>
                                <p><i class="bi bi-calendar-event"></i> 20-22 Août 2025</p>
                                <p><i class="bi bi-clock"></i> Toute la journée</p>
                                <p><i class="bi bi-geo-alt"></i> Centre de Retraite Spirituelle, Bingerville</p>
                                <a href="#" class="btn btn-primary w-100 text-white">S'inscrire</a>
                            </div>
                        </div>
                    </div>

                    <!-- Événement 3 -->
                    <div class="col-md-4">
                        <div class="card position-relative">
                            <img src="assets\image\accueil img\évenement 3.png" class="card-img-top" alt="Évangélisation">
                            <span class="tag">À venir</span>
                            <div class="card-body text-start">
                                <h5 class="card-title">Campagne d'Évangélisation</h5>
                                <p class="card-text text-muted">Impact pour Christ</p>
                                <p><i class="bi bi-calendar-event"></i> 10-12 Septembre 2025</p>
                                <p><i class="bi bi-clock"></i> 15:00 - 20:00</p>
                                <p><i class="bi bi-geo-alt"></i> Place de la République, Abidjan</p>
                                <a href="#" class="btn btn-primary w-100 ms-lg-3 text-white  ">Participer</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bouton Voir tous -->
                <div class="mt-4">
                    <a href="#" class="btn btn-outline-primary">Voir tous les événements</a>
                </div>
            </div>
        </section>

        <section class="impact-section container text-center">
            <h2>Notre Impact</h2>
            <p>Découvrez l’impact du Mouvement des Jeunes Prodige à travers quelques chiffres clés.</p>

            <!-- Chiffres clés -->
            <div class="row text-center stats mb-5">
                <div class="col-md-3">
                    <h3>3,500+</h3>
                    <p>Jeunes membres actifs</p>
                </div>
                <div class="col-md-3">
                    <h3>120+</h3>
                    <p>Cellules de jeunes</p>
                </div>
                <div class="col-md-3">
                    <h3>25,000+</h3>
                    <p>Personnes touchées</p>
                </div>
                <div class="col-md-3">
                    <h3>15+</h3>
                    <p>Années d’existence</p>
                </div>
            </div>

            <!-- Évolution -->
            <div class="card">
                <div class="row align-items-center">
                    <div class="col-md-6 text-start">
                        <h5><strong>Évolution de notre impact</strong></h5>
                        <p class="text-muted">Au fil des années, nous avons vu une croissance constante du nombre de jeunes
                            engagés
                            dans le mouvement et des vies transformées par l’Évangile.</p>

                        <p>Croissance des membres <span class="float-end">85%</span></p>
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: 85%;"></div>
                        </div>

                        <p>Engagement missionnaire <span class="float-end">78%</span></p>
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: 78%;"></div>
                        </div>

                        <p>Formation de leaders <span class="float-end">92%</span></p>
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: 92%;"></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <canvas id="impactChart"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <section id="newsletter-section">
            <div class="">
                <h3>Restez connectés</h3>
                <p class="text-muted">Inscrivez-vous à notre newsletter pour recevoir les dernières nouvelles, événements et
                    ressources spirituelles.</p>

                <form action="subscribe.php" method="POST" class="mx-auto" style="max-width:600px;">
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Votre adresse email" required>
                        <button class="btn btn-primary btn-subscribe" type="submit">S’abonner</button>
                    </div>
                    <div class="form-check text-start">
                        <input class="form-check-input" type="checkbox" value="1" id="consent" required>
                        <label class="form-check-label" for="consent">
                            J’accepte de recevoir des emails du MJP conformément à la politique de confidentialité
                        </label>
                    </div>
                </form>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <!-- Colonne gauche : infos -->
                    <div class="col-lg-6 contact-left">
                        <h2>Contactez-nous</h2>
                        <p class="lead">
                            Nous sommes à votre disposition pour répondre à vos questions et vous aider à rejoindre notre
                            mouvement.
                        </p>

                        <div class="info-item">
                            <div class="icon"><i class="bi bi-geo-alt"></i></div>
                            <div>
                                <p class="label">Adresse</p>
                                <p class="value">123 Avenue de la Jeunesse, Cocody, Abidjan, Côte d’Ivoire</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon"><i class="bi bi-telephone"></i></div>
                            <div>
                                <p class="label">Téléphone</p>
                                <p class="value">+225 07 XX XX XX XX</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon"><i class="bi bi-envelope"></i></div>
                            <div>
                                <p class="label">Email</p>
                                <p class="value">contact@mouvementjp.org</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon"><i class="bi bi-clock"></i></div>
                            <div>
                                <p class="label">Heures d’ouverture</p>
                                <p class="value">Lundi – Vendredi : 9h00 – 18h00<br />Samedi : 9h00 – 13h00</p>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne droite : formulaire -->
                    <div class="col-lg-6">
                        <div class="contact-card">
                            <h5 class="fw-semibold mb-3">Envoyez-nous un message</h5>

                            <!-- Message de succès/erreur (affiché après envoi côté PHP) -->
                            <!-- Exemple: ajouter ?sent=ok à l'URL pour tester l'alerte -->
                            <div id="alertPlaceholder" class="mb-3" role="alert"></div>

                            <form class="needs-validation" novalidate action="contact.php" method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control" id="name" name="name" required />
                                    <div class="invalid-feedback">Veuillez renseigner votre nom.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required />
                                    <div class="invalid-feedback">Veuillez renseigner un email valide.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="subject" class="form-label">Sujet</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required />
                                    <div class="invalid-feedback">Veuillez indiquer le sujet.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                                    <div class="invalid-feedback">Veuillez écrire votre message.</div>
                                </div>

                                <button class="btn btn-primary w-100" type="submit" id="submitBtn">
                                    Envoyer le message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation Bootstrap
        (() => {
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        const btn = document.getElementById('submitBtn');
                        btn.disabled = true;
                        btn.textContent = 'Envoi…';
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Affiche une alerte si l'URL contient ?sent=ok ou ?sent=fail
        const params = new URLSearchParams(window.location.search);
        const alertBox = document.getElementById('alertPlaceholder');
        if (params.get('sent') === 'ok') {
            alertBox.className = 'alert alert-success';
            alertBox.textContent = 'Merci ! Votre message a bien été envoyé.';
        } else if (params.get('sent') === 'fail') {
            alertBox.className = 'alert alert-danger';
            alertBox.textContent = 'Désolé, une erreur est survenue. Réessayez plus tard.';
        }
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('impactChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['2020', '2021', '2022', '2023', '2024', '2025'],
                datasets: [
                    {
                        label: 'Membres',
                        data: [1000, 2000, 3000, 4000, 5000, 6000],
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Conversions',
                        data: [500, 1500, 2500, 3500, 4500, 5500],
                        borderColor: '#20c997',
                        backgroundColor: 'rgba(32,201,151,0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Missions',
                        data: [300, 800, 1500, 2500, 3500, 4500],
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255,193,7,0.1)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection