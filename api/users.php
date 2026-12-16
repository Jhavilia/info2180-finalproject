<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    require_login_api();

    $stmt = $pdo->query('SELECT id, firstname, lastname, email, Role, created_at FROM Users ORDER BY created_at DESC, id DESC');
    $users = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'users' => $users,
    ]);
    exit;
}

if ($method === 'POST') {
    require_admin_api();

    $firstname = trim((string)($_POST['firstname'] ?? ''));
    $lastname = trim((string)($_POST['lastname'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $role = trim((string)($_POST['role'] ?? 'Member'));

    $allowedRoles = ['Admin', 'Member'];
    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Role must be Admin or Member.']);
        exit;
    }

    if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'First name, last name, email, and password are required.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
        exit;
    }

    if (strlen($password) < 8) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long.']);
        exit;
    }

    $checkStmt = $pdo->prepare('SELECT id FROM Users WHERE email = :email LIMIT 1');
    $checkStmt->execute([':email' => $email]);
    if ($checkStmt->fetch()) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'A user with that email already exists.']);
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare(
        'INSERT INTO Users (firstname, lastname, password, email, Role, created_at)
         VALUES (:firstname, :lastname, :password, :email, :role, NOW())'
    );
    $insertStmt->execute([
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':password' => $passwordHash,
        ':email' => $email,
        ':role' => $role,
    ]);

    $newId = (int)$pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'User created successfully.',
        'user' => [
            'id' => $newId,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'Role' => $role,
        ],
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);