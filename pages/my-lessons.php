<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);

// Get enrolled lessons
$enrolledLessons = getUserEnrollments($_SESSION['user_id']);

// Get created lessons if user is a mentor
$createdLessons = [];
if ($currentUser['role'] === 'mentor' || $currentUser['role'] === 'both') {
    $query = "SELECT l.*, 
              COUNT(DISTINCT e.id) as student_count,
              COALESCE(AVG(r.rating), 0) as avg_rating,
              COUNT(DISTINCT r.id) as review_count
              FROM lessons l 
              LEFT JOIN enrollments e ON l.id = e.lesson_id 
              LEFT JOIN reviews r ON l.id = r.lesson_id
              WHERE l.mentor_id = ? 
              GROUP BY l.id 
              ORDER BY l.created_at DESC";
    $stmt = executeQuery($query, [$_SESSION['user_id']]);
    $createdLessons = $stmt ? $stmt->fetchAll() : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Lessons - SkillSphere</title>
    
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
                <h1 class="fw-bold mb-2">My Lessons</h1>
                <p class="text-muted">Manage your enrolled courses and teaching content</p>
            </div>
        </div>

        <!-- Display Messages -->
        <?php displayMessage(); ?>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="enrolled-tab" data-bs-toggle="tab" data-bs-target="#enrolled" type="button" role="tab">
                    <i class="fas fa-book-reader me-2"></i>Enrolled Courses (<?= count($enrolledLessons) ?>)
                </button>
            </li>
            <?php if ($currentUser['role'] === 'mentor' || $currentUser['role'] === 'both'): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="teaching-tab" data-bs-toggle="tab" data-bs-target="#teaching" type="button" role="tab">
                    <i class="fas fa-chalkboard-teacher me-2"></i>My Courses (<?= count($createdLessons) ?>)
                </button>
            </li>
            <?php endif; ?>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="myTabContent">
            <!-- Enrolled Courses Tab -->
            <div class="tab-pane fade show active" id="enrolled" role="tabpanel">
                <?php if (empty($enrolledLessons)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No enrolled courses yet</h5>
                            <p class="text-muted">Start learning by browsing our course catalog</p>
                            <a href="/SkillSphere/pages/discover.php" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Discover Courses
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($enrolledLessons as $lesson): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm">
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
                                        <h5 class="card-title fw-bold mb-3"><?= htmlspecialchars($lesson['title']) ?></h5>
                                        
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="small text-muted">Progress</span>
                                                <span class="small fw-semibold"><?= round($lesson['progress']) ?>%</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: <?= $lesson['progress'] ?>%"
                                                     aria-valuenow="<?= $lesson['progress'] ?>" 
                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-auto">
                                            <a href="/SkillSphere/pages/lesson.php?id=<?= $lesson['id'] ?>" 
                                               class="btn btn-primary w-100">
                                                <?php if ($lesson['progress'] >= 100): ?>
                                                    <i class="fas fa-redo me-2"></i>Review Course
                                                <?php elseif ($lesson['progress'] > 0): ?>
                                                    <i class="fas fa-play me-2"></i>Continue Learning
                                                <?php else: ?>
                                                    <i class="fas fa-play me-2"></i>Start Course
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Teaching Courses Tab -->
            <?php if ($currentUser['role'] === 'mentor' || $currentUser['role'] === 'both'): ?>
            <div class="tab-pane fade" id="teaching" role="tabpanel">
                <?php if (empty($createdLessons)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No courses created yet</h5>
                            <p class="text-muted">Start sharing your knowledge by creating your first course</p>
                            <a href="/SkillSphere/pages/teach.php" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Your First Course
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Course Title</th>
                                        <th>Status</th>
                                        <th>Students</th>
                                        <th>Rating</th>
                                        <th>Price</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($createdLessons as $lesson): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= htmlspecialchars($lesson['title']) ?></div>
                                                <div class="small text-muted"><?= ucfirst($lesson['difficulty']) ?></div>
                                            </td>
                                            <td>
                                                <?php
                                                $statusClass = [
                                                    'published' => 'success',
                                                    'draft' => 'warning',
                                                    'archived' => 'secondary'
                                                ];
                                                $class = $statusClass[$lesson['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $class ?>">
                                                    <?= ucfirst($lesson['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-users text-muted me-1"></i>
                                                <?= $lesson['student_count'] ?? 0 ?>
                                            </td>
                                            <td>
                                                <i class="fas fa-star text-warning me-1"></i>
                                                <?= round($lesson['avg_rating'], 1) ?>
                                                <span class="small text-muted">(<?= $lesson['review_count'] ?>)</span>
                                            </td>
                                            <td>
                                                <?php if ($lesson['price'] > 0): ?>
                                                    $<?= number_format($lesson['price'], 2) ?>
                                                <?php else: ?>
                                                    <span class="text-success">FREE</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= formatDate($lesson['created_at']) ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="/SkillSphere/pages/lesson.php?id=<?= $lesson['id'] ?>" 
                                                       class="btn btn-outline-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <<a href="edit-lesson.php?id=<?= $lesson['id'] ?>"
                                                       class="btn btn-outline-secondary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
