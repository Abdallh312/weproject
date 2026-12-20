/**
 * assets/js/main.js
 * ---------------------------------------------------------------------------
 * Simple, beginner-friendly JavaScript for interactive front-end behavior:
 * 1. Highlights the active page in the navigation bar.
 * 2. Filters themed dinner menu cards on menus.php without reloading.
 * 3. Opens the course-details Bootstrap modal on menus.php.
 * 4. Opens the photo lightbox Bootstrap modal on chefs.php.
 * 5. Validates the reservation form & updates the live booking summary on reserve.php.
 * 6. Filters reservations by status/search in admin.php.
 * ---------------------------------------------------------------------------
 */

document.addEventListener('DOMContentLoaded', function () {
  highlightCurrentNav();
  initMenuFilters();
  initCourseDetailsModal();
  initPhotoGalleryModal();
  initReservationForm();
  initAdminTableFilter();
});

/**
 * 1. Interactive Navigation Highlight
 * Checks the current URL filename and adds the "active" class to the matching link.
 */
function highlightCurrentNav() {
  const path = window.location.pathname;
  const currentFile = path.substring(path.lastIndexOf('/') + 1) || 'index.php';
  const navLinks = document.querySelectorAll('#primaryNavLinks .nav-link');

  navLinks.forEach(function (link) {
    const targetPage = link.getAttribute('data-page');
    if (targetPage === currentFile) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
    }
  });
}

/**
 * 2. Menu Card Filter (menus.php)
 * Filters menu cards by dinner theme or dietary tag using CSS display.
 */
function initMenuFilters() {
  const filterButtons = document.querySelectorAll('[data-menu-filter]');
  const menuCards = document.querySelectorAll('.menu-card-item');
  const emptyMsg = document.getElementById('emptyMenuMessage');

  if (!filterButtons.length || !menuCards.length) return;

  filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const selected = btn.getAttribute('data-menu-filter');

      // Update active button state
      filterButtons.forEach(function (b) {
        b.classList.remove('active');
      });
      btn.classList.add('active');

      // Show or hide cards
      let visibleCount = 0;
      menuCards.forEach(function (card) {
        const theme = card.getAttribute('data-theme');
        const tag = card.getAttribute('data-tag');

        if (selected === 'all' || theme === selected || tag === selected) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      if (emptyMsg) {
        emptyMsg.classList.toggle('d-none', visibleCount > 0);
      }
    });
  });
}

/**
 * 3. Course Details Modal (menus.php)
 * Populates a single reusable Bootstrap Modal with the clicked menu's details.
 */
function initCourseDetailsModal() {
  const modalEl = document.getElementById('menuDetailModal');
  if (!modalEl) return;

  const detailButtons = document.querySelectorAll('.open-menu-modal');
  detailButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('modalMenuTitle').textContent = btn.dataset.title || '';
      document.getElementById('modalMenuDate').textContent = btn.dataset.date || '';
      document.getElementById('modalMenuStarter').textContent = btn.dataset.starter || '';
      document.getElementById('modalMenuMain').textContent = btn.dataset.main || '';
      document.getElementById('modalMenuDessert').textContent = btn.dataset.dessert || '';
      document.getElementById('modalMenuPrice').textContent = btn.dataset.price || '';

      const reserveBtn = document.getElementById('modalReserveLink');
      if (reserveBtn) {
        reserveBtn.href = 'reserve.php?theme=' + encodeURIComponent(btn.dataset.title || '');
      }
    });
  });
}

/**
 * 4. Photo Lightbox Modal (chefs.php)
 * Opens enlarged monochrome photos with caption inside a Bootstrap Modal.
 */
function initPhotoGalleryModal() {
  const galleryItems = document.querySelectorAll('.gallery-photo-btn');
  const modalImg = document.getElementById('lightboxImage');
  const modalTitle = document.getElementById('lightboxTitle');
  const modalCaption = document.getElementById('lightboxCaption');

  if (!galleryItems.length || !modalImg) return;

  galleryItems.forEach(function (item) {
    item.addEventListener('click', function () {
      modalImg.src = item.dataset.src || '';
      modalImg.alt = item.dataset.title || 'Supper club photo';
      modalTitle.textContent = item.dataset.title || '';
      modalCaption.textContent = item.dataset.caption || '';
    });
  });
}

/**
 * 5. Reservation Form Live Summary & Bootstrap Validation (reserve.php)
 */
function initReservationForm() {
  const form = document.getElementById('reservationForm');
  if (!form) return;

  const nameInput = document.getElementById('guest_name');
  const themeSelect = document.getElementById('dinner_theme');
  const seatsInput = document.getElementById('seats');

  const summaryName = document.getElementById('summaryName');
  const summaryTheme = document.getElementById('summaryTheme');
  const summarySeats = document.getElementById('summarySeats');
  const summaryTotal = document.getElementById('summaryTotal');

  const themePrices = {
    'Midnight Monochrome': 650,
    'Mediterranean Charcoal': 700,
    'Nordic Harvest': 680
  };

  function updateSummary() {
    const guest = (nameInput.value || '').trim() || 'Guest Name';
    const theme = themeSelect.value || 'Midnight Monochrome';
    const seats = Math.max(1, Math.min(8, parseInt(seatsInput.value || '2', 10)));
    const pricePerSeat = themePrices[theme] || 650;
    const total = seats * pricePerSeat;

    if (summaryName) summaryName.textContent = guest;
    if (summaryTheme) summaryTheme.textContent = theme;
    if (summarySeats) summarySeats.textContent = seats + (seats === 1 ? ' Seat' : ' Seats');
    if (summaryTotal) summaryTotal.textContent = total + ' EGP';
  }

  [nameInput, themeSelect, seatsInput].forEach(function (el) {
    if (el) {
      el.addEventListener('input', updateSummary);
      el.addEventListener('change', updateSummary);
    }
  });

  updateSummary();

  // Bootstrap client-side validation
  form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
    form.classList.add('was-validated');
  });
}

/**
 * 6. Admin Table Search & Status Filter (admin.php)
 */
function initAdminTableFilter() {
  const searchInput = document.getElementById('adminSearchInput');
  const statusSelect = document.getElementById('adminStatusFilter');
  const rows = document.querySelectorAll('.reservation-row');

  if (!rows.length || (!searchInput && !statusSelect)) return;

  function applyFilter() {
    const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
    const status = statusSelect ? statusSelect.value : 'all';

    rows.forEach(function (row) {
      const text = row.textContent.toLowerCase();
      const rowStatus = row.getAttribute('data-status');

      const matchesText = !query || text.indexOf(query) !== -1;
      const matchesStatus = status === 'all' || rowStatus === status;

      row.style.display = matchesText && matchesStatus ? '' : 'none';
    });
  }

  if (searchInput) searchInput.addEventListener('input', applyFilter);
  if (statusSelect) statusSelect.addEventListener('change', applyFilter);
}
