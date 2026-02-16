<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
if ($isLoggedIn) {
    require_once '../config/database.php';
    require_once '../includes/functions.php';
    $currentUser = getUserById($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SkillSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php if ($isLoggedIn): ?>
        <?php include '../includes/navbar.php'; ?>
    <?php endif; ?>
    
    <main class="container py-5">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h1 class="fw-bold mb-3">About SkillSphere</h1>
                <p class="lead text-muted">Empowering learners and mentors to grow together through peer-to-peer skill sharing</p>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Our Community</h4>
                    <p class="text-muted">Connecting passionate learners with expert mentors worldwide</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Our Mission</h4>
                    <p class="text-muted">Making quality education accessible to everyone, everywhere</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-lightbulb fa-3x text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Our Vision</h4>
                    <p class="text-muted">A world where knowledge flows freely between people</p>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h2 class="fw-bold mb-4">Our Story</h2>
                        <p>SkillSphere was founded on the belief that everyone has something valuable to teach and something important to learn. We created a platform where knowledge sharing isn't just encouraged—it's celebrated.</p>
                        
                        <p>Our peer-to-peer learning model connects individuals who want to share their expertise with those eager to acquire new skills. Whether you're learning to code, mastering a new language, or teaching others your craft, SkillSphere provides the tools and community to make it happen.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">What Makes Us Different</h3>
                        <ul>
                            <li><strong>Community-Driven:</strong> Real people teaching real skills they're passionate about</li>
                            <li><strong>Flexible Learning:</strong> Learn at your own pace with video lessons and live sessions</li>
                            <li><strong>Affordable Access:</strong> Quality education shouldn't break the bank</li>
                            <li><strong>Earn While Teaching:</strong> Share your knowledge and earn money doing it</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">Join Our Growing Community</h3>
                        <p>Whether you're here to learn, teach, or both, you're joining a community of curious minds and passionate educators. Together, we're building a future where lifelong learning is accessible to all.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center">
            <a href="/SkillSphere/pages/register.php" class="btn btn-primary btn-lg">
                <i class="fas fa-rocket me-2"></i>Get Started Today
            </a>
        </div>
    </main>
    
    <?php if ($isLoggedIn): ?>
        <?php include '../includes/footer.php'; ?>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
