<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Invalid request method'], 405);
}

$slotId = (int)($_POST['slot_id'] ?? 0);
$vehicleNo = strtoupper(sanitize($_POST['vehicle_no'] ?? (string)($_SESSION['vehicle_no'] ?? '')));
$userId = (int)$_SESSION['user_id'];

if ($slotId <= 0 || $vehicleNo === '') {
    jsonResponse(['ok' => false, 'message' => 'Slot and vehicle number are required'], 422);
}

try {
    $pdo->beginTransaction();

    $userActive = $pdo->prepare(
        'SELECT b.id
         FROM bookings b
         INNER JOIN slots s ON s.id = b.slot_id
         WHERE b.user_id = ? AND s.status = "occupied"
         LIMIT 1'
    );
    $userActive->execute([$userId]);
    if ($userActive->fetch()) {
        $pdo->rollBack();
        jsonResponse(['ok' => false, 'message' => 'You already have an active booked slot'], 409);
    }

    $update = $pdo->prepare('UPDATE slots SET status = "occupied", vehicle_assigned = ? WHERE id = ? AND status = "available"');
    $update->execute([$vehicleNo, $slotId]);

    if ($update->rowCount() === 0) {
        $pdo->rollBack();
        jsonResponse(['ok' => false, 'message' => 'Slot is no longer available'], 409);
    }

    $now = new DateTimeImmutable('now');
    $insertBooking = $pdo->prepare(
        'INSERT INTO bookings (user_id, slot_id, vehicle_no, time, date, payment_status)
         VALUES (?, ?, ?, ?, ?, "unpaid")'
    );
    $insertBooking->execute([
        $userId,
        $slotId,
        $vehicleNo,
        $now->format('H:i:s'),
        $now->format('Y-m-d'),
    ]);

    $pdo->commit();
    jsonResponse(['ok' => true, 'message' => 'Slot booked successfully']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(['ok' => false, 'message' => 'Booking failed. Please try again'], 500);
}

