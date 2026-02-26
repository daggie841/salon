<?php
require_once("db/config.php");

$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;

if(!$booking_id){
    echo "INVALID";
    exit;
}

// Only cancel if still pending — never cancel an already paid booking
$stmt = $pdo->prepare("
    UPDATE bookings 
    SET booking_status = 'cancelled',
        payment_status = 'failed'
    WHERE id = ? AND booking_status = 'pending'
");
$stmt->execute([$booking_id]);

echo $stmt->rowCount() ? "CANCELLED" : "NOT_FOUND";
