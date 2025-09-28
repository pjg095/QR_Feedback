<?php
session_start();

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit();
    }
}

// Generate QR code
function generateQRCode($data) {
    // Using QR Server API for QR code generation (more reliable)
    $url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($data);
    return $url;
}

// Alternative QR code generation using Google Charts API
function generateQRCodeGoogle($data) {
    $url = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($data);
    return $url;
}

// Sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Get session by ID
function getSession($sessionId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE id = ?");
    $stmt->execute([$sessionId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all sessions for admin
function getAdminSessions($adminId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE admin_id = ? ORDER BY created_at DESC");
    $stmt->execute([$adminId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get feedback for session
function getSessionFeedback($sessionId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM feedback WHERE session_id = ? ORDER BY submitted_at DESC");
    $stmt->execute([$sessionId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Format date
function formatDate($date) {
    return date('M j, Y g:i A', strtotime($date));
}
?> 