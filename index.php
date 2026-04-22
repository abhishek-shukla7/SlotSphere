<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Vehicle Parking Assistance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="landing">
    <div class="page-loader" id="pageLoader">
        <div class="loader-ring"></div>
        <p>Loading Smart Parking...</p>
    </div>
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <div class="bg-orb orb-1"></div>
    <div class="bg-orb orb-2"></div>
    <div class="hero-gradient"></div>
    <div class="hero-particles" id="heroParticles"></div>
    <main class="container center-content">
        <section class="glass panel landing tilt-card reveal">
            <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
            <p class="tag fade-in-up">SaaS Smart Parking</p>
            <h1 class="fade-in-up delay-1">Smart Vehicle Parking Assistance System</h1>
            <p class="lead fade-in-up delay-2">Book parking slots in real-time, monitor live availability, and manage capacity with a modern dashboard.</p>
            <div class="action-row">
                <a class="btn primary magnetic ripple" href="register.php">Create Account</a>
                <a class="btn magnetic ripple" href="login.php">User Login</a>
                <a class="btn ghost magnetic ripple" href="admin.php">Admin Panel</a>
            </div>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>

