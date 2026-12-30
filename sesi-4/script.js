/* =============================================
   DARK MODE TOGGLE
   ============================================= */
const themeToggle = document.getElementById('themeToggle');
const html = document.documentElement;

// Restore saved preference
const savedTheme = localStorage.getItem('theme') || 'light';
html.setAttribute('data-theme', savedTheme);

themeToggle.addEventListener('click', () => {
  const current = html.getAttribute('data-theme');
  const next = current === 'light' ? 'dark' : 'light';
  html.setAttribute('data-theme', next);
  localStorage.setItem('theme', next);
});

/* =============================================
   PROJECT FILTER
   ============================================= */
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    // Active state
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;
    document.querySelectorAll('.project-item').forEach(item => {
      if (filter === 'all' || item.dataset.category === filter) {
        item.classList.remove('hidden');
      } else {
        item.classList.add('hidden');
      }
    });
  });
});

/* =============================================
   PROJECT MODAL — populate on open
   ============================================= */
const projectModal = document.getElementById('projectModal');
projectModal.addEventListener('show.bs.modal', e => {
  const btn = e.relatedTarget;
  document.getElementById('modalImg').src       = btn.dataset.img;
  document.getElementById('modalImg').alt       = btn.dataset.title;
  document.getElementById('modalTitle').textContent    = btn.dataset.title;
  document.getElementById('modalDesc').textContent     = btn.dataset.desc;
  document.getElementById('modalTech').textContent     = btn.dataset.tech;
  document.getElementById('modalCategory').textContent = btn.dataset.category;
  document.getElementById('projectModalLabel').textContent = btn.dataset.title;
});

/* =============================================
   CONTACT FORM — validation & success modal
   ============================================= */
document.getElementById('sendBtn').addEventListener('click', () => {
  const form = document.getElementById('contactForm');
  form.classList.add('was-validated');

  if (form.checkValidity()) {
    // Hide contact modal, show success
    bootstrap.Modal.getInstance(document.getElementById('contactModal')).hide();
    setTimeout(() => {
      new bootstrap.Modal(document.getElementById('successModal')).show();
      form.reset();
      form.classList.remove('was-validated');
    }, 400);
  }
});

/* =============================================
   NAVBAR — active link on scroll
   ============================================= */
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-pill');

const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + entry.target.id) {
          link.classList.add('active');
        }
      });
    }
  });
}, { threshold: 0.4 });

sections.forEach(s => observer.observe(s));
