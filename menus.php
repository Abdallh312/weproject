<?php
/**
 * menus.php — Themed Dinner Menus
 * ---------------------------------------------------------------------------
 * Displays rotating themed dinner menus using:
 * - CSS Grid (.menu-css-grid) for responsive card layout
 * - Tailwind CSS utility classes for card styling and hover effects
 * - JavaScript interactive filter buttons & course-details Bootstrap Modal
 * ---------------------------------------------------------------------------
 */

$pageTitle = 'Themed Menus — NOIR TABLE';
$currentPage = 'menus';
include 'includes/header.php';

// Simple PHP array holding the 3 rotating supper themes (easy to read & explain)
$menus = [
    [
        'id' => 'monochrome',
        'title' => 'Midnight Monochrome',
        'date' => 'Friday, Nov 14 — 8:00 PM',
        'tag' => 'Signature',
        'price' => '650 EGP',
        'seats_left' => 6,
        'image' => 'assets/images/menu-monochrome.jpg',
        'starter' => 'Activated-charcoal sourdough with whipped smoked sea-salt butter.',
        'main' => 'Handmade black squid-ink tagliolini with roasted garlic confit & lemon oil.',
        'dessert' => 'Dark sesame panna cotta topped with crisp cocoa tuile.',
        'summary' => 'A dramatic three-course study in contrasting textures, charcoal crusts, and rich umami flavors.'
    ],
    [
        'id' => 'charcoal',
        'title' => 'Mediterranean Charcoal',
        'date' => 'Saturday, Nov 15 — 8:00 PM',
        'tag' => 'Vegetarian',
        'price' => '700 EGP',
        'seats_left' => 4,
        'image' => 'assets/images/menu-charcoal.jpg',
        'starter' => 'Wood-fired flatbread with charred eggplant dip and cold-pressed olive oil.',
        'main' => 'Whole roasted cauliflower steak over white bean puree, crispy capers, and thyme.',
        'dessert' => 'Grilled figs with black-pepper honey and vanilla labneh.',
        'summary' => 'Open-flame Mediterranean cooking celebrating smoke, fresh garden herbs, and seasonal produce.'
    ],
    [
        'id' => 'nordic',
        'title' => 'Nordic Harvest',
        'date' => 'Friday, Nov 21 — 8:00 PM',
        'tag' => 'Vegetarian',
        'price' => '680 EGP',
        'seats_left' => 9,
        'image' => 'assets/images/menu-nordic.jpg',
        'starter' => 'Roasted celeriac broth with rye crisp and pickled mustard seeds.',
        'main' => 'Caramelized root vegetable tart with cultured cream and fresh dill oil.',
        'dessert' => 'Slow-poached spiced pear with crisp oat lace tuile and cream quenelle.',
        'summary' => 'Clean, minimalist northern flavors crafted from autumn roots, warm spices, and crisp pastry.'
    ]
];
?>

