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
    <title>Dolphin CRM - New User</title>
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
            max-width: 520px;
            margin: 36px auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
            background: #ffffff;
        }
        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
        }
        button {
            background: #4f46e5;
            color: #ffffff;
            border: none;
            padding: 11px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #4338ca;
        }
        .back-link {
            color: #4b5563;
            text-decoration: none;
            font-size: 14px;
        }
        #form-message {
            margin-top: 14px;
            font-size: 14px;
        }
        .error {
            color: #b91c1c;
        }
        .success {
            color: #15803d;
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
        <h1>New User</h1>

        <form id="new-user-form" method="post" action="api/users.php">
            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" required>
            </div>

            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="8" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit">Save</button>
                <a class="back-link" href="users.php">Cancel</a>
            </div>

            <div id="form-message" role="alert"></div>
        </form>
    </main>

    <script>
        const form = document.getElementById('new-user-form');
        const messageEl = document.getElementById('form-message');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            messageEl.textContent = '';
            messageEl.className = '';

            try {
                const response = await fetch('api/users.php', {
                    method: 'POST',
                    body: new FormData(form)
                });
                const data = await response.json();

                if (response.ok && data.success) {
                    messageEl.textContent = data.message || 'User created.';
                    messageEl.className = 'success';
                    form.reset();
                } else {
                    messageEl.textContent = data.message || 'Could not create user.';
                    messageEl.className = 'error';
                }
            } catch (err) {
                messageEl.textContent = 'Network error while saving user.';
                messageEl.className = 'error';
            }
        });
    </script>
</body>
</html>