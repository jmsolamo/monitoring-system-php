<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data && isset($data['username']) && isset($data['password'])) {
        $username = $data['username'];
        $password = $data['password'];
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            echo json_encode(['success' => true, 'email' => $user['email']]);
        } else {
            echo json_encode(['success' => false, 'error' => 'User not found']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid request']);
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; transition: background 0.3s; }
        body.dark { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
        .login-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; position: relative; transition: all 0.3s; }
        body.dark .login-container { background: #1f1f1f; box-shadow: 0 10px 25px rgba(255,107,53,0.3); border: 1px solid #ff6b35; }
        .theme-toggle { position: fixed; top: 20px; right: 20px; background: rgba(255,107,53,0.2); border: 2px solid #ff6b35; padding: 10px; border-radius: 50%; font-size: 24px; cursor: pointer; color: #333; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; }
        body.dark .theme-toggle { color: #ff6b35; }
        h2 { text-align: center; color: #333; margin-bottom: 30px; font-size: 28px; transition: color 0.3s; }
        body.dark h2 { color: #ff6b35; }
        .input-group { position: relative; margin-bottom: 25px; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #ff6b35; }
        .input-group input { width: 100%; padding: 12px 15px 12px 45px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 16px; transition: all 0.3s; background: white; color: #333; }
        body.dark .input-group input { border: 2px solid #333; background: #2d2d2d; color: #fff; }
        .input-group input:focus { outline: none; border-color: #ff6b35; }
        .input-group input::placeholder { color: #888; }
        button { width: 100%; padding: 12px; background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: transform 0.2s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .error { color: #ff6b35; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .register-link { text-align: center; margin-top: 20px; color: #666; transition: color 0.3s; }
        body.dark .register-link { color: #aaa; }
        .register-link a { color: #ff6b35; text-decoration: none; font-weight: bold; }
        .register-link a:hover { text-decoration: underline; }
        .show-password-container { margin-bottom: 20px; margin-top: -10px; display: flex; align-items: center; gap: 8px; }
        .show-password-container input[type="checkbox"] { cursor: pointer; width: 16px; height: 16px; }
        .show-password-container label { cursor: pointer; color: #666; font-size: 14px; user-select: none; }
        body.dark .show-password-container label { color: #aaa; }
    </style>
</head>
<body>
    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
        <i class="fas fa-moon" id="themeIcon"></i>
    </button>
    <div class="login-container">
        <h2>Welcome Back</h2>
        <div id="error" class="error"></div>
        <form id="loginForm">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" id="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Password" required>
            </div>
            <div class="show-password-container">
                <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
                <label for="showPassword">Show Password</label>
            </div>
            <button type="submit">Login</button>
        </form>
        <div class="register-link">
            Don't have an account? <a href="register.php">Register</a>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="firebase-config.js"></script>
    <script>
        // Toggle password visibility
        function togglePasswordVisibility() {
            const password = document.getElementById('password');
            const checkbox = document.getElementById('showPassword');
            
            if (checkbox.checked) {
                password.type = 'text';
            } else {
                password.type = 'password';
            }
        }
        
        // Dark mode toggle
        function toggleTheme() {
            document.body.classList.toggle('dark');
            const icon = document.getElementById('themeIcon');
            if (document.body.classList.contains('dark')) {
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }
        
        // Load saved theme
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            document.getElementById('themeIcon').className = 'fas fa-sun';
        }
        
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('index.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({username, password})
                });
                
                const data = await response.json();
                if (data.success) {
                    await auth.signInWithEmailAndPassword(data.email, password);
                    window.location.href = 'dashboard.php';
                } else {
                    document.getElementById('error').textContent = data.error;
                }
            } catch (error) {
                document.getElementById('error').textContent = error.message;
            }
        });
    </script>
</body>
</html>
