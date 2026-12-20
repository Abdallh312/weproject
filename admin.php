<?php
/**
 * admin.php — Admin View for Managing Reservations (Simple PHP + MySQL CRUD)
 * ---------------------------------------------------------------------------
 * Displays all reservations stored in MySQL and lets the organizer:
 * - Confirm a reservation (UPDATE status = 'Confirmed')
 * - Cancel a reservation  (UPDATE status = 'Cancelled')
 * - Delete a reservation  (DELETE FROM reservations)
 * - Search & filter rows live via JavaScript
 * ---------------------------------------------------------------------------
 */

require_once 'config/db.php';

$pageTitle = 'Admin Reservations — NOIR TABLE';
$currentPage = 'admin';

$feedbackMsg = '';

// Handle simple POST actions (Confirm, Cancel, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $db_error === null) {
    $action = $_POST['action'] ?? '';
    $reservationId = (int)($_POST['id'] ?? 0);

    if ($reservationId > 0) {
        if ($action === 'confirm' || $action === 'cancel') {
            $newStatus = $action === 'confirm' ? 'Confirmed' : 'Cancelled';
            $stmt = $conn->prepare("UPDATE reservations SET status = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('si', $newStatus, $reservationId);
                $stmt->execute();
                $stmt->close();
                $feedbackMsg = 'Reservation #NT-' . str_pad((string)$reservationId, 4, '0', STR_PAD_LEFT) . ' updated to ' . $newStatus . '.';
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $reservationId);
                $stmt->execute();
                $stmt->close();
                $feedbackMsg = 'Reservation #NT-' . str_pad((string)$reservationId, 4, '0', STR_PAD_LEFT) . ' was deleted.';
            }
        }
    }
}

// Fetch all reservations from MySQL
$reservations = [];
$totalSeats = 0;
$confirmedCount = 0;
$pendingCount = 0;

