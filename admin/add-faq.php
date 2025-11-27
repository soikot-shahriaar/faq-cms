<?php
/**
 * Add New FAQ
 * Admin interface for creating new FAQ entries
 */

require_once '../includes/config.php';
require_once '../includes/Database.php';

// Require admin login
requireAdminLogin();

// Initialize database connection
$database = new Database();
$db = $database->connect();

$message = '';
$message_type = '';
$form_data = [
    'question' => '',
    'answer' => '',
    'category' => '',
    'display_order' => 0,
    'is_active' => 1
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Store form data for repopulation
    $form_data = [
        'question' => $question,
        'answer' => $answer,
        'category' => $category,
        'display_order' => $display_order,
        'is_active' => $is_active
    ];
    
    // Validate CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $message = 'Invalid security token. Please try again.';
        $message_type = 'error';
    }
    // Validate required fields
    elseif (empty($question)) {
        $message = 'Question is required.';
        $message_type = 'error';
    }
    elseif (empty($answer)) {
        $message = 'Answer is required.';
        $message_type = 'error';
    }
    elseif (empty($category)) {
        $message = 'Category is required.';
        $message_type = 'error';
    }
    elseif (strlen($question) > 1000) {
        $message = 'Question is too long (maximum 1000 characters).';
        $message_type = 'error';
    }
    elseif (strlen($answer) > 5000) {
        $message = 'Answer is too long (maximum 5000 characters).';
        $message_type = 'error';
    }
    else {
        try {
            // Insert new FAQ
            $query = "INSERT INTO faqs (question, answer, category, display_order, is_active, created_by) VALUES (?, ?, ?, ?, ?, ?)";
            $params = [$question, $answer, $category, $display_order, $is_active, $_SESSION[ADMIN_USER_ID]];
            
            $database->execute($query, $params);
            
            $message = 'FAQ added successfully!';
            $message_type = 'success';
            
            // Clear form data on success
            $form_data = [
                'question' => '',
                'answer' => '',
                'category' => '',
                'display_order' => 0,
                'is_active' => 1
            ];
            
        } catch (Exception $e) {
            $message = 'Failed to add FAQ. Please try again.';
            $message_type = 'error';
            error_log("Add FAQ error: " . $e->getMessage());
        }
    }
}

// Get existing categories for dropdown
$categories = $database->fetchAll("SELECT DISTINCT category FROM faqs ORDER BY category");

$page_title = 'Add New FAQ';
$csrf_token = generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0">FAQ Admin Panel</h1>
                    <p class="mb-0">Welcome, <?php echo htmlspecialchars($_SESSION[ADMIN_USERNAME]); ?>!</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="../index.php" class="btn btn-outline-light me-2" target="_blank">
                        <i class="bi bi-eye"></i> View Site
                    </a>
                    <a href="logout.php" class="btn btn-light">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="manage-faqs.php">
                        <i class="bi bi-question-circle"></i> Manage FAQs
                    </a>
                    <a class="nav-link active" href="add-faq.php">
                        <i class="bi bi-plus-circle"></i> Add New FAQ
                    </a>
                    <a class="nav-link" href="categories.php">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="container-fluid py-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><?php echo $page_title; ?></h2>
                        <a href="manage-faqs.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to FAQs
                        </a>
                    </div>

                    <!-- Messages -->
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Add FAQ Form -->
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="" id="addFaqForm">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="question" name="question" rows="3" 
                                                      maxlength="1000" required 
                                                      placeholder="Enter the frequently asked question..."><?php echo htmlspecialchars($form_data['question']); ?></textarea>
                                            <div class="form-text">
                                                <span id="questionCount">0</span>/1000 characters
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="answer" name="answer" rows="8" 
                                                      maxlength="5000" required 
                                                      placeholder="Enter the detailed answer to the question..."><?php echo htmlspecialchars($form_data['answer']); ?></textarea>
                                            <div class="form-text">
                                                <span id="answerCount">0</span>/5000 characters
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="category" name="category" 
                                                       value="<?php echo htmlspecialchars($form_data['category']); ?>" 
                                                       required placeholder="Enter category" list="categoryList">
                                                <datalist id="categoryList">
                                                    <?php foreach ($categories as $cat): ?>
                                                        <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                            <div class="form-text">
                                                Type a new category or select from existing ones
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="display_order" class="form-label">Display Order</label>
                                            <input type="number" class="form-control" id="display_order" name="display_order" 
                                                   value="<?php echo $form_data['display_order']; ?>" min="0" max="999">
                                            <div class="form-text">
                                                Lower numbers appear first (0 = highest priority)
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                                       <?php echo $form_data['is_active'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="is_active">
                                                    Active (visible to public)
                                                </label>
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-plus-circle"></i> Add FAQ
                                            </button>
                                            <a href="manage-faqs.php" class="btn btn-outline-secondary">
                                                Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-lightbulb"></i> Tips for Writing Good FAQs</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Questions:</h6>
                                    <ul class="small">
                                        <li>Use clear, simple language</li>
                                        <li>Start with question words (What, How, Why, When)</li>
                                        <li>Focus on one topic per question</li>
                                        <li>Use keywords your users would search for</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Answers:</h6>
                                    <ul class="small">
                                        <li>Be concise but comprehensive</li>
                                        <li>Use bullet points for multiple steps</li>
                                        <li>Include relevant links when helpful</li>
                                        <li>Update regularly to keep information current</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Character counters
        function updateCharCount(textareaId, counterId) {
            const textarea = document.getElementById(textareaId);
            const counter = document.getElementById(counterId);
            
            function updateCount() {
                counter.textContent = textarea.value.length;
            }
            
            textarea.addEventListener('input', updateCount);
            updateCount(); // Initial count
        }
        
        // Initialize character counters
        updateCharCount('question', 'questionCount');
        updateCharCount('answer', 'answerCount');
        
        // Form validation
        document.getElementById('addFaqForm').addEventListener('submit', function(e) {
            const question = document.getElementById('question').value.trim();
            const answer = document.getElementById('answer').value.trim();
            const category = document.getElementById('category').value.trim();
            
            if (!question || !answer || !category) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            // Add loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Adding FAQ...';
            submitBtn.disabled = true;
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>

