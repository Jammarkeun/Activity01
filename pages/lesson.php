<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get lesson ID
$lessonId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$lessonId) {
    setMessage('error', 'Invalid lesson ID.');
    header("Location: /SkillSphere/pages/discover.php");
    exit();
}

// Get lesson details
$lesson = getLessonById($lessonId);

if (!$lesson) {
    setMessage('error', 'Lesson not found.');
    header("Location: /SkillSphere/pages/discover.php");
    exit();
}

// Get current user
$isLoggedIn = isset($_SESSION['user_id']);
$currentUser = $isLoggedIn ? getUserById($_SESSION['user_id']) : null;

// Check if user is enrolled
$isEnrolled = false;
$enrollment = null;
if ($isLoggedIn) {
    $isEnrolled = isEnrolled($_SESSION['user_id'], $lessonId);
    if ($isEnrolled) {
        $query = "SELECT * FROM enrollments WHERE user_id = ? AND lesson_id = ?";
        $stmt = executeQuery($query, [$_SESSION['user_id'], $lessonId]);
        $enrollment = $stmt ? $stmt->fetch() : null;
    }
}

// Check if user is the mentor
$isMentor = $isLoggedIn && $lesson['mentor_id'] == $_SESSION['user_id'];

// Get lesson sections
$query = "SELECT * FROM lesson_sections WHERE lesson_id = ? ORDER BY sort_order ASC";
$stmt = executeQuery($query, [$lessonId]);
$sections = $stmt ? $stmt->fetchAll() : [];

// Get reviews
$query = "SELECT r.*, u.first_name, u.last_name, u.profile_picture
          FROM reviews r
          JOIN users u ON r.user_id = u.id
          WHERE r.lesson_id = ? AND r.status = 'approved'
          ORDER BY r.created_at DESC
          LIMIT 5";
$stmt = executeQuery($query, [$lessonId]);
$reviews = $stmt ? $stmt->fetchAll() : [];

