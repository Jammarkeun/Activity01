<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

// Check if user can teach
$currentUser = getUserById($_SESSION['user_id']);
if ($currentUser['role'] !== 'mentor' && $currentUser['role'] !== 'both') {
    setMessage('error', 'You need to be a mentor to access this page.');
    header("Location: /SkillSphere/pages/dashboard.php");
    exit();
}

// Get categories for lesson creation
$query = "SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC";
$stmt = executeQuery($query);
$categories = $stmt ? $stmt->fetchAll() : [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_lesson'])) {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setMessage('error', 'Invalid request. Please try again.');
        header("Location: /SkillSphere/pages/teach.php");
        exit();
    }
    
    // Sanitize input
    $title = sanitizeInput($_POST['title'] ?? '');
    $categoryId = intval($_POST['category_id'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $difficulty = sanitizeInput($_POST['difficulty'] ?? 'beginner');
    $duration = intval($_POST['duration'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    
    // Validation
    $errors = [];
    if (empty($title) || strlen($title) < 5) {
        $errors[] = 'Title must be at least 5 characters long.';
    }
    
    if (empty($categoryId)) {
        $errors[] = 'Please select a category.';
    }
    
    if (empty($description) || strlen($description) < 20) {
        $errors[] = 'Description must be at least 20 characters long.';
    }
    
    if ($duration <= 0) {
        $errors[] = 'Duration must be greater than 0.';
    }
    
    if ($price < 0) {
        $errors[] = 'Price cannot be negative.';
    }
    
    if (empty($errors)) {
        try {
            // Create lesson
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
            $query = "INSERT INTO lessons (mentor_id, category_id, title, slug, description, difficulty, duration, price, status, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'draft', NOW())";
            
            $params = [
                $_SESSION['user_id'],
                $categoryId,
                $title,
                $slug,
                $description,
                $difficulty,
                $duration,
                $price
            ];
            
            $result = executeQuery($query, $params);
            
            if ($result) {
                $lessonId = getLastInsertId();
                setMessage('success', 'Lesson created successfully! You can now add content to your lesson.');
                header("Location: edit-lesson.php?id=$lessonId");
                exit();
            } else {
                setMessage('error', 'Failed to create lesson. Please try again.');
            }
        } catch (Exception $e) {
            error_log("Lesson creation error: " . $e->getMessage());
            setMessage('error', 'An error occurred. Please try again.');
        }
    } else {
        setMessage('error', implode('<br>', $errors));
    }
    
    header("Location: /SkillSphere/pages/teach.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teach - SkillSphere</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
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
                <h1 class="fw-bold mb-2">Teach on SkillSphere</h1>
                <p class="text-muted">Share your knowledge and earn money by creating courses</p>
            </div>
        </div>
        
        <!-- Display Messages -->
        <?php displayMessage(); ?>
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Create Lesson Form -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Create New Course</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Course Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       required maxlength="255" placeholder="Enter course title">
                                <small class="text-muted">Make it descriptive and engaging</small>
                            </div>
                            
                            <!-- Category -->
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select a category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>">
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          required maxlength="1000" placeholder="Describe what students will learn in this course"></textarea>
                            </div>
                            
                            <div class="row">
                                <!-- Difficulty -->
                                <div class="col-md-6 mb-3">
                                    <label for="difficulty" class="form-label">Difficulty Level</label>
                                    <select class="form-select" id="difficulty" name="difficulty">
                                        <option value="beginner">Beginner</option>
                                        <option value="intermediate">Intermediate</option>
                                        <option value="advanced">Advanced</option>
                                    </select>
                                </div>
                                
                                <!-- Duration -->
                                <div class="col-md-6 mb-3">
                                    <label for="duration" class="form-label">Estimated Duration (minutes)</label>
                                    <input type="number" class="form-control" id="duration" name="duration" 
                                           min="1" max="1440" required placeholder="60">
                                </div>
                            </div>
                            
                            <div class="row">
                                <!-- Price -->
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           min="0" step="0.01" value="0" placeholder="0.00">
                                    <small class="text-muted">Set to 0 for free course</small>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" name="create_lesson" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus-circle me-2"></i>Create Course
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Tips Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Teaching Tips</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 text-primary">
                                        <i class="fas fa-lightbulb"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Engaging Titles</h6>
                                        <p class="text-muted small mb-0">Use clear, benefit-focused titles that attract students</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 text-primary">
                                        <i class="fas fa-video"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Quality Content</h6>
                                        <p class="text-muted small mb-0">Record clear videos with good lighting and audio</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 text-primary">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Student Engagement</h6>
                                        <p class="text-muted small mb-0">Encourage questions and provide timely feedback</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 text-primary">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Track Performance</h6>
                                        <p class="text-muted small mb-0">Monitor student progress and improve your content</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Stats Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Your Teaching Stats</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get teaching stats
                        $query = "SELECT COUNT(*) as total_courses,
                                         SUM(total_earnings) as total_earnings
                                  FROM lessons 
                                  WHERE mentor_id = ?";
                        $stmt = executeQuery($query, [$_SESSION['user_id']]);
                        $stats = $stmt ? $stmt->fetch() : ['total_courses' => 0, 'total_earnings' => 0];
                        
                        $query = "SELECT COUNT(DISTINCT e.user_id) as total_students
                                  FROM lessons l
                                  JOIN enrollments e ON l.id = e.lesson_id
                                  WHERE l.mentor_id = ?";
                        $stmt = executeQuery($query, [$_SESSION['user_id']]);
                        $studentStats = $stmt ? $stmt->fetch() : ['total_students' => 0];
                        ?>
                        
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="h3 fw-bold text-primary"><?= $stats['total_courses'] ?></div>
                                <div class="text-muted small">Courses</div>
                            </div>
                            <div class="col-6">
                                <div class="h3 fw-bold text-primary"><?= $studentStats['total_students'] ?></div>
                                <div class="text-muted small">Students</div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="text-center">
                            <div class="h4 fw-bold text-success">$<?= number_format($stats['total_earnings'], 2) ?></div>
                            <div class="text-muted small">Total Earnings</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>