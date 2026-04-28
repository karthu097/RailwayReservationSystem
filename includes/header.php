<?php
// ============================================================
// Shared Header Include
// ============================================================
if (session_status() === PHP_SESSION_NONE) session_start();
if (!defined('BASE_URL')) define('BASE_URL', '/');
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Railway Reservation System - Book, manage, and cancel train tickets online.">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>RailBook Pro</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<?php if ($currentPage !== 'index.php' && $currentPage !== 'register.php' && $currentPage !== 'login.php'): ?>
<!-- ── Navbar ──────────────────────────────────────────────── -->
<nav class="navbar-custom">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between w-100">

      <a href="<?= BASE_URL ?>home.php" class="navbar-brand text-decoration-none">
        <div class="brand-icon">🚄</div>
        RailBook Pro
      </a>

      <div class="d-flex align-items-center gap-1">
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="<?= BASE_URL ?>home.php"       class="nav-link <?= $currentPage === 'home.php'       ? 'active' : '' ?>">
            <i class="bi bi-house-door me-1"></i>Home
          </a>
          <a href="<?= BASE_URL ?>search.php"     class="nav-link <?= $currentPage === 'search.php'     ? 'active' : '' ?>">
            <i class="bi bi-search me-1"></i>Search
          </a>
          <a href="<?= BASE_URL ?>my_tickets.php" class="nav-link <?= $currentPage === 'my_tickets.php' ? 'active' : '' ?>">
            <i class="bi bi-ticket-perforated me-1"></i>My Tickets
          </a>
          <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
          <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-link <?= strpos($currentPage, 'dashboard') !== false ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-1"></i>Admin
          </a>
          <?php endif; ?>
          <div class="d-flex align-items-center gap-2 ms-2 ps-2" style="border-left: 1px solid rgba(99,179,237,0.15);">
            <span style="font-size:0.82rem; color: var(--text-muted);">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>
            </span>
            <a href="<?= BASE_URL ?>logout.php" class="btn-outline-custom text-decoration-none" style="padding:0.35rem 0.9rem; font-size:0.8rem;">
              <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
          </div>
        <?php else: ?>
          <a href="<?= BASE_URL ?>index.php" class="btn-primary-custom text-decoration-none" style="padding:0.45rem 1.1rem;">
            <i class="bi bi-box-arrow-in-right me-1"></i>Login
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>
