<?php
/* ============================================================
   Called via AJAX (POST) from the payment form.
   Updates the bookings table with customer details collected
   on the payment page before the STK push is triggered.
   ============================================================ */

session_start();
require_once("db/config.php");

/* ------------------------------
   ONLY ACCEPT POST REQUESTS
--------------------------------*/
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method not allowed.");
}

/* ------------------------------
   COLLECT & SANITIZE INPUTS
--------------------------------*/
$booking_id    = isset($_POST['booking_id'])    ? (int) $_POST['booking_id']           : 0;
$customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name'])         : '';
$contact_no    = isset($_POST['contact_no'])    ? trim($_POST['contact_no'])            : '';
$email         = isset($_POST['email'])         ? trim($_POST['email'])                 : '';
$mpesa_no      = isset($_POST['mpesa_no'])      ? trim($_POST['mpesa_no'])              : '';
$amount        = isset($_POST['amount'])        ? (float) $_POST['amount']              : 0.00;

/* ------------------------------
   BASIC VALIDATION
--------------------------------*/
if ($booking_id <= 0) {
    http_response_code(400);
    exit("ERROR: Invalid booking ID.");
}

if (empty($customer_name)) {
    http_response_code(400);
    exit("ERROR: Customer name is required.");
}

if (empty($contact_no) || strlen($contact_no) !== 9 || !ctype_digit($contact_no)) {
    http_response_code(400);
    exit("ERROR: Invalid contact number. Must be 9 digits.");
}

if (empty($mpesa_no) || strlen($mpesa_no) !== 9 || !ctype_digit($mpesa_no)) {
    http_response_code(400);
    exit("ERROR: Invalid M-Pesa number. Must be 9 digits.");
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("ERROR: Invalid email address.");
}

if ($amount <= 0) {
    http_response_code(400);
    exit("ERROR: Invalid deposit amount.");
}

/* ------------------------------
   VERIFY BOOKING EXISTS
--------------------------------*/
$check = $pdo->prepare("SELECT id FROM bookings WHERE id = ?");
$check->execute([$booking_id]);

if (!$check->fetch()) {
    http_response_code(404);
    exit("ERROR: Booking not found.");
}

/* ------------------------------
   UPDATE BOOKINGS TABLE
   Saves customer details + deposit
   into the fields that were missing
   at the time of initial booking.
--------------------------------*/
try {
    $stmt = $pdo->prepare("
        UPDATE bookings SET
            customer_name = :customer_name,
            contact       = :contact,
            email         = :email,
            deposit       = :deposit,
            mpesa_no      = :mpesa_no
        WHERE id = :booking_id
    ");

    $stmt->execute([
        ':customer_name' => $customer_name,
        ':contact'       => '254' . $contact_no,   // Store full format e.g. 254712345678
        ':email'         => $email,
        ':deposit'       => $amount,
        ':mpesa_no'      => '254' . $mpesa_no,      // Store full format for STK push
        ':booking_id'    => $booking_id,
    ]);

    // Return success so the JS can proceed with STK push
    echo "SAVED";

} catch (PDOException $e) {
    // Log the real error server-side, return generic message to client
    error_log("custome_data_update.php DB error: " . $e->getMessage());
    http_response_code(500);
    exit("ERROR: Could not save details. Please try again.");
}
?>