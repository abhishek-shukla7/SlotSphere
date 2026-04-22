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

    // Find the user's active booking
    $activeBookingStmt = $pdo->prepare(
        'SELECT b.id, b.slot_id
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

    $bookingId = (int)$booking['id'];
    $slotId = (int)$booking['slot_id'];

    // Delete booking from bookings table
    $deleteStmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
    $deleteStmt->execute([$bookingId]);

    // Update slot status to "available" and remove vehicle_assigned
    $updateSlotStmt = $pdo->prepare('UPDATE slots SET status = "available", vehicle_assigned = NULL WHERE id = ?');
    $updateSlotStmt->execute([$slotId]);

    $pdo->commit();
    jsonResponse(['ok' => true, 'message' => 'Booking cancelled successfully']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonResponse(['ok' => false, 'message' => 'Cancel failed. Please try again'], 500);
}
