<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'config/site_config.php';

requireLogin();

$error = '';
$success = '';
$session = null;
$is_edit = false;

// Handle edit mode
if (isset($_GET['edit'])) {
    $session_id = (int)$_GET['edit'];
    $session = getSession($session_id);
    if ($session && $session['admin_id'] == $_SESSION['admin_id']) {
        $is_edit = true;
    } else {
        header('Location: dashboard.php');
        exit();
    }
}

// Handle form submission
if ($_POST) {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $questions = [];
    
    // Process questions
    if (isset($_POST['questions']) && is_array($_POST['questions'])) {
        foreach ($_POST['questions'] as $question) {
            if (!empty(trim($question['text']))) {
                $questions[] = [
                    'text' => sanitizeInput($question['text']),
                    'type' => sanitizeInput($question['type']),
                    'required' => isset($question['required'])
                ];
            }
        }
    }
    
    if (empty($title)) {
        $error = 'Session title is required';
    } elseif (empty($questions)) {
        $error = 'At least one question is required';
    } else {
        $questions_json = json_encode($questions);
        
        if ($is_edit) {
            // Update existing session
            $stmt = $pdo->prepare("UPDATE sessions SET title = ?, description = ?, questions = ? WHERE id = ? AND admin_id = ?");
            if ($stmt->execute([$title, $description, $questions_json, $session['id'], $_SESSION['admin_id']])) {
                // Regenerate QR code for edited session
                $qr_url = getQRBaseURL() . '?session_id=' . $session['id'];
                $qr_code = generateQRCode($qr_url);
                
                $stmt = $pdo->prepare("UPDATE sessions SET qr_code = ? WHERE id = ?");
                $stmt->execute([$qr_code, $session['id']]);
                
                $success = 'Session updated successfully! QR code regenerated.';
                $session = getSession($session['id']); // Refresh session data
            } else {
                $error = 'Failed to update session';
            }
        } else {
            // Create new session
            $stmt = $pdo->prepare("INSERT INTO sessions (title, description, questions, admin_id) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $questions_json, $_SESSION['admin_id']])) {
                $session_id = $pdo->lastInsertId();
                
                // Generate QR code
                $qr_url = getQRBaseURL() . '?session_id=' . $session_id;
                $qr_code = generateQRCode($qr_url);
                
                $stmt = $pdo->prepare("UPDATE sessions SET qr_code = ? WHERE id = ?");
                $stmt->execute([$qr_code, $session_id]);
                
                $success = 'Session created successfully! QR code generated.';
                // For debugging - uncomment these lines to see the generated URLs
                // echo "Generated URL: " . $qr_url . "<br>";
                // echo "QR Code URL: " . $qr_code . "<br>";
                // exit(); // Uncomment this to see the URLs before redirecting
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Failed to create session';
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
    <title><?php echo $is_edit ? 'Edit' : 'Create'; ?> Session - QR Feedback System</title>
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

        /* Form Elements */
        .form-control, .form-select {
            background: var(--card-bg);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 12px 15px;
            color: var(--text);
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
            outline: none;
            transform: translateY(-2px);
        }

        .form-label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }

        /* Buttons */
        .btn {
            transition: var(--transition);
            border-radius: 12px;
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

        /* Question Cards */
        .question-card {
            background: var(--card-bg);
            border: 2px solid var(--border);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            transition: var(--transition);
            animation: slideInUp 0.5s ease;
        }

        .question-card:hover {
            border-color: #667eea;
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Alert Messages */
        .alert {
            border-radius: var(--border-radius);
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
            animation: alertSlideIn 0.5s ease;
        }

        .alert-success {
            background: linear-gradient(135deg, #51cf66, #40c057);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .question-card {
                padding: 15px;
            }

            .theme-toggle {
                top: 15px;
                right: 15px;
                width: 45px;
                height: 45px;
            }
        }

        /* Focus indicators for accessibility */
        .btn:focus,
        .card:focus,
        .theme-toggle:focus,
        .form-control:focus,
        .form-select:focus {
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

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-qrcode me-2"></i>QR Feedback System
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-<?php echo $is_edit ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $is_edit ? 'Edit Session' : 'Create New Session'; ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <form method="POST" id="sessionForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Session Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               value="<?php echo $session ? htmlspecialchars($session['title']) : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"
                                                  placeholder="Optional description for this session"><?php echo $session ? htmlspecialchars($session['description']) : ''; ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5><i class="fas fa-question-circle me-2"></i>Questions</h5>
                                <button type="button" class="btn btn-primary btn-sm" onclick="addQuestion()">
                                    <i class="fas fa-plus me-1"></i>Add Question
                                </button>
                            </div>

                            <div id="questionsContainer">
                                <?php 
                                if ($session) {
                                    $questions = json_decode($session['questions'], true);
                                    foreach ($questions as $index => $question) {
                                        echo '<div class="question-card p-3">';
                                        echo '<div class="row">';
                                        echo '<div class="col-md-6">';
                                        echo '<div class="mb-3">';
                                        echo '<label class="form-label">Question ' . ($index + 1) . ' *</label>';
                                        echo '<input type="text" class="form-control" name="questions[' . $index . '][text]" value="' . htmlspecialchars($question['text']) . '" required>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '<div class="col-md-3">';
                                        echo '<div class="mb-3">';
                                        echo '<label class="form-label">Type</label>';
                                        echo '<select class="form-select" name="questions[' . $index . '][type]">';
                                        echo '<option value="text" ' . ($question['type'] == 'text' ? 'selected' : '') . '>Text</option>';
                                        echo '<option value="textarea" ' . ($question['type'] == 'textarea' ? 'selected' : '') . '>Long Text</option>';
                                        echo '<option value="rating" ' . ($question['type'] == 'rating' ? 'selected' : '') . '>Rating (1-5)</option>';
                                        echo '</select>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '<div class="col-md-2">';
                                        echo '<div class="mb-3">';
                                        echo '<label class="form-label">&nbsp;</label>';
                                        echo '<div class="form-check mt-2">';
                                        echo '<input class="form-check-input" type="checkbox" name="questions[' . $index . '][required]" ' . ($question['required'] ? 'checked' : '') . '>';
                                        echo '<label class="form-check-label">Required</label>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '<div class="col-md-1">';
                                        echo '<div class="mb-3">';
                                        echo '<label class="form-label">&nbsp;</label>';
                                        echo '<button type="button" class="btn btn-danger btn-sm w-100" onclick="removeQuestion(this)">';
                                        echo '<i class="fas fa-trash"></i>';
                                        echo '</button>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                }
                                ?>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-<?php echo $is_edit ? 'save' : 'plus'; ?> me-2"></i>
                                    <?php echo $is_edit ? 'Update Session' : 'Create Session'; ?>
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary btn-lg ms-2">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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

        // Question management
        let questionCount = <?php echo $session ? count(json_decode($session['questions'], true)) : 0; ?>;

        function addQuestion() {
            const container = document.getElementById('questionsContainer');
            const questionDiv = document.createElement('div');
            questionDiv.className = 'question-card p-3';
            questionDiv.style.animation = 'slideInUp 0.5s ease';
            questionDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Question ${questionCount + 1} *</label>
                            <input type="text" class="form-control" name="questions[${questionCount}][text]" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="questions[${questionCount}][type]">
                                <option value="text">Text</option>
                                <option value="textarea">Long Text</option>
                                <option value="rating">Rating (1-5)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="questions[${questionCount}][required]">
                                <label class="form-check-label">Required</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeQuestion(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(questionDiv);
            questionCount++;
        }

        function removeQuestion(button) {
            const questionCard = button.closest('.question-card');
            questionCard.style.animation = 'slideOutDown 0.3s ease';
            setTimeout(() => {
                questionCard.remove();
                // Renumber questions
                const questions = document.querySelectorAll('.question-card');
                questions.forEach((question, index) => {
                    const label = question.querySelector('label');
                    if (label) {
                        label.textContent = `Question ${index + 1} *`;
                    }
                });
            }, 300);
        }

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

        // Add slideOutDown animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideOutDown {
                from {
                    opacity: 1;
                    transform: translateY(0);
                }
                to {
                    opacity: 0;
                    transform: translateY(30px);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html> 