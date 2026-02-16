<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; transition: background 0.3s; display: flex; }
        body.dark { background: #1a1a1a; }
        .sidebar { width: 200px; background: white; height: 100vh; position: fixed; left: 0; top: 0; box-shadow: 2px 0 10px rgba(0,0,0,0.1); transition: all 0.3s; z-index: 1000; }
        .sidebar.collapsed { width: 70px; }
        body.dark .sidebar { background: #1f1f1f; border-right: 1px solid #ff6b35; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; justify-content: space-between; height: 70px; }
        .sidebar.collapsed .sidebar-header h2 { display: none; }
        body.dark .sidebar-header { border-bottom: 1px solid #333; }
        .sidebar-header h2 { color: #ff6b35; font-size: 20px; white-space: nowrap; }
        .hamburger { background: none; border: none; color: #ff6b35; font-size: 24px; cursor: pointer; padding: 5px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { padding: 15px 25px; display: flex; align-items: center; gap: 15px; color: #333; text-decoration: none; transition: all 0.3s; cursor: pointer; white-space: nowrap; position: relative; }
        .sidebar.collapsed .menu-item span { display: none; }
        .sidebar.collapsed .menu-item { justify-content: center; padding: 15px; overflow: hidden; }
        body.dark .menu-item { color: #fff; }
        .menu-item:hover, .menu-item.active { background: rgba(255,107,53,0.1); border-left: 3px solid #ff6b35; color: #ff6b35; }
        .sidebar.collapsed .menu-item:hover, .sidebar.collapsed .menu-item.active { border-left: none; }
        .sidebar.collapsed .menu-item:hover::after { content: attr(data-tooltip); position: absolute; left: 70px; background: #ff6b35; color: white; padding: 8px 12px; border-radius: 5px; white-space: nowrap; z-index: 1001; font-size: 14px; }
        .sidebar.collapsed .menu-item:hover { width: 70px; }
        .menu-item i { font-size: 18px; width: 20px; }
        .main-content { margin-left: 200px; width: calc(100% - 200px); transition: all 0.3s; }
        .main-content.expanded { margin-left: 70px; width: calc(100% - 70px); }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; transition: all 0.3s; height: 70px; }
        body.dark .navbar { background: #1f1f1f; border-bottom: 1px solid #ff6b35; }
        .navbar h1 { color: #ff6b35; font-size: 24px; }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .user-info { color: #333; font-weight: 500; }
        body.dark .user-info { color: #fff; }
        .theme-toggle { background: rgba(255,107,53,0.2); border: 2px solid #ff6b35; padding: 8px 12px; border-radius: 50%; cursor: pointer; color: #333; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        body.dark .theme-toggle { color: #ff6b35; }
        .logout-btn { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .logout-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
        .container { max-width: 100%; margin: 30px auto; padding: 0 20px; }
        .welcome-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px; transition: all 0.3s; }
        body.dark .welcome-card { background: #1f1f1f; border: 1px solid #ff6b35; }
        .welcome-card h2 { color: #333; margin-bottom: 10px; }
        body.dark .welcome-card h2 { color: #ff6b35; }
        .welcome-card p { color: #666; }
        body.dark .welcome-card p { color: #aaa; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s; }
        body.dark .stat-card { background: #1f1f1f; border: 1px solid #333; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(255,107,53,0.3); }
        .stat-card i { font-size: 40px; color: #ff6b35; margin-bottom: 15px; }
        .stat-card h3 { color: #333; font-size: 32px; margin-bottom: 5px; }
        body.dark .stat-card h3 { color: #fff; }
        .stat-card p { color: #666; font-size: 14px; }
        body.dark .stat-card p { color: #aaa; }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>Menu</h2>
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active" data-tooltip="Dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="expenses.php" class="menu-item" data-tooltip="Expenses">
                <i class="fas fa-wallet"></i>
                <span>Expenses</span>
            </a>
            <a href="calendar.php" class="menu-item" data-tooltip="Calendar">
                <i class="fas fa-calendar"></i>
                <span>Calendar</span>
            </a>
            <a href="#" class="menu-item" data-tooltip="Notifications">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="#" class="menu-item" data-tooltip="Settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>

    <div class="main-content" id="mainContent">
    <nav class="navbar">
        <h1>Enertech System Industries Inc.</h1>
        <div class="navbar-right">
            <span class="user-info">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?> (Role: <?php echo htmlspecialchars($_SESSION['role']); ?>)
            </span>
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark Mode">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>
            <button class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Here's your dashboard overview</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>150</h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-bar"></i>
                <h3>45</h3>
                <p>Active Sessions</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-bell"></i>
                <h3>12</h3>
                <p>Notifications</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-tasks"></i>
                <h3>28</h3>
                <p>Pending Tasks</p>
            </div>
        </div>
    </div>
    </div>

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"></script>
    <script src="firebase-config.js"></script>
    <script>
        // Toggle sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const isCollapsed = sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
        
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
            document.getElementById('mainContent').classList.add('expanded');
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
        
        // Logout function
        async function logout() {
            await auth.signOut();
            window.location.href = 'logout.php';
        }
    </script>
</body>
</html>