if ($db_error === null) {
    $result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC, id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
            if ($row['status'] !== 'Cancelled') {
                $totalSeats += (int)$row['seats'];
            }
            if ($row['status'] === 'Confirmed') {
                $confirmedCount++;
            } elseif ($row['status'] === 'Pending') {
                $pendingCount++;
            }
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5 border-bottom border-2 border-black bg-white">
  <div class="container">
    <div class="bw-flex-row">
      <div>
        <span class="text-xs uppercase tracking-widest fw-bold text-secondary">
          <i class="bi bi-sliders me-1"></i> Host Management Console
        </span>
        <h1 class="font-serif display-5 fw-bold mt-1 mb-1">Reservations Admin View</h1>
        <p class="text-secondary mb-0">
          Read, update status, and delete seat reservations stored in the MySQL <code>reservations</code> table.
        </p>
      </div>
      <a href="reserve.php" class="btn btn-bw-solid px-4 py-2">
        <i class="bi bi-plus-lg me-1"></i> Add Reservation
      </a>
    </div>
  </div>
</section>

<section class="py-5 bg-neutral-50">
  <div class="container">

    <?php if ($db_error !== null): ?>
      <div class="alert border-2 border-black bg-white rounded-0 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Database Not Connected:</strong> <?= e($db_error) ?>.
        Start MySQL in XAMPP and import <code>database/schema.sql</code> to manage live reservations.
      </div>
    <?php endif; ?>

    <?php if ($feedbackMsg !== ''): ?>
      <div class="alert border-2 border-black bg-black text-white rounded-0 mb-4 d-flex justify-content-between align-items-center" role="alert">
        <span><i class="bi bi-check2-circle me-2"></i> <?= e($feedbackMsg) ?></span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- KPI Summary Row (Tailwind Utility Cards) -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
        <div class="bg-white border-2 border-black p-4">
          <div class="text-xs uppercase tracking-wider text-secondary fw-bold">
            <i class="bi bi-list-ul me-1"></i> Bookings
          </div>
          <div class="fs-2 font-serif fw-bold mt-1"><?= count($reservations) ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="bg-white border-2 border-black p-4">
          <div class="text-xs uppercase tracking-wider text-secondary fw-bold">
            <i class="bi bi-people me-1"></i> Active Seats
          </div>
          <div class="fs-2 font-serif fw-bold mt-1"><?= (int)$totalSeats ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="bg-black text-white border-2 border-black p-4">
          <div class="text-xs uppercase tracking-wider text-neutral-300 fw-bold">
            <i class="bi bi-check2-square me-1"></i> Confirmed
          </div>
          <div class="fs-2 font-serif fw-bold mt-1"><?= (int)$confirmedCount ?></div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="bg-white border-2 border-black p-4">
          <div class="text-xs uppercase tracking-wider text-secondary fw-bold">
            <i class="bi bi-hourglass-split me-1"></i> Pending
          </div>
          <div class="fs-2 font-serif fw-bold mt-1"><?= (int)$pendingCount ?></div>
        </div>
      </div>
    </div>

    <!-- Search & Filter Bar (Handled by JS in assets/js/main.js) -->
    <div class="bg-white border-2 border-black p-3 mb-4">
      <div class="row g-3 align-items-center">
        <div class="col-md-7">
          <div class="input-group">
            <span class="input-group-text bg-black text-white border-2 border-black rounded-0">
              <i class="bi bi-search"></i>
            </span>
            <input
              type="text"
              id="adminSearchInput"
              class="form-control bw-input"
              placeholder="Search guest name, email, phone, or menu theme..."
            >
          </div>
        </div>
        <div class="col-md-5">
          <select id="adminStatusFilter" class="form-select bw-input" aria-label="Filter by reservation status">
            <option value="all">All Statuses</option>
            <option value="Pending">Pending Only</option>
            <option value="Confirmed">Confirmed Only</option>
            <option value="Cancelled">Cancelled Only</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Bootstrap Responsive Table -->
    <div class="bw-shadow-box bg-white">
      <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
          <thead class="bg-black text-white">
            <tr class="text-uppercase small">
              <th class="py-3 px-3">Ref</th>
              <th class="py-3 px-3">Guest Details</th>
              <th class="py-3 px-3">Dinner Theme</th>
              <th class="py-3 px-3 text-center">Seats</th>
              <th class="py-3 px-3">Notes</th>
              <th class="py-3 px-3">Status</th>
              <th class="py-3 px-3 text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($reservations)): ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-secondary">
                  <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                  No reservations found yet. <a href="reserve.php" class="text-black fw-bold">Create the first booking</a>.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($reservations as $row): ?>
                <?php
                  $statusClass = 'badge-bw-pending';
                  if ($row['status'] === 'Confirmed') {
                      $statusClass = 'badge-bw-confirmed';
                  } elseif ($row['status'] === 'Cancelled') {
                      $statusClass = 'badge-bw-cancelled';
                  }
                ?>
                <tr class="reservation-row" data-status="<?= e($row['status']) ?>">
                  <td class="px-3 fw-bold small">
                    #NT-<?= str_pad((string)$row['id'], 4, '0', STR_PAD_LEFT) ?>
                  </td>
                  <td class="px-3">
                    <div class="fw-bold"><?= e($row['guest_name']) ?></div>
                    <div class="small text-secondary">
                      <i class="bi bi-envelope me-1"></i><?= e($row['guest_email']) ?>
                    </div>
                    <div class="small text-secondary">
                      <i class="bi bi-telephone me-1"></i><?= e($row['guest_phone']) ?>
                    </div>
                  </td>
                  <td class="px-3 fw-semibold small"><?= e($row['dinner_theme']) ?></td>
                  <td class="px-3 text-center fw-bold"><?= (int)$row['seats'] ?></td>
                  <td class="px-3 small text-secondary">
                    <?= $row['dietary_notes'] !== '' ? e($row['dietary_notes']) : '—' ?>
                  </td>
                  <td class="px-3">
                    <span class="badge rounded-0 px-2 py-1 <?= $statusClass ?>">
                      <?= e($row['status']) ?>
                    </span>
                  </td>
                  <td class="px-3 text-end">
                    <div class="d-inline-flex gap-1">
                      <?php if ($row['status'] !== 'Confirmed'): ?>
                        <form method="POST" action="admin.php" class="d-inline">
                          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                          <input type="hidden" name="action" value="confirm">
                          <button type="submit" class="btn btn-bw-solid btn-sm" title="Confirm reservation">
                            <i class="bi bi-check-lg"></i>
                          </button>
                        </form>
                      <?php endif; ?>

                      <?php if ($row['status'] !== 'Cancelled'): ?>
                        <form method="POST" action="admin.php" class="d-inline">
                          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                          <input type="hidden" name="action" value="cancel">
                          <button type="submit" class="btn btn-bw-outline btn-sm" title="Cancel reservation">
                            <i class="bi bi-x-lg"></i>
                          </button>
                        </form>
                      <?php endif; ?>

                      <form
                        method="POST"
                        action="admin.php"
                        class="d-inline"
                        onsubmit="return confirm('Delete this reservation permanently?');"
                      >
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="btn btn-bw-outline btn-sm" title="Delete reservation">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
