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
    <title>Terms of Service - SkillSphere</title>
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h1 class="fw-bold mb-4">Terms of Service</h1>
                        <p class="text-muted">Last updated: <?= date('F j, Y') ?></p>
                        
                        <hr class="my-4">
                        
                        <h3 class="fw-bold mt-4 mb-3">1. Acceptance of Terms</h3>
                        <p>By accessing and using SkillSphere, you accept and agree to be bound by the terms and provisions of this agreement.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">2. Use License</h3>
                        <p>Permission is granted to temporarily access the materials on SkillSphere for personal, non-commercial use only.</p>
                        <ul>
                            <li>You may not modify or copy the materials</li>
                            <li>You may not use the materials for any commercial purpose</li>
                            <li>You may not attempt to decompile or reverse engineer any software</li>
                            <li>You may not remove any copyright or proprietary notations</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">3. User Accounts</h3>
                        <p>When you create an account with us, you must provide accurate, complete, and current information. You are responsible for:</p>
                        <ul>
                            <li>Maintaining the confidentiality of your account and password</li>
                            <li>Restricting access to your computer and account</li>
                            <li>All activities that occur under your account</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">4. Content Guidelines</h3>
                        <p>As a mentor or content creator on SkillSphere, you agree to:</p>
                        <ul>
                            <li>Provide accurate and truthful information in your courses</li>
                            <li>Not upload copyrighted material without permission</li>
                            <li>Not upload offensive, harmful, or illegal content</li>
                            <li>Maintain professional conduct with students</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">5. Payments and Refunds</h3>
                        <p>All payments processed through SkillSphere are subject to our refund policy. Refunds may be provided within 30 days of purchase under certain conditions.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">6. Intellectual Property</h3>
                        <p>The service and its original content, features, and functionality are owned by SkillSphere and are protected by international copyright, trademark, and other intellectual property laws.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">7. Termination</h3>
                        <p>We may terminate or suspend your account immediately, without prior notice, for conduct that we believe violates these Terms of Service.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">8. Limitation of Liability</h3>
                        <p>In no event shall SkillSphere be liable for any damages arising out of the use or inability to use the materials on our platform.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">9. Changes to Terms</h3>
                        <p>We reserve the right to modify these terms at any time. We will notify users of any changes by updating the "Last updated" date.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">10. Contact Us</h3>
                        <p>If you have any questions about these Terms, please contact us at:</p>
                        <p>
                            <strong>Email:</strong> legal@skillsphere.com<br>
                            <strong>Address:</strong> 123 Learning Street, Education City, EC 12345
                        </p>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="/SkillSphere/index.php" class="btn btn-primary">
                        <i class="fas fa-home me-2"></i>Return to Home
                    </a>
                </div>
            </div>
        </div>
    </main>
    
    <?php if ($isLoggedIn): ?>
        <?php include '../includes/footer.php'; ?>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
