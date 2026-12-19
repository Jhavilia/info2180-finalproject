<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You are not logged in.']);
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    $id = 0;
}

// Assign the contact to the logged in user and update updated_at
$stmt = $pdo->prepare("UPDATE Contacts SET assigned_to = ?, updated_at = NOW() WHERE id = ?");
$stmt->execute([$_SESSION['user_id'], $id]);

echo json_encode([
    'success' => true,
    'message' => 'Contact assigned to you.',
    'assigned_name' => htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']),
    'updated_at' => date('F j, Y')
]);