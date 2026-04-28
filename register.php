<?php
// ============================================================
// register.php — User Registration
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');
    $mobile   = trim($_POST['mobile']   ?? '');
    $dob      = trim($_POST['dob']      ?? '');

    if (empty($email) || empty($password) || empty($mobile) || empty($dob)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT id FROM user WHERE emailid = '$email_safe'");

        if (mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered.';
        } else {
            $hashed   = password_hash($password, PASSWORD_BCRYPT);
            $mob_safe = mysqli_real_escape_string($conn, $mobile);
            $dob_safe = mysqli_real_escape_string($conn, $dob);

            $sql = "INSERT INTO user (emailid, password, mobileno, dob)
                    VALUES ('$email_safe', '$hashed', '$mob_safe', '$dob_safe')";

            if (mysqli_query($conn, $sql)) {
                header('Location: index.php?success=Account+created+successfully!+Please+log+in.');
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Create your RailBook Pro account to start booking train tickets.">
  <title>Register | RailBook Pro</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-hero">
  <div class="login-card fade-in" style="max-width:480px;">

    <div class="login-logo">✍️</div>
    <h1 style="text-align:center;font-size:1.5rem;font-weight:800;margin-bottom:0.3rem;">Create Account</h1>
    <p style="text-align:center;color:var(--text-muted);font-size:0.88rem;margin-bottom:1.8rem;">Join RailBook Pro and start your journey</p>

    <?php if ($error): ?>
      <div class="alert-custom alert-error">
        <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label-custom" for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-control-custom"
                 placeholder="you@example.com" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="col-12">
          <label class="form-label-custom" for="mobile">Mobile Number</label>
          <input type="tel" id="mobile" name="mobile" class="form-control-custom"
                 placeholder="10-digit mobile number" pattern="[0-9]{10}" required
                 value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>">
        </div>

        <div class="col-12">
          <label class="form-label-custom" for="dob">Date of Birth</label>
          <input type="date" id="dob" name="dob" class="form-control-custom"
                 required max="<?= date('Y-m-d', strtotime('-5 years')) ?>"
                 value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>">
        </div>

        <div class="col-12">
          <label class="form-label-custom" for="reg_password">Password</label>
          <input type="password" id="reg_password" name="password" class="form-control-custom"
                 placeholder="Minimum 6 characters" required minlength="6">
        </div>

        <div class="col-12">
          <label class="form-label-custom" for="confirm">Confirm Password</label>
          <input type="password" id="confirm" name="confirm" class="form-control-custom"
                 placeholder="Repeat your password" required>
        </div>

        <div class="col-12 mt-2">
          <button type="submit" class="btn-primary-custom w-100">
            <i class="bi bi-person-plus me-2"></i>Create Account
          </button>
        </div>
      </div>
    </form>

    <hr class="section-divider">
    <p style="text-align:center;font-size:0.88rem;color:var(--text-muted);margin:0;">
      Already have an account?
      <a href="index.php" style="color:var(--accent-light);text-decoration:none;font-weight:600;">Sign In</a>
    </p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
