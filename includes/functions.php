<?php
// ============================================================
// Utility Functions
// ============================================================

/**
 * Generate a unique PNR number
 */
function generatePNR() {
    return 'PNR' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 9));
}

/**
 * Calculate fare based on class and number of seats
 */
function calculateFare($class, $nos) {
    $baseRates = [
        'Sleeper' => 300,
        '3AC'     => 700,
        '2AC'     => 1100,
        '1AC'     => 1800,
    ];
    $rate = $baseRates[$class] ?? 300;
    return $rate * $nos;
}

/**
 * Sanitize user input
 */
function clean($data, $conn) {
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

/**
 * Format time from HH:MM:SS to HH:MM AM/PM
 */
function formatTime($time) {
    return date('h:i A', strtotime($time));
}

/**
 * Format date for display
 */
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

/**
 * Get status badge HTML
 */
function statusBadge($status) {
    $classes = [
        'CONFIRMED'  => 'badge-confirmed',
        'CANCELLED'  => 'badge-cancelled',
        'WAITLISTED' => 'badge-waitlisted',
    ];
    $cls = $classes[$status] ?? 'badge-secondary';
    return '<span class="status-badge ' . $cls . '">' . htmlspecialchars($status) . '</span>';
}
