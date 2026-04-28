<?php
// ============================================================
// admin/manage_users.php — View & Manage Users
// ============================================================
session_start();
define('BASE_URL', '../');

require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
requireAdmin();

// Delete user
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    // Don't delete the admin user
    $check = mysqli_query($conn, "SELECT emailid FROM user WHERE id=$uid");
    $usr = mysqli_fetch_assoc($check);
    if ($usr && $usr['emailid'] !== 'admin@railway.com') {
        mysqli_query($conn, "DELETE FROM user WHERE id=$uid");
        $success = "User deleted successfully.";
    } else {
        $error = "Cannot delete admin account.";
    }
}

// Fetch all users with booking count
$users = mysqli_query($conn,
    "SELECT u.*, COUNT(r.pnr) as booking_count
     FROM user u
     LEFT JOIN resv r ON u.id = r.id
     GROUP BY u.id
     ORDER BY u.id ASC");

$pageTitle = 'Manage Users';
include '../includes/header.php';
?>

<div class="container py-4">

  <div class="page-header d-flex justify-content-between align-items-center fade-in">
    <div>
      <h1 class="page-title">👥 Manage Users</h1>
      <p class="page-subtitle">View all registered users and their bookings</p>
    </div>
    <a href="dashboard.php" class="btn-outline-custom text-decoration-none">
      <i class="bi bi-arrow-left me-1"></i>Dashboard
    </a>
  </div>

  <?php if (!empty($error)):   ?><div class="alert-custom alert-error fade-in"><i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if (!empty($success)): ?><div class="alert-custom alert-success fade-in"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>

  <div class="glass-card fade-in fade-in-1">
    <div class="p-4" style="border-bottom:1px solid var(--border-glass);">
      <h5 style="font-weight:700;margin:0;">All Users (<?= mysqli_num_rows($users) ?>)</h5>
    </div>
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr><th>#</th><th>Email</th><th>Mobile</th><th>Date of Birth</th><th>Bookings</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($users) > 0): ?>
            <?php while ($u = mysqli_fetch_assoc($users)): ?>
            <tr>
              <td style="color:var(--text-muted); font-size:0.82rem;"><?= (int)$u['id'] ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:.5rem;">
                  <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--electric));display:flex;align-items:center;justify-content:center;font-size:0.85rem;flex-shrink:0;">
                    <?= strtoupper(substr($u['emailid'], 0, 1)) ?>
                  </div>
                  <span style="font-weight:500;font-size:0.88rem;"><?= htmlspecialchars($u['emailid']) ?></span>
                  <?php if ($u['emailid'] === 'admin@railway.com'): ?>
                    <span class="status-badge badge-confirmed">Admin</span>
                  <?php endif; ?>
                </div>
              </td>
              <td style="font-size:0.85rem;"><?= htmlspecialchars($u['mobileno'] ?? '—') ?></td>
              <td style="font-size:0.85rem;"><?= $u['dob'] ? formatDate($u['dob']) : '—' ?></td>
              <td style="text-align:center;">
                <span style="background:rgba(59,130,246,0.1);color:var(--accent-light);padding:.2rem .7rem;border-radius:99px;font-size:0.8rem;font-weight:600;">
                  <?= (int)$u['booking_count'] ?>
                </span>
              </td>
              <td>
                <?php if ($u['emailid'] !== 'admin@railway.com'): ?>
                  <a href="manage_users.php?delete=<?= (int)$u['id'] ?>"
                     class="btn-danger-custom text-decoration-none btn-delete-train">
                    <i class="bi bi-person-x me-1"></i>Delete
                  </a>
                <?php else: ?>
                  <span style="color:var(--text-muted);font-size:0.8rem;">Protected</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:3rem;">No users found</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php include '../includes/footer.php'; ?>
