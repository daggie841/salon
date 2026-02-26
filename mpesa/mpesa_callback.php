<?php
require_once("../db/config.php");

// Get JSON response
$callback = file_get_contents('php://input');
$data = json_decode($callback, true);

// Log raw callback
file_put_contents("mpesa_log.txt", "CALLBACK RECEIVED: " . $callback . PHP_EOL, FILE_APPEND);

$resultCode        = $data['Body']['stkCallback']['ResultCode']        ?? null;
$checkoutRequestId = $data['Body']['stkCallback']['CheckoutRequestID'] ?? null;

if ($resultCode === 0 && $checkoutRequestId) {

    $metadata = $data['Body']['stkCallback']['CallbackMetadata']['Item'] ?? [];

    $amount  = null;
    $receipt = null;
    $phone   = null;

    foreach ($metadata as $item) {
        switch ($item['Name']) {
            case 'Amount':             $amount  = $item['Value']; break;
            case 'MpesaReceiptNumber': $receipt = $item['Value']; break;
            case 'PhoneNumber':        $phone   = $item['Value']; break;
        }
    }

    if ($receipt && $checkoutRequestId) {
        $stmt = $pdo->prepare("
            UPDATE bookings
            SET payment_status = 'paid',
                mpesa_receipt  = ?,
                deposit        = ?,
                mpesa_no       = ?
            WHERE checkout_request_id = ?
            AND (payment_status = 'pending' OR payment_status IS NULL OR payment_status = '')
        ");
        $stmt->execute([$receipt, $amount, $phone, $checkoutRequestId]);

        $rows = $stmt->rowCount();
        file_put_contents("mpesa_log.txt", "PAYMENT SUCCESS | rows_updated: $rows | receipt: $receipt | checkout_id: $checkoutRequestId | phone: $phone | amount: $amount" . PHP_EOL, FILE_APPEND);

        if ($rows === 0) {
            file_put_contents("mpesa_log.txt", "WARNING: No rows updated — checkout_request_id may not exist or status mismatch." . PHP_EOL, FILE_APPEND);
        }
    } else {
        file_put_contents("mpesa_log.txt", "WARNING: Missing receipt or checkoutRequestId — receipt: $receipt | checkout_id: $checkoutRequestId" . PHP_EOL, FILE_APPEND);
    }

} else {
    // Payment failed or cancelled
    if ($checkoutRequestId) {
        $stmt = $pdo->prepare("
            UPDATE bookings
            SET payment_status = 'failed'
            WHERE checkout_request_id = ?
            AND (payment_status = 'pending' OR payment_status IS NULL OR payment_status = '')
        ");
        $stmt->execute([$checkoutRequestId]);

        $rows = $stmt->rowCount();
        file_put_contents("mpesa_log.txt", "PAYMENT FAILED | rows_updated: $rows | checkout_id: $checkoutRequestId | result_code: $resultCode" . PHP_EOL, FILE_APPEND);
    } else {
        file_put_contents("mpesa_log.txt", "ERROR: No checkoutRequestId in failed callback." . PHP_EOL, FILE_APPEND);
    }
}

http_response_code(200);
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
?>