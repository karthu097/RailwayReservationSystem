<?php
// ============================================================
// book.php — Ticket Booking Page
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
requireLogin();

// Get train details from GET params
$trainno = clean($_GET['trainno'] ?? '', $conn);
$sp      = clean($_GET['sp']      ?? '', $conn);
$dp      = clean($_GET['dp']      ?? '', $conn);
$doj     = clean($_GET['doj']     ?? '', $conn);

if (empty($trainno)) {
    header('Location: search.php?error=Invalid+train+selection');
    exit();
}

// Fetch train info
$trainResult = mysqli_query($conn, "SELECT * FROM train WHERE trainno = '$trainno'");
if (!$trainResult || mysqli_num_rows($trainResult) === 0) {
    header('Location: search.php?error=Train+not+found');
    exit();
}
$train = mysqli_fetch_assoc($trainResult);

$error   = '';
$success = '';

// Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class    = clean($_POST['class']   ?? '', $conn);
    $nos      = (int)($_POST['nos']     ?? 1);
    $doj_book = clean($_POST['doj']     ?? '', $conn);
    $sp_book  = clean($_POST['sp']      ?? '', $conn);
    $dp_book  = clean($_POST['dp']      ?? '', $conn);
    $tn_book  = clean($_POST['trainno'] ?? '', $conn);
    $userid   = $_SESSION['user_id'];

    $validClasses = ['Sleeper', '3AC', '2AC', '1AC'];
    if (!in_array($class, $validClasses)) {
        $error = 'Invalid class selected.';
    } elseif ($nos < 1 || $nos > 6) {
        $error = 'Number of seats must be between 1 and 6.';
    } elseif (empty($doj_book)) {
        $error = 'Date of journey is required.';
    } else {
        $pnr   = generatePNR();
        $fare  = calculateFare($class, $nos);
        $status = 'CONFIRMED';

        $sql = "INSERT INTO resv (pnr, id, trainno, sp, dp, doj, tfare, class, nos, status)
                VALUES ('$pnr', $userid, '$tn_book', '$sp_book', '$dp_book', '$doj_book', $fare, '$class', $nos, '$status')";

        if (mysqli_query($conn, $sql)) {
            header('Location: my_tickets.php?success=Ticket+booked+successfully!+PNR:+' . urlencode($pnr));
            exit();
        } else {
            $error = 'Booking failed: ' . mysqli_error($conn);
        }
    }
}

// Fare rates for JS
$fareRates = ['Sleeper' => 300, '3AC' => 700, '2AC' => 1100, '1AC' => 1800];

$pageTitle = 'Book Ticket';
include 'includes/header.php';
?>

<div class="container py-4">

  <!-- Header -->
  <div class="page-header fade-in">
    <h1 class="page-title">🎫 Book Ticket</h1>
    <p class="page-subtitle">Complete your booking details below</p>
  </div>

  <!-- Train Info Card -->
  <div class="glass-card p-4 mb-4 fade-in fade-in-1" style="border-color:rgba(59,130,246,0.3);">
    <div class="row align-items-center g-3">
      <div class="col-auto">
        <div style="font-size:2.2rem;">🚄</div>
      </div>
      <div class="col">
        <div style="font-size:1.1rem; font-weight:800;"><?= htmlspecialchars($train['tname']) ?></div>
        <div style="font-size:0.82rem; color:var(--text-muted);">Train No: <span style="color:var(--electric); font-family:monospace;"><?= htmlspecialchars($train['trainno']) ?></span></div>
      </div>
      <div class="col-md-5">
        <div class="route-visual">
          <div>
            <div style="font-weight:700;"><?= htmlspecialchars($train['sp']) ?></div>
            <div style="font-size:0.78rem; color:var(--accent-light);"><?= formatTime($train['st']) ?></div>
          </div>
          <div class="route-line" style="flex:1;"></div>
          <div style="text-align:right;">
            <div style="font-weight:700;"><?= htmlspecialchars($train['dp']) ?></div>
            <div style="font-size:0.78rem; color:var(--success);"><?= formatTime($train['dt']) ?></div>
          </div>
        </div>
      </div>
      <div class="col-auto">
        <div style="text-align:right;">
          <div style="font-size:0.78rem; color:var(--text-muted);">Journey Date</div>
          <div style="font-weight:700; color:var(--accent-light);"><?= formatDate($doj) ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Booking Form -->
  <div class="row g-4">
    <div class="col-md-8">
      <div class="glass-card p-4 fade-in fade-in-2">
        <h5 style="font-weight:700; margin-bottom:1.5rem;">Passenger Details</h5>

        <?php if ($error): ?>
          <div class="alert-custom alert-error">
            <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="book.php">
          <input type="hidden" name="trainno" value="<?= htmlspecialchars($train['trainno']) ?>">
          <input type="hidden" name="sp"      value="<?= htmlspecialchars($train['sp']) ?>">
          <input type="hidden" name="dp"      value="<?= htmlspecialchars($train['dp']) ?>">
          <input type="hidden" name="tfare"   id="tfare" value="">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label-custom" for="doj">Date of Journey</label>
              <input type="date" id="doj" name="doj" class="form-control-custom" required
                     min="<?= date('Y-m-d') ?>"
                     value="<?= htmlspecialchars($doj) ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label-custom" for="class">Travel Class</label>
              <select id="class" name="class" class="form-select-custom" required>
                <option value="">Select class</option>
                <option value="Sleeper">Sleeper (SL) — ₹300/seat</option>
                <option value="3AC">Third AC (3A) — ₹700/seat</option>
                <option value="2AC">Second AC (2A) — ₹1,100/seat</option>
                <option value="1AC">First AC (1A) — ₹1,800/seat</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label-custom" for="nos">Number of Seats</label>
              <input type="number" id="nos" name="nos" class="form-control-custom"
                     min="1" max="6" value="1" required>
              <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.3rem;">Maximum 6 seats per booking</div>
            </div>

            <div class="col-md-6">
              <label class="form-label-custom">Total Fare</label>
              <div class="form-control-custom" style="color:var(--electric); font-size:1.3rem; font-weight:800; cursor:default;">
                <span id="fareDisplay">₹0</span>
              </div>
            </div>

            <div class="col-12 mt-2">
              <button type="submit" class="btn-primary-custom" style="padding:0.8rem 2rem; font-size:1rem;" id="bookNowBtn">
                <i class="bi bi-check-circle me-2"></i>Confirm Booking
              </button>
              <a href="search.php" class="btn-outline-custom text-decoration-none ms-2" style="display:inline-block;">
                <i class="bi bi-arrow-left me-1"></i>Back
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Info Sidebar -->
    <div class="col-md-4">
      <div class="glass-card p-4 fade-in fade-in-3">
        <h6 style="font-weight:700; margin-bottom:1rem; color:var(--text-secondary); text-transform:uppercase; font-size:0.78rem; letter-spacing:0.05em;">Class Details</h6>
        <?php foreach ($fareRates as $cls => $rate): ?>
        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid rgba(99,179,237,0.08);">
          <span style="font-size:0.88rem; font-weight:600;"><?= $cls ?></span>
          <span style="font-size:0.88rem; color:var(--accent-light);">₹<?= number_format($rate) ?>/seat</span>
        </div>
        <?php endforeach; ?>

        <div class="mt-3 p-3" style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.2);border-radius:8px; font-size:0.8rem; color:var(--text-muted);">
          <i class="bi bi-shield-check me-1" style="color:var(--success);"></i>
          <strong style="color:var(--success);">Instant Confirmation</strong><br>
          Your ticket will be confirmed immediately upon booking.
        </div>
      </div>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
