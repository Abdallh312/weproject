<?php
/**
 * reserve.php — Seat Reservation Form (Beginner Procedural PHP + MySQLi)
 * Handles GET (showing the form) and POST (validating and saving to MySQL).
 */

require_once 'config/db.php';

$pageTitle = 'Reserve a Seat — NOIR TABLE';
$currentPage = 'reserve';

$allowedThemes = [
    'Midnight Monochrome',
    'Mediterranean Charcoal',
    'Nordic Harvest'
];

// Check if a theme was sent in the URL (example: reserve.php?theme=Nordic+Harvest)
$selectedTheme = 'Midnight Monochrome';
if (isset($_GET['theme']) && in_array($_GET['theme'], $allowedThemes)) {
    $selectedTheme = $_GET['theme'];
}

$guestName = '';
$guestEmail = '';
$guestPhone = '';
$seats = 2;
$dietaryNotes = '';

$errors = [];
$bookingSuccess = false;
$bookingId = 0;

// When the user submits the form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['guest_name'])) {
        $guestName = trim($_POST['guest_name']);
    }
    if (isset($_POST['guest_email'])) {
        $guestEmail = trim($_POST['guest_email']);
    }
    if (isset($_POST['guest_phone'])) {
        $guestPhone = trim($_POST['guest_phone']);
    }
    if (isset($_POST['dinner_theme'])) {
        $selectedTheme = trim($_POST['dinner_theme']);
    }
    if (isset($_POST['seats'])) {
        $seats = (int)$_POST['seats'];
    }
    if (isset($_POST['dietary_notes'])) {
        $dietaryNotes = trim($_POST['dietary_notes']);
    }

    // Simple server-side validation
    if (strlen($guestName) < 2) {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($guestEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($guestPhone) < 6) {
        $errors[] = 'Please enter a valid contact phone number.';
    }
    if (!in_array($selectedTheme, $allowedThemes)) {
        $errors[] = 'Please choose a valid dinner theme.';
    }
    if ($seats < 1 || $seats > 8) {
        $errors[] = 'Seats per booking must be between 1 and 8.';
    }
    if ($db_error != '') {
        $errors[] = 'MySQL is not connected yet. Start MySQL in XAMPP and import database/schema.sql.';
    }

    // Save reservation into MySQL if there are no errors
    if (count($errors) == 0) {
        $safeName  = mysqli_real_escape_string($conn, $guestName);
        $safeEmail = mysqli_real_escape_string($conn, $guestEmail);
        $safePhone = mysqli_real_escape_string($conn, $guestPhone);
        $safeTheme = mysqli_real_escape_string($conn, $selectedTheme);
        $safeNotes = mysqli_real_escape_string($conn, $dietaryNotes);

        $sql = "INSERT INTO reservations (guest_name, guest_email, guest_phone, dinner_theme, seats, dietary_notes, status)
                VALUES ('$safeName', '$safeEmail', '$safePhone', '$safeTheme', $seats, '$safeNotes', 'Pending')";

        if (mysqli_query($conn, $sql)) {
            $bookingSuccess = true;
            $bookingId = mysqli_insert_id($conn);
        } else {
            $errors[] = 'Could not save your reservation. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="py-5 border-bottom border-2 border-black bg-white">
  <div class="container">
    <span class="text-xs uppercase tracking-widest fw-bold text-secondary">
      <i class="bi bi-calendar-check me-1"></i> Seat Reservation
    </span>
    <h1 class="font-serif display-5 fw-bold mt-1 mb-2">Reserve Your Seat at the Table</h1>
    <p class="text-secondary mb-0">
      Complete the Bootstrap reservation form below. Your booking is saved straight into MySQL via PHP.
    </p>
  </div>
</section>

<section class="py-5 bg-neutral-50">
  <div class="container">

    <?php if ($db_error != '') { ?>
      <div class="alert border-2 border-black bg-white rounded-0 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Database Setup Notice:</strong> <?php echo htmlspecialchars($db_error); ?>.
        Please start Apache &amp; MySQL in XAMPP and import <code>database/schema.sql</code> in phpMyAdmin.
      </div>
    <?php } ?>

    <?php if ($bookingSuccess) { ?>
      <!-- Monochrome Confirmation Ticket -->
      <div class="bw-shadow-box bg-white p-4 p-md-5 mx-auto" style="max-width: 680px;">
        <div class="d-flex justify-content-between align-items-center border-bottom border-2 border-black pb-3 mb-4">
          <div>
            <span class="bg-black text-white px-2.5 py-1 text-xs uppercase tracking-widest fw-bold">
              <i class="bi bi-check2-circle me-1"></i> Reservation Received
            </span>
            <h2 class="font-serif fw-bold mt-2 mb-0">Your Seat Request Is Saved</h2>
          </div>
          <div class="text-end">
            <span class="text-xs text-secondary uppercase d-block">Booking Ref</span>
            <span class="fs-4 font-serif fw-bold">#NT-<?php echo str_pad($bookingId, 4, '0', STR_PAD_LEFT); ?></span>
          </div>
        </div>

        <div class="row g-3 mb-4 small">
          <div class="col-sm-6">
            <div class="text-secondary text-uppercase">Guest Name</div>
            <div class="fw-bold fs-6"><?php echo htmlspecialchars($guestName); ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-secondary text-uppercase">Dinner Theme</div>
            <div class="fw-bold fs-6"><?php echo htmlspecialchars($selectedTheme); ?></div>
          </div>
          <div class="col-sm-6">
            <div class="text-secondary text-uppercase">Reserved Seats</div>
            <div class="fw-bold fs-6"><?php echo (int)$seats; ?> Seat(s)</div>
          </div>
          <div class="col-sm-6">
            <div class="text-secondary text-uppercase">Current Status</div>
            <div><span class="badge rounded-0 badge-bw-pending px-2 py-1">Pending Host Confirmation</span></div>
          </div>
          <?php if ($dietaryNotes != '') { ?>
            <div class="col-12">
              <div class="text-secondary text-uppercase">Dietary Notes</div>
              <div class="fw-semibold"><?php echo htmlspecialchars($dietaryNotes); ?></div>
            </div>
          <?php } ?>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-3 border-top border-dark no-print">
          <button type="button" onclick="window.print()" class="btn btn-bw-outline btn-sm px-3 py-2">
            <i class="bi bi-printer me-1"></i> Print Ticket
          </button>
          <a href="admin.php" class="btn btn-bw-solid btn-sm px-3 py-2">
            <i class="bi bi-sliders me-1"></i> View in Admin Table
          </a>
          <a href="reserve.php" class="btn btn-bw-outline btn-sm px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i> New Reservation
          </a>
        </div>
      </div>

    <?php } else { ?>

      <?php if (count($errors) > 0) { ?>
        <div class="alert border-2 border-black bg-black text-white rounded-0 mb-4" role="alert">
          <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Please check your input:</div>
          <ul class="mb-0 small">
            <?php foreach ($errors as $err) { ?>
              <li><?php echo htmlspecialchars($err); ?></li>
            <?php } ?>
          </ul>
        </div>
      <?php } ?>

      <div class="row g-4 align-items-start">
        <!-- Left Column: Bootstrap Reservation Form -->
        <div class="col-lg-7">
          <div class="bw-shadow-box bg-white p-4 p-md-5">
            <h2 class="h4 font-serif fw-bold mb-4 border-bottom border-dark pb-3">
              <i class="bi bi-pencil-square me-2"></i> Guest Booking Details
            </h2>

            <form method="POST" action="reserve.php" id="reservationForm" class="needs-validation" novalidate>
              <div class="mb-3">
                <label for="guest_name" class="form-label fw-semibold small text-uppercase">Full Name *</label>
                <div class="input-group">
                  <span class="input-group-text bg-black text-white border-2 border-black rounded-0">
                    <i class="bi bi-person"></i>
                  </span>
                  <input
                    type="text"
                    class="form-control bw-input"
                    id="guest_name"
                    name="guest_name"
                    value="<?php echo htmlspecialchars($guestName); ?>"
                    placeholder="e.g., Salma Tarek"
                    required
                    minlength="2"
                  >
                  <div class="invalid-feedback">Please enter your full name.</div>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label for="guest_email" class="form-label fw-semibold small text-uppercase">Email Address *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-white border-2 border-black rounded-0">
                      <i class="bi bi-envelope"></i>
                    </span>
                    <input
                      type="email"
                      class="form-control bw-input"
                      id="guest_email"
                      name="guest_email"
                      value="<?php echo htmlspecialchars($guestEmail); ?>"
                      placeholder="name@example.com"
                      required
                    >
                    <div class="invalid-feedback">Please provide a valid email.</div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label for="guest_phone" class="form-label fw-semibold small text-uppercase">Phone Number *</label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-white border-2 border-black rounded-0">
                      <i class="bi bi-telephone"></i>
                    </span>
                    <input
                      type="tel"
                      class="form-control bw-input"
                      id="guest_phone"
                      name="guest_phone"
                      value="<?php echo htmlspecialchars($guestPhone); ?>"
                      placeholder="01012345678"
                      required
                      minlength="6"
                    >
                    <div class="invalid-feedback">Please enter a valid phone number.</div>
                  </div>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-md-8">
                  <label for="dinner_theme" class="form-label fw-semibold small text-uppercase">Themed Dinner Menu *</label>
                  <select class="form-select bw-input" id="dinner_theme" name="dinner_theme" required>
                    <?php
                    foreach ($allowedThemes as $themeOption) {
                        $selectedAttr = ($selectedTheme == $themeOption) ? 'selected' : '';
                    ?>
                      <option value="<?php echo htmlspecialchars($themeOption); ?>" <?php echo $selectedAttr; ?>>
                        <?php echo htmlspecialchars($themeOption); ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>

                <div class="col-md-4">
                  <label for="seats" class="form-label fw-semibold small text-uppercase">Seats (1–8) *</label>
                  <input
                    type="number"
                    class="form-control bw-input"
                    id="seats"
                    name="seats"
                    min="1"
                    max="8"
                    value="<?php echo (int)$seats; ?>"
                    required
                  >
                </div>
              </div>

              <div class="mb-4">
                <label for="dietary_notes" class="form-label fw-semibold small text-uppercase">Dietary Notes (Optional)</label>
                <textarea
                  class="form-control bw-input"
                  id="dietary_notes"
                  name="dietary_notes"
                  rows="2"
                  placeholder="Allergies, vegetarian preferences, or seating request..."
                ><?php echo htmlspecialchars($dietaryNotes); ?></textarea>
              </div>

              <button type="submit" class="btn btn-bw-solid w-100 py-3">
                <i class="bi bi-check2-square me-2"></i> Confirm Seat Reservation
              </button>
            </form>
          </div>
        </div>

        <!-- Right Column: Live JS Summary Card -->
        <div class="col-lg-5">
          <div class="bg-black text-white p-4 p-md-5 border-2 border-black">
            <span class="text-xs uppercase tracking-widest text-neutral-300 d-block mb-1">
              <i class="bi bi-receipt me-1"></i> Live Preview
            </span>
            <h3 class="h4 font-serif fw-bold mb-4 pb-3 border-bottom border-secondary">
              Your Table Summary
            </h3>

            <div class="d-flex justify-content-between py-2 border-bottom border-secondary small">
              <span class="text-neutral-300">Guest</span>
              <span id="summaryName" class="fw-bold">Guest Name</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom border-secondary small">
              <span class="text-neutral-300">Selected Theme</span>
              <span id="summaryTheme" class="fw-bold"><?php echo htmlspecialchars($selectedTheme); ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom border-secondary small">
              <span class="text-neutral-300">Seats Requested</span>
              <span id="summarySeats" class="fw-bold">2 Seats</span>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-3 mt-2">
              <span class="text-uppercase small text-neutral-300">Estimated Total</span>
              <span id="summaryTotal" class="fs-4 font-serif fw-bold">1300 EGP</span>
            </div>

            <div class="mt-4 pt-3 border-top border-secondary small text-neutral-300">
              <i class="bi bi-info-circle me-1 text-white"></i>
              Payment is collected at the table. Reservations are stored in MySQL with initial status <strong>Pending</strong>.
            </div>
          </div>
        </div>
      </div>

    <?php } ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
