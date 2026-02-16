<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$isLoggedIn = true;
$currentUser = getUserById($_SESSION['user_id']);

// Get all conversations for current user
$query = "SELECT c.*, 
          u.first_name, u.last_name, u.profile_picture,
          (SELECT message FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message,
          (SELECT created_at FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message_time
          FROM conversations c
          JOIN conversation_participants cp ON c.id = cp.conversation_id
          LEFT JOIN conversation_participants cp2 ON c.id = cp2.conversation_id AND cp2.user_id != ?
          LEFT JOIN users u ON cp2.user_id = u.id
          WHERE cp.user_id = ? AND cp.left_at IS NULL
          GROUP BY c.id
          ORDER BY last_message_time DESC";
$stmt = executeQuery($query, [$_SESSION['user_id'], $_SESSION['user_id']]);
$conversations = $stmt ? $stmt->fetchAll() : [];

// Get selected conversation messages
$conversationId = isset($_GET['id']) ? intval($_GET['id']) : ($conversations[0]['id'] ?? 0);
$messages = [];
$otherUser = null;

if ($conversationId) {
    // Get messages
    $query = "SELECT m.*, u.first_name, u.last_name, u.profile_picture
              FROM messages m
              JOIN users u ON m.sender_id = u.id
              WHERE m.conversation_id = ?
              ORDER BY m.created_at ASC";
    $stmt = executeQuery($query, [$conversationId]);
    $messages = $stmt ? $stmt->fetchAll() : [];
    
    // Get other user info
    $query = "SELECT u.* FROM users u
              JOIN conversation_participants cp ON u.id = cp.user_id
              WHERE cp.conversation_id = ? AND u.id != ?
              LIMIT 1";
    $stmt = executeQuery($query, [$conversationId, $_SESSION['user_id']]);
    $otherUser = $stmt ? $stmt->fetch() : null;
    
    // Mark messages as read
    $query = "UPDATE messages SET is_read = 1 
              WHERE conversation_id = ? AND sender_id != ?";
    executeQuery($query, [$conversationId, $_SESSION['user_id']]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - SkillSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .messages-container { height: calc(100vh - 200px); }
        .conversation-list { height: 100%; overflow-y: auto; border-right: 1px solid #dee2e6; }
        .message-area { height: 100%; display: flex; flex-direction: column; }
        .messages-list { flex: 1; overflow-y: auto; padding: 20px; }
        .message-bubble { max-width: 70%; margin-bottom: 15px; }
        .message-bubble.sent { margin-left: auto; }
        .conversation-item { cursor: pointer; transition: all 0.3s; }
        .conversation-item:hover, .conversation-item.active { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <main class="container-fluid py-4">
        <?php displayMessage(); ?>
        
        <div class="row messages-container">
            <!-- Conversations List -->
            <div class="col-md-4 col-lg-3 conversation-list p-0">
                <div class="p-3 border-bottom">
                    <h5 class="fw-bold mb-0">Messages</h5>
                </div>
                
                <?php if (empty($conversations)): ?>
                    <div class="p-4 text-center">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No conversations yet</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($conversations as $conv): ?>
                            <a href="/SkillSphere/pages/messages.php?id=<?= $conv['id'] ?>" 
                               class="list-group-item list-group-item-action conversation-item <?= $conv['id'] == $conversationId ? 'active' : '' ?>">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <?php if (!empty($conv['profile_picture'])): ?>
                                            <img src="/SkillSphere/uploads/profiles/<?= $conv['profile_picture'] ?>" 
                                                 class="rounded-circle" width="48" height="48">
                                        <?php else: ?>
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 48px; height: 48px;">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="mb-1"><?= htmlspecialchars($conv['first_name'] . ' ' . $conv['last_name']) ?></h6>
                                            <small class="text-muted"><?= $conv['last_message_time'] ? formatDate($conv['last_message_time']) : '' ?></small>
                                        </div>
                                        <p class="text-muted small mb-0"><?= htmlspecialchars(substr($conv['last_message'] ?? '', 0, 50)) ?>...</p>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Messages Area -->
            <div class="col-md-8 col-lg-9 p-0">
                <?php if ($conversationId && $otherUser): ?>
                    <div class="message-area">
                        <!-- Header -->
                        <div class="p-3 border-bottom bg-white">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <?php if (!empty($otherUser['profile_picture'])): ?>
                                        <img src="/SkillSphere/uploads/profiles/<?= $otherUser['profile_picture'] ?>" 
                                             class="rounded-circle" width="40" height="40">
                                    <?php else: ?>
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h6 class="mb-0"><?= htmlspecialchars($otherUser['first_name'] . ' ' . $otherUser['last_name']) ?></h6>
                                    <small class="text-muted"><?= ucfirst($otherUser['role']) ?></small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Messages -->
                        <div class="messages-list bg-light">
                            <?php if (empty($messages)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No messages yet. Start the conversation!</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($messages as $message): ?>
                                    <div class="d-flex <?= $message['sender_id'] == $_SESSION['user_id'] ? 'justify-content-end' : '' ?>">
                                        <div class="message-bubble <?= $message['sender_id'] == $_SESSION['user_id'] ? 'sent' : 'received' ?>">
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-3 <?= $message['sender_id'] == $_SESSION['user_id'] ? 'bg-primary text-white' : '' ?>">
                                                    <p class="mb-1"><?= nl2br(htmlspecialchars($message['message'])) ?></p>
                                                    <small class="<?= $message['sender_id'] == $_SESSION['user_id'] ? 'text-white-50' : 'text-muted' ?>">
                                                        <?= date('g:i A', strtotime($message['created_at'])) ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Send Message Form -->
                        <div class="p-3 border-top bg-white">
                            <form action="/SkillSphere/api/send-message.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                <input type="hidden" name="conversation_id" value="<?= $conversationId ?>">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="message" 
                                           placeholder="Type a message..." required>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Send
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <div class="text-center">
                            <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Select a conversation to start messaging</h4>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-scroll to bottom of messages
        const messagesList = document.querySelector('.messages-list');
        if (messagesList) {
            messagesList.scrollTop = messagesList.scrollHeight;
        }
    </script>
</body>
</html>
