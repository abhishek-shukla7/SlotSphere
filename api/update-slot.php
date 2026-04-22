<?php
declare(strict_types=1);
require_once __DIR__ . '/../functions.php';

$token = sanitize($_GET['token'] ?? '');
$slotId = (int)($_GET['id'] ?? 0);
$status = sanitize($_GET['status'] ?? '');
$vehicle = strtoupper(sanitize($_GET['vehicle'] ?? 'IOT-DEVICE'));

if ($token !== API_TOKEN) {
    jsonResponse(['ok' => false, 'message' => 'Unauthorized'], 401);
}

if ($slotId <= 0 || !in_array($status, ['available', 'occupied'], true)) {
    jsonResponse(['ok' => false, 'message' => 'Invalid id or status'], 422);
}

$vehicleAssigned = $status === 'available' ? null : $vehicle;
$stmt = $pdo->prepare('UPDATE slots SET status = ?, vehicle_assigned = ? WHERE id = ?');
$stmt->execute([$status, $vehicleAssigned, $slotId]);

if ($stmt->rowCount() === 0) {
    jsonResponse(['ok' => false, 'message' => 'Slot not found or unchanged'], 404);
}

jsonResponse([
    'ok' => true,
    'message' => 'Slot updated from IoT/API endpoint',
    'slot_id' => $slotId,
    'status' => $status,
]);

