<?php
// ============================================================
// admin/dashboard.php — Admin Dashboard
// ============================================================
session_start();
define('BASE_URL', '../');

require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();

// ── Stats ────────────────────────────────────────────────────
$totalUsers  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM user"))[0];
$totalTrains = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM train"))[0];
$totalBookings = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM resv"))[0];
$totalCancelled = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM resv WHERE status='CANCELLED'"))[0];
$totalRevenue = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(tfare),0) FROM resv WHERE status='CONFIRMED'"))[0];

// ── Recent Bookings ──────────────────────────────────────────
$recentBookings = mysqli_query($conn,
    "SELECT r.*, u.emailid, t.tname FROM resv r
     JOIN user u  ON r.id = u.id
     JOIN train t ON r.trainno = t.trainno
     ORDER BY r.doj DESC LIMIT 10");

$pageTitle = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="container py-4">

  <!-- Header -->
  <div class="page-header d-flex justify-content-between align-items-center fade-in">
    <div>
      <h1 class="page-title">⚙️ Admin Dashboard</h1>
      <p class="page-subtitle">System overview and management</p>
    </div>
    <div class="d-flex gap-2">
      <a href="manage_trains.php" class="btn-primary-custom text-decoration-none">
        <i class="bi bi-train-front me-1"></i>Manage Trains
      </a>
      <a href="manage_users.php" class="btn-outline-custom text-decoration-none">
        <i class="bi bi-people me-1"></i>Manage Users
      </a>
    </div>
  </div>

  <!-- Stats Row -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3 fade-in fade-in-1">
      <div class="stat-card">
        <div class="stat-icon stat-icon-blue">👥</div>
        <div>
          <div class="stat-value"><?= $totalUsers ?></div>
          <div class="stat-label">Total Users</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in fade-in-2">
      <div class="stat-card">
        <div class="stat-icon stat-icon-green">🚄</div>
        <div>
          <div class="stat-value"><?= $totalTrains ?></div>
          <div class="stat-label">Total Trains</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in fade-in-3">
      <div class="stat-card">
        <div class="stat-icon stat-icon-amber">🎫</div>
        <div>
          <div class="stat-value"><?= $totalBookings ?></div>
          <div class="stat-label">Total Bookings</div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3 fade-in fade-in-4">
      <div class="stat-card">
        <div class="stat-icon stat-icon-red">❌</div>
        <div>
          <div class="stat-value"><?= $totalCancelled ?></div>
          <div class="stat-label">Cancellations</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Revenue Banner -->
  <div class="glass-card p-4 mb-4 fade-in" style="background:linear-gradient(135deg,rgba(16,185,129,0.12),rgba(5,150,105,0.06));border-color:rgba(16,185,129,0.25);">
    <div class="d-flex align-items-center gap-3">
      <div style="font-size:2rem;">💰</div>
      <div>
        <div style="font-size:0.8rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;">Total Revenue (Confirmed)</div>
        <div style="font-size:2.2rem;font-weight:800;color:#34d399;">₹<?= number_format($totalRevenue, 2) ?></div>
      </div>
    </div>
  </div>

  <!-- Recent Bookings Table -->
  <div class="glass-card fade-in fade-in-2">
    <div class="p-4" style="border-bottom:1px solid var(--border-glass);">
      <h5 style="font-weight:700;margin:0;">Recent Bookings</h5>
    </div>
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>PNR</th><th>User</th><th>Train</th><th>Route</th>
            <th>Date</th><th>Class</th><th>Seats</th><th>Fare</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($recentBookings) > 0): ?>
            <?php while ($b = mysqli_fetch_assoc($recentBookings)): ?>
            <tr>
              <td class="font-mono" style="font-size:0.78rem;color:var(--accent-light);"><?= htmlspecialchars($b['pnr']) ?></td>
              <td style="font-size:0.85rem;"><?= htmlspecialchars($b['emailid']) ?></td>
              <td>
                <div style="font-weight:600;font-size:0.85rem;"><?= htmlspecialchars($b['tname']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-muted);">#<?= htmlspecialchars($b['trainno']) ?></div>
              </td>
              <td style="font-size:0.82rem;"><?= htmlspecialchars($b['sp']) ?> → <?= htmlspecialchars($b['dp']) ?></td>
              <td style="font-size:0.82rem;"><?= formatDate($b['doj']) ?></td>
              <td><span style="color:var(--accent-light);font-size:0.82rem;"><?= htmlspecialchars($b['class']) ?></span></td>
              <td style="text-align:center;"><?= (int)$b['nos'] ?></td>
              <td style="font-weight:700;color:var(--electric);">₹<?= number_format($b['tfare'], 0) ?></td>
              <td><?= statusBadge($b['status']) ?></td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="9" style="text-align:center;color:var(--text-muted);padding:3rem;">No bookings found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
