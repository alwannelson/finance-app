<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once __DIR__ . '/../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } else {
        $db = Database::getInstance();
        $user = $db->fetchOne(
            "SELECT id, username, password FROM users WHERE username = ?",
            [$username]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Username or password is wrong!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#171717">
    <link rel="icon" type="image/x-icon" href="./favicon.ico">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Bocoralus">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="./manifest.json">
    <link rel="apple-touch-icon" href="./icons/icon-192.png">
    <title><?= $_ENV['APP_NAME'] ?? 'Catatan Keuangan' ?> | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sanchez&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Zalando Sans', 'Zalando Sans SemiExpanded', sans-serif;  background: #f5f5f5; }
        #app-splash {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            z-index: 99999;
            transition: opacity .35s ease;
        }
        #app-splash .splash-inner {
            text-align: center;
        }
        #app-splash img{ width: 110px; height: 110px; object-fit: contain; }
        #app-splash h2{ margin-top: 8px; font-size:18px; color:#171717; font-weight:700; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div id="app-splash" aria-hidden="true">
        <div class="splash-inner">
            <img src="./icons/icon-512.png" alt="Bocoralus">
            <h2>Bocoralus</h2>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 md:p-8">
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mx-auto">
                <img style="width: 130px;" src="./icons/icon-512.png" alt="Bocoralus Logo">
            </div>
            <h1 class="text-2xl font-bold text-neutral-800">Bocoralus</h1>
            <p class="text-neutral-500 text-sm mt-1">Mencatat setiap sen yang lolos dari dompet-mu.</p>
        </div>
        
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-4 text-sm flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['message'])): ?>
            <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-lg mb-4 text-sm flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <?= htmlspecialchars($_GET['message']) ?>
            </div>
        <?php endif; ?>
        
        <!-- Form Login -->
        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-2">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input type="text" 
                       name="username" 
                       required 
                       autocomplete="username"
                       class="w-full px-4 py-3 bg-neutral-50 border border-neutral-200 rounded-lg focus:ring-2 focus:ring-neutral-400 focus:border-transparent outline-none transition"
                       placeholder="Fill username">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-neutral-700 mb-2">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="w-full px-4 py-3 bg-neutral-50 border border-neutral-200 rounded-lg focus:ring-2 focus:ring-neutral-400 focus:border-transparent outline-none transition"
                       placeholder="Fill password">
            </div>
            
            <button type="submit" 
                    class="w-full bg-neutral-800 hover:bg-neutral-700 text-white font-medium py-3 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i>
                Masuk
            </button>
        </form>
    </div>
    <script>
        (function(){
            const splash = document.getElementById('app-splash');
            if (!splash) return;
            // Hapus splash setelah halaman selesai dimuat
            window.addEventListener('load', () => {
                setTimeout(() => {
                    splash.style.opacity = '0';
                    splash.style.pointerEvents = 'none';
                    setTimeout(() => splash.remove(), 450);
                }, 600);
            });
        })();
    </script>
    <script src="./pwa-init.js"></script>
</body>
</html>