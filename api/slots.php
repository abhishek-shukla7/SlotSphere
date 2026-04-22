<?php
declare(strict_types=1);
require_once __DIR__ . '/../functions.php';
requireUser();

$slots = $pdo->query('SELECT id, slot_number, status, vehicle_assigned FROM slots ORDER BY slot_number ASC')->fetchAll();

$stats = $pdo->query(
    'SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = "available" THEN 1 ELSE 0 END) AS available,
        SUM(CASE WHEN status = "occupied" THEN 1 ELSE 0 END) AS occupied
     FROM slots'
)->fetch();

$mySlotStmt = $pdo->prepare(
    'SELECT s.slot_number, b.payment_status
     FROM bookings b
     INNER JOIN slots s ON s.id = b.slot_id
     WHERE b.user_id = ? AND s.status = "occupied"
     ORDER BY b.id DESC
     LIMIT 1'
);
$mySlotStmt->execute([(int)$_SESSION['user_id']]);
$mySlotData = $mySlotStmt->fetch();
$mySlot = $mySlotData ? $mySlotData['slot_number'] : null;
$myPaymentStatus = $mySlotData ? $mySlotData['payment_status'] : null;

$historyStmt = $pdo->prepare(
    'SELECT s.slot_number, b.vehicle_no, b.date, b.time, b.payment_status
     FROM bookings b
     INNER JOIN slots s ON s.id = b.slot_id
     WHERE b.user_id = ?
     ORDER BY b.id DESC
     LIMIT 20'
);
$historyStmt->execute([(int)$_SESSION['user_id']]);
$history = $historyStmt->fetchAll();

jsonResponse([
    'ok' => true,
    'stats' => [
        'total' => (int)($stats['total'] ?? 0),
        'available' => (int)($stats['available'] ?? 0),
        'occupied' => (int)($stats['occupied'] ?? 0),
    ],
    'slots' => $slots,
    'mySlot' => $mySlot,
    'myPaymentStatus' => $myPaymentStatus,
    'history' => $history,
    'vehicleNo' => $_SESSION['vehicle_no'] ?? '',
]);

