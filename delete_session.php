<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

if (isset($_GET['id'])) {
    $session_id = (int)$_GET['id'];
    
    // Verify session belongs to current admin
    $session = getSession($session_id);
    if ($session && $session['admin_id'] == $_SESSION['admin_id']) {
        // Delete feedback first (due to foreign key constraint)
        $stmt = $pdo->prepare("DELETE FROM feedback WHERE session_id = ?");
        $stmt->execute([$session_id]);
        
        // Delete session
        $stmt = $pdo->prepare("DELETE FROM sessions WHERE id = ? AND admin_id = ?");
        if ($stmt->execute([$session_id, $_SESSION['admin_id']])) {
            header('Location: dashboard.php?deleted=1');
            exit();
        }
    }
}

header('Location: dashboard.php');
exit();
?> 