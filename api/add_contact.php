<?php
require_once '../config.php';

if (!isset($_SESSION[SESSION_USER])) {

    echo json_encode(['success' => false, 'message' => 'You are not logged in.']);
    exit;
}


if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] != $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'Invalid form token. Please reload the page and try again.']);
    exit;
}

require_once '../' . DB_FILE;

$title      = strip_tags(trim($_POST['title']));
$firstname  = strip_tags(trim($_POST['firstname']));
$lastname   = strip_tags(trim($_POST['lastname']));
$email      = strip_tags(trim($_POST['email']));
$telephone  = strip_tags(trim($_POST['telephone']));
$company    = strip_tags(trim($_POST['company']));
$type       = strip_tags(trim($_POST['type']));
$assignedTo = $_POST['assigned_to'];





if ($firstname == '' || $lastname == '') {
    echo json_encode(['success' => false, 'message' => 'Your first name and last name are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

if ($telephone == '') {
    echo json_encode(['success' => false, 'message' => 'Your telephone number is required.']);
    exit;
}

if ($company == '') {
    echo json_encode(['success' => false, 'message' => 'Company is required.']);
    exit;
}

if ($type != 'Sales Lead' && $type != 'Support') {
    echo json_encode(['success' => false, 'message' => 'Please choose a valid type.']);
    exit;
}

if ($assignedTo == '') {
    echo json_encode(['success' => false, 'message' => 'Please choose who to assign this contact to.']);
    exit;
}






$sql = "INSERT INTO Contacts
        (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())";

$stmt = $pdo->prepare($sql);
$stmt->execute([$title, $firstname, $lastname, $email, $telephone, $company, $type, $assignedTo, $_SESSION[SESSION_USER]]);

echo json_encode(['success' => true, 'message' => 'Contact added successfully.']);
