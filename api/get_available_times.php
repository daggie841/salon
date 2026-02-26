<?php
require_once("db/config.php");

$date = $_GET['date'] ?? null;
$service_id = $_GET['service_id'] ?? null;

if(!$date || !$service_id){
    echo json_encode([]);
    exit;
}

// Salon working hours
$opening = "08:00:00";
$closing = "18:00:00";

// Get service duration
$stmt = $pdo->prepare("SELECT duration FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if(!$service){
    echo json_encode([]);
    exit;
}

$duration = $service['duration'];

// Get booked times for that date & service
$stmt = $pdo->prepare("
    SELECT booking_time 
    FROM bookings 
    WHERE booking_date = ? AND service_id = ?
");
$stmt->execute([$date, $service_id]);
$bookedTimes = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Generate time slots
$availableSlots = [];

$current = strtotime($opening);
$end = strtotime($closing);

while($current + ($duration * 60) <= $end){

    $timeSlot = date("H:i:s", $current);

    if(!in_array($timeSlot, $bookedTimes)){
        $availableSlots[] = date("h:i A", $current);
    }

    $current += $duration * 60;
}

echo json_encode($availableSlots);