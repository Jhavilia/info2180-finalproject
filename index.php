<?php

declare(strict_types=1);

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM - Login</title>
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
            font-weight: bold;
        }
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: #ffffff;
            padding: 32px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 24px;
            text-align: center;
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
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #4338ca;
        }
        #login-message {
            margin-top: 14px;
            font-size: 14px;
            text-align: center;
        }
        .error {
            color: #b91c1c;
        }
        .success {
            color: #15803d;
        }
        footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="topbar">Dolphin CRM</div>

    <main class="login-container">
        <h1>Login</h1>
        <form id="login-form" method="post" action="api/auth_login.php">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="Email address" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">Login</button>
            <div id="login-message" role="alert"></div>
        </form>
    </main>

    <footer>Copyright &copy; 2022 Dolphin CRM</footer>

    <script>
        const loginForm = document.getElementById('login-form');
        const loginMessage = document.getElementById('login-message');

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            loginMessage.textContent = '';
            loginMessage.className = '';

            const formData = new FormData(loginForm);

            try {
                const response = await fetch('api/auth_login.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    loginMessage.textContent = `Welcome, ${data.user.name} (${data.user.role}).`;
                    loginMessage.className = 'success';
                    const targetPage = data.user.role === 'Admin' ? 'users.php' : 'dashboard.php';
                    window.location.href = targetPage;
                
                } else {
                    loginMessage.textContent = data.message || 'Login failed.';
                    loginMessage.className = 'error';
                }
            } catch (err) {
                loginMessage.textContent = 'Unable to connect to the server.';
                loginMessage.className = 'error';
            }
        });
    </script>
</body>
</html>