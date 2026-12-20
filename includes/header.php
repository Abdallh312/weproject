<?php
/**
 * includes/header.php
 * ---------------------------------------------------------------------------
 * Shared top layout for every page:
 * - Semantic HTML5 <head> and <header>
 * - Bootstrap 5 (Navbar, Forms, Tables, Modals, Buttons)
 * - Bootstrap Icons (used instead of emojis)
 * - Tailwind CSS CDN (preflight disabled so it never breaks Bootstrap styles)
 * - Active page highlighting in the navigation bar
 * ---------------------------------------------------------------------------
 */

if (!isset($pageTitle)) {
    $pageTitle = 'NOIR TABLE — Pop-Up Supper Club';
}
if (!isset($currentPage)) {
    $currentPage = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

  <!-- Google Fonts: Editorial Serif + Clean Sans-Serif -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

  <!-- 1. Bootstrap 5 CSS (Navbar, Forms, Tables, Modals, Responsive Grid) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- 2. Bootstrap Icons (Clean Monochrome Vector Icons — Zero Emojis) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- 3. Tailwind CSS CDN (Utility classes for cards & hover effects; preflight off) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      corePlugins: {
        preflight: false
      }
    };
  </script>

  <!-- 4. Custom Black & White Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white text-black d-flex flex-column min-vh-100">

  <!-- Minimal Announcement Bar -->
  <div class="bg-black text-white py-2 px-3 small border-bottom border-dark">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span class="tracking-widest uppercase text-xs font-semibold">
        <i class="bi bi-geo-alt me-1"></i> ROTATING POP-UP DINING — EDITION 04
      </span>
      <span class="text-xs uppercase tracking-wider">
        <i class="bi bi-clock me-1"></i> FRIDAY &amp; SATURDAY EVENINGS | 24 SEATS ONLY
      </span>
    </div>
  </div>

  <!-- Semantic Header with Bootstrap Responsive Navbar -->
  <header class="bg-white border-bottom border-2 border-black sticky-top">
    <nav class="navbar navbar-expand-lg py-3" aria-label="Main navigation">
      <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-black fw-bold text-decoration-none" href="index.php">
          <span class="bg-black text-white px-2 py-1 d-inline-flex align-items-center justify-content-center">
            <i class="bi bi-suit-diamond-fill"></i>
          </span>
          <span class="font-serif fs-4 tracking-tight">NOIR TABLE</span>
        </a>

        <!-- Mobile Menu Toggle -->
        <button
          class="navbar-toggler border-2 border-black rounded-0"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#supperNavbar"
          aria-controls="supperNavbar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links (active class highlights current page) -->
        <div class="collapse navbar-collapse justify-content-end" id="supperNavbar">
          <ul class="navbar-nav gap-2 mt-3 mt-lg-0" id="primaryNavLinks">
            <li class="nav-item">
              <a
                class="nav-link bw-nav-link px-3 py-2 <?= $currentPage === 'home' ? 'active' : '' ?>"
                href="index.php"
                data-page="index.php"
              >
                <i class="bi bi-house me-1"></i> Home
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link bw-nav-link px-3 py-2 <?= $currentPage === 'menus' ? 'active' : '' ?>"
                href="menus.php"
                data-page="menus.php"
              >
                <i class="bi bi-journal-text me-1"></i> Menus
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link bw-nav-link px-3 py-2 <?= $currentPage === 'chefs' ? 'active' : '' ?>"
                href="chefs.php"
                data-page="chefs.php"
              >
                <i class="bi bi-camera me-1"></i> Chefs &amp; Photos
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link bw-nav-link px-3 py-2 <?= $currentPage === 'reserve' ? 'active' : '' ?>"
                href="reserve.php"
                data-page="reserve.php"
              >
                <i class="bi bi-calendar-check me-1"></i> Reserve
              </a>
            </li>
            <li class="nav-item">
              <a
                class="nav-link bw-nav-link px-3 py-2 <?= $currentPage === 'admin' ? 'active' : '' ?>"
                href="admin.php"
                data-page="admin.php"
              >
                <i class="bi bi-sliders me-1"></i> Admin
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Main Semantic Page Content -->
  <main class="flex-grow-1">
