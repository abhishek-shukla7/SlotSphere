<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

$error = '';
$message = '';

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    unset($_SESSION['admin_logged_in']);
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = 'Invalid admin credentials.';
    }
}

if (!isAdminLoggedIn()):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Smart Parking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="app">
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
    <main class="container center-content">
        <section class="glass panel auth tilt-card reveal">
            <h2>Admin Login</h2>
            <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="admin_login" value="1">
                <label>Admin Email
                    <input type="email" name="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <button class="btn primary ripple magnetic" type="submit">Login as Admin</button>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>
<?php
exit;
endif;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    try {
        if ($action === 'add_slot') {
            $slotNumber = strtoupper(sanitize($_POST['slot_number'] ?? ''));
            if ($slotNumber === '') {
                throw new RuntimeException('Slot number cannot be empty.');
            }
            $add = $pdo->prepare('INSERT INTO slots (slot_number, status, vehicle_assigned) VALUES (?, "available", NULL)');
            $add->execute([$slotNumber]);
            $message = 'Slot added successfully.';
        } elseif ($action === 'remove_slot') {
            $slotId = (int)($_POST['slot_id'] ?? 0);
            $del = $pdo->prepare('DELETE FROM slots WHERE id = ?');
            $del->execute([$slotId]);
            $message = 'Slot removed successfully.';
        } elseif ($action === 'update_status') {
            $slotId = (int)($_POST['slot_id'] ?? 0);
            $status = sanitize($_POST['status'] ?? 'available');
            $vehicleAssigned = strtoupper(sanitize($_POST['vehicle_assigned'] ?? ''));
            $vehicleValue = $status === 'available' ? null : ($vehicleAssigned !== '' ? $vehicleAssigned : 'MANUAL');
            $up = $pdo->prepare('UPDATE slots SET status = ?, vehicle_assigned = ? WHERE id = ?');
            $up->execute([$status, $vehicleValue, $slotId]);
            $message = 'Slot status updated.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$slotStats = $pdo->query(
    'SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = "available" THEN 1 ELSE 0 END) AS available,
        SUM(CASE WHEN status = "occupied" THEN 1 ELSE 0 END) AS occupied
     FROM slots'
)->fetch();

$users = $pdo->query('SELECT id, name, email, vehicle_no FROM users ORDER BY id DESC')->fetchAll();
$bookings = $pdo->query(
    'SELECT b.id, u.name, s.slot_number, b.vehicle_no, b.date, b.time, b.payment_status
     FROM bookings b
     INNER JOIN users u ON u.id = b.user_id
     INNER JOIN slots s ON s.id = b.slot_id
     ORDER BY b.id DESC'
)->fetchAll();
$slots = $pdo->query('SELECT id, slot_number, status, vehicle_assigned FROM slots ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Smart Parking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-page="app">
    <div class="cursor-dot" id="cursorDot"></div>
    <div class="cursor-ring" id="cursorRing"></div>
    <button class="theme-toggle magnetic" id="themeToggle" type="button" aria-label="Toggle dark or light theme">Theme</button>
    <header class="topbar glass">
        <h1>Admin Control Center</h1>
        <nav>
            <a class="btn ghost" href="index.php">Home</a>
            <a class="btn ghost" href="admin.php?logout=1">Logout</a>
        </nav>
    </header>

    <main class="container">
        <?php if ($message): ?><div class="alert success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

        <section class="card-grid reveal">
            <article class="glass card tilt-card"><p>Total Slots</p><h3><?= (int)($slotStats['total'] ?? 0) ?></h3></article>
            <article class="glass card tilt-card"><p>Available</p><h3 class="text-success"><?= (int)($slotStats['available'] ?? 0) ?></h3></article>
            <article class="glass card tilt-card"><p>Occupied</p><h3 class="text-danger"><?= (int)($slotStats['occupied'] ?? 0) ?></h3></article>
        </section>

        <section class="glass panel reveal tilt-card">
            <h2>Parking Slot Management</h2>
            <form method="post" class="inline-form">
                <input type="hidden" name="action" value="add_slot">
                <input type="text" name="slot_number" placeholder="Slot Number (e.g. A-01)" required>
                <button class="btn primary ripple magnetic" type="submit">Add Slot</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>ID</th><th>Slot</th><th>Status</th><th>Vehicle</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($slots as $slot): ?>
                            <tr>
                                <td><?= (int)$slot['id'] ?></td>
                                <td><?= htmlspecialchars($slot['slot_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($slot['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($slot['vehicle_assigned'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="slot_id" value="<?= (int)$slot['id'] ?>">
                                        <select name="status">
                                            <option value="available">Available</option>
                                            <option value="occupied">Occupied</option>
                                        </select>
                                        <input type="text" name="vehicle_assigned" placeholder="Vehicle (if occupied)">
                                        <button class="btn small ripple magnetic" type="submit">Update</button>
                                    </form>
                                    <form method="post" class="inline-form" onsubmit="return confirm('Delete this slot?')">
                                        <input type="hidden" name="action" value="remove_slot">
                                        <input type="hidden" name="slot_id" value="<?= (int)$slot['id'] ?>">
                                        <button class="btn small danger ripple magnetic" type="submit">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="glass panel reveal tilt-card">
            <h2>All Users</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Vehicle</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= (int)$user['id'] ?></td>
                                <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($user['vehicle_no'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="glass panel reveal tilt-card">
            <h2>All Bookings</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>ID</th><th>User</th><th>Slot</th><th>Vehicle</th><th>Date</th><th>Time</th><th>Payment</th></tr></thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?= (int)$booking['id'] ?></td>
                                <td><?= htmlspecialchars($booking['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['slot_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['vehicle_no'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($booking['time'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="text-<?= $booking['payment_status'] === 'paid' ? 'success' : 'danger' ?>">
                                        <?= htmlspecialchars(ucfirst($booking['payment_status']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>

