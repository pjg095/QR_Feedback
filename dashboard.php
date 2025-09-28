<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$sessions = getAdminSessions($_SESSION['admin_id']);
$total_sessions = count($sessions);
$total_feedback = 0;

foreach ($sessions as $session) {
    $feedback = getSessionFeedback($session['id']);
    $total_feedback += count($feedback);
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QR Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f8f9fa;
            --text: #212529;
            --text-muted: #6c757d;
            --card-bg: #ffffff;
            --border: #dee2e6;
            --gradient: linear-gradient(135deg, #667eea, #764ba2);
            --gradient-hover: linear-gradient(135deg, #5a6fd8, #6a4190);
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 10px 25px rgba(0, 0, 0, 0.15);
            --border-radius: 15px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme='dark'] {
            --bg: #1a1a2e;
            --text: #f8f9fa;
            --text-muted: #adb5bd;
            --card-bg: #16213e;
            --border: #2d3748;
            --gradient: linear-gradient(135deg, #4455dd, #9933cc);
            --gradient-hover: linear-gradient(135deg, #3d4ec8, #8a2bb8);
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            --shadow-hover: 0 10px 25px rgba(0, 0, 0, 0.4);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            transition: var(--transition);
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Elements */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        /* Stripe Animation */
        .stripe {
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.3), transparent);
            animation: stripeMove 8s linear infinite;
        }

        .stripe:nth-child(1) {
            top: 10%;
            animation-delay: 0s;
            animation-duration: 12s;
        }

        .stripe:nth-child(2) {
            top: 30%;
            animation-delay: 2s;
            animation-duration: 10s;
        }

        .stripe:nth-child(3) {
            top: 50%;
            animation-delay: 4s;
            animation-duration: 14s;
        }

        .stripe:nth-child(4) {
            top: 70%;
            animation-delay: 6s;
            animation-duration: 11s;
        }

        .stripe:nth-child(5) {
            top: 90%;
            animation-delay: 8s;
            animation-duration: 13s;
        }

        @keyframes stripeMove {
            0% {
                transform: translateX(-100%);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        /* Bubble Animation */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, rgba(102, 126, 234, 0.05) 70%, transparent 100%);
            border: 1px solid rgba(102, 126, 234, 0.1);
            animation: bubbleFloat 20s ease-in-out infinite;
        }

        .bubble:nth-child(6) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 25s;
        }

        .bubble:nth-child(7) {
            width: 120px;
            height: 120px;
            left: 20%;
            animation-delay: 5s;
            animation-duration: 30s;
        }

        .bubble:nth-child(8) {
            width: 60px;
            height: 60px;
            left: 70%;
            animation-delay: 10s;
            animation-duration: 22s;
        }

        .bubble:nth-child(9) {
            width: 100px;
            height: 100px;
            left: 80%;
            animation-delay: 15s;
            animation-duration: 28s;
        }

        .bubble:nth-child(10) {
            width: 90px;
            height: 90px;
            left: 50%;
            animation-delay: 8s;
            animation-duration: 35s;
        }

        @keyframes bubbleFloat {
            0%, 100% {
                transform: translateY(100vh) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            50% {
                transform: translateY(50vh) scale(1.2);
                opacity: 0.6;
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translateY(-100px) scale(0.6);
                opacity: 0;
            }
        }

        /* Particle Effect */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(102, 126, 234, 0.6);
            border-radius: 50%;
            animation: particleMove 15s linear infinite;
        }

        .particle:nth-child(11) {
            left: 15%;
            animation-delay: 0s;
            animation-duration: 18s;
        }

        .particle:nth-child(12) {
            left: 25%;
            animation-delay: 3s;
            animation-duration: 20s;
        }

        .particle:nth-child(13) {
            left: 75%;
            animation-delay: 6s;
            animation-duration: 16s;
        }

        .particle:nth-child(14) {
            left: 85%;
            animation-delay: 9s;
            animation-duration: 22s;
        }

        .particle:nth-child(15) {
            left: 45%;
            animation-delay: 12s;
            animation-duration: 19s;
        }

        @keyframes particleMove {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            50% {
                transform: translateY(50vh) translateX(20px);
                opacity: 0.8;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-50px) translateX(40px);
                opacity: 0;
            }
        }

        /* Dark theme adjustments for background elements */
        [data-theme='dark'] .stripe {
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.2), transparent);
        }

        [data-theme='dark'] .bubble {
            background: radial-gradient(circle, rgba(102, 126, 234, 0.08) 0%, rgba(102, 126, 234, 0.03) 70%, transparent 100%);
            border: 1px solid rgba(102, 126, 234, 0.08);
        }

        [data-theme='dark'] .particle {
            background: rgba(102, 126, 234, 0.4);
        }

        /* Navigation */
        .navbar {
            background: var(--gradient);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }

        .navbar-text {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            transition: var(--transition);
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-1px);
        }

        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--card-bg);
            border: 2px solid var(--border);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
            z-index: 1000;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
            box-shadow: var(--shadow-hover);
        }

        .theme-toggle i {
            color: var(--text);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            animation: fadeSlideIn 0.6s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-card {
            background: var(--gradient);
            color: white;
            border: none;
        }

        .stats-card:hover {
            background: var(--gradient-hover);
            transform: translateY(-8px) scale(1.02);
        }

        .stats-card i {
            opacity: 0.9;
            transition: var(--transition);
        }

        .stats-card:hover i {
            transform: scale(1.1);
        }

        /* Buttons */
        .btn {
            transition: var(--transition);
            border-radius: 10px;
            font-weight: 500;
            border: none;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
        }

        .btn-primary:hover {
            background: var(--gradient-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Table */
        .table {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .table thead th {
            background: var(--gradient);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px;
        }

        .table tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: var(--text);
        }

        /* Badges */
        .badge {
            border-radius: 20px;
            padding: 8px 15px;
            font-weight: 500;
            transition: var(--transition);
        }

        .badge:hover {
            transform: scale(1.05);
        }

        /* Modal */
        .modal-content {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-hover);
        }

        .modal-header {
            background: var(--gradient);
            color: white;
            border-bottom: none;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-title {
            font-weight: 600;
        }

        /* Action Buttons */
        .action-buttons .btn {
            margin: 0 2px;
            transition: var(--transition);
        }

        .action-buttons .btn:hover {
            transform: translateY(-2px) scale(1.05);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .stats-card {
                margin-bottom: 20px;
            }

            .table-responsive {
                border-radius: var(--border-radius);
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .action-buttons .btn {
                margin: 2px 0;
                width: 100%;
            }

            .theme-toggle {
                top: 15px;
                right: 15px;
                width: 45px;
                height: 45px;
            }
        }

        /* Loading animation */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Focus indicators for accessibility */
        .btn:focus,
        .card:focus,
        .theme-toggle:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            :root {
                --border: #000000;
                --text: #000000;
            }
            
            [data-theme='dark'] {
                --border: #ffffff;
                --text: #ffffff;
            }
        }

        /* Modal Enhancements */
        .modal-content {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .modal-header {
            background: var(--gradient);
            color: white;
            border-bottom: none;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-body .btn-lg {
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 15px;
            transition: var(--transition);
        }

        .modal-body .btn-lg:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .modal-body .btn-outline-secondary {
            border-radius: 10px;
            transition: var(--transition);
        }

        .modal-body .btn-outline-secondary:hover {
            transform: translateY(-1px);
        }

        /* QR Code styling */
        .qr-container {
            position: relative;
            display: inline-block;
            padding: 30px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(102, 126, 234, 0.1);
            transition: var(--transition);
            margin-bottom: 20px;
        }

        .qr-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .qr-container::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #667eea, #764ba2, #667eea);
            border-radius: 22px;
            z-index: -1;
            opacity: 0;
            transition: var(--transition);
        }

        .qr-container:hover::before {
            opacity: 1;
        }

        .qr-code-image {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            background: white;
            padding: 10px;
        }

        .qr-code-image:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .qr-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
            text-align: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .qr-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 25px;
            font-weight: 500;
        }

        /* QR Code modern styling */
        .qr-code-image {
            border: 3px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }

        .qr-code-image:hover {
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.2);
        }

        /* QR Code corner decorations */
        .qr-container::after {
            content: '';
            position: absolute;
            top: 10px;
            right: 10px;
            width: 20px;
            height: 20px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            opacity: 0.8;
        }

        /* Dark theme adjustments for QR */
        [data-theme='dark'] .qr-container {
            background: linear-gradient(135deg, #2a2a3f 0%, #1e1e2f 100%);
            border-color: rgba(102, 126, 234, 0.2);
        }

        [data-theme='dark'] .qr-code-image {
            background: #2a2a3f;
        }

        /* QR Code animation effects */
        .qr-container {
            animation: qrSlideIn 0.6s ease-out;
        }

        @keyframes qrSlideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* QR Code glow effect */
        .qr-container::before {
            animation: qrGlow 3s ease-in-out infinite alternate;
        }

        @keyframes qrGlow {
            from {
                opacity: 0;
                transform: scale(1);
            }
            to {
                opacity: 0.3;
                transform: scale(1.02);
            }
        }

        /* QR Code corner pulse */
        .qr-container::after {
            animation: cornerPulse 2s ease-in-out infinite;
        }

        @keyframes cornerPulse {
            0%, 100% {
                opacity: 0.8;
                transform: scale(1);
            }
            50% {
                opacity: 1;
                transform: scale(1.1);
            }
        }

        /* QR Code scan line effect */
        .qr-scan-line {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #667eea, transparent);
            animation: scanLine 2s linear infinite;
            z-index: 1;
            border-radius: 1px;
        }

        @keyframes scanLine {
            0% {
                transform: translateY(0);
                opacity: 0;
            }
            50% {
                opacity: 1;
            }
            100% {
                transform: translateY(100%);
                opacity: 0;
            }
        }

        /* Reduced motion support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            
            .animated-bg {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <!-- Stripe Animations -->
        <div class="stripe"></div>
        <div class="stripe"></div>
        <div class="stripe"></div>
        <div class="stripe"></div>
        <div class="stripe"></div>
        
        <!-- Bubble Animations -->
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        
        <!-- Particle Animations -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="theme-toggle" id="themeToggle" title="Toggle theme">
        <i class="fas fa-moon" id="themeIcon"></i>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-qrcode me-2"></i>QR Feedback System
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user me-1"></i>Welcome, <?php echo $_SESSION['admin_username']; ?>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                        <h3><?php echo $total_sessions; ?></h3>
                        <p class="mb-0">Total Sessions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-comments fa-3x mb-3"></i>
                        <h3><?php echo $total_feedback; ?></h3>
                        <p class="mb-0">Total Feedback</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <i class="fas fa-plus-circle fa-3x mb-3"></i>
                        <h3>Create New</h3>
                        <p class="mb-0">Session</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mb-4">
            <div class="col-12">
                <a href="create_session.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create New Session
                </a>
            </div>
        </div>

        <!-- Sessions Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Your Sessions</h5>
            </div>
            <div class="card-body">
                <?php if (empty($sessions)): ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h5>No sessions created yet</h5>
                        <p>Create your first session to start collecting feedback</p>
                        <a href="create_session.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Session
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Questions</th>
                                    <th>QR Code</th>
                                    <th>Feedback</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sessions as $session): ?>
                                    <?php 
                                    $feedback_count = count(getSessionFeedback($session['id']));
                                    $questions = json_decode($session['questions'], true);
                                    $question_count = count($questions);
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($session['title']); ?></strong>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars(substr($session['description'], 0, 50)); ?>
                                            <?php if (strlen($session['description']) > 50): ?>...<?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo $question_count; ?> questions</span>
                                        </td>
                                        <td>
                                            <?php if ($session['qr_code']): ?>
                                                <div class="d-flex gap-1">
                                                    <button class="btn btn-sm btn-info text-white" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#qrModal<?php echo $session['id']; ?>"
                                                            title="View QR Code">
                                                        <i class="fas fa-qrcode me-1"></i>View QR
                                                    </button>
                                                    <a href="feedback_form.php?session_id=<?php echo $session['id']; ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-success text-white"
                                                       title="Open Feedback Form">
                                                        <i class="fas fa-external-link-alt me-1"></i>Open Form
                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Not Generated
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success"><?php echo $feedback_count; ?> responses</span>
                                        </td>
                                        <td>
                                            <?php echo formatDate($session['created_at']); ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 action-buttons">
                                                <a href="view_feedback.php?session_id=<?php echo $session['id']; ?>" 
                                                   class="btn btn-sm btn-primary" 
                                                   title="View Feedback">
                                                    <i class="fas fa-chart-bar me-1"></i>View
                                                </a>
                                                <a href="create_session.php?edit=<?php echo $session['id']; ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Edit Session">
                                                    <i class="fas fa-edit me-1"></i>Edit
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger" 
                                                        onclick="deleteSession(<?php echo $session['id']; ?>, '<?php echo htmlspecialchars($session['title']); ?>')"
                                                        title="Delete Session">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- QR Code Modals -->
        <?php foreach ($sessions as $session): ?>
            <div class="modal fade" id="qrModal<?php echo $session['id']; ?>" tabindex="-1" aria-labelledby="qrModalLabel<?php echo $session['id']; ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="qrModalLabel<?php echo $session['id']; ?>">
                                <i class="fas fa-qrcode me-2"></i>QR Code for "<?php echo htmlspecialchars($session['title']); ?>"
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <?php if (!empty($session['qr_code'])): ?>
                                <div class="qr-container">
                                    <div class="qr-scan-line"></div>
                                    <div class="qr-title">
                                        <i class="fas fa-qrcode me-2"></i>QR Code
                                    </div>
                                    <div class="qr-subtitle">
                                        Scan to access feedback form
                                    </div>
                                    <img src="<?php echo $session['qr_code']; ?>" 
                                         alt="QR Code" 
                                         width="250" 
                                         class="qr-code-image" 
                                         onerror="this.style.display='none'; document.getElementById('qr-fallback-<?php echo $session['id']; ?>').style.display='block';">
                                    <div id="qr-fallback-<?php echo $session['id']; ?>" style="display:none;">
                                        <div class="alert alert-info">
                                            <i class="fas fa-qrcode fa-3x mb-3"></i>
                                            <p>QR Code could not be loaded. Use the direct link below:</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Access Options
                                    </h6>
                                    <div class="d-grid gap-2">
                                        <a href="feedback_form.php?session_id=<?php echo $session['id']; ?>" 
                                           target="_blank" 
                                           class="btn btn-primary btn-lg">
                                            <i class="fas fa-external-link-alt me-2"></i>Open Feedback Form
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-secondary btn-sm"
                                                onclick="copyFeedbackLink(<?php echo $session['id']; ?>)"
                                                title="Copy feedback form link">
                                            <i class="fas fa-copy me-2"></i>Copy Link
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb me-1"></i>
                                        Scan the QR code or use the button above to access the feedback form
                                    </small>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    No QR code generated for this session
                                </div>
                                <a href="create_session.php?edit=<?php echo $session['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit Session to Generate QR
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const html = document.documentElement;
        
        // Check for saved theme preference or default to system preference
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedTheme) {
            html.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        } else if (prefersDark) {
            html.setAttribute('data-theme', 'dark');
            updateThemeIcon('dark');
        }

        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'fas fa-sun';
            } else {
                themeIcon.className = 'fas fa-moon';
            }
        }

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            // Add click animation
            themeToggle.style.transform = 'scale(0.9)';
            setTimeout(() => {
                themeToggle.style.transform = 'scale(1)';
            }, 150);
        });

        // Auto theme switch based on user system preference
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                const newTheme = e.matches ? 'dark' : 'light';
                html.setAttribute('data-theme', newTheme);
                updateThemeIcon(newTheme);
            }
        });

        // Delete session function
        function deleteSession(sessionId, sessionTitle) {
            const confirmMessage = `Are you sure you want to delete the session "${sessionTitle}"?\n\nThis action cannot be undone and will also delete all associated feedback.`;
            if (confirm(confirmMessage)) {
                window.location.href = 'delete_session.php?id=' + sessionId;
            }
        }
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Dynamic background animation enhancement
        function createDynamicElements() {
            const animatedBg = document.querySelector('.animated-bg');
            
            // Create additional floating elements
            for (let i = 0; i < 6; i++) {
                const element = document.createElement('div');
                element.className = Math.random() > 0.5 ? 'bubble' : 'particle';
                
                // Random positioning and timing
                element.style.left = Math.random() * 100 + '%';
                element.style.animationDelay = Math.random() * 20 + 's';
                element.style.animationDuration = (Math.random() * 20 + 15) + 's';
                
                if (element.className === 'bubble') {
                    const size = Math.random() * 60 + 40;
                    element.style.width = size + 'px';
                    element.style.height = size + 'px';
                }
                
                animatedBg.appendChild(element);
            }
        }

        // Initialize dynamic elements after page load
        window.addEventListener('load', () => {
            setTimeout(createDynamicElements, 1000);
        });

        // Mouse interaction with background elements
        document.addEventListener('mousemove', (e) => {
            const bubbles = document.querySelectorAll('.bubble');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            bubbles.forEach((bubble, index) => {
                const speed = (index + 1) * 0.3;
                const x = (mouseX - 0.5) * speed;
                const y = (mouseY - 0.5) * speed;
                
                bubble.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Copy feedback link function
        function copyFeedbackLink(sessionId) {
            const feedbackUrl = window.location.origin + window.location.pathname.replace('dashboard.php', 'feedback_form.php') + '?session_id=' + sessionId;
            
            navigator.clipboard.writeText(feedbackUrl).then(() => {
                // Show success message
                const button = event.target.closest('button');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
                button.classList.remove('btn-outline-secondary');
                button.classList.add('btn-success');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-secondary');
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy: ', err);
                alert('Failed to copy link. Please copy manually: ' + feedbackUrl);
            });
        }

        // Card hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html> 