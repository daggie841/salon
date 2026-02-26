<?php
require_once("db/config.php");

$service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
$date       = $_GET['date']  ?? '';
$time       = $_GET['time']  ?? '';

// Basic validation
if(!$service_id || !$date || !$time){
    echo json_encode([
        'available' => false,
        'message'   => 'Missing parameters.'
    ]);
    exit;
}

// Validate date format
if(!DateTime::createFromFormat('Y-m-d', $date)){
    echo json_encode([
        'available' => false,
        'message'   => 'Invalid date format.'
    ]);
    exit;
}

// Get service capacity
$stmt = $pdo->prepare("SELECT capacity_per_hour FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$service){
    echo json_encode([
        'available' => false,
        'message'   => 'Service not found.'
    ]);
    exit;
}

$capacity = (int)$service['capacity_per_hour'];

// Count active bookings for this slot (exclude cancelled/pending-expired)
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS booked_count
    FROM bookings
    WHERE service_id   = ?
      AND booking_date = ?
      AND booked_time  = ?
      AND booking_status IN ('active', 'pending')
");
$stmt->execute([$service_id, $date, $time]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$booked    = (int)$row['booked_count'];
$available = $capacity - $booked;
$is_available = $booked < $capacity;

echo json_encode([
    'available' => $is_available,
    'booked'    => $booked,
    'capacity'  => $capacity,
    'remaining' => max(0, $available),
    'message'   => $is_available
        ? "Slot available. {$available} spot(s) remaining."
        : "This slot is fully booked."
]);
