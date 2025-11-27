<?php
/**
 * Categories Management
 * Admin interface for viewing FAQ categories and statistics
 */

require_once '../includes/config.php';
require_once '../includes/Database.php';

// Require admin login
requireAdminLogin();

// Initialize database connection
$database = new Database();
$db = $database->connect();

// Get category statistics
$categoryStats = $database->fetchAll("
    SELECT 
        category,
        COUNT(*) as total_faqs,
        SUM(is_active) as active_faqs,
        COUNT(*) - SUM(is_active) as inactive_faqs
    FROM faqs 
    GROUP BY category 
    ORDER BY category
");

$page_title = 'Categories';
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
                    <a class="nav-link" href="add-faq.php">
                        <i class="bi bi-plus-circle"></i> Add New FAQ
                    </a>
                    <a class="nav-link active" href="categories.php">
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

                    <!-- Categories Overview -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Category Statistics</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($categoryStats)): ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-tags display-4 text-muted"></i>
                                    <h5 class="mt-3">No Categories Yet</h5>
                                    <p class="text-muted">Categories will appear here once you add FAQs.</p>
                                    <a href="add-faq.php" class="btn btn-primary">Add First FAQ</a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Total FAQs</th>
                                                <th>Active</th>
                                                <th>Inactive</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($categoryStats as $stat): ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge bg-secondary fs-6">
                                                            <?php echo htmlspecialchars($stat['category']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong><?php echo $stat['total_faqs']; ?></strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success">
                                                            <?php echo $stat['active_faqs']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($stat['inactive_faqs'] > 0): ?>
                                                            <span class="badge bg-warning">
                                                                <?php echo $stat['inactive_faqs']; ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="text-muted">0</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group" size="sm">
                                                            <a href="manage-faqs.php?category=<?php echo urlencode($stat['category']); ?>" 
                                                               class="btn btn-outline-primary btn-sm" title="View FAQs">
                                                                <i class="bi bi-eye"></i> View
                                                            </a>
                                                            <a href="add-faq.php" 
                                                               class="btn btn-outline-success btn-sm" title="Add FAQ to this category">
                                                                <i class="bi bi-plus"></i> Add FAQ
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Summary -->
                                <div class="row mt-4">
                                    <div class="col-md-3">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body text-center">
                                                <h4><?php echo count($categoryStats); ?></h4>
                                                <small>Total Categories</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h4><?php echo array_sum(array_column($categoryStats, 'total_faqs')); ?></h4>
                                                <small>Total FAQs</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-info text-white">
                                            <div class="card-body text-center">
                                                <h4><?php echo array_sum(array_column($categoryStats, 'active_faqs')); ?></h4>
                                                <small>Active FAQs</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-warning text-white">
                                            <div class="card-body text-center">
                                                <h4><?php echo array_sum(array_column($categoryStats, 'inactive_faqs')); ?></h4>
                                                <small>Inactive FAQs</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-lightbulb"></i> Category Management Tips</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Best Practices:</h6>
                                    <ul class="small">
                                        <li>Use clear, descriptive category names</li>
                                        <li>Keep categories broad enough to group related questions</li>
                                        <li>Avoid creating too many categories (5-10 is usually optimal)</li>
                                        <li>Use consistent naming conventions</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Category Examples:</h6>
                                    <ul class="small">
                                        <li><strong>General</strong> - Basic information and overview</li>
                                        <li><strong>Account</strong> - User account and profile questions</li>
                                        <li><strong>Technical</strong> - Technical support and troubleshooting</li>
                                        <li><strong>Billing</strong> - Payment and subscription questions</li>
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
</body>
</html>

