<?php
/**
 * update_booking.php
 * 
 * Central file to update bookings table.
 * Called via POST with: action + booking_id (+ extra fields per action)
 * 
 * Actions:
 *  - confirm_payment   → booking_status=active,  payment_status=paid
 *  - cancel            → booking_status=cancelled, payment_status=cancelled
 *  - set_pending       → booking_status=pending,  payment_status=pending
 *  - update_customer   → updates customer_name, email, mpesa_no
 *  - reschedule        → updates booking_date, booked_time (only if pending/active)
 *  - expire_pending    → cancels all pending bookings older than X minutes
 */

require_once("db/config.php");

header('Content-Type: application/json');

$action     = $_POST['action']     ?? '';
$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;

/* -----------------------------------------------
   HELPER: Send JSON response
------------------------------------------------*/
function respond($success, $message, $data = []){
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit;
}

/* -----------------------------------------------
   VALIDATE booking_id for all actions except expire_pending
------------------------------------------------*/
if($action !== 'expire_pending'){
    if(!$booking_id){
        respond(false, 'Invalid booking ID.');
    }

    // Check booking exists
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->execute([$booking_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$booking){
        respond(false, 'Booking not found.');
    }
}

/* -----------------------------------------------
   ACTIONS
------------------------------------------------*/
switch($action){

    /* ------------------------------------------
       1. CONFIRM PAYMENT
       Sets booking to active + paid after M-Pesa success
    -------------------------------------------*/
    case 'confirm_payment':

        if($booking['payment_status'] === 'paid'){
            respond(false, 'This booking is already marked as paid.');
        }

        $stmt = $pdo->prepare("
            UPDATE bookings 
            SET booking_status  = 'active',
                payment_status  = 'paid',
                payment_date    = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$booking_id]);

        respond(true, 'Payment confirmed. Booking is now active.', [
            'booking_id'     => $booking_id,
            'booking_status' => 'active',
            'payment_status' => 'paid'
        ]);

    /* ------------------------------------------
       2. CANCEL BOOKING
       Frees the slot — only cancels pending/active
    -------------------------------------------*/
    case 'cancel':

        if(!in_array($booking['booking_status'], ['pending', 'active'])){
            respond(false, 'Only pending or active bookings can be cancelled.');
        }

        $stmt = $pdo->prepare("
            UPDATE bookings 
            SET booking_status  = 'cancelled',
                payment_status  = 'cancelled'
            WHERE id = ? AND booking_status IN ('pending','active')
        ");
        $stmt->execute([$booking_id]);

        respond(true, 'Booking cancelled successfully.', [
            'booking_id'     => $booking_id,
            'booking_status' => 'cancelled'
        ]);

    /* ------------------------------------------
       3. SET PENDING
       Use when user lands on payment page
    -------------------------------------------*/
    case 'set_pending':

        $stmt = $pdo->prepare("
            UPDATE bookings
            SET booking_status  = 'pending',
                payment_status  = 'pending'
            WHERE id = ?
        ");
        $stmt->execute([$booking_id]);

        respond(true, 'Booking set to pending.', [
            'booking_id'     => $booking_id,
            'booking_status' => 'pending',
            'payment_status' => 'pending'
        ]);

    /* ------------------------------------------
       4. UPDATE CUSTOMER INFO
       Saves customer_name, email, mpesa_no
    -------------------------------------------*/
    case 'update_customer':

        $customer_name = trim($_POST['customer_name'] ?? '');
        $email         = trim($_POST['email']         ?? '');
        $mpesa_no      = trim($_POST['mpesa_no']      ?? '');

        if(!$customer_name || !$mpesa_no){
            respond(false, 'Full name and M-Pesa number are required.');
        }

        // Validate phone: must be 9 digits
        if(!preg_match('/^\d{9}$/', $mpesa_no)){
            respond(false, 'M-Pesa number must be 9 digits (without +254).');
        }

        // Validate email if provided
        if($email && !filter_var($email, FILTER_VALIDATE_EMAIL)){
            respond(false, 'Invalid email address.');
        }

        $stmt = $pdo->prepare("
            UPDATE bookings
            SET customer_name = ?,
                email         = ?,
                mpesa_no      = ?
            WHERE id = ?
        ");
        $stmt->execute([$customer_name, $email, $booking_id]);

        respond(true, 'Customer details updated.', [
            'booking_id'    => $booking_id,
            'customer_name' => $customer_name,
            'email'         => $email
        ]);

    /* ------------------------------------------
       5. RESCHEDULE
       Changes date and/or time slot
    -------------------------------------------*/
    case 'reschedule':

        $new_date = $_POST['booking_date'] ?? '';
        $new_time = $_POST['booked_time']  ?? '';

        if(!$new_date || !$new_time){
            respond(false, 'New date and time are required.');
        }

        // Only reschedule pending or active bookings
        if(!in_array($booking['booking_status'], ['pending', 'active'])){
            respond(false, 'Only pending or active bookings can be rescheduled.');
        }

        // Check new slot capacity
        $stmt = $pdo->prepare("SELECT capacity_per_hour FROM services WHERE id = ?");
        $stmt->execute([$booking['service_id']]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$service){
            respond(false, 'Service not found.');
        }

        $capacity = (int)$service['capacity_per_hour'];

        $stmt = $pdo->prepare("
            SELECT COUNT(*) AS booked_count
            FROM bookings
            WHERE service_id    = ?
              AND booking_date  = ?
              AND booked_time   = ?
              AND booking_status IN ('active','pending')
              AND id != ?
        ");
        $stmt->execute([$booking['service_id'], $new_date, $new_time, $booking_id]);
        $row    = $stmt->fetch(PDO::FETCH_ASSOC);
        $booked = (int)$row['booked_count'];

        if($booked >= $capacity){
            respond(false, 'The selected slot is fully booked. Please choose another time.');
        }

        $stmt = $pdo->prepare("
            UPDATE bookings
            SET booking_date = ?,
                booked_time  = ?
            WHERE id = ?
        ");
        $stmt->execute([$new_date, $new_time, $booking_id]);

        respond(true, 'Booking rescheduled successfully.', [
            'booking_id'   => $booking_id,
            'booking_date' => $new_date,
            'booked_time'  => $new_time
        ]);

    /* ------------------------------------------
       6. EXPIRE PENDING
       Cancels stale pending bookings (run via cron)
       POST: minutes (default 15)
    -------------------------------------------*/
    case 'expire_pending':

        $minutes = isset($_POST['minutes']) ? (int)$_POST['minutes'] : 15;

        $stmt = $pdo->prepare("
            UPDATE bookings
            SET booking_status  = 'cancelled',
                payment_status  = 'cancelled'
            WHERE booking_status = 'pending'
              AND created_at < NOW() - INTERVAL ? MINUTE
        ");
        $stmt->execute([$minutes]);

        $expired = $stmt->rowCount();

        respond(true, "{$expired} expired pending booking(s) cancelled.", [
            'expired_count' => $expired,
            'after_minutes' => $minutes
        ]);

    /* ------------------------------------------
       DEFAULT — unknown action
    -------------------------------------------*/
    default:
        respond(false, 'Unknown action. Valid actions: confirm_payment, cancel, set_pending, update_customer, reschedule, expire_pending.');
}
