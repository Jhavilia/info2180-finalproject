<?php

declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';
require_admin_page();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #1f2937;
        }
        .topbar {
            background: #1f2937;
            color: #ffffff;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar a {
            color: #e5e7eb;
            text-decoration: none;
            margin-left: 16px;
            font-size: 14px;
        }
        .topbar a:hover {
            color: #ffffff;
        }
        .container {
            max-width: 960px;
            margin: 36px auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
        }
        .btn-primary {
            background: #4f46e5;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #4338ca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #334155;
        }
        .error {
            color: #b91c1c;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <strong>Dolphin CRM</strong>
        <nav>
            <a href="users.php">Users</a>
            <a href="new_user.php">Add User</a>
            <a href="api/logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="header-row">
            <h1>Users</h1>
            <a class="btn-primary" href="new_user.php">+ Add User</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody id="users-tbody">
                <tr>
                    <td colspan="4">Loading users...</td>
                </tr>
            </tbody>
        </table>

        <div id="users-error" class="error" role="alert"></div>
    </main>

    <script>
        const tbody = document.getElementById('users-tbody');
        const errorBox = document.getElementById('users-error');

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function loadUsers() {
            try {
                const response = await fetch('api/users.php');
                const data = await response.json();

                if (!response.ok || !data.success) {
                    tbody.innerHTML = '<tr><td colspan="4">Unable to load users.</td></tr>';
                    errorBox.textContent = data.message || 'Failed to load users.';
                    return;
                }

                if (!Array.isArray(data.users) || data.users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4">No users found.</td></tr>';
                    return;
                }

                tbody.innerHTML = data.users.map((user) => `
                    <tr>
                        <td>${escapeHtml(`${user.firstname} ${user.lastname}`)}</td>
                        <td>${escapeHtml(user.email)}</td>
                        <td>${escapeHtml(user.Role)}</td>
                        <td>${escapeHtml(user.created_at)}</td>
                    </tr>
                `).join('');
            } catch (err) {
                tbody.innerHTML = '<tr><td colspan="4">Unable to load users.</td></tr>';
                errorBox.textContent = 'Network error while fetching users.';
            }
        }

        loadUsers();
    </script>
</body>
</html>