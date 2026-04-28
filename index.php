<?php
// ============================================================
// index.php — Login Page
// ============================================================
session_start();
define('BASE_URL', '/');

require_once 'includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $email_safe = mysqli_real_escape_string($conn, $email);
        $result = mysqli_query($conn, "SELECT * FROM user WHERE emailid = '$email_safe'");

        if ($result && mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_email'] = $user['emailid'];
                // Mark admin
                $_SESSION['is_admin']   = ($user['emailid'] === 'admin@railway.com');
                header('Location: home.php');
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login to RailBook Pro — Book and manage train tickets easily.">
  <title>Login | RailBook Pro</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-hero">
  <div class="login-card fade-in">

    <!-- Logo -->
    <div class="login-logo">🚄</div>
    <h1 style="text-align:center; font-size:1.6rem; font-weight:800; margin-bottom: 0.3rem;">RailBook Pro</h1>
    <p style="text-align:center; color:var(--text-muted); font-size:0.9rem; margin-bottom:1.8rem;">Sign in to manage your train journeys</p>

    <!-- Error -->
    <?php if ($error): ?>
      <div class="alert-custom alert-error">
        <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
      <div class="alert-custom alert-success">
        <i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($_GET['success']) ?>
      </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" action="index.php" id="loginForm">
      <div class="mb-3">
        <label class="form-label-custom" for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control-custom"
               placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>

      <div class="mb-4">
        <label class="form-label-custom" for="password">Password</label>
        <div style="position:relative;">
          <input type="password" id="password" name="password" class="form-control-custom"
                 placeholder="Enter your password" required style="padding-right:3rem;">
          <button type="button" id="togglePass" style="position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:1rem;">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-primary-custom w-100" id="loginBtn">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
      </button>
    </form>

    <hr class="section-divider">

    <p style="text-align:center; font-size:0.88rem; color:var(--text-muted); margin:0;">
      Don't have an account?
      <a href="register.php" style="color:var(--accent-light); text-decoration:none; font-weight:600;">Create Account</a>
    </p>

    <!-- Demo credentials -->
    <div class="mt-3 p-3" style="background:rgba(59,130,246,0.06);border:1px solid rgba(59,130,246,0.15);border-radius:8px; font-size:0.8rem; color:var(--text-muted);">
      <strong style="color:var(--text-secondary);">Demo Credentials:</strong><br>
      User: <span style="color:var(--electric);">demo@railway.com</span> / <span style="color:var(--electric);">demo123</span><br>
      Admin: <span style="color:var(--electric);">admin@railway.com</span> / <span style="color:var(--electric);">admin123</span>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
  // Toggle password visibility
  document.getElementById('togglePass').addEventListener('click', function() {
    const pwd = document.getElementById('password');
    const ico = document.getElementById('eyeIcon');
    if (pwd.type === 'password') {
      pwd.type = 'text';
      ico.className = 'bi bi-eye-slash';
    } else {
      pwd.type = 'password';
      ico.className = 'bi bi-eye';
    }
  });
</script>
</body>
</html>
