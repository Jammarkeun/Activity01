<?php
require_once '../includes/security.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);

// Get user statistics
$enrollmentCount = 0;
$completedCount = 0;
$totalPoints = $currentUser['points'] ?? 0;

// Get enrolled lessons
$enrolledLessons = getUserEnrollments($_SESSION['user_id']);
$enrollmentCount = count($enrolledLessons);

// Count completed lessons
foreach ($enrolledLessons as $lesson) {
    if ($lesson['progress'] >= 100) {
        $completedCount++;
    }
}

// Get created lessons if user is a mentor
$createdLessons = [];
if ($currentUser['role'] === 'mentor' || $currentUser['role'] === 'both') {
    $query = "SELECT l.*, COUNT(DISTINCT e.id) as student_count 
              FROM lessons l 
              LEFT JOIN enrollments e ON l.id = e.lesson_id 
              WHERE l.mentor_id = ? 
              GROUP BY l.id 
              ORDER BY l.created_at DESC 
              LIMIT 5";
    $stmt = executeQuery($query, [$_SESSION['user_id']]);
    $createdLessons = $stmt ? $stmt->fetchAll() : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SkillSphere</title>
    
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
    <main class="container py-4 fade-in-section">
        <!-- Welcome Message -->
        <?php displayMessage(); ?>
        
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="fw-bold mb-2">
                    Welcome back, <?= htmlspecialchars($currentUser['first_name']) ?>! 👋
                </h1>
                <p class="text-muted">Here's your learning overview</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 text-primary rounded p-3">
                                    <i class="fas fa-book fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0 fw-bold"><?= $enrollmentCount ?></h3>
                                <p class="text-muted mb-0">Enrolled Courses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 text-success rounded p-3">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0 fw-bold"><?= $completedCount ?></h3>
                                <p class="text-muted mb-0">Completed Courses</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 text-warning rounded p-3">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0 fw-bold"><?= $totalPoints ?></h3>
                                <p class="text-muted mb-0">Total Points</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Enrolled Courses -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">My Enrolled Courses</h5>
                            <a href="discover.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus me-1"></i>Browse More
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($enrolledLessons)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No enrolled courses yet</h5>
                                <p class="text-muted">Start learning by browsing our courses</p>
                                <a href="discover.php" class="btn btn-primary">
                                    Discover Courses
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach (array_slice($enrolledLessons, 0, 3) as $lesson): ?>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-2"><?= htmlspecialchars($lesson['title']) ?></h6>
                                                <div class="progress mb-2" style="height: 8px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: <?= $lesson['progress'] ?>%"
                                                         aria-valuenow="<?= $lesson['progress'] ?>" 
                                                         aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <p class="small text-muted mb-0"><?= round($lesson['progress']) ?>% complete</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teaching Section (if mentor) -->
        <?php if ($currentUser['role'] === 'mentor' || $currentUser['role'] === 'both'): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">My Courses</h5>
                                <a href="teach.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i>Create Course
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($createdLessons)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No courses created yet</h5>
                                    <p class="text-muted">Start sharing your knowledge with students</p>
                                    <a href="teach.php" class="btn btn-primary">
                                        Create Your First Course
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Title</th>
                                                <th>Status</th>
                                                <th>Students</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($createdLessons as $lesson): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($lesson['title']) ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= $lesson['status'] === 'published' ? 'success' : 'warning' ?>">
                                                            <?= ucfirst($lesson['status']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= $lesson['student_count'] ?? 0 ?></td>
                                                    <td><?= formatDate($lesson['created_at']) ?></td>
                                                    <td>
                                                        <a href="lesson.php?id=<?= $lesson['id'] ?>" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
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
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
