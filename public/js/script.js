document.addEventListener('DOMContentLoaded', function () {
  const calendarEl = document.getElementById('calendar');
  
  if (!calendarEl) return; // Vérifier que l'élément existe

  // Données d'exemple avec catégories
  const events = [
    // Spirituel (bleu)
    { 
      title: 'Culte Hebdomadaire', 
      start: '2025-01-05', 
      className: 'spirituel',
      extendedProps: { category: 'spirituel' }
    },
    { 
      title: 'Étude Biblique', 
      start: '2025-01-08', 
      className: 'spirituel',
      extendedProps: { category: 'spirituel' }
    },
    { 
      title: 'Culte Hebdomadaire', 
      start: '2025-01-12', 
      className: 'spirituel',
      extendedProps: { category: 'spirituel' }
    },
    
    // Mission (jaune)
    { 
      title: 'Sortie Missionnaire', 
      start: '2025-01-07', 
      className: 'mission',
      extendedProps: { category: 'mission' }
    },
    { 
      title: 'Sortie Missionnaire', 
      start: '2025-01-14', 
      className: 'mission',
      extendedProps: { category: 'mission' }
    },
    
    // Formation (orange)
    { 
      title: 'Formation Leadership', 
      start: '2025-01-21', 
      className: 'formation',
      extendedProps: { category: 'formation' }
    },
    
    // Social (rouge)
    { 
      title: 'Action Sociale', 
      start: '2025-01-28', 
      className: 'social',
      extendedProps: { category: 'social' }
    }
  ];

  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    locale: 'fr',
    height: 'auto',
    headerToolbar: false, // On désactive la toolbar par défaut
    dayMaxEvents: 3, // Limite d'événements par jour
    events: events,
    eventDisplay: 'block',
    dayHeaderFormat: { weekday: 'short' },
    
    // Personnalisation des événements
    eventDidMount: function(info) {
      // Ajouter des tooltips
      info.el.setAttribute('title', info.event.title);
    }
  });

  calendar.render();

  // Navigation personnalisée
  const calendarTitle = document.getElementById('calendarTitle');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');
  
  function updateTitle() {
    if (calendarTitle) {
      calendarTitle.textContent = calendar.view.title;
    }
  }
  
  updateTitle();

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      calendar.prev();
      updateTitle();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      calendar.next();
      updateTitle();
    });
  }

  // Boutons de vue
  const monthView = document.getElementById('monthView');
  const weekView = document.getElementById('weekView');
  const dayView = document.getElementById('dayView');

  function setActiveView(activeBtn) {
    [monthView, weekView, dayView].forEach(btn => {
      if (btn) {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-secondary');
      }
    });
    if (activeBtn) {
      activeBtn.classList.remove('btn-outline-secondary');
      activeBtn.classList.add('btn-primary');
    }
  }

  if (monthView) {
    monthView.addEventListener('click', () => {
      calendar.changeView('dayGridMonth');
      setActiveView(monthView);
      updateTitle();
    });
  }

  if (weekView) {
    weekView.addEventListener('click', () => {
      calendar.changeView('timeGridWeek');
      setActiveView(weekView);
      updateTitle();
    });
  }

  if (dayView) {
    dayView.addEventListener('click', () => {
      calendar.changeView('timeGridDay');
      setActiveView(dayView);
      updateTitle();
    });
  }
});

// Code pour le filtrage des activités (si présent sur la page)
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const activityCards = document.querySelectorAll('.activity-item');

    if (filterButtons.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Retirer la classe active de tous les boutons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                activityCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });
    }
});
