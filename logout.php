<?php
// ============================================================
// logout.php — Destroy session and redirect to login
// ============================================================
session_start();
session_destroy();
header('Location: index.php?success=You+have+been+logged+out.');
exit();
