<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$error = '';
$session = null;

// Get session ID from URL
if (isset($_GET['session_id'])) {
    $session_id = (int)$_GET['session_id'];
    $session = getSession($session_id);
    
    if (!$session) {
        $error = 'Session not found';
    }
} else {
    $error = 'No session specified';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form - QR Feedback System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .feedback-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 600px;
            margin: 0 auto;
        }
        .feedback-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .feedback-body {
            padding: 30px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
        .question-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: border-color 0.3s ease;
        }
        .question-card:hover {
            border-color: #667eea;
        }
        .rating-stars {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
        }
        .star {
            font-size: 24px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .star.active {
            color: #ffc107;
        }
        .star:hover {
            color: #ffc107;
        }
        .required {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="feedback-container">
        <?php if ($error): ?>
            <div class="feedback-header">
                <h2><i class="fas fa-exclamation-triangle me-2"></i>Error</h2>
                <p class="mb-0"><?php echo $error; ?></p>
            </div>
            <div class="feedback-body text-center">
                <a href="javascript:history.back()" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </a>
            </div>
        <?php elseif ($session): ?>
            <div class="feedback-header">
                <h2><i class="fas fa-comments me-2"></i>Feedback Form</h2>
                <h4><?php echo htmlspecialchars($session['title']); ?></h4>
                <?php if ($session['description']): ?>
                    <p class="mb-0"><?php echo htmlspecialchars($session['description']); ?></p>
                <?php endif; ?>
            </div>
            
            <div class="feedback-body">
                <form method="POST" action="submit_feedback.php" id="feedbackForm">
                    <input type="hidden" name="session_id" value="<?php echo $session['id']; ?>">
                    
                    <?php 
                    $questions = json_decode($session['questions'], true);
                    foreach ($questions as $index => $question): 
                    ?>
                        <div class="question-card">
                            <h5 class="mb-3">
                                <?php echo htmlspecialchars($question['text']); ?>
                                <?php if ($question['required']): ?>
                                    <span class="required">*</span>
                                <?php endif; ?>
                            </h5>
                            
                            <?php if ($question['type'] == 'text'): ?>
                                <input type="text" class="form-control" 
                                       name="answers[<?php echo $index; ?>]" 
                                       <?php echo $question['required'] ? 'required' : ''; ?>
                                       placeholder="Enter your answer">
                                       
                            <?php elseif ($question['type'] == 'textarea'): ?>
                                <textarea class="form-control" rows="4" 
                                          name="answers[<?php echo $index; ?>]" 
                                          <?php echo $question['required'] ? 'required' : ''; ?>
                                          placeholder="Enter your detailed answer"></textarea>
                                          
                            <?php elseif ($question['type'] == 'rating'): ?>
                                <div class="rating-stars" data-question="<?php echo $index; ?>">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star star" data-rating="<?php echo $i; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" name="answers[<?php echo $index; ?>]" 
                                       id="rating_<?php echo $index; ?>" 
                                       <?php echo $question['required'] ? 'required' : ''; ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle rating stars
        document.querySelectorAll('.rating-stars').forEach(container => {
            const stars = container.querySelectorAll('.star');
            const hiddenInput = document.getElementById('rating_' + container.dataset.question);
            
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = this.dataset.rating;
                    
                    // Update stars
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('active');
                        } else {
                            s.classList.remove('active');
                        }
                    });
                    
                    // Update hidden input
                    hiddenInput.value = rating;
                });
                
                star.addEventListener('mouseenter', function() {
                    const rating = this.dataset.rating;
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.style.color = '#ffc107';
                        }
                    });
                });
                
                star.addEventListener('mouseleave', function() {
                    stars.forEach(s => {
                        if (!s.classList.contains('active')) {
                            s.style.color = '#ddd';
                        }
                    });
                });
            });
        });
        
        // Form validation
        document.getElementById('feedbackForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html> 