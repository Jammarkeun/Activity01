<?php
require_once '../includes/security.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get current user
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = $isLoggedIn ? getUserById($_SESSION['user_id']) : null;

// Get categories for filtering
$query = "SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order ASC";
$stmt = executeQuery($query);
$categories = $stmt ? $stmt->fetchAll() : [];

// Get lessons with filters
$categoryFilter = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$searchQuery = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';

$sql = "SELECT l.*, u.first_name, u.last_name, 
        COALESCE(AVG(r.rating), 0) as avg_rating,
        COUNT(DISTINCT e.id) as enrollment_count
        FROM lessons l 
        JOIN users u ON l.mentor_id = u.id 
        LEFT JOIN reviews r ON l.id = r.lesson_id 
        LEFT JOIN enrollments e ON l.id = e.lesson_id 
        WHERE l.status = 'published'";

$params = [];

if ($categoryFilter) {
    $sql .= " AND l.category_id = (SELECT id FROM categories WHERE slug = ?)";
    $params[] = $categoryFilter;
}

if ($searchQuery) {
    $sql .= " AND (l.title LIKE ? OR l.description LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$sql .= " GROUP BY l.id ORDER BY l.created_at DESC LIMIT 12";

$stmt = executeQuery($sql, $params);
$lessons = $stmt ? $stmt->fetchAll() : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Skills - SkillSphere</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS - 2025 Ultra-Modern UI -->
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <?php include '../includes/navbar.php'; ?>
    
    <!-- Main Content -->
    <main class="container py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="fw-bold mb-2">Discover Skills</h1>
                <p class="text-muted">Find courses that match your interests and goals</p>
            </div>
        </div>
        
        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-12">
            <main class="container py-4 fade-in-section">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control" name="q" 
                                           placeholder="Search courses..." value="<?= htmlspecialchars($searchQuery) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" name="category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['slug'] ?>" <?= $categoryFilter === $category['slug'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Category Filter Chips -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <a href="/SkillSphere/pages/discover.php" class="btn btn-outline-primary <?= !$categoryFilter ? 'active' : '' ?>">
                        All Courses
                    </a>
                    <?php foreach ($categories as $category): ?>
                        <a href="/SkillSphere/pages/discover.php?category=<?= $category['slug'] ?>" 
                           class="btn btn-outline-primary <?= $categoryFilter === $category['slug'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Courses Grid -->
        <?php if (empty($lessons)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No courses found</h5>
                            <p class="text-muted">Try adjusting your search or filter criteria</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($lessons as $lesson): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm lesson-card">
                            <?php if (!empty($lesson['thumbnail'])): ?>
                                <img src="/SkillSphere/uploads/lessons/<?= $lesson['thumbnail'] ?>" 
                                     class="card-img-top" alt="<?= htmlspecialchars($lesson['title']) ?>" 
                                     style="height: 180px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" 
                                     style="height: 180px;">
                                    <i class="fas fa-book fa-3x text-primary"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-primary"><?= $lesson['difficulty'] ?></span>
                                </div>
                                
                                <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($lesson['title']) ?></h5>
                                
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= htmlspecialchars(substr($lesson['description'], 0, 100)) ?>...
                                </p>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <?php if (!empty($lesson['profile_picture'])): ?>
                                            <img src="/SkillSphere/uploads/profiles/<?= $lesson['profile_picture'] ?>" 
                                                 alt="Instructor" class="rounded-circle" width="32" height="32">
                                        <?php else: ?>
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1 ms-2 small">
                                        <div class="fw-semibold"><?= htmlspecialchars($lesson['first_name'] . ' ' . $lesson['last_name']) ?></div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="small">
                                        <i class="fas fa-star text-warning me-1"></i>
                                        <span class="fw-bold"><?= round($lesson['avg_rating'], 1) ?></span>
                                        <span class="text-muted">(<?= $lesson['review_count'] ?? 0 ?>)</span>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="fas fa-users me-1"></i>
                                        <?= $lesson['enrollment_count'] ?> students
                                    </div>
                                </div>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="h5 mb-0 fw-bold">
                                            <?php if ($lesson['price'] > 0): ?>
                                                $<?= number_format($lesson['price'], 2) ?>
                                            <?php else: ?>
                                                <span class="text-success">FREE</span>
                                            <?php endif; ?>
                                        </div>
                                        <a href="/SkillSphere/pages/lesson.php?id=<?= $lesson['id'] ?>" 
                                           class="btn btn-primary btn-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>