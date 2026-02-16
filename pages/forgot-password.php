<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: /SkillSphere/pages/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SkillSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-lg border-0 rounded-custom">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <a href="/SkillSphere/index.php" class="text-decoration-none">
                                <h2 class="text-primary fw-bold mb-2">
                                    <i class="fas fa-graduation-cap me-2"></i>SkillSphere
                                </h2>
                            </a>
                            <p class="text-muted">Reset your password</p>
                        </div>

                        <?php displayMessage(); ?>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Enter your email address and we'll send you a link to reset your password.
                        </div>

                        <form action="/SkillSphere/api/forgot-password.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                            <div class="mb-4">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           required placeholder="Enter your email">
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                                </button>
                            </div>

                            <p class="text-center text-muted mb-0">
                                Remember your password? 
                                <a href="/SkillSphere/pages/login.php" class="text-primary text-decoration-none fw-semibold">
                                    Sign In
                                </a>
                            </p>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="/SkillSphere/index.php" class="text-muted text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
