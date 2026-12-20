<?php
/**
 * index.php — Home Page
 * ---------------------------------------------------------------------------
 * Introduces NOIR TABLE (Pop-Up Supper Club), highlights the upcoming themed
 * dinner, and links to Menus, Chefs & Photos, and Seat Reservation.
 * ---------------------------------------------------------------------------
 */

$pageTitle = 'Home — NOIR TABLE Pop-Up Supper Club';
$currentPage = 'home';
include 'includes/header.php';
?>

<!-- Hero Section: Bootstrap Responsive Grid + Sharp Monochrome Framing -->
<section class="py-5 border-bottom border-2 border-black bg-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="d-inline-block bg-black text-white px-3 py-1 text-xs font-semibold tracking-widest uppercase mb-3">
          <i class="bi bi-calendar-event me-1"></i> Next Seating: Friday &amp; Saturday, 8:00 PM
        </span>

        <h1 class="font-serif display-4 fw-bold text-black mb-3 lh-sm">
          Intimate Rotating Dinners in Black &amp; White.
        </h1>

        <p class="lead text-dark mb-4">
          Every weekend, NOIR TABLE transforms a quiet architectural studio into a 24-seat communal supper club.
          Discover rotating three-course themed menus, meet our guest chefs, and reserve your chair before the edition closes.
        </p>

        <div class="d-flex flex-wrap gap-3">
          <a href="menus.php" class="btn btn-bw-solid px-4 py-3">
            <i class="bi bi-journal-text me-2"></i> Explore Themed Menus
          </a>
          <a href="reserve.php" class="btn btn-bw-outline px-4 py-3">
            <i class="bi bi-calendar-check me-2"></i> Reserve Your Seat
          </a>
        </div>

        <!-- Quick Facts Row (Flexbox) -->
        <div class="bw-flex-row mt-5 pt-4 border-top border-dark">
          <div>
            <div class="fs-4 fw-bold font-serif">24</div>
            <div class="small text-secondary text-uppercase tracking-wider">Seats Per Night</div>
          </div>
          <div>
            <div class="fs-4 fw-bold font-serif">03</div>
            <div class="small text-secondary text-uppercase tracking-wider">Themed Menus</div>
          </div>
          <div>
            <div class="fs-4 fw-bold font-serif">02</div>
            <div class="small text-secondary text-uppercase tracking-wider">Guest Chefs</div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <figure class="bw-shadow-box bg-white p-2 mb-0">
          <img
            src="assets/images/hero-table.jpg"
            alt="Candlelit communal supper club dining table in black and white"
            class="bw-photo"
            style="height: 400px;"
          >
          <figcaption class="d-flex justify-content-between align-items-center pt-2 px-2 small fw-semibold">
            <span><i class="bi bi-geo-alt me-1"></i> Downtown Warehouse Loft, Edition 04</span>
            <span><i class="bi bi-people me-1"></i> Communal Table</span>
          </figcaption>
        </figure>
      </div>
    </div>
  </div>
</section>

<!-- How the Pop-Up Supper Club Works (CSS Grid + Tailwind Card Styling) -->
<section class="py-5 bg-neutral-50 border-bottom border-2 border-black">
  <div class="container">
    <div class="text-center mb-5">
      <span class="text-xs uppercase tracking-widest fw-bold text-secondary">The Experience</span>
      <h2 class="font-serif fw-bold mt-2">How NOIR TABLE Works</h2>
    </div>

    <div class="menu-css-grid">
      <article class="bg-white border-2 border-black p-6 transition duration-200 hover:-translate-y-1">
        <div class="d-inline-flex align-items-center justify-content-center bg-black text-white mb-4" style="width: 48px; height: 48px;">
          <i class="bi bi-journal-richtext fs-4"></i>
        </div>
        <h3 class="h5 font-serif fw-bold mb-2">1. Pick a Dinner Theme</h3>
        <p class="text-secondary small mb-0">
          Each pop-up evening celebrates a curated three-course menu inspired by regional fire cooking, minimalist monochrome, or seasonal harvests.
        </p>
      </article>

      <article class="bg-white border-2 border-black p-6 transition duration-200 hover:-translate-y-1">
        <div class="d-inline-flex align-items-center justify-content-center bg-black text-white mb-4" style="width: 48px; height: 48px;">
          <i class="bi bi-people fs-4"></i>
        </div>
        <h3 class="h5 font-serif fw-bold mb-2">2. Meet the Guest Chefs</h3>
        <p class="text-secondary small mb-0">
          Our rotating chefs cook in an open kitchen just steps from the table, sharing the story and craft behind every course.
        </p>
      </article>

      <article class="bg-white border-2 border-black p-6 transition duration-200 hover:-translate-y-1">
        <div class="d-inline-flex align-items-center justify-content-center bg-black text-white mb-4" style="width: 48px; height: 48px;">
          <i class="bi bi-ticket-perforated fs-4"></i>
        </div>
        <h3 class="h5 font-serif fw-bold mb-2">3. Reserve Your Seat</h3>
        <p class="text-secondary small mb-0">
          Book 1 to 8 seats online in seconds. Your reservation is stored directly in our MySQL database and confirmed by our host team.
        </p>
      </article>
    </div>
  </div>
</section>

<!-- Featured Preview Banner -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="bw-shadow-box bg-black text-white p-4 p-md-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
      <div>
        <span class="text-xs uppercase tracking-widest text-neutral-300 d-block mb-1">
          <i class="bi bi-stars me-1"></i> Limited Edition Seating
        </span>
        <h2 class="font-serif fw-bold mb-2">Ready to join this weekend's table?</h2>
        <p class="text-neutral-300 mb-0 small">
          Browse our three rotating dinner menus or go straight to the seat reservation form.
        </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="chefs.php" class="btn bg-white text-black border-2 border-white rounded-0 fw-semibold px-4 py-2">
          <i class="bi bi-camera me-1"></i> Chefs &amp; Photos
        </a>
        <a href="reserve.php" class="btn bg-black text-white border-2 border-white rounded-0 fw-semibold px-4 py-2">
          <i class="bi bi-arrow-right me-1"></i> Book Now
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
