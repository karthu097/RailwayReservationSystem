<?php
// ============================================================
// admin/manage_trains.php — Add / Delete Trains
// ============================================================
session_start();
define('BASE_URL', '../');

require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();

$error   = '';
$success = '';

// ── Add Train ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $trainno = clean($_POST['trainno'] ?? '', $conn);
    $tname   = clean($_POST['tname']   ?? '', $conn);
    $sp      = clean($_POST['sp']      ?? '', $conn);
    $dp      = clean($_POST['dp']      ?? '', $conn);
    $st      = clean($_POST['st']      ?? '', $conn);
    $dt      = clean($_POST['dt']      ?? '', $conn);

    if (empty($trainno) || empty($tname) || empty($sp) || empty($dp) || empty($st) || empty($dt)) {
        $error = 'All fields are required to add a train.';
    } else {
        $check = mysqli_query($conn, "SELECT trainno FROM train WHERE trainno='$trainno'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Train number $trainno already exists.";
        } else {
            $sql = "INSERT INTO train (trainno, tname, sp, dp, st, dt)
                    VALUES ('$trainno', '$tname', '$sp', '$dp', '$st', '$dt')";
            if (mysqli_query($conn, $sql)) {
                $success = "Train '$tname' added successfully!";
            } else {
                $error = 'Failed to add train: ' . mysqli_error($conn);
            }
        }
    }
}

// ── Delete Train ─────────────────────────────────────────────
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $tno = clean($_GET['delete'], $conn);
    if (mysqli_query($conn, "DELETE FROM train WHERE trainno='$tno'")) {
        $success = "Train #$tno deleted successfully.";
    } else {
        $error = 'Cannot delete train (may have existing bookings).';
    }
}

// Load stations for dropdowns
$stationsResult = mysqli_query($conn, "SELECT sname FROM station ORDER BY sname");
$stations = [];
while ($s = mysqli_fetch_assoc($stationsResult)) $stations[] = $s['sname'];

// Fetch all trains
$trains = mysqli_query($conn, "SELECT * FROM train ORDER BY trainno");

$pageTitle = 'Manage Trains';
include '../includes/header.php';
?>

<div class="container py-4">

  <!-- Header -->
  <div class="page-header d-flex justify-content-between align-items-center fade-in">
    <div>
      <h1 class="page-title">🚄 Manage Trains</h1>
      <p class="page-subtitle">Add or remove trains from the system</p>
    </div>
    <a href="dashboard.php" class="btn-outline-custom text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>Dashboard
    </a>
  </div>

  <!-- Alerts -->
  <?php if ($error):   ?><div class="alert-custom alert-error fade-in"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert-custom alert-success fade-in"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <!-- Add Train Form -->
  <div class="glass-card p-4 mb-4 fade-in fade-in-1">
    <h5 style="font-weight:700; margin-bottom:1.5rem;">Add New Train</h5>
    <form method="POST" action="manage_trains.php">
      <input type="hidden" name="action" value="add">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label-custom">Train Number</label>
          <input type="text" name="trainno" class="form-control-custom" placeholder="e.g. 12311" required maxlength="10">
        </div>
        <div class="col-md-5">
          <label class="form-label-custom">Train Name</label>
          <input type="text" name="tname" class="form-control-custom" placeholder="e.g. Rajdhani Express" required maxlength="100">
        </div>
        <div class="col-md-2">
          <label class="form-label-custom">Departure Time</label>
          <input type="time" name="st" class="form-control-custom" required>
        </div>
        <div class="col-md-2">
          <label class="form-label-custom">Arrival Time</label>
          <input type="time" name="dt" class="form-control-custom" required>
        </div>
        <div class="col-md-4">
          <label class="form-label-custom">Source Station</label>
          <select name="sp" class="form-select-custom" required>
            <option value="">Select source</option>
            <?php foreach ($stations as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label-custom">Destination Station</label>
          <select name="dp" class="form-select-custom" required>
            <option value="">Select destination</option>
            <?php foreach ($stations as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button type="submit" class="btn-primary-custom w-100">
            <i class="bi bi-plus-circle me-2"></i>Add Train
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Trains Table -->
  <div class="glass-card fade-in fade-in-2">
    <div class="p-4" style="border-bottom:1px solid var(--border-glass)">
      <h5 style="font-weight:700;margin:0;">All Trains (<?= mysqli_num_rows($trains) ?>)</h5>
    </div>
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr><th>Train No.</th><th>Name</th><th>From</th><th>To</th><th>Departure</th><th>Arrival</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($trains) > 0): ?>
            <?php while ($t = mysqli_fetch_assoc($trains)): ?>
            <tr>
              <td class="font-mono" style="color:var(--electric);font-weight:700;"><?= htmlspecialchars($t['trainno']) ?></td>
              <td style="font-weight:600;">🚄 <?= htmlspecialchars($t['tname']) ?></td>
              <td><?= htmlspecialchars($t['sp']) ?></td>
              <td><?= htmlspecialchars($t['dp']) ?></td>
              <td style="color:var(--accent-light);"><?= formatTime($t['st']) ?></td>
              <td style="color:var(--success);"><?= formatTime($t['dt']) ?></td>
              <td>
                <a href="manage_trains.php?delete=<?= urlencode($t['trainno']) ?>"
                   class="btn-danger-custom text-decoration-none btn-delete-train">
                  <i class="bi bi-trash me-1"></i>Delete
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:3rem;">No trains found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
