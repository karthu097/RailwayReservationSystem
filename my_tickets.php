<?php
// ============================================================
// my_tickets.php — View & Cancel Tickets (Ticket Status)
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Handle cancellation
if (isset($_GET['cancel']) && !empty($_GET['cancel'])) {
    $pnr = clean($_GET['cancel'], $conn);
    // Only cancel if it belongs to this user
    $check = mysqli_query($conn, "SELECT * FROM resv WHERE pnr='$pnr' AND id=$userId AND status='CONFIRMED'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE resv SET status='CANCELLED' WHERE pnr='$pnr' AND id=$userId");
        header('Location: my_tickets.php?success=Ticket+cancelled+successfully.');
        exit();
    } else {
        header('Location: my_tickets.php?error=Unable+to+cancel+this+ticket.');
        exit();
    }
}

// Filter
$filterStatus = clean($_GET['status'] ?? '', $conn);
$where = "WHERE r.id = $userId";
if (in_array($filterStatus, ['CONFIRMED', 'CANCELLED'])) {
    $where .= " AND r.status = '$filterStatus'";
}

// Fetch bookings
$bookings = mysqli_query($conn,
    "SELECT r.*, t.tname, t.st, t.dt FROM resv r
     JOIN train t ON r.trainno = t.trainno
     $where
     ORDER BY r.doj DESC");

$pageTitle = 'My Tickets';
include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Header -->
  <div class="page-header d-flex justify-content-between align-items-center fade-in">
    <div>
      <h1 class="page-title">🎟️ My Tickets</h1>
      <p class="page-subtitle">View and manage your reservations</p>
    </div>
    <a href="search.php" class="btn-primary-custom text-decoration-none">
      <i class="bi bi-plus-circle me-1"></i>Book New Ticket
    </a>
  </div>

  <!-- Alerts -->
  <?php if (isset($_GET['success'])): ?>
    <div class="alert-custom alert-success fade-in">
      <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($_GET['success']) ?>
    </div>
  <?php endif; ?>
  <?php if (isset($_GET['error'])): ?>
    <div class="alert-custom alert-error fade-in">
      <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($_GET['error']) ?>
    </div>
  <?php endif; ?>

  <!-- Filter Tabs -->
  <div class="d-flex gap-2 mb-4 fade-in fade-in-1">
    <a href="my_tickets.php" class="btn-outline-custom text-decoration-none <?= ($filterStatus === '') ? 'active' : '' ?>" style="<?= ($filterStatus === '') ? 'background:rgba(59,130,246,0.15);border-color:var(--accent);color:var(--text-primary);' : '' ?>">
      All
    </a>
    <a href="my_tickets.php?status=CONFIRMED" class="btn-outline-custom text-decoration-none" style="<?= ($filterStatus === 'CONFIRMED') ? 'background:rgba(16,185,129,0.15);border-color:var(--success);color:#34d399;' : '' ?>">
      <i class="bi bi-check-circle me-1"></i>Confirmed
    </a>
    <a href="my_tickets.php?status=CANCELLED" class="btn-outline-custom text-decoration-none" style="<?= ($filterStatus === 'CANCELLED') ? 'background:rgba(239,68,68,0.15);border-color:var(--danger);color:#f87171;' : '' ?>">
      <i class="bi bi-x-circle me-1"></i>Cancelled
    </a>
  </div>

  <!-- Table -->
  <?php if ($bookings && mysqli_num_rows($bookings) > 0): ?>
  <div class="glass-card fade-in fade-in-2">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>PNR</th>
            <th>Train</th>
            <th>Route</th>
            <th>Journey Date</th>
            <th>Class</th>
            <th>Seats</th>
            <th>Fare</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($b = mysqli_fetch_assoc($bookings)): ?>
          <tr>
            <td>
              <span class="font-mono" style="color:var(--accent-light); font-size:0.82rem; font-weight:700;">
                <?= htmlspecialchars($b['pnr']) ?>
              </span>
            </td>
            <td>
              <div style="font-weight:600; font-size:0.9rem;"><?= htmlspecialchars($b['tname']) ?></div>
              <div style="color:var(--text-muted); font-size:0.75rem;">#<?= htmlspecialchars($b['trainno']) ?></div>
            </td>
            <td>
              <div class="route-visual" style="gap:0.5rem;">
                <span style="font-size:0.82rem;"><?= htmlspecialchars($b['sp']) ?></span>
                <div class="route-line" style="min-width:40px;"></div>
                <span style="font-size:0.82rem;"><?= htmlspecialchars($b['dp']) ?></span>
              </div>
            </td>
            <td style="font-size:0.85rem;">
              <div style="font-weight:600;"><?= formatDate($b['doj']) ?></div>
              <div style="font-size:0.75rem; color:var(--text-muted);"><?= formatTime($b['st']) ?> → <?= formatTime($b['dt']) ?></div>
            </td>
            <td>
              <span style="background:rgba(59,130,246,0.1); color:var(--accent-light); padding:0.25rem 0.6rem; border-radius:99px; font-size:0.78rem; font-weight:600;">
                <?= htmlspecialchars($b['class']) ?>
              </span>
            </td>
            <td style="text-align:center; font-weight:600;"><?= (int)$b['nos'] ?></td>
            <td style="font-weight:700; color:var(--electric);">₹<?= number_format($b['tfare'], 2) ?></td>
            <td><?= statusBadge($b['status']) ?></td>
            <td>
              <?php if ($b['status'] === 'CONFIRMED' && strtotime($b['doj']) >= strtotime('today')): ?>
                <a href="my_tickets.php?cancel=<?= urlencode($b['pnr']) ?>"
                   class="btn-danger-custom text-decoration-none btn-cancel-ticket"
                   id="cancel-<?= htmlspecialchars($b['pnr']) ?>">
                  <i class="bi bi-x-circle me-1"></i>Cancel
                </a>
              <?php else: ?>
                <span style="color:var(--text-muted); font-size:0.8rem;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php else: ?>
  <div class="glass-card fade-in fade-in-2">
    <div class="empty-state">
      <div class="empty-icon">🎫</div>
      <h5>No tickets found</h5>
      <p><?= $filterStatus ? "No $filterStatus tickets found." : "You haven't booked any tickets yet." ?></p>
      <a href="search.php" class="btn-primary-custom text-decoration-none">Search & Book Trains</a>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
