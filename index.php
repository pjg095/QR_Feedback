<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

// Handle login
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'login') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}

// Handle registration
if ($_POST && isset($_POST['action']) && $_POST['action'] == 'register') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already exists';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, $hashed_password])) {
                $success = 'Registration successful! Please login.';
            } else {
                $error = 'Registration failed';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Feedback System - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #ffffff;
            --text: #212529;
            --text-muted: #6c757d;
            --input-border: #ced4da;
            --input-bg: #ffffff;
            --gradient: linear-gradient(135deg, #667eea, #764ba2);
            --gradient-hover: linear-gradient(135deg, #5a6fd8, #6a4190);
            --input-focus-shadow: rgba(102, 126, 234, 0.2);
            --shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            --shadow-hover: 0 25px 60px rgba(0, 0, 0, 0.2);
            --border-radius: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-theme='dark'] {
            --bg: #1e1e2f;
            --text: #f8f9fa;
            --text-muted: #adb5bd;
            --input-border: #3e3e55;
            --input-bg: #2a2a3f;
            --gradient: linear-gradient(135deg, #4455dd, #9933cc);
            --gradient-hover: linear-gradient(135deg, #3d4ec8, #8a2bb8);
            --input-focus-shadow: rgba(102, 126, 234, 0.3);
            --shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            --shadow-hover: 0 25px 60px rgba(0, 0, 0, 0.4);
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--gradient);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            transition: var(--transition);
            overflow-x: hidden;
            position: relative;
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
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
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 70%, transparent 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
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

        .bubble:nth-child(11) {
            width: 70px;
            height: 70px;
            left: 30%;
            animation-delay: 12s;
            animation-duration: 26s;
        }

        .bubble:nth-child(12) {
            width: 110px;
            height: 110px;
            left: 60%;
            animation-delay: 18s;
            animation-duration: 32s;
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
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: particleMove 15s linear infinite;
        }

        .particle:nth-child(13) {
            left: 15%;
            animation-delay: 0s;
            animation-duration: 18s;
        }

        .particle:nth-child(14) {
            left: 25%;
            animation-delay: 3s;
            animation-duration: 20s;
        }

        .particle:nth-child(15) {
            left: 75%;
            animation-delay: 6s;
            animation-duration: 16s;
        }

        .particle:nth-child(16) {
            left: 85%;
            animation-delay: 9s;
            animation-duration: 22s;
        }

        .particle:nth-child(17) {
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

        /* Wave Effect */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: waveMove 10s ease-in-out infinite;
        }

        .wave:nth-child(18) {
            animation-delay: 0s;
            animation-duration: 12s;
        }

        .wave:nth-child(19) {
            animation-delay: 5s;
            animation-duration: 15s;
        }

        @keyframes waveMove {
            0%, 100% {
                transform: translateX(-100%) skewX(-15deg);
                opacity: 0;
            }
            50% {
                transform: translateX(0%) skewX(-15deg);
                opacity: 0.3;
            }
            100% {
                transform: translateX(100%) skewX(-15deg);
                opacity: 0;
            }
        }

        /* Dark theme adjustments for background elements */
        [data-theme='dark'] .stripe {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        [data-theme='dark'] .bubble {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.03) 70%, transparent 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        [data-theme='dark'] .particle {
            background: rgba(255, 255, 255, 0.4);
        }

        [data-theme='dark'] .wave {
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.08) 50%, transparent 70%);
        }

        .auth-container {
            background: var(--bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            max-width: 450px;
            width: 100%;
            overflow: hidden;
            animation: fadeSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transition: var(--transition);
            position: relative;
        }

        .auth-container:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-5px);
        }

        @keyframes fadeSlideIn {
            0% {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-header {
            background: var(--gradient);
            color: white;
            padding: 40px 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .auth-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .auth-header h2 {
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 2rem;
            position: relative;
            z-index: 1;
            animation: titleSlideIn 0.8s ease 0.2s both;
        }

        .auth-header p {
            margin-bottom: 0;
            opacity: 0.9;
            position: relative;
            z-index: 1;
            animation: titleSlideIn 0.8s ease 0.4s both;
        }

        @keyframes titleSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-body {
            padding: 35px 30px;
            animation: bodySlideIn 0.8s ease 0.6s both;
        }

        @keyframes bodySlideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control {
            border-radius: 15px;
            border: 2px solid var(--input-border);
            padding: 15px 18px;
            transition: var(--transition);
            background: var(--input-bg);
            color: var(--text);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px var(--input-focus-shadow);
            transform: translateY(-2px);
            outline: none;
        }

        .form-control:hover {
            border-color: #667eea;
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .form-control:focus + .form-label {
            color: #667eea;
        }

        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            color: white;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover {
            background: var(--gradient-hover);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .nav-tabs {
            border: none;
            margin-bottom: 25px;
            justify-content: center;
            display: flex;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 15px;
            padding: 5px;
            position: relative;
        }

        .nav-tabs .nav-link {
            border: none;
            color: var(--text-muted);
            border-radius: 12px;
            margin: 0 3px;
            padding: 12px 25px;
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .nav-tabs .nav-link:hover {
            color: var(--text);
            background: rgba(102, 126, 234, 0.1);
        }

        .nav-tabs .nav-link.active {
            background: var(--gradient);
            color: white;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .tab-content {
            position: relative;
        }

        .tab-pane {
            animation: tabFadeIn 0.4s ease;
        }

        @keyframes tabFadeIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert {
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 0.95rem;
            border: none;
            margin-bottom: 20px;
            animation: alertSlideIn 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: currentColor;
        }

        @keyframes alertSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
        }

        .alert-success {
            background: linear-gradient(135deg, #51cf66, #40c057);
            color: white;
        }

        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--bg);
            border: 2px solid var(--input-border);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .theme-toggle i {
            color: var(--text);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            z-index: 2;
            transition: var(--transition);
        }

        .form-control.has-icon {
            padding-left: 45px;
        }

        .form-control:focus + .input-icon {
            color: #667eea;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .auth-container {
                max-width: 100%;
                margin: 10px;
                border-radius: 15px;
            }

            .auth-header {
                padding: 30px 20px;
            }

            .auth-header h2 {
                font-size: 1.6rem;
            }

            .auth-body {
                padding: 25px 20px;
            }

            .nav-tabs .nav-link {
                padding: 10px 15px;
                font-size: 0.9rem;
            }

            .form-control {
                padding: 12px 15px;
                font-size: 0.95rem;
            }

            .btn-primary {
                padding: 12px;
                font-size: 1rem;
            }

            .theme-toggle {
                top: 15px;
                right: 15px;
                width: 45px;
                height: 45px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 10px;
            }

            .auth-header h2 {
                font-size: 1.4rem;
            }

            .auth-body {
                padding: 20px 15px;
            }
        }

        /* Loading animation for form submission */
        .btn-primary.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-primary.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Focus indicators for accessibility */
        .form-control:focus,
        .btn-primary:focus,
        .nav-link:focus,
        .theme-toggle:focus {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            :root {
                --input-border: #000000;
                --text: #000000;
            }
            
            [data-theme='dark'] {
                --input-border: #ffffff;
                --text: #ffffff;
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
        <div class="bubble"></div>
        <div class="bubble"></div>
        
        <!-- Particle Animations -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        
        <!-- Wave Animations -->
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <div class="theme-toggle" id="themeToggle" title="Toggle theme">
        <i class="fas fa-moon" id="themeIcon"></i>
    </div>

    <div class="auth-container">
        <div class="auth-header">
            <h2><i class="fas fa-qrcode me-2"></i>QR Feedback System</h2>
            <p class="mb-0">Admin Portal</p>
        </div>

        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <ul class="nav nav-tabs" id="authTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="true">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="false">
                        <i class="fas fa-user-plus me-2"></i>Register
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="authTabsContent">
                <!-- Login Tab -->
                <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
                    <form method="POST" id="loginForm">
                        <input type="hidden" name="action" value="login">
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control has-icon" id="username" name="username" required autocomplete="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control has-icon" id="password" name="password" required autocomplete="current-password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                            <span class="btn-text">Login</span>
                        </button>
                    </form>
                </div>

                <!-- Register Tab -->
                <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                    <form method="POST" id="registerForm">
                        <input type="hidden" name="action" value="register">
                        <div class="form-group">
                            <label for="reg_username" class="form-label">Username</label>
                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control has-icon" id="reg_username" name="username" required autocomplete="username">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="reg_password" class="form-label">Password</label>
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control has-icon" id="reg_password" name="password" required autocomplete="new-password">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control has-icon" id="confirm_password" name="confirm_password" required autocomplete="new-password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="registerBtn">
                            <span class="btn-text">Register</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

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

        // Form submission animations
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const loginBtn = document.getElementById('loginBtn');
        const registerBtn = document.getElementById('registerBtn');

        function addLoadingState(button) {
            const btnText = button.querySelector('.btn-text');
            button.classList.add('loading');
            btnText.style.opacity = '0';
        }

        function removeLoadingState(button) {
            const btnText = button.querySelector('.btn-text');
            button.classList.remove('loading');
            btnText.style.opacity = '1';
        }

        loginForm.addEventListener('submit', () => {
            addLoadingState(loginBtn);
        });

        registerForm.addEventListener('submit', () => {
            addLoadingState(registerBtn);
        });

        // Enhanced tab switching with animations
        const tabLinks = document.querySelectorAll('.nav-link');
        const tabPanes = document.querySelectorAll('.tab-pane');

        tabLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                // Remove active class from all tabs
                tabLinks.forEach(l => l.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('show', 'active'));
                
                // Add active class to clicked tab
                link.classList.add('active');
                
                // Show corresponding pane with animation
                const targetId = link.getAttribute('data-bs-target');
                const targetPane = document.querySelector(targetId);
                targetPane.classList.add('show', 'active');
            });
        });

        // Input focus animations
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });

        // Auto theme switch based on user system preference
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                const newTheme = e.matches ? 'dark' : 'light';
                html.setAttribute('data-theme', newTheme);
                updateThemeIcon(newTheme);
            }
        });

        // Accessibility improvements
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-navigation');
            }
        });

        document.addEventListener('mousedown', () => {
            document.body.classList.remove('keyboard-navigation');
        });

        // Form validation feedback
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('invalid', (e) => {
                    e.preventDefault();
                    input.style.borderColor = '#dc3545';
                    input.style.animation = 'shake 0.5s ease';
                });
                
                input.addEventListener('input', () => {
                    if (input.validity.valid) {
                        input.style.borderColor = '';
                        input.style.animation = '';
                    }
                });
            });
        });

        // Add shake animation for invalid inputs
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);

        // Dynamic background animation enhancement
        function createDynamicElements() {
            const animatedBg = document.querySelector('.animated-bg');
            
            // Create additional floating elements
            for (let i = 0; i < 8; i++) {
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
                const speed = (index + 1) * 0.5;
                const x = (mouseX - 0.5) * speed;
                const y = (mouseY - 0.5) * speed;
                
                bubble.style.transform = `translate(${x}px, ${y}px)`;
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
