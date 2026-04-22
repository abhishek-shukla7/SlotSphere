<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password, vehicle_no FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['vehicle_no'] = $user['vehicle_no'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid login credentials.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Parking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="app">
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
    <main class="container center-content">
        <section class="glass panel auth tilt-card reveal">
            <h2>User Login</h2>
            <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <form method="post" class="form-grid">
                <label>Email
                    <input type="email" name="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <button class="btn primary ripple magnetic" type="submit">Login</button>
            </form>
            <p class="muted">New here? <a href="register.php">Create account</a>.</p>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>

