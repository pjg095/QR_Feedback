<?php
// Site Configuration
// Change this to your actual domain or IP address that mobile devices can access
$site_config = [
    'base_url' => 'http://localhost', // Change this to your actual domain/IP
    'qr_path' => '/qr/feedback_form.php', // Path to feedback form
    'site_name' => 'QR Feedback System'
];

// Function to get the full URL for QR codes
function getQRBaseURL() {
    global $site_config;
    return $site_config['base_url'] . $site_config['qr_path'];
}
?> 