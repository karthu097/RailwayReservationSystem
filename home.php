<?php
// ============================================================
// home.php — User Dashboard / Home
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

$userId = $_SESSION['user_id'];

// Stats for this user
$totalBookings = 0;
$confirmed     = 0;
$cancelled     = 0;

$r = mysqli_query($conn, "SELECT status, COUNT(*) as cnt FROM resv WHERE id = $userId GROUP BY status");
while ($row = mysqli_fetch_assoc($r)) {
    $totalBookings += $row['cnt'];
    if ($row['status'] === 'CONFIRMED')  $confirmed  = $row['cnt'];
    if ($row['status'] === 'CANCELLED')  $cancelled  = $row['cnt'];
}

// Recent bookings
$recent = mysqli_query($conn,
    "SELECT r.*, t.tname FROM resv r
     JOIN train t ON r.trainno = t.trainno
     WHERE r.id = $userId
     ORDER BY r.doj DESC LIMIT 3");

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Welcome Banner -->
  <div class="glass-card p-4 mb-4 fade-in" style="background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(110,231,247,0.08)); border-color: rgba(59,130,246,0.3);">
    <div class="d-flex align-items-center gap-3">
      <div style="font-size:2.5rem;">👋</div>
      <div>
        <h1 class="page-title mb-1">Welcome back!</h1>
        <p class="page-subtitle mb-0">
          Logged in as <strong style="color:var(--accent-light);"><?= htmlspecialchars($_SESSION['user_email']) ?></strong>
          <?php if (isAdmin()): ?>
            <span class="status-badge badge-confirmed ms-2">Admin</span>
          <?php endif; ?>
        </p>
      </div>
    </div>
  </div>

  <!-- Stats Row -->
  <div class="row g-3 mb-4">
    <div class="col-md-4 fade-in fade-in-1">
      <div class="stat-card">
        <div class="stat-icon stat-icon-blue">🎫</div>
        <div>
          <div class="stat-value"><?= $totalBookings ?></div>
          <div class="stat-label">Total Bookings</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 fade-in fade-in-2">
      <div class="stat-card">
        <div class="stat-icon stat-icon-green">✅</div>
        <div>
          <div class="stat-value"><?= $confirmed ?></div>
          <div class="stat-label">Confirmed</div>
        </div>
      </div>
    </div>
    <div class="col-md-4 fade-in fade-in-3">
      <div class="stat-card">
        <div class="stat-icon stat-icon-red">❌</div>
        <div>
          <div class="stat-value"><?= $cancelled ?></div>
          <div class="stat-label">Cancelled</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row g-3 mb-4">
    <div class="col-md-6 fade-in fade-in-2">
      <div class="glass-card p-4 text-center h-100" style="cursor:pointer;" onclick="location.href='search.php'">
        <div style="font-size:2.5rem; margin-bottom:0.75rem;">🔍</div>
        <h5 style="font-weight:700; margin-bottom:0.4rem;">Search Trains</h5>
        <p style="color:var(--text-muted); font-size:0.88rem; margin:0;">Find trains between any two stations</p>
      </div>
    </div>
    <div class="col-md-6 fade-in fade-in-3">
      <div class="glass-card p-4 text-center h-100" style="cursor:pointer;" onclick="location.href='my_tickets.php'">
        <div style="font-size:2.5rem; margin-bottom:0.75rem;">🎟️</div>
        <h5 style="font-weight:700; margin-bottom:0.4rem;">My Tickets</h5>
        <p style="color:var(--text-muted); font-size:0.88rem; margin:0;">View and manage your bookings</p>
      </div>
    </div>
  </div>

  <!-- Recent Bookings -->
  <?php if (mysqli_num_rows($recent) > 0): ?>
  <div class="glass-card p-4 fade-in fade-in-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 style="font-weight:700; margin:0;">Recent Bookings</h5>
      <a href="my_tickets.php" style="font-size:0.85rem; color:var(--accent-light); text-decoration:none;">
        View All <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <div class="table-responsive">
      <table class="table-custom w-100">
        <thead>
          <tr>
            <th>PNR</th><th>Train</th><th>Route</th><th>Date</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($recent)): ?>
          <tr>
            <td class="font-mono" style="font-size:0.8rem; color:var(--accent-light);"><?= htmlspecialchars($row['pnr']) ?></td>
            <td>
              <div style="font-weight:600;"><?= htmlspecialchars($row['tname']) ?></div>
              <div style="font-size:0.78rem; color:var(--text-muted);">#<?= htmlspecialchars($row['trainno']) ?></div>
            </td>
            <td>
              <div class="route-visual">
                <span style="font-size:0.82rem;"><?= htmlspecialchars($row['sp']) ?></span>
                <div class="route-line"></div>
                <span style="font-size:0.82rem;"><?= htmlspecialchars($row['dp']) ?></span>
              </div>
            </td>
            <td style="font-size:0.85rem;"><?= formatDate($row['doj']) ?></td>
            <td><?= statusBadge($row['status']) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php else: ?>
  <div class="glass-card fade-in fade-in-4">
    <div class="empty-state">
      <div class="empty-icon">🎫</div>
      <h5>No bookings yet</h5>
      <p>Start by searching for a train and booking your first ticket.</p>
      <a href="search.php" class="btn-primary-custom text-decoration-none">Search Trains</a>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
