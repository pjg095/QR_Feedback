<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$success = false;
$session = null;

if ($_POST && isset($_POST['session_id'])) {
    $session_id = (int)$_POST['session_id'];
    $session = getSession($session_id);
    
    if (!$session) {
        $error = 'Session not found';
    } else {
        $answers = [];
        $questions = json_decode($session['questions'], true);
        
        // Process answers
        if (isset($_POST['answers']) && is_array($_POST['answers'])) {
            foreach ($_POST['answers'] as $index => $answer) {
                if (isset($questions[$index])) {
                    $question = $questions[$index];
                    $answer_text = sanitizeInput($answer);
                    
                    // Validate required fields
                    if ($question['required'] && empty(trim($answer_text))) {
                        $error = 'Please fill in all required fields';
                        break;
                    }
                    
                    $answers[$index] = [
                        'question' => $question['text'],
                        'type' => $question['type'],
                        'answer' => $answer_text
                    ];
                }
            }
        }
        
        if (empty($error)) {
            // Store feedback in database
            $answers_json = json_encode($answers);
            $stmt = $pdo->prepare("INSERT INTO feedback (session_id, answers) VALUES (?, ?)");
            
            if ($stmt->execute([$session_id, $answers_json])) {
                $success = true;
            } else {
                $error = 'Failed to submit feedback. Please try again.';
            }
        }
    }
} else {
    $error = 'Invalid request';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Submitted - QR Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .result-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .result-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
        }
        .result-body {
            padding: 40px 30px;
        }
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        .error-icon {
            font-size: 4rem;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <?php if ($success): ?>
            <div class="result-header">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Thank You!</h2>
                <p class="mb-0">Your feedback has been submitted successfully.</p>
            </div>
            <div class="result-body">
                <h5 class="text-success mb-3">Feedback Submitted</h5>
                <p class="text-muted mb-4">
                    Thank you for taking the time to provide your feedback. 
                    Your response has been recorded and will help us improve our services.
                </p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary" onclick="window.close()">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="result-header">
                <div class="error-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2>Error</h2>
                <p class="mb-0"><?php echo $error; ?></p>
            </div>
            <div class="result-body">
                <h5 class="text-danger mb-3">Submission Failed</h5>
                <p class="text-muted mb-4">
                    We encountered an error while processing your feedback. 
                    Please try again or contact support if the problem persists.
                </p>
                <div class="d-grid gap-2">
                    <a href="javascript:history.back()" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Go Back
                    </a>
                    <button type="button" class="btn btn-secondary" onclick="window.close()">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-close window after 5 seconds if successful
        <?php if ($success): ?>
        setTimeout(function() {
            window.close();
        }, 5000);
        <?php endif; ?>
    </script>
</body>
</html> 