<?php
// Called by js/main.js (fetch) from the newsletter form on every page
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

function reply($ok, $message, $code = 200) {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(false, 'Invalid request.', 405);
$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    reply(false, 'Please enter a valid email address.', 422);
}

$query = $conn->prepare('INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)');
$query->bind_param('s', $email);
if (!$query->execute()) reply(false, 'Something went wrong. Please try again.', 500);
$new = $query->affected_rows > 0;
$conn->close();
reply(true, $new ? 'Thanks for signing up! Check your inbox soon.' : 'You’re already on the list. Thank you!');
