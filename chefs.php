<?php
/**
 * chefs.php — Chef Stories & Photo Gallery
 * ---------------------------------------------------------------------------
 * Showcases rotating guest chefs and an interactive monochrome photo gallery
 * with a Bootstrap Lightbox Modal powered by JavaScript.
 * ---------------------------------------------------------------------------
 */

$pageTitle = 'Chefs & Photos — NOIR TABLE';
$currentPage = 'chefs';
include 'includes/header.php';

$chefs = [
    [
        'name' => 'Chef Nadia El-Khouly',
        'role' => 'Culinary Director — Edition 04',
        'specialty' => 'Midnight Monochrome & Mediterranean Charcoal',
        'image' => 'assets/images/chef-one.jpg',
        'quote' => 'When you strip away bright colors, flavor, smoke, and texture become impossible to hide.',
        'bio' => 'Trained in Cairo and Milan, Nadia founded NOIR TABLE to bring fine-dining craft into relaxed communal loft spaces without formal stiffness.'
    ],
    [
        'name' => 'Chef Tarek Zidan',
        'role' => 'Guest Fire & Pastry Chef',
        'specialty' => 'Nordic Harvest & Artisan Sourdough',
        'image' => 'assets/images/chef-two.jpg',
        'quote' => 'Every course starts with natural fermentation, patience, and honest local ingredients.',
        'bio' => 'Tarek specializes in wood-fired vegetables, dark rye sourdoughs, and minimalist plated desserts served warm straight from the pass.'
    ]
];

$photos = [
    [
        'src' => 'assets/images/hero-table.jpg',
        'title' => 'Communal Candlelit Setup',
        'caption' => 'Edition 04 long-table arrangement before guests arrive at 8:00 PM.'
    ],
    [
        'src' => 'assets/images/menu-monochrome.jpg',
        'title' => 'Charcoal Sourdough & Pasta',
        'caption' => 'Signature Midnight Monochrome plate served on matte black ceramic.'
    ],
    [
        'src' => 'assets/images/menu-charcoal.jpg',
        'title' => 'Wood-Fired Cauliflower Steak',
        'caption' => 'From the Mediterranean Charcoal tasting evening.'
    ],
    [
        'src' => 'assets/images/menu-nordic.jpg',
        'title' => 'Poached Pear & Lace Tuile',
        'caption' => 'Closing dessert course from our Nordic Harvest menu.'
    ],
    [
        'src' => 'assets/images/chef-one.jpg',
        'title' => 'Precision at the Pass',
        'caption' => 'Chef Nadia finishing the second course under window light.'
    ],
    [
        'src' => 'assets/images/chef-two.jpg',
        'title' => 'Fresh Herb Preparation',
        'caption' => 'Chef Tarek prepping garden herbs moments before service.'
    ]
];
?>

<!-- Page Header -->
<section class="py-5 border-bottom border-2 border-black bg-white">
  <div class="container">
    <span class="text-xs uppercase tracking-widest fw-bold text-secondary">
      <i class="bi bi-camera me-1"></i> Stories &amp; Archive
    </span>
    <h1 class="font-serif display-5 fw-bold mt-1 mb-2">Guest Chefs &amp; Photo Wall</h1>
    <p class="text-secondary mb-0">
      Meet the culinary voices behind each rotating dinner and explore moments captured in crisp monochrome.
    </p>
  </div>
</section>

<!-- Chef Stories Section (Bootstrap Row + Flexbox + Tailwind Cards) -->
<section class="py-5 bg-neutral-50 border-bottom border-2 border-black">
  <div class="container">
    <h2 class="font-serif fw-bold mb-4">
      <i class="bi bi-award me-2"></i> Featured Guest Chefs
    </h2>

    <div class="row g-4">
      <?php foreach ($chefs as $chef): ?>
        <div class="col-lg-6">
          <article class="bg-white border-2 border-black h-100 d-flex flex-column flex-sm-row overflow-hidden transition duration-200 hover:-translate-y-1">
            <div class="sm:w-2/5 border-b-2 sm:border-b-0 sm:border-r-2 border-black">
              <img
                src="<?= htmlspecialchars($chef['image']) ?>"
                alt="<?= htmlspecialchars($chef['name']) ?>"
                class="bw-photo h-100"
                style="min-height: 260px;"
              >
            </div>
            <div class="p-4 p-md-5 sm:w-3/5 d-flex flex-column justify-content-between">
              <div>
                <span class="text-xs uppercase tracking-wider fw-bold text-secondary d-block mb-1">
                  <?= htmlspecialchars($chef['role']) ?>
                </span>
                <h3 class="h4 font-serif fw-bold mb-2"><?= htmlspecialchars($chef['name']) ?></h3>
                <blockquote class="border-start border-4 border-black ps-3 fst-italic small text-dark my-3">
                  "<?= htmlspecialchars($chef['quote']) ?>"
                </blockquote>
                <p class="small text-secondary mb-3"><?= htmlspecialchars($chef['bio']) ?></p>
              </div>
              <div class="pt-3 border-top border-dark small">
                <i class="bi bi-stars me-1"></i>
                <strong>Focus:</strong> <?= htmlspecialchars($chef['specialty']) ?>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Responsive Photo Gallery (CSS Grid + JavaScript Lightbox Modal) -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="bw-flex-row mb-4">
      <div>
        <h2 class="font-serif fw-bold mb-1">
          <i class="bi bi-images me-2"></i> Supper Club Gallery
        </h2>
        <p class="text-secondary small mb-0">Click any photograph to view it enlarged.</p>
      </div>
      <a href="reserve.php" class="btn btn-bw-solid btn-sm px-3 py-2">
        <i class="bi bi-calendar-check me-1"></i> Book Next Evening
      </a>
    </div>

    <div class="gallery-css-grid">
      <?php foreach ($photos as $photo): ?>
        <figure class="mb-0 bg-white border-2 border-black p-2 transition duration-200 hover:-translate-y-1">
          <button
            type="button"
            class="btn p-0 border-0 w-100 text-start gallery-photo-btn"
            data-bs-toggle="modal"
            data-bs-target="#photoLightboxModal"
            data-src="<?= htmlspecialchars($photo['src']) ?>"
            data-title="<?= htmlspecialchars($photo['title']) ?>"
            data-caption="<?= htmlspecialchars($photo['caption']) ?>"
          >
            <img
              src="<?= htmlspecialchars($photo['src']) ?>"
              alt="<?= htmlspecialchars($photo['title']) ?>"
              class="bw-photo"
              style="height: 220px;"
            >
            <figcaption class="pt-2 px-1">
              <div class="fw-bold small text-black"><?= htmlspecialchars($photo['title']) ?></div>
              <div class="text-secondary" style="font-size: 0.78rem;"><?= htmlspecialchars($photo['caption']) ?></div>
            </figcaption>
          </button>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Bootstrap Modal: Photo Lightbox -->
<div class="modal fade" id="photoLightboxModal" tabindex="-1" aria-labelledby="lightboxTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-2 border-black rounded-0">
      <div class="modal-header bg-black text-white rounded-0">
        <h5 class="modal-title font-serif fw-bold" id="lightboxTitle">Supper Club Moment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3 bg-white text-center">
        <img id="lightboxImage" src="" alt="Enlarged supper club photo" class="bw-photo mb-3" style="max-height: 70vh; object-fit: contain;">
        <p id="lightboxCaption" class="small text-secondary mb-0"></p>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