// Get category name
$query = "SELECT name FROM categories WHERE id = ?";
$stmt = executeQuery($query, [$lesson['category_id']]);
$category = $stmt ? $stmt->fetch() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($lesson['title']) ?> - SkillSphere</title>
    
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
        <!-- Display Messages -->
        <?php displayMessage(); ?>

        <div class="row">
            <div class="col-lg-8">
                <!-- Lesson Header -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="badge bg-primary me-2"><?= htmlspecialchars($category['name'] ?? 'General') ?></span>
                            <span class="badge bg-secondary"><?= ucfirst($lesson['difficulty']) ?></span>
                        </div>
                        
                        <h1 class="fw-bold mb-3"><?= htmlspecialchars($lesson['title']) ?></h1>
                        
                        <p class="lead text-muted mb-4"><?= htmlspecialchars($lesson['description']) ?></p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <?php if (!empty($lesson['profile_picture'])): ?>
                                    <img src="/SkillSphere/uploads/profiles/<?= $lesson['profile_picture'] ?>" 
                                         alt="Instructor" class="rounded-circle" width="48" height="48">
                                <?php else: ?>
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 48px; height: 48px;">
                                        <i class="fas fa-user text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($lesson['first_name'] . ' ' . $lesson['last_name']) ?>
                                </div>
                                <div class="small text-muted">Instructor</div>
                            </div>
                        </div>
                        
                        <div class="row text-center border-top pt-3">
                            <div class="col-4">
                                <div class="h5 fw-bold text-warning mb-1">
                                    <i class="fas fa-star"></i> <?= round($lesson['avg_rating'], 1) ?>
                                </div>
                                <div class="small text-muted"><?= $lesson['review_count'] ?> reviews</div>
                            </div>
                            <div class="col-4">
                                <div class="h5 fw-bold text-primary mb-1">
                                    <i class="fas fa-users"></i> <?= $lesson['enrollment_count'] ?>
                                </div>
                                <div class="small text-muted">Students</div>
                            </div>
                            <div class="col-4">
                                <div class="h5 fw-bold text-success mb-1">
                                    <i class="fas fa-clock"></i> <?= formatDuration($lesson['duration']) ?>
                                </div>
                                <div class="small text-muted">Duration</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Content -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Course Content</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($sections)): ?>
                            <p class="text-muted">No sections available yet.</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($sections as $index => $section): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-play"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1"><?= htmlspecialchars($section['title']) ?></h6>
                                                <?php if (!empty($section['description'])): ?>
                                                    <p class="text-muted small mb-0"><?= htmlspecialchars($section['description']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <?php if ($section['is_free']): ?>
                                                    <span class="badge bg-success">Preview</span>
                                                <?php elseif (!$isEnrolled && !$isMentor): ?>
                                                    <i class="fas fa-lock text-muted"></i>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reviews -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0 fw-bold">Student Reviews</h5>
                    </div>
                    <div class="card-body">
                        <!-- Add Review Form (only for enrolled users) -->
                        <?php if ($isEnrolled && !$isMentor): ?>
                            <?php
                            // Check if user already reviewed
                            $query = "SELECT * FROM reviews WHERE user_id = ? AND lesson_id = ?";
                            $stmt = executeQuery($query, [$_SESSION['user_id'], $lessonId]);
                            $userReview = $stmt ? $stmt->fetch() : null;
                            ?>
                            <div class="mb-4 p-3 bg-light rounded">
                                <h6 class="fw-bold mb-3"><?= $userReview ? 'Update Your Review' : 'Leave a Review' ?></h6>
                                <form action="/SkillSphere/api/submit-review.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                    <input type="hidden" name="lesson_id" value="<?= $lessonId ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <div class="btn-group" role="group">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <input type="radio" class="btn-check" name="rating" id="rating<?= $i ?>" 
                                                       value="<?= $i ?>" <?= $userReview && $userReview['rating'] == $i ? 'checked' : '' ?> required>
                                                <label class="btn btn-outline-warning" for="rating<?= $i ?>">
                                                    <i class="fas fa-star"></i> <?= $i ?>
                                                </label>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="review" class="form-label">Your Review</label>
                                        <textarea class="form-control" id="review" name="review" rows="3" 
                                                  required minlength="10" placeholder="Share your thoughts about this course..."><?= $userReview ? htmlspecialchars($userReview['review']) : '' ?></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i><?= $userReview ? 'Update Review' : 'Submit Review' ?>
                                    </button>
                                </form>
                            </div>
                            <hr>
                        <?php endif; ?>
                        
                        <?php if (empty($reviews)): ?>
                            <p class="text-muted">No reviews yet. Be the first to review this course!</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0">
                                            <?php if (!empty($review['profile_picture'])): ?>
                                                <img src="/SkillSphere/uploads/profiles/<?= $review['profile_picture'] ?>" 
                                                     alt="<?= htmlspecialchars($review['first_name']) ?>" 
                                                     class="rounded-circle" width="40" height="40">
                                            <?php else: ?>
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h6 class="mb-0">
                                                    <?= htmlspecialchars($review['first_name'] . ' ' . $review['last_name']) ?>
                                                </h6>
                                                <div>
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-warning' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-2"><?= formatDate($review['created_at']) ?></p>
                                            <p class="mb-0"><?= htmlspecialchars($review['review']) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Enrollment Card -->
                <div class="card border-0 shadow-sm sticky-top" style="top: 90px;">
                    <div class="card-body">
                        <?php if ($isMentor): ?>
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-info-circle me-2"></i>This is your course
                            </div>
                            <<a href="edit-lesson.php?id=<?= $lessonId ?>"
                               class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-edit me-2"></i>Edit Course
                            </a>
                        <?php elseif ($isEnrolled): ?>
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle me-2"></i>You're enrolled in this course
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="small">Your Progress</span>
                                    <span class="small fw-semibold"><?= round($enrollment['progress']) ?>%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?= $enrollment['progress'] ?>%"></div>
                                </div>
                            </div>
                            <a href="/SkillSphere/pages/learn.php?id=<?= $lessonId ?>" 
                               class="btn btn-primary w-100">
                                <i class="fas fa-play me-2"></i>Continue Learning
                            </a>
                        <?php else: ?>
                            <div class="text-center mb-3">
                                <div class="h2 fw-bold text-primary mb-0">
                                    <?php if ($lesson['price'] > 0): ?>
                                        $<?= number_format($lesson['price'], 2) ?>
                                    <?php else: ?>
                                        FREE
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($isLoggedIn): ?>
                                <form action="/SkillSphere/api/enroll.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                    <input type="hidden" name="lesson_id" value="<?= $lessonId ?>">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg mb-2">
                                        <i class="fas fa-plus-circle me-2"></i>Enroll Now
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="/SkillSphere/pages/login.php?redirect=lesson&id=<?= $lessonId ?>" 
                                   class="btn btn-primary w-100 btn-lg mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <h6 class="fw-bold mb-3">This course includes:</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-video text-primary me-2"></i>
                                <?= count($sections) ?> video lessons
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <?= formatDuration($lesson['duration']) ?> total duration
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-certificate text-primary me-2"></i>
                                Certificate of completion
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-mobile-alt text-primary me-2"></i>
                                Access on mobile and desktop
                            </li>
                            <li>
                                <i class="fas fa-infinity text-primary me-2"></i>
                                Lifetime access
                            </li>
                        </ul>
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
