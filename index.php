<?php
/**
 * FAQ CMS - Public Interface
 * Main page for displaying FAQs to visitors
 */

require_once 'includes/config.php';
require_once 'includes/Database.php';

// Initialize database connection
$database = new Database();
$db = $database->connect();

// Get search query if provided
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * FAQS_PER_PAGE;

// Build query based on filters
$whereClause = "WHERE is_active = 1";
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

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM faqs $whereClause";
$totalResult = $database->fetchOne($countQuery, $params);
$totalFAQs = $totalResult['total'];
$totalPages = ceil($totalFAQs / FAQS_PER_PAGE);

// Get FAQs
$query = "SELECT * FROM faqs $whereClause ORDER BY display_order ASC, created_at DESC LIMIT ? OFFSET ?";
$faqParams = $params;
$faqParams[] = (int)FAQS_PER_PAGE;
$faqParams[] = (int)$offset;
$faqs = $database->fetchAll($query, $faqParams);

// Get all categories for filter dropdown
$categoriesQuery = "SELECT DISTINCT category FROM faqs WHERE is_active = 1 ORDER BY category";
$categories = $database->fetchAll($categoriesQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Modern Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="brand-icon me-2">
                    <i class="bi bi-question-circle-fill"></i>
                </div>
                <span class="brand-text"><?php echo SITE_NAME; ?></span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link " href="index.php">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faqs">
                            <i class="bi bi-question-circle me-1"></i>FAQs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">
                            <i class="bi bi-envelope me-1"></i>Contact
                        </a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <a class="nav-link admin-link" href="admin/login.php">
                        <i class="bi bi-shield-lock me-1"></i>Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Enhanced Hero Section -->
    <div class="hero-section">
        <div class="hero-background"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10 text-center">
                    <div class="hero-content">
                        <div class="hero-icon mb-4">
                            <i class="bi bi-search-heart"></i>
                        </div>
                        <h1 class="hero-title mb-4">Find Answers to Your Questions</h1>
                        <p class="hero-subtitle mb-5">Discover comprehensive answers to frequently asked questions. Our knowledge base is designed to help you find the information you need quickly and efficiently.</p>
                        
                        <!-- Quick Stats -->
                        <div class="hero-stats row justify-content-center mb-5">
                            <div class="col-md-4 col-6">
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $totalFAQs; ?>+</div>
                                    <div class="stat-label">Questions</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-6">
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo count($categories); ?>+</div>
                                    <div class="stat-label">Categories</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-6">
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Available</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                
                <!-- Search and Filter Form -->
                <div class="search-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-search me-2"></i>Search & Filter</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Search questions and answers..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-4">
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
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-2"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- FAQ Results -->
                <?php if (empty($faqs)): ?>
                    <div class="alert alert-info">
                        <h4>No FAQs found</h4>
                        <p>There are no FAQs matching your search criteria. Please try different keywords or browse all categories.</p>
                    </div>
                <?php else: ?>
                    <div class="accordion" id="faqAccordion">
                        <?php foreach ($faqs as $index => $faq): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?php echo $faq['id']; ?>">
                                    <button class="accordion-button collapsed" type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse<?php echo $faq['id']; ?>" 
                                            aria-expanded="false" 
                                            aria-controls="collapse<?php echo $faq['id']; ?>">
                                        <span class="badge bg-secondary me-2"><?php echo htmlspecialchars($faq['category']); ?></span>
                                        <?php echo htmlspecialchars($faq['question']); ?>
                                    </button>
                                </h2>
                                <div id="collapse<?php echo $faq['id']; ?>" 
                                     class="accordion-collapse collapse" 
                                     aria-labelledby="heading<?php echo $faq['id']; ?>" 
                                     data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                        <small class="text-muted d-block mt-2">
                                            Last updated: <?php echo date('F j, Y', strtotime($faq['updated_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="FAQ pagination" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">Previous</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $totalPages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($category); ?>">Next</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Results Info -->
                <div class="mt-3">
                    <small class="text-muted">
                        Showing <?php echo count($faqs); ?> of <?php echo $totalFAQs; ?> FAQs
                        <?php if (!empty($search) || !empty($category)): ?>
                            | <a href="index.php" class="text-decoration-none">Clear filters</a>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-widget">
                        <div class="footer-brand d-flex align-items-center mb-3">
                            <div class="brand-icon me-2">
                                <i class="bi bi-question-circle-fill"></i>
                            </div>
                            <span class="brand-text"><?php echo SITE_NAME; ?></span>
                        </div>
                        <p class="footer-description">
                            Your comprehensive knowledge base for finding answers to frequently asked questions. 
                            We're here to help you get the information you need quickly and efficiently.
                        </p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title">Quick Links</h5>
                        <ul class="footer-links">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="#faqs">FAQs</a></li>
                            <li><a href="#contact">Contact</a></li>
                            <li><a href="admin/login.php">Admin</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title">Categories</h5>
                        <ul class="footer-links">
                            <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                                <li><a href="?category=<?php echo urlencode($cat['category']); ?>"><?php echo htmlspecialchars($cat['category']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-widget">
                        <h5 class="footer-title">Contact Info</h5>
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="bi bi-envelope me-2"></i>
                                <span>support@example.com</span>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-telephone me-2"></i>
                                <span>+1 (555) 123-4567</span>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-clock me-2"></i>
                                <span>24/7 Support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="copyright">
                            © 2025 <?php echo SITE_NAME; ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="developer">
                            Developed by</i> by 
                            <a href="https://rivertheme.com" target="_blank" rel="noopener">RiverTheme</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

