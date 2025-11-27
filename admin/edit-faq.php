<?php
/**
 * Edit FAQ
 * Admin interface for editing existing FAQ entries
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
$faq_id = (int)($_GET['id'] ?? 0);

// Validate FAQ ID
if ($faq_id <= 0) {
    redirect('manage-faqs.php');
}

// Get FAQ data
try {
    $faq = $database->fetchOne("SELECT * FROM faqs WHERE id = ?", [$faq_id]);
    if (!$faq) {
        redirect('manage-faqs.php');
    }
} catch (Exception $e) {
    redirect('manage-faqs.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $answer = trim($_POST['answer'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $csrf_token = $_POST['csrf_token'] ?? '';
    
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
            // Update FAQ
            $query = "UPDATE faqs SET question = ?, answer = ?, category = ?, display_order = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $params = [$question, $answer, $category, $display_order, $is_active, $faq_id];
            
            $database->execute($query, $params);
            
            $message = 'FAQ updated successfully!';
            $message_type = 'success';
            
            // Refresh FAQ data
            $faq = $database->fetchOne("SELECT * FROM faqs WHERE id = ?", [$faq_id]);
            
        } catch (Exception $e) {
            $message = 'Failed to update FAQ. Please try again.';
            $message_type = 'error';
            error_log("Edit FAQ error: " . $e->getMessage());
        }
    }
}

// Get existing categories for dropdown
$categories = $database->fetchAll("SELECT DISTINCT category FROM faqs ORDER BY category");

$page_title = 'Edit FAQ';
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
                    <a class="nav-link active" href="manage-faqs.php">
                        <i class="bi bi-question-circle"></i> Manage FAQs
                    </a>
                    <a class="nav-link" href="add-faq.php">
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
                        <div>
                            <a href="manage-faqs.php" class="btn btn-outline-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Back to FAQs
                            </a>
                            <a href="add-faq.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Add New FAQ
                            </a>
                        </div>
                    </div>

                    <!-- Messages -->
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Edit FAQ Form -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Edit FAQ #<?php echo $faq['id']; ?></h5>
                            <small class="text-muted">
                                Created: <?php echo date('F j, Y \a\t g:i A', strtotime($faq['created_at'])); ?>
                                <?php if ($faq['updated_at'] !== $faq['created_at']): ?>
                                    | Last updated: <?php echo date('F j, Y \a\t g:i A', strtotime($faq['updated_at'])); ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" id="editFaqForm">
                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="question" name="question" rows="3" 
                                                      maxlength="1000" required 
                                                      placeholder="Enter the frequently asked question..."><?php echo htmlspecialchars($faq['question']); ?></textarea>
                                            <div class="form-text">
                                                <span id="questionCount">0</span>/1000 characters
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="answer" name="answer" rows="8" 
                                                      maxlength="5000" required 
                                                      placeholder="Enter the detailed answer to the question..."><?php echo htmlspecialchars($faq['answer']); ?></textarea>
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
                                                       value="<?php echo htmlspecialchars($faq['category']); ?>" 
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
                                                   value="<?php echo $faq['display_order']; ?>" min="0" max="999">
                                            <div class="form-text">
                                                Lower numbers appear first (0 = highest priority)
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                                       <?php echo $faq['is_active'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="is_active">
                                                    Active (visible to public)
                                                </label>
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-check-circle"></i> Update FAQ
                                            </button>
                                            <a href="manage-faqs.php" class="btn btn-outline-secondary">
                                                Cancel
                                            </a>
                                        </div>

                                        <!-- Danger Zone -->
                                        <div class="mt-4 pt-3 border-top">
                                            <h6 class="text-danger">Danger Zone</h6>
                                            <form method="POST" action="manage-faqs.php" 
                                                  onsubmit="return confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')" 
                                                  style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                                    <i class="bi bi-trash"></i> Delete FAQ
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Preview Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-eye"></i> Preview</h5>
                        </div>
                        <div class="card-body">
                            <div class="accordion" id="previewAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#previewCollapse">
                                            <span class="badge bg-secondary me-2"><?php echo htmlspecialchars($faq['category']); ?></span>
                                            <span id="previewQuestion"><?php echo htmlspecialchars($faq['question']); ?></span>
                                        </button>
                                    </h2>
                                    <div id="previewCollapse" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <div id="previewAnswer"><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></div>
                                            <small class="text-muted d-block mt-2">
                                                Last updated: <?php echo date('F j, Y', strtotime($faq['updated_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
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
        
        // Live preview updates
        document.getElementById('question').addEventListener('input', function() {
            document.getElementById('previewQuestion').textContent = this.value || 'Question preview...';
        });
        
        document.getElementById('answer').addEventListener('input', function() {
            const previewAnswer = document.getElementById('previewAnswer');
            previewAnswer.innerHTML = this.value.replace(/\n/g, '<br>') || 'Answer preview...';
        });
        
        document.getElementById('category').addEventListener('input', function() {
            const badge = document.querySelector('#previewAccordion .badge');
            badge.textContent = this.value || 'Category';
        });
        
        // Form validation
        document.getElementById('editFaqForm').addEventListener('submit', function(e) {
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
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Updating FAQ...';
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

