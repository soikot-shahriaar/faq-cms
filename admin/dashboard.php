<?php
/**
 * Admin Dashboard
 * Main admin interface for FAQ management
 */

require_once '../includes/config.php';
require_once '../includes/Database.php';

// Require admin login
requireAdminLogin();

// Initialize database connection
$database = new Database();
$db = $database->connect();

// Get statistics
$totalFAQs = $database->fetchOne("SELECT COUNT(*) as count FROM faqs")['count'];
$activeFAQs = $database->fetchOne("SELECT COUNT(*) as count FROM faqs WHERE is_active = 1")['count'];
$totalCategories = $database->fetchOne("SELECT COUNT(DISTINCT category) as count FROM faqs")['count'];

// Get recent FAQs
$recentFAQs = $database->fetchAll(
    "SELECT id, question, category, is_active, created_at FROM faqs ORDER BY created_at DESC LIMIT 5"
);

$page_title = 'Dashboard';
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
                <div class="col-md-6 text-white">
                    <h1 class="mb-0 text-white">FAQ Admin Panel</h1>
                    <p class="mb-0 text-white">Welcome, <?php echo htmlspecialchars($_SESSION[ADMIN_USERNAME]); ?>!</p>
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
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="manage-faqs.php">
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
                    <h2 class="mb-4"><?php echo $page_title; ?></h2>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="card stats-card">
                                <div class="card-body text-center">
                                    <div class="stats-number"><?php echo $totalFAQs; ?></div>
                                    <div class="stats-label">Total FAQs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card stats-card">
                                <div class="card-body text-center">
                                    <div class="stats-number"><?php echo $activeFAQs; ?></div>
                                    <div class="stats-label">Active FAQs</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card stats-card">
                                <div class="card-body text-center">
                                    <div class="stats-number"><?php echo $totalCategories; ?></div>
                                    <div class="stats-label">Categories</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="search-card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="add-faq.php" class="btn btn-primary w-100">
                                                <i class="bi bi-plus-circle"></i> Add New FAQ
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="manage-faqs.php" class="btn btn-outline-primary w-100">
                                                <i class="bi bi-list-ul"></i> Manage FAQs
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="../index.php" class="btn btn-outline-secondary w-100" target="_blank">
                                                <i class="bi bi-eye"></i> View Public Site
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="categories.php" class="btn btn-outline-info w-100">
                                                <i class="bi bi-tags"></i> Manage Categories
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent FAQs -->
                    <div class="row">
                        <div class="col-12">
                            <div class="search-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent FAQs</h5>
                                    <a href="manage-faqs.php" class="btn btn-sm btn-outline-primary">View All</a>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($recentFAQs)): ?>
                                        <div class="text-center py-4">
                                            <i class="bi bi-question-circle display-4 text-muted"></i>
                                            <h5 class="mt-3">No FAQs Yet</h5>
                                            <p class="text-muted">Start by adding your first FAQ entry.</p>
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
                                                        <th>Created</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($recentFAQs as $faq): ?>
                                                        <tr>
                                                            <td>
                                                                <div class="text-truncate" style="max-width: 300px;">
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
                                                            <td>
                                                                <small class="text-muted">
                                                                    <?php echo date('M j, Y', strtotime($faq['created_at'])); ?>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <a href="edit-faq.php?id=<?php echo $faq['id']; ?>" 
                                                                   class="btn btn-sm btn-outline-primary">
                                                                    <i class="bi bi-pencil"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

