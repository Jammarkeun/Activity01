<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Require login
requireLogin();

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - SkillSphere</title>
    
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
                <h1 class="fw-bold mb-2">Settings</h1>
                <p class="text-muted">Manage your account preferences</p>
            </div>
        </div>
        
        <!-- Display Messages -->
        <?php displayMessage(); ?>
        
        <div class="row">
            <div class="col-md-3">
                <!-- Settings Navigation -->
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <a href="#account" class="list-group-item list-group-item-action active" data-bs-toggle="list">
                            <i class="fas fa-user me-2"></i>Account
                        </a>
                        <a href="#notifications" class="list-group-item list-group-item-action" data-bs-toggle="list">
                            <i class="fas fa-bell me-2"></i>Notifications
                        </a>
                        <a href="#privacy" class="list-group-item list-group-item-action" data-bs-toggle="list">
                            <i class="fas fa-shield-alt me-2"></i>Privacy
                        </a>
                        <a href="#preferences" class="list-group-item list-group-item-action" data-bs-toggle="list">
                            <i class="fas fa-cog me-2"></i>Preferences
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-9">
                <div class="tab-content">
                    <!-- Account Settings -->
                    <div class="tab-pane fade show active" id="account">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold">Account Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-4 fw-semibold">Email:</div>
                                    <div class="col-sm-8"><?= htmlspecialchars($currentUser['email']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-4 fw-semibold">Member Since:</div>
                                    <div class="col-sm-8"><?= formatDate($currentUser['created_at']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-4 fw-semibold">Account Role:</div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-primary"><?= ucfirst($currentUser['role']) ?></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4 fw-semibold">Account Status:</div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-success"><?= ucfirst($currentUser['status']) ?></span>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="d-flex gap-2">
                                    <a href="profile.php" class="btn btn-primary">
                                        <i class="fas fa-edit me-2"></i>Edit Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Change Role -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold">Change Role</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">Update your account role to access different features</p>
                                <form action="../api/update-role.php" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="role" id="roleLearner" 
                                               value="learner" <?= $currentUser['role'] == 'learner' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="roleLearner">
                                            <strong>Learner</strong>
                                            <div class="text-muted small">Focus on learning from courses</div>
                                        </label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="role" id="roleMentor" 
                                               value="mentor" <?= $currentUser['role'] == 'mentor' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="roleMentor">
                                            <strong>Mentor</strong>
                                            <div class="text-muted small">Create and teach courses</div>
                                        </label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="role" id="roleBoth" 
                                               value="both" <?= $currentUser['role'] == 'both' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="roleBoth">
                                            <strong>Both</strong>
                                            <div class="text-muted small">Learn and teach on the platform</div>
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Update Role
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notification Settings -->
                    <div class="tab-pane fade" id="notifications">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold">Notification Preferences</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                                        <label class="form-check-label" for="emailNotif">
                                            <strong>Email Notifications</strong>
                                            <div class="text-muted small">Receive email updates about your courses</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="courseUpdates" checked>
                                        <label class="form-check-label" for="courseUpdates">
                                            <strong>Course Updates</strong>
                                            <div class="text-muted small">Get notified when courses are updated</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="newMessages">
                                        <label class="form-check-label" for="newMessages">
                                            <strong>New Messages</strong>
                                            <div class="text-muted small">Receive alerts for new messages</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="achievements" checked>
                                        <label class="form-check-label" for="achievements">
                                            <strong>Achievements</strong>
                                            <div class="text-muted small">Get notified about earned achievements</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-4">
                                        <input class="form-check-input" type="checkbox" id="marketing">
                                        <label class="form-check-label" for="marketing">
                                            <strong>Marketing Emails</strong>
                                            <div class="text-muted small">Receive promotional content and offers</div>
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Preferences
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Privacy Settings -->
                    <div class="tab-pane fade" id="privacy">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold">Privacy Settings</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="profilePublic" checked>
                                        <label class="form-check-label" for="profilePublic">
                                            <strong>Public Profile</strong>
                                            <div class="text-muted small">Make your profile visible to other users</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="showProgress" checked>
                                        <label class="form-check-label" for="showProgress">
                                            <strong>Show Learning Progress</strong>
                                            <div class="text-muted small">Display your course progress publicly</div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-4">
                                        <input class="form-check-input" type="checkbox" id="showAchievements" checked>
                                        <label class="form-check-label" for="showAchievements">
                                            <strong>Show Achievements</strong>
                                            <div class="text-muted small">Display your earned achievements</div>
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Settings
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Delete Account -->
                        <div class="card border-0 shadow-sm border-danger">
                            <div class="card-header bg-white border-bottom border-danger">
                                <h5 class="mb-0 fw-bold text-danger">Danger Zone</h5>
                            </div>
                            <div class="card-body">
                                <h6>Delete Account</h6>
                                <p class="text-muted">Once you delete your account, there is no going back. Please be certain.</p>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-2"></i>Delete Account
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preferences -->
                    <div class="tab-pane fade" id="preferences">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-bold">Display Preferences</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="mb-3">
                                        <label for="language" class="form-label">Language</label>
                                        <select class="form-select" id="language">
                                            <option selected>English</option>
                                            <option>Spanish</option>
                                            <option>French</option>
                                            <option>German</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="timezone" class="form-label">Timezone</label>
                                        <select class="form-select" id="timezone">
                                            <option selected>UTC</option>
                                            <option>America/New_York</option>
                                            <option>America/Los_Angeles</option>
                                            <option>Europe/London</option>
                                            <option>Asia/Tokyo</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-4">
                                        <input class="form-check-input" type="checkbox" id="darkMode">
                                        <label class="form-check-label" for="darkMode">
                                            <strong>Dark Mode</strong>
                                            <div class="text-muted small">Switch to dark theme</div>
                                        </label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Save Preferences
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete your account? This action cannot be undone.</p>
                    <p class="text-danger fw-bold">All your data, courses, and progress will be permanently deleted.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger">Delete My Account</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
