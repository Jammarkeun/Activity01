<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

// Get lesson ID
$lessonId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$lessonId) {
    setMessage('error', 'Invalid lesson ID.');
    header("Location: /SkillSphere/pages/teach.php");
    exit();
}

// Get lesson details and verify ownership
$query = "SELECT l.*, c.name as category_name 
          FROM lessons l 
          JOIN categories c ON l.category_id = c.id 
          WHERE l.id = ? AND l.mentor_id = ?";
$stmt = executeQuery($query, [$lessonId, $_SESSION['user_id']]);
$lesson = $stmt ? $stmt->fetch() : null;

if (!$lesson) {
    setMessage('error', 'Lesson not found or you do not have permission to edit it.');
    header("Location: /SkillSphere/pages/teach.php");
    exit();
}

// Get categories
$query = "SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC";
$stmt = executeQuery($query);
$categories = $stmt ? $stmt->fetchAll() : [];

// Handle lesson update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_lesson'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        setMessage('error', 'Invalid request. Please try again.');
    } else {
        $title = sanitizeInput($_POST['title'] ?? '');
        $categoryId = intval($_POST['category_id'] ?? 0);
        $description = sanitizeInput($_POST['description'] ?? '');
        $difficulty = sanitizeInput($_POST['difficulty'] ?? 'beginner');
        $duration = intval($_POST['duration'] ?? 0);
        $price = floatval($_POST['price'] ?? 0);
        $status = sanitizeInput($_POST['status'] ?? 'draft');
        
        $errors = [];
        if (empty($title) || strlen($title) < 5) $errors[] = 'Title must be at least 5 characters.';
        if (empty($categoryId)) $errors[] = 'Please select a category.';
        if (empty($description) || strlen($description) < 20) $errors[] = 'Description must be at least 20 characters.';
        if ($duration <= 0) $errors[] = 'Duration must be greater than 0.';
        if ($price < 0) $errors[] = 'Price cannot be negative.';
        
        if (empty($errors)) {
            try {
                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
                $query = "UPDATE lessons SET category_id = ?, title = ?, slug = ?, description = ?, 
                          difficulty = ?, duration = ?, price = ?, status = ?, updated_at = NOW() 
                          WHERE id = ?";
                $params = [$categoryId, $title, $slug, $description, $difficulty, $duration, $price, $status, $lessonId];
                
                if (executeQuery($query, $params)) {
                    setMessage('success', 'Course updated successfully!');
                    header("Location: edit-lesson.php?id=$lessonId");
                    exit();
                } else {
                    setMessage('error', 'Failed to update course.');
                }
            } catch (Exception $e) {
                error_log("Lesson update error: " . $e->getMessage());
                setMessage('error', 'An error occurred.');
            }
        } else {
            setMessage('error', implode('<br>', $errors));
        }
    }
}

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - SkillSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <main class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-2">Edit Course</h1>
                        <p class="text-muted"><?= htmlspecialchars($lesson['title']) ?></p>
                    </div>
                    <a href="/SkillSphere/pages/my-lessons.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to My Lessons
                    </a>
                </div>
            </div>
        </div>
        
        <?php displayMessage(); ?>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Course Details</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Course Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= htmlspecialchars($lesson['title']) ?>" required maxlength="255">
                            </div>
                            
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" <?= $lesson['category_id'] == $category['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          required maxlength="1000"><?= htmlspecialchars($lesson['description']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="difficulty" class="form-label">Difficulty Level</label>
                                    <select class="form-select" id="difficulty" name="difficulty">
                                        <option value="beginner" <?= $lesson['difficulty'] == 'beginner' ? 'selected' : '' ?>>Beginner</option>
                                        <option value="intermediate" <?= $lesson['difficulty'] == 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                        <option value="advanced" <?= $lesson['difficulty'] == 'advanced' ? 'selected' : '' ?>>Advanced</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="duration" class="form-label">Duration (minutes)</label>
                                    <input type="number" class="form-control" id="duration" name="duration" 
                                           min="1" max="1440" value="<?= $lesson['duration'] ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price ($)</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           min="0" step="0.01" value="<?= $lesson['price'] ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="draft" <?= $lesson['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="published" <?= $lesson['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                                        <option value="archived" <?= $lesson['status'] == 'archived' ? 'selected' : '' ?>>Archived</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" name="update_lesson" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                                <a href="/SkillSphere/pages/lesson.php?id=<?= $lessonId ?>" class="btn btn-outline-secondary">
                                    View Course
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Course Stats</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $query = "SELECT COUNT(*) as student_count FROM enrollments WHERE lesson_id = ?";
                        $stmt = executeQuery($query, [$lessonId]);
                        $stats = $stmt ? $stmt->fetch() : ['student_count' => 0];
                        
                        $query = "SELECT COALESCE(AVG(rating), 0) as avg_rating, COUNT(*) as review_count 
                                  FROM reviews WHERE lesson_id = ?";
                        $stmt = executeQuery($query, [$lessonId]);
                        $ratings = $stmt ? $stmt->fetch() : ['avg_rating' => 0, 'review_count' => 0];
                        ?>
                        
                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <div class="h3 fw-bold text-primary"><?= $stats['student_count'] ?></div>
                                <div class="text-muted small">Students</div>
                            </div>
                            <div class="col-6">
                                <div class="h3 fw-bold text-warning">
                                    <?= round($ratings['avg_rating'], 1) ?> <i class="fas fa-star small"></i>
                                </div>
                                <div class="text-muted small"><?= $ratings['review_count'] ?> Reviews</div>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <span class="badge bg-<?= $lesson['status'] == 'published' ? 'success' : ($lesson['status'] == 'draft' ? 'warning' : 'secondary') ?> p-2">
                                Status: <?= ucfirst($lesson['status']) ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/SkillSphere/pages/lesson.php?id=<?= $lessonId ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-2"></i>Preview Course
                            </a>
                            <a href="/SkillSphere/pages/my-lessons.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-list me-2"></i>All My Courses
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
