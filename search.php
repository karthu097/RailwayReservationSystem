<?php
// ============================================================
// search.php — Train Search Page
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

// Load stations
$stationsResult = mysqli_query($conn, "SELECT sname FROM station ORDER BY sname");
$stations = [];
while ($s = mysqli_fetch_assoc($stationsResult)) {
    $stations[] = $s['sname'];
}

$trains  = null;
$searched = false;
$sp = $dp = $doj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sp  = clean($_POST['sp']  ?? '', $conn);
    $dp  = clean($_POST['dp']  ?? '', $conn);
    $doj = clean($_POST['doj'] ?? '', $conn);

    if ($sp && $dp && $doj) {
        $searched = true;
        $trains = mysqli_query($conn,
            "SELECT * FROM train WHERE sp = '$sp' AND dp = '$dp'
             ORDER BY st ASC");
    }
}

$pageTitle = 'Search Trains';
include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Page Header -->
  <div class="page-header fade-in">
    <h1 class="page-title">🔍 Search Trains</h1>
    <p class="page-subtitle">Find available trains between stations</p>
  </div>

  <!-- Search Form -->
  <div class="glass-card p-4 mb-4 fade-in fade-in-1">
    <form method="POST" action="search.php">
      <div class="row g-3 align-items-end">

        <div class="col-md-3">
          <label class="form-label-custom" for="sp">From Station</label>
          <select id="sp" name="sp" class="form-select-custom" required>
            <option value="">Select origin</option>
            <?php foreach ($stations as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>" <?= ($sp === $s ? 'selected' : '') ?>>
                <?= htmlspecialchars($s) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Swap Icon -->
        <div class="col-md-1 text-center d-none d-md-block" style="padding-bottom:0.2rem;">
          <div style="font-size:1.4rem; color:var(--accent-light); margin-top:1.5rem;">⇆</div>
        </div>

        <div class="col-md-3">
          <label class="form-label-custom" for="dp">To Station</label>
          <select id="dp" name="dp" class="form-select-custom" required>
            <option value="">Select destination</option>
            <?php foreach ($stations as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>" <?= ($dp === $s ? 'selected' : '') ?>>
                <?= htmlspecialchars($s) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label-custom" for="doj">Date of Journey</label>
          <input type="date" id="doj" name="doj" class="form-control-custom" required
                 min="<?= date('Y-m-d') ?>"
                 value="<?= htmlspecialchars($doj) ?>">
        </div>

        <div class="col-md-2">
          <button type="submit" class="btn-primary-custom w-100" id="searchBtn">
            <i class="bi bi-search me-2"></i>Search
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Results -->
  <?php if ($searched): ?>
    <?php if ($trains && mysqli_num_rows($trains) > 0): ?>
      <p class="results-count fade-in">
        <i class="bi bi-train-front me-1"></i>
        Found <strong><?= mysqli_num_rows($trains) ?> train(s)</strong>
        from <strong><?= htmlspecialchars($sp) ?></strong> to <strong><?= htmlspecialchars($dp) ?></strong>
        on <strong><?= formatDate($doj) ?></strong>
      </p>

      <div class="glass-card fade-in fade-in-2">
        <div class="table-responsive">
          <table class="table-custom">
            <thead>
              <tr>
                <th>Train No.</th>
                <th>Train Name</th>
                <th>From</th>
                <th>To</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($t = mysqli_fetch_assoc($trains)): ?>
              <tr>
                <td>
                  <span class="font-mono" style="color:var(--electric); font-weight:700; font-size:0.9rem;"><?= htmlspecialchars($t['trainno']) ?></span>
                </td>
                <td>
                  <div style="font-weight:600;">🚄 <?= htmlspecialchars($t['tname']) ?></div>
                </td>
                <td><?= htmlspecialchars($t['sp']) ?></td>
                <td><?= htmlspecialchars($t['dp']) ?></td>
                <td>
                  <span style="color:var(--accent-light); font-weight:600;"><?= formatTime($t['st']) ?></span>
                </td>
                <td>
                  <span style="color:var(--success); font-weight:600;"><?= formatTime($t['dt']) ?></span>
                </td>
                <td>
                  <a href="book.php?trainno=<?= urlencode($t['trainno']) ?>&sp=<?= urlencode($t['sp']) ?>&dp=<?= urlencode($t['dp']) ?>&doj=<?= urlencode($doj) ?>"
                     class="btn-primary-custom text-decoration-none" style="padding:0.4rem 1rem; font-size:0.82rem;">
                    <i class="bi bi-ticket-perforated me-1"></i>Book Now
                  </a>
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
          <div class="empty-icon">🚫</div>
          <h5>No Trains Available</h5>
          <p>No trains found from <strong><?= htmlspecialchars($sp) ?></strong> to <strong><?= htmlspecialchars($dp) ?></strong> on this date.<br>Try a different route or date.</p>
        </div>
      </div>
    <?php endif; ?>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
