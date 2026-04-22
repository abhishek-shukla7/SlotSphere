<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
requireUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Parking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="user-dashboard">
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
    <header class="topbar glass">
        <h1>Smart Parking Dashboard</h1>
        <nav>
            <span class="pill">Welcome, <?= htmlspecialchars((string)$_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></span>
            <a class="btn ghost" href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="container">
        <section class="card-grid reveal">
            <article class="glass card tilt-card">
                <p>Total Slots</p>
                <h3 id="totalSlots">0</h3>
            </article>
            <article class="glass card tilt-card">
                <p>Available</p>
                <h3 id="availableSlots" class="text-success">0</h3>
            </article>
            <article class="glass card tilt-card">
                <p>Occupied</p>
                <h3 id="occupiedSlots" class="text-danger">0</h3>
            </article>
            <article class="glass card tilt-card">
                <p>Your Slot <span id="paymentBadge" style="font-size: 0.8em; padding: 2px 6px; border-radius: 4px; margin-left: 5px; display: none;"></span></p>
                <h3 id="mySlot">-</h3>
                <div style="display: flex; gap: 8px; margin-top: 10px;">
                    <button id="payNowBtn" class="btn small primary ripple magnetic" style="display: none; background: rgba(46, 213, 115, 0.2); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.4);">Pay Now</button>
                    <button id="cancelBookingBtn" class="btn small ghost ripple magnetic" style="display: none; color: #ff4757; border-color: #ff4757;">Cancel</button>
                </div>
            </article>
        </section>

        <section class="glass panel reveal tilt-card">
            <div class="split">
                <h2>Live Slot Availability</h2>
                <input id="slotSearch" type="text" placeholder="Search slot number...">
            </div>
            <div id="bookingMessage"></div>
            <div id="slotGrid" class="slot-grid"></div>
        </section>

        <section class="glass panel reveal tilt-card">
            <h2>Parking History</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Slot</th>
                            <th>Vehicle</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Payment</th>
                        </tr>
                    </thead>
                    <tbody id="historyBody"></tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>

