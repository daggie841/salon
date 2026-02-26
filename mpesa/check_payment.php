<?php
require_once("../db/config.php");

$booking_id = $_GET['booking_id'] ?? null;

if(!$booking_id){
    echo "invalid";
    exit;
}

$stmt = $pdo->prepare("SELECT payment_status FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if(!$booking){
    echo "invalid";
    exit;
}

echo strtolower($booking['payment_status']);