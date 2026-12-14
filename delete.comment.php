
<?php

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin access.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT role FROM users WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['role'] !== 'admin') {
    http_response_code(403);
    exit('You are not allowed to do this.');
}

// Only POST requests are accepted.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

// Check CSRF token.
if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    exit('Invalid request. Please try again.');
}

// Validate comment ID.
$comment_id = filter_input(INPUT_POST, 'comment_id', FILTER_VALIDATE_INT);

if (!$comment_id || $comment_id < 1) {
    header('Location: admin.php');
    exit;
}

// Delete the comment.
$stmt = $pdo->prepare('DELETE FROM comments WHERE id = :id');
$stmt->execute([':id' => $comment_id]);

$_SESSION['admin_message'] = 'Comment deleted successfully.';

header('Location: admin.php');
exit;
