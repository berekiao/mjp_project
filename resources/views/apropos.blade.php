@extends('layouts.app')

@section('title', 'À propos - MJP')

@section('content')
    <section id="hero-propos">
        <div class="hero-content-propos">
            <h1>À Propos du MJP</h1>
            <p>
                Découvrez notre histoire, notre vision et les personnes qui font du <br>
                Mouvement des Jeunes Prodige une communauté de foi dynamique et<br>
                engagée
            </p>
            <div class="hero-buttons">
                <a href="#histoire" class="btn btn-primary">Notre histoire</a>
                <a href="#en-savoir-plus" class="btn btn-outline-light">Notre équipe</a>
            </div>
        </div>
    </section>

    <div class="container my-5">
        <!-- Titre principal -->
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Notre Histoire</h2>
            <p class="text-muted">
                Depuis sa création, le Mouvement des Jeunes Prodige a parcouru un
                chemin remarquable, transformant des vies et formant des leaders pour
                Christ.
            </p>
        </div>

        <!-- Débuts -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6" data-aos="fade-right">
                <h4 class="fw-bold">Les débuts du mouvement</h4>
                <p>
                    Le Mouvement des Jeunes Prodige a été fondé en 2010 par un groupe de
                    cinq jeunes passionnés qui partageaient une vision commune : voir
                    une génération de jeunes africains amoureux pour Christ et engagés
                    dans la transformation de leur société.
                </p>
                <p>
                    Face au constat d’une jeunesse en quête de repères spirituels et de
                    modèles authentiques, ces pionniers ont commencé par organiser des
                    rencontres hebdomadaires dans un petit local à Abidjan, rassemblant
                    initialement une vingtaine de participants.
                </p>
                <p>
                    Guidés par une foi inébranlable et un engagement missionnaire, ils
                    ont posé les fondements d’un mouvement qui allait rapidement
                    s’étendre au-delà des frontières initiales pour toucher des milliers
                    de jeunes à travers le pays.
                </p>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <img src="assets\image\accueil img\propos1.png" class="img-fluid rounded shadow" alt="Début du mouvement" />
            </div>
        </div>

        <!-- Timeline -->
        <h4 class="fw-bold text-center my-5" data-aos="zoom-in">
            Moments clés de notre parcours
        </h4>
        <ul class="timeline">
            <li class="timeline-item timeline-item-left" data-aos="fade-right">
                <div class="card">
                    <div class="card-body">
                        <h5>2010</h5>
                        <p>
                            Fondation du Mouvement des Jeunes Prodige par cinq jeunes
                            visionnaires à Abidjan.
                        </p>
                        <img src="assets\image\accueil img\propos_his2.png" class="img-fluid rounded" alt="2010" />
                    </div>
                </div>
            </li>

            <li class="timeline-item timeline-item-right" data-aos="fade-left">
                <div class="card">
                    <div class="card-body">
                        <h5>2013</h5>
                        <p>
                            Organisation de la première conférence nationale avec plus de
                            500 participants.
                        </p>
                        <img src="assets\image\accueil img\propos_hist 3.png" class="img-fluid rounded" alt="2013" />
                    </div>
                </div>
            </li>

            <li class="timeline-item timeline-item-left" data-aos="fade-right">
                <div class="card">
                    <div class="card-body">
                        <h5>2016</h5>
                        <p>
                            Lancement du programme de formation en leadership avec la
                            première promotion de 50 jeunes leaders.
                        </p>
                        <img src="assets\image\accueil img\propos_hist4.png" class="img-fluid rounded" alt="2016" />
                    </div>
                </div>
            </li>

            <li class="timeline-item timeline-item-right" data-aos="fade-left">
                <div class="card">
                    <div class="card-body">
                        <h5>2019</h5>
                        <p>
                            Expansion du mouvement dans cinq pays d’Afrique de l’Ouest, avec
                            l’établissement d’antenne locales.
                        </p>
                        <img src="assets\image\accueil img\propos_hist5.png" class="img-fluid rounded" alt="2019" />
                    </div>
                </div>
            </li>

            <li class="timeline-item timeline-item-left" data-aos="fade-right">
                <div class="card">
                    <div class="card-body">
                        <h5>2022</h5>
                        <p>
                            Inauguration du Centre de Formation et de Ressources pour les
                            jeunes à Abidjan.
                        </p>
                        <img src="assets\image\accueil img\propos_hist6.png" class="img-fluid rounded" alt="2022" />
                    </div>
                </div>
            </li>

            <li class="timeline-item timeline-item-right" data-aos="fade-left">
                <div class="card">
                    <div class="card-body">
                        <h5>2025</h5>
                        <p>
                            Célébration du 15ème anniversaire avec plus de 3500 membres
                            actifs et lancement de la vision 2030.
                        </p>
                        <img src="assets\image\accueil img\propos_hist7.png" class="img-fluid rounded" alt="2025" />
                    </div>
                </div>
            </li>
        </ul>

        <!-- Témoignage fondateur -->
        <div class="founder" data-aos="zoom-in-up">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="assets\image\accueil img\DIV-195.png" class="card-img-top
                alt=" Fondateur">
                </div>
                <div class="col-md-9">
                    <h5 class="fw-bold">Témoignage du fondateur</h5>
                    <p>
                        <em>“Lorsque nous avons commencé le MJP en 2010, nous n’avions que
                            notre foi et une vision claire : voir une génération de jeunes
                            africains transformés par l’Évangile et devenir des agents de
                            changement dans notre société...”</em>
                    </p>
                    <p class="fw-bold text-primary">Pasteur Emmanuel Koné</p>
                    <p class="text-muted">Fondateur et Président du MJP</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container vision-section">
        <!-- Titre principal -->
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Notre Vision et Nos Valeurs</h2>
            <p class="text-muted">
                Découvrez ce qui nous anime et guide chacune de nos actions au sein du
                Mouvement des Jeunes Prodige.
            </p>
        </div>

        <div class="row g-4">
            <!-- Vision -->
            <div class="col-md-4" data-aos="fade-right">
                <div class="vision-card h-100">
                    <div class="vision-icon"><i class="bi bi-eye"></i></div>
                    <h5>Notre Vision</h5>
                    <p>
                        Former une génération de jeunes passionnés par Christ, enracinés
                        dans la Parole de Dieu et engagés dans la transformation de leur
                        environnement.
                    </p>
                    <ul>
                        <li>
                            <i class="bi bi-check2"></i> Vivent une relation authentique
                            avec Dieu
                        </li>
                        <li>
                            <i class="bi bi-check2"></i> Manifestent le caractère de Christ
                        </li>
                        <li>
                            <i class="bi bi-check2"></i> Exercent une influence positive
                        </li>
                        <li>
                            <i class="bi bi-check2"></i> Deviennent des leaders serviteurs
                        </li>
                    </ul>
                    <p class="mt-3 text-muted">
                        Notre vision s’étend à l’échelle du continent africain, avec
                        l’ambition de susciter un réveil spirituel parmi la jeunesse.
                    </p>
                </div>
            </div>

            <!-- Valeurs -->
            <div class="col-md-4" data-aos="zoom-in">
                <div class="vision-card h-100">
                    <div class="vision-icon"><i class="bi bi-heart"></i></div>
                    <h5>Nos Valeurs</h5>
                    <p>
                        <b>Intégrité</b><br />Vivre dans l’honnêteté et la transparence,
                        alignant nos actions avec nos paroles.
                    </p>
                    <p>
                        <b>Excellence</b><br />Poursuivre l’excellence dans tout ce que
                        nous entreprenons, donnant le meilleur pour la gloire de Dieu.
                    </p>
                    <p>
                        <b>Service</b><br />Adopter une attitude de service désintéressé,
                        suivant l’exemple de Christ qui est venu pour servir.
                    </p>
                    <p>
                        <b>Compassion</b><br />Manifester l’amour de Christ en répondant
                        aux besoins spirituels et matériels des personnes vulnérables.
                    </p>
                    <p>
                        <b>Engagement biblique</b><br />Fonder notre foi et nos pratiques
                        sur les enseignements de la Bible, la Parole de Dieu.
                    </p>
                </div>
            </div>

            <!-- Mission -->
            <div class="col-md-4" data-aos="fade-left">
                <div class="vision-card h-100">
                    <div class="vision-icon"><i class="bi bi-flag"></i></div>
                    <h5>Notre Mission</h5>
                    <p>
                        Équiper les jeunes pour qu’ils deviennent des disciples efficaces
                        et des leaders serviteurs dans leurs communautés à travers :
                    </p>
                    <ul>
                        <li>
                            <i class="bi bi-journal-text"></i>
                            <b>Formation spirituelle</b> – Enseignements bibliques solides
                            et pratiques spirituelles transformatrices
                        </li>
                        <li>
                            <i class="bi bi-people"></i> <b>Mentorat</b> – Accompagnement
                            personnalisé pour le développement du caractère et des
                            compétences
                        </li>
                        <li>
                            <i class="bi bi-megaphone"></i> <b>Évangélisation</b> – Partage
                            de l’Évangile à travers diverses approches adaptées à notre
                            contexte
                        </li>
                        <li>
                            <i class="bi bi-hand-thumbs-up"></i> <b>Action sociale</b> –
                            Initiatives concrètes pour répondre aux besoins des communautés
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container team-section">
        <!-- Titre -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">Notre Équipe Dirigeante</h2>
            <p class="text-muted">
                Découvrez les personnes dévouées qui guident le Mouvement des Jeunes
                Prodige avec vision et intégrité.
            </p>
        </div>

        <!-- Carousel Bootstrap -->
        <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-md-6 col-lg-3">
                            <div class="team-card">
                                <img src="assets\image\accueil img\Past Emmanuel.png" alt="Pasteur Emmanuel Koné" />
                                <div class="team-card-body">
                                    <h5>Pasteur Emmanuel Koné</h5>
                                    <p class="team-role">Président Fondateur</p>
                                    <p class="team-desc">
                                        Visionnaire et leader passionné, il a fondé le MJP en 2010
                                        après un appel clair pour la jeunesse africaine.
                                    </p>
                                    <div class="social-icons">
                                        <a href="#"><i class="bi bi-facebook"></i></a>
                                        <a href="#"><i class="bi bi-instagram"></i></a>
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="team-card">
                                <img src="assets\image\accueil img\Dr Sophia Mensah.png" alt="Dr. Sophie Mensah" />
                                <div class="team-card-body">
                                    <h5>Dr. Sophie Mensah</h5>
                                    <p class="team-role">Vice-Présidente</p>
                                    <p class="team-desc">
                                        Enseignante et formatrice, elle supervise les programmes
                                        de formation et le développement des curricula.
                                    </p>
                                    <div class="social-icons">
                                        <a href="#"><i class="bi bi-facebook"></i></a>
                                        <a href="#"><i class="bi bi-instagram"></i></a>
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-6 col-lg-3">
                            <div class="team-card">
                                <img src="assets\image\accueil img\Pst Jean-Marc yao.png" alt="Pasteur Jean-Marc Yao" />
                                <div class="team-card-body">
                                    <h5>Pasteur Jean-Marc Yao</h5>
                                    <p class="team-role">Directeur de l’Évangélisation</p>
                                    <p class="team-desc">
                                        Évangéliste passionné, il coordonne les campagnes
                                        d’évangélisation et les initiatives missionnaires.
                                    </p>
                                    <div class="social-icons">
                                        <a href="#"><i class="bi bi-facebook"></i></a>
                                        <a href="#"><i class="bi bi-instagram"></i></a>
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="team-card">
                                <img src="assets\image\accueil img\Mme Aicha DiALLO.png " alt="Mme Aïcha Diallo" />
                                <div class="team-card-body">
                                    <h5>Mme Aïcha Diallo</h5>
                                    <p class="team-role">Directrice de la Communication</p>
                                    <p class="team-desc">
                                        Experte en communication digitale, elle dirige la
                                        stratégie de communication et la présence en ligne du
                                        mouvement.
                                    </p>
                                    <div class="social-icons">
                                        <a href="#"><i class="bi bi-facebook"></i></a>
                                        <a href="#"><i class="bi bi-instagram"></i></a>
                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contrôles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>

    <div class="container org-section">
        <div class="row">
            <!-- Organigramme -->
            <div class="col-lg-6 mb-4">
                <h4 class="fw-bold mb-4">Organigramme</h4>
                <div class="org-card">
                    <div class="org-box">Conseil d'Administration</div>
                    <div class="org-box">Président Fondateur</div>
                    <div class="org-box">Vice-Président</div>

                    <div class="d-flex flex-wrap justify-content-center mt-3">
                        <div class="org-sub">Secrétariat Général</div>
                        <div class="org-sub">Direction Admin. & Fin.</div>
                    </div>

                    <div class="d-flex justify-content-center flex-wrap mt-3">
                        <div class="org-sub2 mx-2">Direction Évangélisation</div>
                        <div class="org-sub2 mx-2">Direction Formation</div>
                        <div class="org-sub2 mx-2">Direction Action Sociale</div>
                    </div>
                </div>
            </div>

            <!-- Départements -->
            <div class="col-lg-6">
                <h4 class="fw-bold mb-4">Départements</h4>

                <div class="dept-card d-flex">
                    <div class="dept-icon"><i class="bi bi-briefcase"></i></div>
                    <div>
                        <p class="dept-title">Gouvernance</p>
                        <p class="dept-desc">
                            Le Conseil d'Administration définit les orientations
                            stratégiques et veille à la bonne gouvernance du mouvement.
                        </p>
                    </div>
                </div>

                <div class="dept-card d-flex">
                    <div class="dept-icon"><i class="bi bi-book"></i></div>
                    <div>
                        <p class="dept-title">Formation</p>
                        <p class="dept-desc">
                            Développe et met en œuvre les programmes de formation
                            spirituelle et de leadership pour les jeunes.
                        </p>
                    </div>
                </div>

                <div class="dept-card d-flex">
                    <div class="dept-icon"><i class="bi bi-megaphone"></i></div>
                    <div>
                        <p class="dept-title">Évangélisation</p>
                        <p class="dept-desc">
                            Coordonne les activités d’évangélisation, les campagnes
                            missionnaires et les initiatives d’implantation d’églises.
                        </p>
                    </div>
                </div>

                <div class="dept-card d-flex">
                    <div class="dept-icon"><i class="bi bi-people"></i></div>
                    <div>
                        <p class="dept-title">Action Sociale</p>
                        <p class="dept-desc">
                            Développe et met en œuvre des projets sociaux pour répondre aux
                            besoins des communautés vulnérables.
                        </p>
                    </div>
                </div>

                <div class="dept-card d-flex">
                    <div class="dept-icon"><i class="bi bi-chat-dots"></i></div>
                    <div>
                        <p class="dept-title">Communication</p>
                        <p class="dept-desc">
                            Gère la stratégie de communication, les médias sociaux et la
                            production de contenu inspirant.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="implantation-section">
        <div class="row align-items-center">
            <!-- Carte -->
            <div class="col-md-6">
                <div id="map"></div>
            </div>

            <!-- Texte -->
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">Implantation Géographique</h3>
                <p>
                    Le Mouvement des Jeunes Prodige est présent dans plusieurs pays
                    d'Afrique de l'Ouest, avec des antennes locales qui adaptent les
                    programmes aux contextes spécifiques.
                </p>

                <h5 class="fw-bold mt-4">Pays d'implantation</h5>
                <div class="country-list">
                    <span><span class="dot ci"></span>Côte d'Ivoire</span>
                    <span><span class="dot bf"></span>Burkina Faso</span><br />
                    <span><span class="dot tg"></span>Togo</span>
                    <span><span class="dot bj"></span>Bénin</span><br />
                    <span><span class="dot sn"></span>Sénégal</span>
                </div>

                <h5 class="fw-bold mt-4">Structure locale</h5>
                <p>
                    Chaque antenne nationale est dirigée par un coordinateur national
                    qui travaille en étroite collaboration avec le siège pour adapter
                    les programmes aux réalités locales.
                </p>
            </div>
        </div>
    </div>

    <section class="impact-section container">
        <!-- Titre -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">Notre Impact</h2>
            <p class="text-muted">
                Découvrez l'impact du Mouvement des Jeunes Prodige à travers quelques
                chiffres clés et témoignages.
            </p>
        </div>

        <!-- Statistiques -->
        <div class="row stats mb-5">
            <div class="col-md-3">
                <h2>3,500+</h2>
                <p>Jeunes membres actifs</p>
            </div>
            <div class="col-md-3">
                <h2>120+</h2>
                <p>Cellules de jeunes</p>
            </div>
            <div class="col-md-3">
                <h2>25,000+</h2>
                <p>Personnes touchées</p>
            </div>
            <div class="col-md-3">
                <h2>15+</h2>
                <p>Années d’existence</p>
            </div>
        </div>

        <!-- Deux colonnes -->
        <div class="row g-4">
            <!-- Colonne gauche : Projets réalisés -->
            <div class="col-md-6">
                <div class="card-custom">
                    <h5 class="fw-bold mb-4">Projets réalisés</h5>

                    <div class="project-item">
                        <i class="bi bi-journal-text"></i>
                        <div>
                            <strong>Programme d'alphabétisation</strong><br />
                            <span class="text-muted">Plus de 500 jeunes formés en lecture et écriture dans les
                                zones rurales</span>
                        </div>
                    </div>

                    <div class="project-item">
                        <i class="bi bi-heart-pulse"></i>
                        <div>
                            <strong>Campagnes médicales</strong><br />
                            <span class="text-muted">12 campagnes organisées dans des quartiers défavorisés,
                                touchant plus de 3000 personnes</span>
                        </div>
                    </div>

                    <div class="project-item">
                        <i class="bi bi-bank"></i>
                        <div>
                            <strong>Centre de formation</strong><br />
                            <span class="text-muted">Création d’un centre de formation pour les jeunes avec une
                                bibliothèque de plus de 2000 ouvrages</span>
                        </div>
                    </div>

                    <div class="project-item">
                        <i class="bi bi-tree"></i>
                        <div>
                            <strong>Projet agricole</strong><br />
                            <span class="text-muted">Lancement d’une coopérative agricole employant 25 jeunes et
                                soutenant l’autonomie financière du mouvement</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne droite : Témoignages -->
            <div class="col-md-6">
                <div class="card-custom">
                    <h5 class="fw-bold mb-4">Témoignages d'impact</h5>

                    <div class="testimonial">
                        <p>
                            "Grâce à la formation en leadership du MJP, j’ai pu créer une
                            association qui vient en aide aux enfants déscolarisés dans mon
                            quartier. Aujourd’hui, nous accompagnons plus de 50 enfants."
                        </p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Franck" />
                            <div>
                                <strong>Franck Ouédraogo</strong>
                                <small>Ancien participant du programme de leadership</small>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial">
                        <p>
                            "Le MJP m’a donné l’opportunité de découvrir mes talents et de
                            les mettre au service des autres. Aujourd’hui, je dirige une
                            équipe de 15 jeunes qui animent des programmes d’évangélisation
                            dans les écoles."
                        </p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Nadia" />
                            <div>
                                <strong>Nadia Touré</strong>
                                <small>Coordinatrice d’évangélisation</small>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial">
                        <p>
                            "En tant que pasteur, j’ai vu l’impact extraordinaire du MJP sur
                            les jeunes de mon église. Ils sont devenus plus engagés, plus
                            matures spirituellement et plus actifs dans le service."
                        </p>
                        <div class="d-flex align-items-center mt-3">
                            <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Robert" />
                            <div>
                                <strong>Pasteur Robert Kaboré</strong>
                                <small>Partenaire ecclésiastique</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Rejoignez le Mouvement -->
    <section class="cta-wrap">
        <div class="cta-card">
            <h2>Rejoignez le Mouvement</h2>

            <p>
                Vous souhaitez faire partie de cette aventure spirituelle et
                missionnaire&nbsp;? Rejoignez le Mouvement des Jeunes Prodige et
                participez à transformer des vies à travers la puissance de
                l'Évangile.
            </p>

            <div class="d-flex justify-content-center flex-wrap cta-actions">
                <a href="#" class="btn btn-cta btn-cta-primary">Devenir membre</a>
                <a href="#" class="btn btn-cta btn-cta-ghost">Nous soutenir</a>
            </div>
        </div>
    </section>
@endsection