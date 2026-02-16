<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

$lessonId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$lessonId) {
    setMessage('error', 'Invalid lesson ID.');
    header("Location: /SkillSphere/pages/my-lessons.php");
    exit();
}

// Get lesson details
$lesson = getLessonById($lessonId);

if (!$lesson) {
    setMessage('error', 'Lesson not found.');
    header("Location: /SkillSphere/pages/my-lessons.php");
    exit();
}

// Check if user is enrolled or is the mentor
$isEnrolled = isEnrolled($_SESSION['user_id'], $lessonId);
$isMentor = $lesson['mentor_id'] == $_SESSION['user_id'];

if (!$isEnrolled && !$isMentor) {
    setMessage('error', 'You must enroll in this course to access it.');
    header("Location: /SkillSphere/pages/lesson.php?id=$lessonId");
    exit();
}

// Get enrollment details
$query = "SELECT * FROM enrollments WHERE user_id = ? AND lesson_id = ?";
$stmt = executeQuery($query, [$_SESSION['user_id'], $lessonId]);
$enrollment = $stmt ? $stmt->fetch() : null;

// Get lesson sections
$query = "SELECT * FROM lesson_sections WHERE lesson_id = ? ORDER BY sort_order ASC";
$stmt = executeQuery($query, [$lessonId]);
$sections = $stmt ? $stmt->fetchAll() : [];

// Get current section
$currentSection = isset($_GET['section']) ? intval($_GET['section']) : ($sections[0]['id'] ?? 0);

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learn: <?= htmlspecialchars($lesson['title']) ?> - SkillSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #1a1a1a; color: white; }
        .video-container {
            background: #000;
            aspect-ratio: 16/9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            overflow: hidden;
        }
        .section-list-item {
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        .section-list-item:hover, .section-list-item.active {
            background-color: rgba(78, 52, 46, 0.1);
            border-left-color: #4E342E;
        }
        .sidebar { background: white; color: #2C1810; height: calc(100vh - 76px); overflow-y: auto; }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Main Video Area -->
            <div class="col-lg-9">
                <div class="p-4">
                    <!-- Video Player -->
                    <div class="video-container mb-4">
                        <?php
                        $currentSectionData = null;
                        foreach ($sections as $section) {
                            if ($section['id'] == $currentSection) {
                                $currentSectionData = $section;
                                break;
                            }
                        }
                        ?>
                        
                        <?php if ($currentSectionData && !empty($currentSectionData['video_url'])): ?>
                            <video controls class="w-100 h-100">
                                <source src="<?= htmlspecialchars($currentSectionData['video_url']) ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php else: ?>
                            <div class="text-center p-5">
                                <i class="fas fa-video fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Video content coming soon</h4>
                                <p class="text-muted">The instructor is preparing the video for this section</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Course Info -->
                    <div>
                        <h2 class="fw-bold mb-3"><?= htmlspecialchars($lesson['title']) ?></h2>
                        
                        <?php if ($currentSectionData): ?>
                            <h4 class="mb-3"><?= htmlspecialchars($currentSectionData['title']) ?></h4>
                            <?php if (!empty($currentSectionData['description'])): ?>
                                <p class="lead"><?= htmlspecialchars($currentSectionData['description']) ?></p>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <!-- Progress -->
                        <?php if ($enrollment): ?>
                            <div class="mt-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-semibold">Your Progress</span>
                                    <span class="fw-bold"><?= round($enrollment['progress']) ?>%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: <?= $enrollment['progress'] ?>%"></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar - Course Content -->
            <div class="col-lg-3 sidebar">
                <div class="p-3">
                    <h5 class="fw-bold mb-3">Course Content</h5>
                    <p class="text-muted small">
                        <?= count($sections) ?> sections • <?= formatDuration($lesson['duration']) ?>
                    </p>
                    
                    <?php if (empty($sections)): ?>
                        <div class="alert alert-info">
                            No sections available yet.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($sections as $index => $section): ?>
                                <a href="/SkillSphere/pages/learn.php?id=<?= $lessonId ?>&section=<?= $section['id'] ?>" 
                                   class="list-group-item list-group-item-action section-list-item <?= $section['id'] == $currentSection ? 'active' : '' ?>">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                                                 style="width: 32px; height: 32px; font-size: 0.75rem;">
                                                <?= $index + 1 ?>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= htmlspecialchars($section['title']) ?></h6>
                                            <?php if ($section['duration']): ?>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i><?= formatDuration($section['duration']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($section['id'] == $currentSection): ?>
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-play-circle text-primary"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-4 d-grid gap-2">
                        <a href="/SkillSphere/pages/lesson.php?id=<?= $lessonId ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-info-circle me-2"></i>Course Details
                        </a>
                        <a href="/SkillSphere/pages/my-lessons.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>My Lessons
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mark section as complete when video ends
        const video = document.querySelector('video');
        if (video) {
            video.addEventListener('ended', function() {
                // TODO: Call API to mark section as complete and update progress
                console.log('Video ended - mark as complete');
            });
        }
    </script>
</body>
</html>
