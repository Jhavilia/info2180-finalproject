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

// Find the contact's current type
$stmt = $pdo->prepare("SELECT type FROM Contacts WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    echo json_encode(['success' => false, 'message' => 'Contact not found.']);
    exit;
}

if ($contact['type'] == 'Sales Lead') {
    $newType = 'Support';
} else {
    $newType = 'Sales Lead';
}

// Save the new type and update updated_at
$stmt = $pdo->prepare("UPDATE Contacts SET type = ?, updated_at = NOW() WHERE id = ?");
$stmt->execute([$newType, $id]);

echo json_encode([
    'success' => true,
    'message' => 'Contact switched to ' . $newType . '.',
    'type' => $newType,
    'updated_at' => date('F j, Y')
]);