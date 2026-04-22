<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $vehicleNo = strtoupper(sanitize($_POST['vehicle_no'] ?? ''));

    if ($name === '' || $email === '' || $password === '' || $vehicleNo === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name, email, password, vehicle_no) VALUES (?, ?, ?, ?)');
            $insert->execute([$name, $email, $hashedPassword, $vehicleNo]);
            $message = 'Registration successful! You can now login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Parking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="app">
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
    <main class="container center-content">
        <section class="glass panel auth tilt-card reveal">
            <h2>User Registration</h2>
            <?php if ($message): ?><div class="alert success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <form method="post" class="form-grid">
                <label>Name
                    <input type="text" name="name" required>
                </label>
                <label>Email
                    <input type="email" name="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <label>Vehicle Number
                    <input type="text" name="vehicle_no" placeholder="e.g. MH12AB1234" required>
                </label>
                <button class="btn primary ripple magnetic" type="submit">Register</button>
            </form>
            <p class="muted">Already have an account? <a href="login.php">Login here</a>.</p>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>

