<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Invalid request method'], 405);
}

$userId = (int)$_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    $activeBookingStmt = $pdo->prepare(
        'SELECT b.id, b.payment_status
         FROM bookings b
         INNER JOIN slots s ON s.id = b.slot_id
         WHERE b.user_id = ? AND s.status = "occupied"
         ORDER BY b.id DESC
         LIMIT 1'
    );
    $activeBookingStmt->execute([$userId]);
    $booking = $activeBookingStmt->fetch();

    if (!$booking) {
        $pdo->rollBack();
        jsonResponse(['ok' => false, 'message' => 'No active booking found'], 404);
    }

    if ($booking['payment_status'] === 'paid') {
        $pdo->rollBack();
        jsonResponse(['ok' => false, 'message' => 'Already paid'], 400);
    }

    $bookingId = (int)$booking['id'];
    $updateStmt = $pdo->prepare('UPDATE bookings SET payment_status = "paid" WHERE id = ?');
    $updateStmt->execute([$bookingId]);

    $pdo->commit();
    jsonResponse(['ok' => true, 'message' => 'Payment successful']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(['ok' => false, 'message' => 'Payment failed. Please try again'], 500);
}
