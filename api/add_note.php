<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You are not logged in.']);
    exit;
}

if (isset($_POST['contact_id']) && isset($_POST['comment'])) {
    $contactId = $_POST['contact_id'];
    $comment = strip_tags(trim($_POST['comment']));
} else {
    $contactId = 0;
    $comment = '';
}

if ($comment == '') {
    echo json_encode(['success' => false, 'message' => 'Please enter a note before saving.']);
    exit;
}

// Get the current date and time from the database
$now = $pdo->query("SELECT NOW()")->fetchColumn();

// Save the note
$stmt = $pdo->prepare("INSERT INTO Notes (contact_id, comment, created_by, created_at) VALUES (?, ?, ?, ?)");
$stmt->execute([$contactId, $comment, $_SESSION['user_id'], $now]);

// Update the contact's updated_at
$stmt = $pdo->prepare("UPDATE Contacts SET updated_at = ? WHERE id = ?");
$stmt->execute([$now, $contactId]);

echo json_encode([
    'success' => true,
    'message' => 'Note added.',
    'author' => htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname']),
    'comment' => htmlspecialchars($comment),
    'date' => date('F j, Y \a\t ga', strtotime($now)),
    'updated_at' => date('F j, Y', strtotime($now))
]);