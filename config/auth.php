<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && (($_SESSION['role'] ?? '') === 'Admin');
}

function require_login_page(): void
{
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

function require_admin_page(): void
{
    require_login_page();
    if (!is_admin()) {
        http_response_code(403);
        echo 'Access denied: Administrators only.';
        exit;
    }
}

function require_login_api(): void
{
    if (!is_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Authentication required.']);
        exit;
    }
}

function require_admin_api(): void
{
    require_login_api();
    if (!is_admin()) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Admin privileges required.']);
        exit;
    }
}