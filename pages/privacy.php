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
    <title>Privacy Policy - SkillSphere</title>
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
                        <h1 class="fw-bold mb-4">Privacy Policy</h1>
                        <p class="text-muted">Last updated: <?= date('F j, Y') ?></p>
                        
                        <hr class="my-4">
                        
                        <h3 class="fw-bold mt-4 mb-3">1. Information We Collect</h3>
                        <p>We collect information you provide directly to us when you:</p>
                        <ul>
                            <li>Create an account</li>
                            <li>Update your profile</li>
                            <li>Enroll in courses</li>
                            <li>Create course content</li>
                            <li>Communicate with us or other users</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">2. How We Use Your Information</h3>
                        <p>We use the information we collect to:</p>
                        <ul>
                            <li>Provide, maintain, and improve our services</li>
                            <li>Process transactions and send related information</li>
                            <li>Send technical notices and support messages</li>
                            <li>Respond to your comments and questions</li>
                            <li>Monitor and analyze trends and usage</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">3. Information Sharing</h3>
                        <p>We do not sell your personal information. We may share your information with:</p>
                        <ul>
                            <li>Service providers who perform services on our behalf</li>
                            <li>Other users (e.g., your profile information with course participants)</li>
                            <li>Law enforcement when required by law</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">4. Data Security</h3>
                        <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">5. Cookies and Tracking</h3>
                        <p>We use cookies and similar tracking technologies to collect and track information about your activities on our platform.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">6. Your Rights</h3>
                        <p>You have the right to:</p>
                        <ul>
                            <li>Access your personal information</li>
                            <li>Correct inaccurate information</li>
                            <li>Request deletion of your information</li>
                            <li>Object to processing of your information</li>
                            <li>Request transfer of your information</li>
                        </ul>
                        
                        <h3 class="fw-bold mt-4 mb-3">7. Children's Privacy</h3>
                        <p>Our service is not intended for children under 13. We do not knowingly collect personal information from children under 13.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">8. Changes to Privacy Policy</h3>
                        <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
                        
                        <h3 class="fw-bold mt-4 mb-3">9. Contact Us</h3>
                        <p>If you have any questions about this Privacy Policy, please contact us at:</p>
                        <p>
                            <strong>Email:</strong> privacy@skillsphere.com<br>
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
