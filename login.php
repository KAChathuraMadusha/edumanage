<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EduManage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>(function(){document.documentElement.setAttribute('data-theme',localStorage.getItem('theme')||'light');})();</script>
    <style>
        .auth-split { display:flex; min-height:100vh; }
        .auth-panel-left {
            flex: 1; display:none;
            background: linear-gradient(135deg, #C8102E 0%, #8B0000 100%);
            position:relative; overflow:hidden;
            align-items:center; justify-content:center; padding:3rem;
        }
        @media(min-width:900px){ .auth-panel-left{ display:flex; } }
        .auth-panel-left::before {
            content:''; position:absolute; inset:0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .auth-left-content { position:relative; z-index:1; color:#fff; max-width:380px; }
        .auth-left-content h2 { font-family:'Playfair Display',serif; font-size:2.25rem; margin-bottom:1rem; line-height:1.2; }
        .auth-left-content p  { opacity:.8; font-size:.95rem; line-height:1.7; }
        .auth-dots { display:flex; gap:.5rem; margin-top:2rem; }
        .auth-dots span { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,.35); }
        .auth-dots span:first-child { background:#fff; width:24px; border-radius:4px; }
        .auth-panel-right {
            width:100%; max-width:480px;
            display:flex; align-items:center; justify-content:center;
            padding:2rem; background: var(--bg);
        }
        @media(min-width:900px){ .auth-panel-right{ min-height:100vh; } }
        .auth-card { width:100%; max-width:380px; }
        .auth-theme-row { display:flex; justify-content:flex-end; margin-bottom:2rem; }
    </style>
</head>
<body>
<div class="auth-split">
    <div class="auth-panel-left">
        <div class="auth-left-content">
            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:2rem;">
                <div class="logo-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
                <span style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;">EduManage</span>
            </div>
            <h2>Manage your campus, effortlessly.</h2>
            <p>A complete student registration and management platform built for modern educational institutions.</p>
            <div class="auth-dots"><span></span><span></span><span></span></div>
        </div>
    </div>
    <div class="auth-panel-right">
        <div class="auth-card">
            <div class="auth-theme-row">
                <button class="theme-toggle" id="themeToggle" title="Toggle theme">
                    <svg id="iconSun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <svg id="iconMoon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
            </div>

            <div class="auth-logo">
                <a href="login.php" class="logo" style="justify-content:center;">
                    <div class="logo-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
                    EduManage
                </a>
                <p>Student Management System</p>
            </div>

            <h2 class="auth-title">Welcome back</h2>

            <?php if(!empty($error)): ?>
                <div class="alert alert-danger">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group" style="margin-bottom:1.1rem;">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus placeholder="Enter your username">
                </div>
                <div class="form-group" style="margin-bottom:1.5rem;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:.8rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Sign In Securely
                </button>
            </form>

            <div class="auth-hint">
                <strong>Default credentials:</strong> admin / password
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    const btn=document.getElementById('themeToggle');
    const sun=document.getElementById('iconSun');
    const moon=document.getElementById('iconMoon');
    function applyTheme(t){
        document.documentElement.setAttribute('data-theme',t);
        localStorage.setItem('theme',t);
        sun.style.display =(t==='dark')?'block':'none';
        moon.style.display=(t==='dark')?'none':'block';
    }
    applyTheme(localStorage.getItem('theme')||'light');
    btn.addEventListener('click',function(){
        applyTheme(document.documentElement.getAttribute('data-theme')==='dark'?'light':'dark');
    });
})();
</script>
</body>
</html>