<!-- Page Banner -->
<section class="py-5 border-bottom border-2 border-black bg-white">
  <div class="container">
    <div class="row align-items-end gy-3">
      <div class="col-lg-8">
        <span class="text-xs uppercase tracking-widest fw-bold text-secondary">
          <i class="bi bi-journal-text me-1"></i> Rotating Tasting Menus
        </span>
        <h1 class="font-serif display-5 fw-bold mt-1 mb-2">Themed Dinner Menus</h1>
        <p class="text-secondary mb-0">
          Filter our upcoming rotating menus below. Every card is arranged with CSS Grid and styled with Tailwind hover effects.
        </p>
      </div>

      <!-- Interactive Filter Buttons (Handled by assets/js/main.js) -->
      <div class="col-lg-4 text-lg-end">
        <div class="btn-group flex-wrap" role="group" aria-label="Menu category filter">
          <button type="button" class="btn btn-bw-outline btn-sm active" data-menu-filter="all">
            All Menus
          </button>
          <button type="button" class="btn btn-bw-outline btn-sm" data-menu-filter="Signature">
            Signature
          </button>
          <button type="button" class="btn btn-bw-outline btn-sm" data-menu-filter="Vegetarian">
            Vegetarian
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CSS Grid Menu Cards Section -->
<section class="py-5 bg-neutral-50">
  <div class="container">
    <div class="menu-css-grid">
      <?php foreach ($menus as $menu): ?>
        <article
          class="menu-card-item bg-white border-2 border-black p-5 flex flex-col justify-between transition duration-200 hover:-translate-y-1 hover:bg-neutral-50"
          data-theme="<?= htmlspecialchars($menu['id']) ?>"
          data-tag="<?= htmlspecialchars($menu['tag']) ?>"
        >
          <div>
            <!-- Top Badge Row -->
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="bg-black text-white px-2.5 py-1 text-xs uppercase tracking-wider font-semibold">
                <i class="bi bi-tag me-1"></i> <?= htmlspecialchars($menu['tag']) ?>
              </span>
              <span class="text-xs fw-bold text-secondary">
                <i class="bi bi-people me-1"></i> <?= (int)$menu['seats_left'] ?> seats left
              </span>
            </div>

            <!-- Monochrome Dish Image -->
            <div class="border border-black mb-4 overflow-hidden">
              <img
                src="<?= htmlspecialchars($menu['image']) ?>"
                alt="<?= htmlspecialchars($menu['title']) ?> plating"
                class="bw-photo transition duration-300 hover:scale-105"
                style="height: 220px;"
              >
            </div>

            <!-- Menu Title & Date -->
            <h2 class="h4 font-serif fw-bold mb-1"><?= htmlspecialchars($menu['title']) ?></h2>
            <p class="small text-secondary mb-3">
              <i class="bi bi-calendar3 me-1"></i> <?= htmlspecialchars($menu['date']) ?>
            </p>
            <p class="small text-dark mb-4"><?= htmlspecialchars($menu['summary']) ?></p>

            <!-- Course Preview List -->
            <ul class="list-unstyled small border-top border-dark pt-3 mb-4">
              <li class="mb-2"><strong>Starter:</strong> <?= htmlspecialchars($menu['starter']) ?></li>
              <li class="mb-2"><strong>Main:</strong> <?= htmlspecialchars($menu['main']) ?></li>
              <li><strong>Dessert:</strong> <?= htmlspecialchars($menu['dessert']) ?></li>
            </ul>
          </div>

          <!-- Footer Price + Actions -->
          <div class="pt-3 border-top border-2 border-black d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
              <span class="text-xs text-secondary d-block uppercase">Per Guest</span>
              <span class="fs-5 fw-bold font-serif"><?= htmlspecialchars($menu['price']) ?></span>
            </div>

            <div class="d-flex gap-2">
              <button
                type="button"
                class="btn btn-bw-outline btn-sm px-3 py-2 open-menu-modal"
                data-bs-toggle="modal"
                data-bs-target="#menuDetailModal"
                data-title="<?= htmlspecialchars($menu['title']) ?>"
                data-date="<?= htmlspecialchars($menu['date']) ?>"
                data-starter="<?= htmlspecialchars($menu['starter']) ?>"
                data-main="<?= htmlspecialchars($menu['main']) ?>"
                data-dessert="<?= htmlspecialchars($menu['dessert']) ?>"
                data-price="<?= htmlspecialchars($menu['price']) ?>"
              >
                <i class="bi bi-eye me-1"></i> Details
              </button>
              <a
                href="reserve.php?theme=<?= urlencode($menu['title']) ?>"
                class="btn btn-bw-solid btn-sm px-3 py-2"
              >
                <i class="bi bi-calendar-check me-1"></i> Reserve
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div id="emptyMenuMessage" class="alert border-2 border-black bg-white text-center mt-4 d-none">
      No menus match the selected filter. Click <strong>All Menus</strong> to view everything.
    </div>
  </div>
</section>

<!-- Bootstrap Modal: Full Course Notes -->
<div class="modal fade" id="menuDetailModal" tabindex="-1" aria-labelledby="modalMenuTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-2 border-black rounded-0">
      <div class="modal-header bg-black text-white rounded-0 border-bottom border-black">
        <div>
          <h5 class="modal-title font-serif fw-bold" id="modalMenuTitle">Menu Details</h5>
          <small id="modalMenuDate" class="text-neutral-300"></small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 bg-white">
        <div class="mb-3 pb-3 border-bottom border-dark">
          <div class="text-xs uppercase fw-bold text-secondary mb-1">Course 01 — Starter</div>
          <p id="modalMenuStarter" class="mb-0"></p>
        </div>
        <div class="mb-3 pb-3 border-bottom border-dark">
          <div class="text-xs uppercase fw-bold text-secondary mb-1">Course 02 — Main</div>
          <p id="modalMenuMain" class="mb-0"></p>
        </div>
        <div class="mb-3 pb-3 border-bottom border-dark">
          <div class="text-xs uppercase fw-bold text-secondary mb-1">Course 03 — Dessert</div>
          <p id="modalMenuDessert" class="mb-0"></p>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <span class="fw-bold">Ticket Price</span>
          <span id="modalMenuPrice" class="fs-5 font-serif fw-bold"></span>
        </div>
      </div>
      <div class="modal-footer bg-neutral-50 rounded-0 border-top border-black">
        <button type="button" class="btn btn-bw-outline btn-sm px-3" data-bs-dismiss="modal">Close</button>
        <a href="reserve.php" id="modalReserveLink" class="btn btn-bw-solid btn-sm px-3">
          <i class="bi bi-calendar-check me-1"></i> Reserve This Menu
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
