<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data && isset($data['firstname']) && isset($data['firebase_uid'])) {
        $firstname = $data['firstname'];
        $lastname = $data['lastname'];
        $username = $data['username'];
        $email = $data['email'];
        $role = $data['role'];
        $firebase_uid = $data['firebase_uid'];
        
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, username, email, role, firebase_uid) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $firstname, $lastname, $username, $email, $role, $firebase_uid);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Registration failed']);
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
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; transition: background 0.3s; padding: 20px; }
        body.dark { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
        .register-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; transition: all 0.3s; }
        body.dark .register-container { background: #1f1f1f; box-shadow: 0 10px 25px rgba(255,107,53,0.3); border: 1px solid #ff6b35; }
        .theme-toggle { position: fixed; top: 20px; right: 20px; background: rgba(255,107,53,0.2); border: 2px solid #ff6b35; padding: 10px; border-radius: 50%; font-size: 24px; cursor: pointer; color: #333; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; }
        body.dark .theme-toggle { color: #ff6b35; }
        h2 { text-align: center; color: #333; margin-bottom: 30px; font-size: 28px; transition: color 0.3s; }
        body.dark h2 { color: #ff6b35; }
        .input-group { position: relative; margin-bottom: 20px; }
        .input-row { display: flex; gap: 15px; margin-bottom: 20px; }
        .input-row .input-group { margin-bottom: 0; flex: 1; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #ff6b35; }
        .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #ff6b35; cursor: pointer; font-size: 18px; }
        .input-group input, .input-group select { width: 100%; padding: 12px 15px 12px 45px; border: 2px solid #e0e0e0; border-radius: 5px; font-size: 16px; transition: all 0.3s; background: white; color: #333; }
        body.dark .input-group input, body.dark .input-group select { border: 2px solid #333; background: #2d2d2d; color: #fff; }
        .input-group input:focus, .input-group select:focus { outline: none; border-color: #ff6b35; }
        .input-group input::placeholder { color: #888; }
        .input-group select { appearance: none; cursor: pointer; }
        body.dark .input-group select option { background: #2d2d2d; color: #fff; }
        button { width: 100%; padding: 12px; background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: transform 0.2s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .error { color: #ff6b35; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .login-link { text-align: center; margin-top: 20px; color: #666; transition: color 0.3s; }
        body.dark .login-link { color: #aaa; }
        .login-link a { color: #ff6b35; text-decoration: none; font-weight: bold; }
        .login-link a:hover { text-decoration: underline; }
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
    <div class="register-container">
        <h2>Create Account</h2>
        <div id="error" class="error"></div>
        <form id="registerForm">
            <div class="input-row">
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="firstname" placeholder="First Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" id="lastname" placeholder="Last Name" required>
                </div>
            </div>
            <div class="input-group">
                <i class="fas fa-user-circle"></i>
                <input type="text" id="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-user-tag"></i>
                <select id="role" required>
                    <option value="">Select Role</option>
                    <option value="1">Role 1</option>
                    <option value="2">Role 2</option>
                    <option value="3">Role 3</option>
                </select>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Password" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="confirmPassword" placeholder="Confirm Password" required>
            </div>
            <div class="show-password-container">
                <input type="checkbox" id="showPassword" onclick="togglePasswordVisibility()">
                <label for="showPassword">Show Password</label>
            </div>
            <button type="submit">Register</button>
        </form>
        <div class="login-link">
            Already have an account? <a href="index.php">Login</a>
        </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="firebase-config.js"></script>
    <script>
        // Prevent numbers in name fields
        document.getElementById('firstname').addEventListener('keypress', function(e) {
            if (/\d/.test(e.key)) e.preventDefault();
        });
        document.getElementById('lastname').addEventListener('keypress', function(e) {
            if (/\d/.test(e.key)) e.preventDefault();
        });
        
        // Toggle password visibility
        function togglePasswordVisibility() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const checkbox = document.getElementById('showPassword');
            
            if (checkbox.checked) {
                password.type = 'text';
                confirmPassword.type = 'text';
            } else {
                password.type = 'password';
                confirmPassword.type = 'password';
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
        
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const firstname = document.getElementById('firstname').value;
            const lastname = document.getElementById('lastname').value;
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const role = document.getElementById('role').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                document.getElementById('error').textContent = 'Please enter a valid email address';
                return;
            }
            
            if (password !== confirmPassword) {
                document.getElementById('error').textContent = 'Passwords do not match';
                return;
            }
            
            try {
                const userCredential = await auth.createUserWithEmailAndPassword(email, password);
                const firebase_uid = userCredential.user.uid;
                
                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({firstname, lastname, username, email, role, firebase_uid})
                });
                
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'index.php';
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
