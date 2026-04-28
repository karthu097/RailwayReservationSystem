<?php
// ============================================================
// Auth Helpers
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'index.php?error=Please+login+first');
        exit();
    }
}

function requireAdmin() {
    if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
        header('Location: ' . BASE_URL . 'index.php?error=Admin+access+required');
        exit();
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}

function logout() {
    session_destroy();
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}
