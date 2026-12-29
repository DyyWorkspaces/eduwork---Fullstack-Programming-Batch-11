/* =============================================
   SCRIPT.JS — sesi-3
   ============================================= */

document.addEventListener('DOMContentLoaded', function () {

  /* --------------------------------------------------
     1. PROJECT MODAL — isi konten dinamis dari data-*
     -------------------------------------------------- */
  const projectModal = document.getElementById('projectModal');
  if (projectModal) {
    projectModal.addEventListener('show.bs.modal', function (e) {
      const btn = e.relatedTarget;
      document.getElementById('modalTitle').textContent    = btn.dataset.title    || '';
      document.getElementById('modalDesc').textContent     = btn.dataset.desc     || '';
      document.getElementById('modalCategory').textContent = btn.dataset.category || '';
      document.getElementById('modalTech').textContent     = btn.dataset.tech     || '';
      const img = document.getElementById('modalImg');
      img.src = btn.dataset.img || '';
      img.alt = btn.dataset.title || '';
    });
  }

  /* --------------------------------------------------
     2. CONTACT FORM — validasi + tampilkan success modal
     -------------------------------------------------- */
  const sendBtn = document.getElementById('sendBtn');
  if (sendBtn) {
    sendBtn.addEventListener('click', function () {
      const form = document.getElementById('contactForm');
      form.classList.add('was-validated');

      if (!form.checkValidity()) return;   // stop jika ada field kosong

      // Sembunyikan contact modal
      const contactModalEl = document.getElementById('contactModal');
      const contactModal   = bootstrap.Modal.getInstance(contactModalEl);
      contactModal.hide();

      // Reset form
      form.reset();
      form.classList.remove('was-validated');

      // Tampilkan success modal setelah contact modal selesai menutup
      contactModalEl.addEventListener('hidden.bs.modal', function showSuccess() {
        const successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        contactModalEl.removeEventListener('hidden.bs.modal', showSuccess);
      });
    });
  }

  /* --------------------------------------------------
     3. FILTER BUTTONS — sembunyikan/tampilkan project card
     -------------------------------------------------- */
  const filterBtns = document.querySelectorAll('.filter-btn');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      // Set active state
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');

      const filter = btn.dataset.filter;

      document.querySelectorAll('.project-item').forEach(function (item) {
        if (filter === 'all' || item.dataset.category === filter) {
          item.classList.remove('hidden');
        } else {
          item.classList.add('hidden');
        }
      });
    });
  });

  /* --------------------------------------------------
     4. NAVBAR SCROLL ACTIVE LINK (scrollspy tambahan)
     -------------------------------------------------- */
  const sections   = document.querySelectorAll('section[id]');
  const navLinks   = document.querySelectorAll('.nav-pill');

  function updateActiveNav() {
    let current = '';
    sections.forEach(function (sec) {
      if (window.scrollY >= sec.offsetTop - 100) {
        current = sec.getAttribute('id');
      }
    });
    navLinks.forEach(function (link) {
      link.classList.remove('active');
      if (link.getAttribute('href') === '#' + current) {
        link.classList.add('active');
      }
    });
  }

  window.addEventListener('scroll', updateActiveNav);
  updateActiveNav(); // jalankan sekali saat load

});
