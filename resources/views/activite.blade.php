@extends('layouts.app')

@section('title', 'Activités - MJP')

@section('content')
    <section class="hero-activite">
        <div class="hero-overlay"></div>
        <div class="hero-content text-start">
            <h1 class="hero-title">Nos Activités</h1>
            <p class="hero-text">
                Découvrez les différentes activités que nous proposons pour votre croissance spirituelle,
                votre formation et votre engagement missionnaire.
            </p>
            <a href="#activites" class="btn btn-primary">Explorer nos activités</a>
            <a href="#calendrier" class="btn btn-outline-light">Voir le calendrier</a>
        </div>
    </section>

    <section class="filter-section py-4 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h5 class="mb-0">Filtrer par catégorie</h5>
                <div class="filter-buttons">
                    <button class="btn btn-primary active" data-filter="all">Toutes les activités</button>
                    <button class="btn btn-outline-primary" data-filter="spirituel">Spirituel</button>
                    <button class="btn btn-outline-primary" data-filter="formation">Formation</button>
                    <button class="btn btn-outline-primary" data-filter="mission">Mission</button>
                    <button class="btn btn-outline-primary" data-filter="social">Social</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Section des activités -->
    <section class="activities-section py-5">
        <div class="container">
            <div class="row g-4" id="activities-grid">

                <!-- Carte 1 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="spirituel">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 1.png') }}" class="card-img-top" alt="Cultes Hebdomadaires">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-blue">Spirituel</span>
                                
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Cultes Hebdomadaires</h5>
                            <p class="card-text">Nos cultes sont des moments d'adoration, d'enseignement biblique et de communion fraternelle pour fortifier notre foi.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Tous les dimanches à 15h00</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Centre MJP, Cocody</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

                <!-- Carte 2 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="spirituel">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 2.png') }}" class="card-img-top" alt="Retraites Spirituelles">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-blue">Spirituel</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Retraites Spirituelles</h5>
                            <p class="card-text">Des temps mis à part pour approfondir notre relation avec Dieu, méditer sa Parole et recevoir une vision renouvelée.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Prochaine retraite: 15-17 Juillet 2025</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Centre de Retraite, Bingerville</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

                <!-- Carte 3 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="mission">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top" alt="Sorties Missionnaires">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-orange">Mission</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Sorties Missionnaires</h5>
                            <p class="card-text">Nous partageons l'Évangile dans les rues, les campus et les quartiers pour toucher des vies avec l'amour de Christ.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Tous les samedis à 9h00</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Différents quartiers d'Abidjan</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

                <!-- Carte 4 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="formation">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 4.png') }}" class="card-img-top" alt="Études Bibliques">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-blue">Formation</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Études Bibliques</h5>
                            <p class="card-text">Des sessions d'étude approfondie de la Parole de Dieu pour grandir dans la connaissance et l'application des vérités bibliques.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Tous les mercredis à 18h30</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Centre MJP, Cocody</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

                <!-- Carte 5 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="formation">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 5.png') }}" class="card-img-top" alt="Formation au Leadership">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-blue">Formation</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Formation au Leadership</h5>
                            <p class="card-text">Nous développons les compétences de leadership des jeunes pour qu'ils puissent servir efficacement dans l'église et la société.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Un samedi par mois, 9h00-16h00</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Centre MJP, Cocody</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

                <!-- Carte 6 -->
                <div class="col-md-6 col-lg-4 activity-item" data-category="social">
                    <div class="card activity-card">
                        <div class="position-relative">
                            <img src="{{ asset('assets/image/accueil img/Nos Activité 6.png') }}" class="card-img-top" alt="Actions Sociales">
                            <div class="badge-overlay">
                                <span class="badge-custom badge-pink">Social</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Actions Sociales</h5>
                            <p class="card-text">Nous manifestons l'amour de Christ à travers des projets d'aide aux personnes vulnérables et défavorisées.</p>
                            <div class="info-line"><i class="bi bi-calendar-event"></i> Dernier samedi du mois, 8h00-14h00</div>
                            <div class="info-line"><i class="bi bi-geo-alt"></i> Différents quartiers d'Abidjan</div>
                            <a href="#" class="btn btn-primary w-100 mt-3 text-white">Voir les détails</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

        <section class="calendar-wrap container">
        <div class="text-center mb-4">
            <h2 class="mb-3">Calendrier des Activités</h2>
            <p class="text-muted">Consultez notre calendrier pour voir toutes les activités à venir et planifier votre participation.</p>
        </div>

        <div class="calendar-top d-flex justify-content-between align-items-center mb-4">
            <!-- Navigation gauche -->
            <div class="cal-nav d-flex align-items-center">
                <button id="prevBtn" class="btn btn-link text-dark p-2 me-2">
                    <i class="bi bi-chevron-left fs-5"></i>
                </button>
                <h4 id="calendarTitle" class="month-title mb-0 mx-3"></h4>
                <button id="nextBtn" class="btn btn-link text-dark p-2 ms-2">
                    <i class="bi bi-chevron-right fs-5"></i>
                </button>
            </div>

            <!-- Contrôles droite -->
            <div class="cal-controls d-flex align-items-center gap-4">
                <!-- Boutons de vue -->
                <div class="view-btns btn-group" role="group">
                    <button id="monthView" class="btn btn-primary btn-sm">Mois</button>
                    <button id="weekView" class="btn btn-outline-secondary btn-sm">Semaine</button>
                    <button id="dayView" class="btn btn-outline-secondary btn-sm">Jour</button>
                </div>

                <!-- Légende -->
                <div class="legend d-flex gap-3">
                    <span class="d-flex align-items-center">
                        <span class="dot me-2" style="background:#0d6efd; width:12px; height:12px; border-radius:50%; display:inline-block;"></span>
                        Spirituel
                    </span>
                    <span class="d-flex align-items-center">
                        <span class="dot me-2" style="background:#ffc107; width:12px; height:12px; border-radius:50%; display:inline-block;"></span>
                        Mission
                    </span>
                    <span class="d-flex align-items-center">
                        <span class="dot me-2" style="background:#fd7e14; width:12px; height:12px; border-radius:50%; display:inline-block;"></span>
                        Formation
                    </span>
                    <span class="d-flex align-items-center">
                        <span class="dot me-2" style="background:#dc3545; width:12px; height:12px; border-radius:50%; display:inline-block;"></span>
                        Social
                    </span>
                </div>
            </div>
        </div>

        <!-- Calendrier FullCalendar -->
        <div id="calendar" class="bg-white rounded shadow-sm"></div>
    </section>

    <section class="testimonials-section text-center">
        <div class="container">
            <!-- Titre -->
            <h2>Témoignages</h2>
            <p class="lead">Découvrez comment nos activités ont transformé la vie de nombreux jeunes à travers leurs
                témoignages inspirants.</p>

            <!-- Grille de témoignages -->
            <div class="row g-4">
                <!-- Carte 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Sophie">
                                <div>
                                    <p class="testimonial-name">Sophie Konaté</p>
                                    <p class="testimonial-role">Étudiante en droit</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"Les cultes hebdomadaires du MJP ont complètement transformé ma vie
                                spirituelle..."</p>
                        </div>
                        <p class="testimonial-activity">Activité : Cultes Hebdomadaires</p>
                    </div>
                </div>

                <!-- Carte 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Franck">
                                <div>
                                    <p class="testimonial-name">Franck Assalé</p>
                                    <p class="testimonial-role">Ingénieur informatique</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"La retraite spirituelle du MJP a été un tournant dans ma vie de
                                foi..."</p>
                        </div>
                        <p class="testimonial-activity">Activité : Retraites Spirituelles</p>
                    </div>
                </div>

                <!-- Carte 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Aminata">
                                <div>
                                    <p class="testimonial-name">Aminata Touré</p>
                                    <p class="testimonial-role">Enseignante</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"Participer aux études bibliques du MJP a considérablement
                                approfondi ma
                                connaissance des Écritures..."</p>
                        </div>
                        <p class="testimonial-activity">Activité : Études Bibliques</p>
                    </div>
                </div>

                <!-- Carte 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Patrick">
                                <div>
                                    <p class="testimonial-name">Patrick Koné</p>
                                    <p class="testimonial-role">Étudiant en commerce</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"Les sorties missionnaires ont révolutionné ma vision de
                                l’évangélisation..."
                            </p>
                        </div>
                        <p class="testimonial-activity">Activité : Sorties Missionnaires</p>
                    </div>
                </div>

                <!-- Carte 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Chloé">
                                <div>
                                    <p class="testimonial-name">Chloé Bamba</p>
                                    <p class="testimonial-role">Lycéenne</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"Participer aux actions sociales du MJP m’a ouvert les yeux sur les
                                besoins de
                                ma communauté..."</p>
                        </div>
                        <p class="testimonial-activity">Activité : Actions Sociales</p>
                    </div>
                </div>

                <!-- Carte 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div>
                            <div class="testimonial-header">
                                <img src="{{ asset('assets/image/témoignages/avatar1.png') }}" alt="Photo Eric">
                                <div>
                                    <p class="testimonial-name">Éric Yao</p>
                                    <p class="testimonial-role">Entrepreneur</p>
                                </div>
                            </div>
                            <div class="stars">★★★★★</div>
                            <p class="testimonial-text">"La formation au leadership du MJP a été déterminante dans mon
                                développement
                                personnel..."</p>
                        </div>
                        <p class="testimonial-activity">Activité : Formation au Leadership</p>
                    </div>
                </div>
            </div>

            <!-- Bouton voir plus -->
            <div class="text-center">
                <a href="#" class="btn btn-outline-secondary btn-more">Voir plus de témoignages →</a>
            </div>
        </div>
    </section>

    <section class="contact-section text-center">
        <div class="container">

            <!-- Titre -->
            <h2>Nous Contacter</h2>
            <p class="lead">Vous avez des questions sur nos activités ? N’hésitez pas à nous contacter pour plus
                d’informations.</p>

            <div class="row g-5 justify-content-center text-start">
                <!-- Formulaire -->
                <div class="col-lg-5">
                    <div class="contact-form">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Nom complet</label>
                                <input type="text" class="form-control" placeholder="Votre nom">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="Votre email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Activité concernée</label>
                                <select class="form-select">
                                    <option>Sélectionnez une activité</option>
                                    <option>Cultes Hebdomadaires</option>
                                    <option>Retraites Spirituelles</option>
                                    <option>Autres Activités</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="4" placeholder="Votre message"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Envoyer le message</button>
                        </form>
                    </div>
                </div>

                <!-- Infos + FAQ -->
                <div class="col-lg-6">
                    <!-- Responsables -->
                    <div class="contact-info mb-4">
                        <h5>Responsables des activités</h5>
                        <p><strong>Cultes Hebdomadaires</strong><br>
                            Pasteur Emmanuel Kouadio<br>
                            Email: <a href="mailto:emmanuel.k@mouvementjp.org">emmanuel.k@mouvementjp.org</a><br>
                            Tél: +225 07 XX XX XX XX</p>
                        <hr>
                        <p><strong>Retraites Spirituelles</strong><br>
                            Pasteur Michel Kouamé<br>
                            Email: <a href="mailto:michel.k@mouvementjp.org">michel.k@mouvementjp.org</a><br>
                            Tél: +225 07 XX XX XX XX</p>
                        <hr>
                        <p><strong>Autres Activités</strong><br>
                            Secrétariat MJP<br>
                            Email: <a href="mailto:activites@mouvementjp.org">activites@mouvementjp.org</a><br>
                            Tél: +225 07 XX XX XX XX</p>
                    </div>

                    <!-- FAQ -->
                    <div class="faq">
                        <h5 class="mb-3">Questions fréquentes</h5>
                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1">
                                        Comment puis-je m’inscrire à une activité ?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Vous pouvez vous inscrire directement sur notre site web en cliquant sur le bouton
                                        "S’inscrire" de
                                        l’activité qui vous intéresse, ou en contactant le responsable de l’activité par
                                        email ou téléphone.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2">
                                        Les activités sont-elles gratuites ?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        La plupart de nos activités régulières sont gratuites (cultes, études bibliques,
                                        sorties
                                        missionnaires). Certaines activités comme les retraites spirituelles ou les
                                        formations spéciales
                                        peuvent nécessiter une participation financière pour couvrir les frais
                                        d’organisation.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse3">
                                        Faut-il être membre du MJP pour participer ?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Non, nos activités sont ouvertes à tous les jeunes intéressés. Vous êtes les
                                        bienvenus que vous
                                        soyez membre ou non du mouvement. C’est même une excellente façon de découvrir le
                                        MJP avant de
                                        décider de devenir membre.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');

      // événements exemples (modifie à volonté)
      const events = [
        { title: 'Étude Biblique', start: '2025-06-04T18:30:00', color: '#0d6efd' },
        { title: 'Sortie Missionnaire', start: '2025-06-07T09:00:00', color: '#0dcaf0' },
        { title: 'Culte Hebdomadaire', start: '2025-06-08T15:00:00', color: '#0d6efd' },
        { title: 'Étude Biblique', start: '2025-06-11T18:30:00', color: '#0d6efd' },
        { title: 'Sortie Missionnaire', start: '2025-06-14T09:00:00', color: '#0dcaf0' },
        { title: 'Formation Leadership', start: '2025-06-21T09:00:00', color: '#ffc107' },
        { title: 'Action Sociale', start: '2025-06-28T08:00:00', color: '#dc3545' },
        { title: 'Culte Hebdomadaire', start: '2025-06-15T15:00:00', color: '#0d6efd' },
        { title: 'Culte Hebdomadaire', start: '2025-06-22T15:00:00', color: '#0d6efd' },
        { title: 'Culte Hebdomadaire', start: '2025-06-29T15:00:00', color: '#0d6efd' }
      ];

      // créer calendrier
      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'fr',
        firstDay: 0,               // dimanche comme sur ton image
        headerToolbar: false,      // on utilise notre propre toolbar
        buttonText: { month: 'Mois', week: 'Semaine', day: 'Jour' },
        navLinks: true,
        editable: false,
        selectable: true,
        events: events,
        eventOrder: 'start',      // ordonner par heure de début
        // custom rendering: petit point + heure + titre
        eventContent: function (arg) {
          // arg.event.backgroundColor peut être undefined ; on utilise arg.event.extendedProps.color si besoin
          const color = arg.event.backgroundColor || arg.event.extendedProps.color || '#0d6efd';
          const time = arg.timeText || '';
          const title = arg.event.title || '';

          const html = `
            <div class="fc-event-custom">
              <span class="evt-dot" style="background:${color}"></span>
              <div class="evt-text">
                <div class="evt-time">${time}</div>
                <div class="evt-title">${title}</div>
              </div>
            </div>`;
          return { html: html };
        },
        // affichage des heures format 24h
        eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false }
      });

      calendar.render();

      // mise à jour du titre externe
      function refreshTitle() {
        document.getElementById('calendarTitle').innerText = calendar.view.title;
      }
      refreshTitle();

      // prev/next buttons
      document.getElementById('prevBtn').addEventListener('click', function () { calendar.prev(); refreshTitle(); });
      document.getElementById('nextBtn').addEventListener('click', function () { calendar.next(); refreshTitle(); });

      // view buttons (active class)
      const monthBtn = document.getElementById('monthView');
      const weekBtn = document.getElementById('weekView');
      const dayBtn = document.getElementById('dayView');
      function setActiveViewBtn(view) {
        [monthBtn, weekBtn, dayBtn].forEach(b => b.classList.remove('active'));
        if (view === 'dayGridMonth') monthBtn.classList.add('active');
        if (view === 'timeGridWeek') weekBtn.classList.add('active');
        if (view === 'timeGridDay') dayBtn.classList.add('active');
      }
      // initial active
      setActiveViewBtn(calendar.view.type);

      monthBtn.addEventListener('click', () => { calendar.changeView('dayGridMonth'); setActiveViewBtn('dayGridMonth'); refreshTitle(); });
      weekBtn.addEventListener('click', () => { calendar.changeView('timeGridWeek'); setActiveViewBtn('timeGridWeek'); refreshTitle(); });
      dayBtn.addEventListener('click', () => { calendar.changeView('timeGridDay'); setActiveViewBtn('timeGridDay'); refreshTitle(); });

      // highlight date when on click
      let lastSelected = null;
      calendar.on('dateClick', function (info) {
        // retirer ancienne sélection
        if (lastSelected) {
          lastSelected.classList.remove('selected');
        }
        // trouver la cellule correspondante
        const dateStr = info.dateStr;
        const cell = document.querySelector('.fc-daygrid-day[data-date="' + dateStr + '"]');
        if (cell) {
          cell.classList.add('selected');
          lastSelected = cell;
        }
      });

      // si tu veux que le jour courant apparaisse sélectionné initialement :
      (function selectToday() {
        const todayISO = new Date().toISOString().slice(0, 10);
        const cell = document.querySelector('.fc-daygrid-day[data-date="' + todayISO + '"]');
        if (cell) { cell.classList.add('selected'); lastSelected = cell; }
      })();

    });
  </script>
@endsection