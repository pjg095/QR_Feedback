<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$session_id = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;
$session = getSession($session_id);

if (!$session || $session['admin_id'] != $_SESSION['admin_id']) {
    header('Location: dashboard.php');
    exit();
}

$feedback_list = getSessionFeedback($session_id);
$questions = json_decode($session['questions'], true);

// Calculate statistics
$total_responses = count($feedback_list);
$rating_stats = [];
$text_responses = [];

foreach ($feedback_list as $feedback) {
    $answers = json_decode($feedback['answers'], true);
    foreach ($answers as $index => $answer) {
        if ($questions[$index]['type'] == 'rating') {
            if (!isset($rating_stats[$index])) {
                $rating_stats[$index] = ['total' => 0, 'sum' => 0, 'counts' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0]];
            }
            $rating = (int)$answer['answer'];
            if ($rating >= 1 && $rating <= 5) {
                $rating_stats[$index]['total']++;
                $rating_stats[$index]['sum'] += $rating;
                $rating_stats[$index]['counts'][$rating]++;
            }
        } elseif (in_array($questions[$index]['type'], ['text', 'textarea'])) {
            if (!isset($text_responses[$index])) {
                $text_responses[$index] = [];
            }
            $text_responses[$index][] = $answer['answer'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - QR Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Rating Bars */
        .rating-bar {
            background: var(--border);
            border-radius: 10px;
            height: 20px;
            overflow: hidden;
            transition: var(--transition);
        }

        .rating-fill {
            background: var(--gradient);
            height: 100%;
            transition: width 0.3s ease;
        }

        /* Response Cards */
        .response-card {
            background: var(--card-bg);
            border-left: 4px solid #667eea;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 15px;
            transition: var(--transition);
            animation: slideInUp 0.5s ease;
        }

        .response-card:hover {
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

        /* Chart Container */
        .chart-container {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .chart-container:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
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
        <!-- Session Info -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Feedback Analysis
                    </h4>
                    <div>
                        <button class="btn btn-primary btn-sm" onclick="exportData()">
                            <i class="fas fa-download me-1"></i>Export Data
                        </button>
                        <a href="<?php echo $session['qr_code']; ?>" target="_blank" class="btn btn-outline-primary btn-sm ms-2">
                            <i class="fas fa-qrcode me-1"></i>View QR
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h5><?php echo htmlspecialchars($session['title']); ?></h5>
                <?php if ($session['description']): ?>
                    <p class="text-muted"><?php echo htmlspecialchars($session['description']); ?></p>
                <?php endif; ?>
                <div class="row">
                    <div class="col-md-4">
                        <div class="stats-card card">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h3><?php echo $total_responses; ?></h3>
                                <p class="mb-0">Total Responses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card card">
                            <div class="card-body text-center">
                                <i class="fas fa-question-circle fa-2x mb-2"></i>
                                <h3><?php echo count($questions); ?></h3>
                                <p class="mb-0">Questions</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card card">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar fa-2x mb-2"></i>
                                <h3><?php echo formatDate($session['created_at']); ?></h3>
                                <p class="mb-0">Created</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($total_responses > 0): ?>
            <!-- Rating Analysis -->
            <?php foreach ($rating_stats as $question_index => $stats): ?>
                <?php if ($stats['total'] > 0): ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-star me-2"></i>
                                <?php echo htmlspecialchars($questions[$question_index]['text']); ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Average Rating: <?php echo number_format($stats['sum'] / $stats['total'], 1); ?>/5</h6>
                                    <div class="rating-bar mb-3">
                                        <div class="rating-fill" style="width: <?php echo ($stats['sum'] / $stats['total'] / 5) * 100; ?>%"></div>
                                    </div>
                                    <div class="row text-center">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <div class="col">
                                                <div class="fw-bold"><?php echo $i; ?></div>
                                                <div class="text-muted"><?php echo $stats['counts'][$i]; ?></div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <canvas id="chart_<?php echo $question_index; ?>" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <!-- Text Responses -->
            <?php foreach ($text_responses as $question_index => $responses): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-comments me-2"></i>
                            <?php echo htmlspecialchars($questions[$question_index]['text']); ?>
                            <span class="badge bg-primary ms-2"><?php echo count($responses); ?> responses</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach (array_slice($responses, 0, 6) as $response): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="response-card p-3">
                                        <p class="mb-0"><?php echo htmlspecialchars($response); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($responses) > 6): ?>
                            <div class="text-center">
                                <button class="btn btn-outline-primary btn-sm" onclick="showAllResponses(<?php echo $question_index; ?>)">
                                    Show All <?php echo count($responses); ?> Responses
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Individual Responses -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Individual Responses
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Date</th>
                                    <?php foreach ($questions as $question): ?>
                                        <th><?php echo htmlspecialchars($question['text']); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($feedback_list as $feedback): ?>
                                    <tr>
                                        <td><?php echo formatDate($feedback['submitted_at']); ?></td>
                                        <?php 
                                        $answers = json_decode($feedback['answers'], true);
                                        foreach ($questions as $index => $question): 
                                            $answer = isset($answers[$index]) ? $answers[$index]['answer'] : '';
                                        ?>
                                            <td>
                                                <?php if ($question['type'] == 'rating'): ?>
                                                    <div class="text-warning">
                                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star<?php echo $i <= $answer ? '' : '-o'; ?>"></i>
                                                        <?php endfor; ?>
                                                        <span class="ms-1">(<?php echo $answer; ?>)</span>
                                                    </div>
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars(substr($answer, 0, 50)); ?>
                                                    <?php if (strlen($answer) > 50): ?>...<?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No responses yet</h5>
                    <p class="text-muted">Share the QR code to start collecting feedback</p>
                    <a href="<?php echo $session['qr_code']; ?>" target="_blank" class="btn btn-primary">
                        <i class="fas fa-qrcode me-2"></i>View QR Code
                    </a>
                </div>
            </div>
        <?php endif; ?>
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

        // Create charts for rating questions
        <?php foreach ($rating_stats as $question_index => $stats): ?>
            <?php if ($stats['total'] > 0): ?>
                const ctx<?php echo $question_index; ?> = document.getElementById('chart_<?php echo $question_index; ?>').getContext('2d');
                new Chart(ctx<?php echo $question_index; ?>, {
                    type: 'doughnut',
                    data: {
                        labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
                        datasets: [{
                            data: [<?php echo $stats['counts'][1]; ?>, <?php echo $stats['counts'][2]; ?>, <?php echo $stats['counts'][3]; ?>, <?php echo $stats['counts'][4]; ?>, <?php echo $stats['counts'][5]; ?>],
                            backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#198754']
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            <?php endif; ?>
        <?php endforeach; ?>

        function exportData() {
            // Create CSV data
            let csv = 'Date,';
            <?php foreach ($questions as $question): ?>
                csv += '<?php echo addslashes($question['text']); ?>,';
            <?php endforeach; ?>
            csv = csv.slice(0, -1) + '\n';

            <?php foreach ($feedback_list as $feedback): ?>
                csv += '<?php echo formatDate($feedback['submitted_at']); ?>,';
                <?php 
                $answers = json_decode($feedback['answers'], true);
                foreach ($questions as $index => $question): 
                    $answer = isset($answers[$index]) ? addslashes($answers[$index]['answer']) : '';
                ?>
                    csv += '<?php echo $answer; ?>,';
                <?php endforeach; ?>
                csv = csv.slice(0, -1) + '\n';
            <?php endforeach; ?>

            // Download CSV
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'feedback_<?php echo $session['id']; ?>_<?php echo date('Y-m-d'); ?>.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }

        function showAllResponses(questionIndex) {
            // Implementation for showing all responses
            alert('Feature to show all responses will be implemented here');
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