<?php
/**
 * Manage FAQs
 * Admin interface for viewing, editing, and deleting FAQs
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

// Handle actions (delete, toggle status)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $faq_id = (int)($_POST['faq_id'] ?? 0);
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Verify CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $message = 'Invalid security token.';
        $message_type = 'error';
    } elseif ($faq_id <= 0) {
        $message = 'Invalid FAQ ID.';
        $message_type = 'error';
    } else {
        try {
            switch ($action) {
                case 'delete':
                    $database->execute("DELETE FROM faqs WHERE id = ?", [$faq_id]);
                    $message = 'FAQ deleted successfully.';
                    $message_type = 'success';
                    break;
                    
                case 'toggle_status':
                    $database->execute("UPDATE faqs SET is_active = NOT is_active WHERE id = ?", [$faq_id]);
                    $message = 'FAQ status updated successfully.';
                    $message_type = 'success';
                    break;
                    
                default:
                    $message = 'Invalid action.';
                    $message_type = 'error';
            }
        } catch (Exception $e) {
            $message = 'Operation failed. Please try again.';
            $message_type = 'error';
            error_log("FAQ management error: " . $e->getMessage());
        }
    }
}

// Get filter parameters
$search = sanitizeInput($_GET['search'] ?? '');
$category = sanitizeInput($_GET['category'] ?? '');
$status = sanitizeInput($_GET['status'] ?? '');

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build query
$whereClause = "WHERE 1=1";
$params = [];

if (!empty($search)) {
    $whereClause .= " AND (question LIKE ? OR answer LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $whereClause .= " AND category = ?";
    $params[] = $category;
}

if ($status !== '') {
    $whereClause .= " AND is_active = ?";
    $params[] = (int)$status;
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM faqs $whereClause";
$totalResult = $database->fetchOne($countQuery, $params);
$total_faqs = $totalResult['total'];
$total_pages = ceil($total_faqs / $per_page);

// Get FAQs
$query = "SELECT * FROM faqs $whereClause ORDER BY display_order ASC, created_at DESC LIMIT ? OFFSET ?";
$faqParams = $params;
$faqParams[] = (int)$per_page;
$faqParams[] = (int)$offset;
$faqs = $database->fetchAll($query, $faqParams);

// Get all categories for filter
$categories = $database->fetchAll("SELECT DISTINCT category FROM faqs ORDER BY category");

$page_title = 'Manage FAQs';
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
                        <a href="add-faq.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add New FAQ
                        </a>
                    </div>

                    <!-- Messages -->
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Filters -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="GET" action="" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="search" 
                                           placeholder="Search questions and answers..." 
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-select">
                                        <option value="">All Categories</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                                    <?php echo $category === $cat['category'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['category']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="1" <?php echo $status === '1' ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?php echo $status === '0' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                </div>
                                <div class="col-md-1">
                                    <a href="manage-faqs.php" class="btn btn-outline-secondary w-100">Clear</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- FAQs Table -->
                    <div class="card">
                        <div class="card-body">
                            <?php if (empty($faqs)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-question-circle display-4 text-muted"></i>
                                    <h5 class="mt-3">No FAQs Found</h5>
                                    <p class="text-muted">
                                        <?php if (!empty($search) || !empty($category) || $status !== ''): ?>
                                            No FAQs match your filter criteria.
                                        <?php else: ?>
                                            You haven't created any FAQs yet.
                                        <?php endif; ?>
                                    </p>
                                    <a href="add-faq.php" class="btn btn-primary">Add First FAQ</a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Question</th>
                                                <th>Category</th>
                                                <th>Status</th>
                                                <th>Order</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($faqs as $faq): ?>
                                                <tr>
                                                    <td>
                                                        <div class="text-truncate" style="max-width: 300px;" title="<?php echo htmlspecialchars($faq['question']); ?>">
                                                            <?php echo htmlspecialchars($faq['question']); ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            <?php echo htmlspecialchars($faq['category']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($faq['is_active']): ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo $faq['display_order']; ?></td>
                                                    <td>
                                                        <small class="text-muted">
                                                            <?php echo date('M j, Y', strtotime($faq['created_at'])); ?>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="


group" size="sm">
                                                            <a href="edit-faq.php?id=<?php echo $faq['id']; ?>" 
                                                               class="btn btn-outline-primary btn-sm" title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            
                                                            <form method="POST" style="display: inline;" 
                                                                  onsubmit="return confirm('Are you sure you want to <?php echo $faq['is_active'] ? 'deactivate' : 'activate'; ?> this FAQ?')">
                                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                                <input type="hidden" name="action" value="toggle_status">
                                                                <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                                                <button type="submit" class="btn btn-outline-<?php echo $faq['is_active'] ? 'warning' : 'success'; ?> btn-sm" 
                                                                        title="<?php echo $faq['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                                                    <i class="bi bi-<?php echo $faq['is_active'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                                </button>
                                                            </form>
                                                            
                                                            <form method="POST" style="display: inline;" 
                                                                  onsubmit="return confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')">
                                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                                <input type="hidden" name="action" value="delete">
                                                                <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <?php if ($total_pages > 1): ?>
                                    <nav aria-label="FAQ pagination" class="mt-4">
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&status=<?php echo urlencode($status); ?>">Previous</a>
                                                </li>
                                            <?php endif; ?>

                                            <?php
                                            $start = max(1, $page - 2);
                                            $end = min($total_pages, $page + 2);
                                            
                                            for ($i = $start; $i <= $end; $i++):
                                            ?>
                                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&status=<?php echo urlencode($status); ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>

                                            <?php if ($page < $total_pages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>&status=<?php echo urlencode($status); ?>">Next</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>

                                <!-- Results Info -->
                                <div class="mt-3">
                                    <small class="text-muted">
                                        Showing <?php echo count($faqs); ?> of <?php echo $total_faqs; ?> FAQs
                                        (Page <?php echo $page; ?> of <?php echo $total_pages; ?>)
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this FAQ? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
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

