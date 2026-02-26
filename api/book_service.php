<?php
session_start();
require_once("../db/config.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(["error" => "Invalid CSRF token"]);
    exit;
}

$name   = trim($_POST['name']);
$contact = trim($_POST['contact']);
$service_id = (int)$_POST['service_id'];
$date   = $_POST['date'];
$hour   = (int)$_POST['hour'];

# Check double booking
$check = $pdo->prepare("SELECT id FROM bookings 
                        WHERE booking_date = :date 
                        AND booking_hour = :hour 
                        AND status = 'active'");
$check->execute([
    ':date' => $date,
    ':hour' => $hour
]);

if ($check->rowCount() > 0) {
    echo json_encode(["error" => "This time slot is already booked"]);
    exit;
}

# Insert booking
$stmt = $pdo->prepare("INSERT INTO bookings 
    (customer_name, contact, service_id, booking_date, booking_hour)
    VALUES (:name, :contact, :service_id, :date, :hour)");

$stmt->execute([
    ':name' => $name,
    ':contact' => $contact,
    ':service_id' => $service_id,
    ':date' => $date,
    ':hour' => $hour
]);

echo json_encode(["success" => "Booking successful"]);