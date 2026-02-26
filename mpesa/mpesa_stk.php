<?php
require_once("../db/config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =============================
   MPESA AUDIT LOGGER
   Logs all events to mpesa_log.txt
   for system audit and bug fixing
==============================*/
function mpesa_log($level, $event, $data = []) {
    $log_file = __DIR__ . '/mpesa_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $ip        = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

    $entry  = "[$timestamp] [$level] [$event]\n";
    $entry .= "  IP         : $ip\n";
    $entry .= "  User-Agent : $user_agent\n";

    foreach ($data as $key => $value) {
        // Mask sensitive fields for security
        if (in_array(strtolower($key), ['password', 'passkey', 'access_token', 'consumer_secret'])) {
            $value = '*** MASKED ***';
        }
        $entry .= "  " . str_pad($key, 22) . ": $value\n";
    }

    $entry .= str_repeat('-', 70) . "\n";

    file_put_contents($log_file, $entry, FILE_APPEND | LOCK_EX);
}

/* Log every incoming request immediately */
mpesa_log('INFO', 'REQUEST_RECEIVED', [
    'booking_id'     => $_POST['booking_id']   ?? 'NOT_SET',
    'country_code'   => $_POST['country_code'] ?? 'NOT_SET',
    'mpesa_no'       => $_POST['mpesa_no']     ?? 'NOT_SET',
    'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN',
]);

/* -----------------------------
   SAFARICOM SANDBOX CREDENTIALS
------------------------------*/
$consumerKey    = "iIPFDAgQeAzprnHECuGPP8Q4puZ3JjnMR8b5cdHmvAS5qCo6";
$consumerSecret = "1rsj0tAY2ibVGLoGEJbNuxyXA4HA6TUWpgplbaQGCE6hgqdFacAcVc1BJjESXoW1";
$shortcode      = "174379";
$passkey        = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

/* -----------------------------
   VALIDATE INPUT
------------------------------*/
$booking_id   = $_POST['booking_id']   ?? null;
$country_code = $_POST['country_code'] ?? '+254';
$mpesa_no     = $_POST['mpesa_no']     ?? null;

if (!$booking_id || !$mpesa_no) {
    mpesa_log('ERROR', 'VALIDATION_FAILED', [
        'reason'     => 'Missing required POST fields',
        'booking_id' => $booking_id ?? 'NULL',
        'mpesa_no'   => $mpesa_no   ?? 'NULL',
    ]);
    echo "Missing required payment data.";
    exit;
}

/* Fetch deposit from database */
$stmt = $pdo->prepare("
    SELECT s.price 
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$data = $stmt->fetch();

if (!$data) {
    mpesa_log('ERROR', 'DB_LOOKUP_FAILED', [
        'reason'     => 'Booking ID not found in database',
        'booking_id' => $booking_id,
    ]);
    echo "Booking not found.";
    exit;
}

$deposit = $data['price'] / 2;

if ($deposit <= 0) {
    mpesa_log('ERROR', 'INVALID_AMOUNT', [
        'reason'     => 'Deposit is zero or negative',
        'price'      => $data['price'],
        'deposit'    => $deposit,
        'booking_id' => $booking_id,
    ]);
    echo "Invalid payment amount.";
    exit;
}

mpesa_log('INFO', 'BOOKING_FETCHED', [
    'booking_id' => $booking_id,
    'price'      => $data['price'],
    'deposit'    => $deposit,
]);

/* -----------------------------
   FORMAT PHONE CORRECTLY
------------------------------*/
$mpesa_no     = preg_replace('/^0/', '', $mpesa_no);
$country_code = str_replace('+', '', $country_code);
$phone        = $country_code . $mpesa_no;

/* Validate phone - allow 07XX (Safaricom) and 01XX (Airtel) */
if (!preg_match('/^254[71][0-9]{8}$/', $phone)) {
    mpesa_log('ERROR', 'PHONE_VALIDATION_FAILED', [
        'reason'          => 'Phone number failed regex check',
        'phone_raw'       => $_POST['mpesa_no'],
        'phone_formatted' => $phone,
        'booking_id'      => $booking_id,
    ]);
    echo "Invalid phone format. Use 7XXXXXXXX or 1XXXXXXXX.";
    exit;
}

mpesa_log('INFO', 'PHONE_VALIDATED', [
    'phone'      => $phone,
    'booking_id' => $booking_id,
]);

/* -----------------------------
   GENERATE ACCESS TOKEN
------------------------------*/
$credentials = base64_encode($consumerKey . ":" . $consumerSecret);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    mpesa_log('ERROR', 'TOKEN_CURL_FAILED', [
        'curl_errno'  => curl_errno($ch),
        'curl_error'  => curl_error($ch),
        'booking_id'  => $booking_id,
    ]);
    echo "Token Curl Error: " . curl_error($ch);
    exit;
}

$tokenData = json_decode($response, true);

if (!isset($tokenData['access_token'])) {
    mpesa_log('ERROR', 'TOKEN_FETCH_FAILED', [
        'reason'       => 'access_token missing from Safaricom response',
        'raw_response' => $response,
        'booking_id'   => $booking_id,
    ]);
    echo "Failed to generate access token.";
    exit;
}

$access_token = $tokenData['access_token'];
curl_close($ch);

mpesa_log('INFO', 'ACCESS_TOKEN_OBTAINED', [
    'token_type'  => $tokenData['token_type'] ?? 'N/A',
    'expires_in'  => $tokenData['expires_in'] ?? 'N/A',
    'booking_id'  => $booking_id,
]);

/* -----------------------------
   GENERATE STK PASSWORD
------------------------------*/
$timestamp = date("YmdHis");
$password  = base64_encode($shortcode . $passkey . $timestamp);

/* -----------------------------
   STK PUSH REQUEST
------------------------------*/
$stkData = [
    "BusinessShortCode" => $shortcode,
    "Password"          => $password,
    "Timestamp"         => $timestamp,
    "TransactionType"   => "CustomerPayBillOnline",
    "Amount"            => (int)$deposit,
    "PartyA"            => $phone,
    "PartyB"            => $shortcode,
    "PhoneNumber"       => $phone,
    "CallBackURL"       => "https://webgraphics.gt.tc/mpesa/mpesa_callback.php",
    "AccountReference"  => "SalonBooking_" . $booking_id,
    "TransactionDesc"   => "Payment for salon booking ID: " . $booking_id,
];

mpesa_log('INFO', 'STK_PUSH_INITIATED', [
    'booking_id'        => $booking_id,
    'phone'             => $phone,
    'amount'            => (int)$deposit,
    'timestamp'         => $timestamp,
    'account_reference' => "SalonBooking_" . $booking_id,
    'transaction_type'  => 'CustomerPayBillOnline',
    'shortcode'         => $shortcode,
    'callback_url'      => "https://webgraphics.gt.tc/mpesa/mpesa_callback.php",
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($stkData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    mpesa_log('ERROR', 'STK_CURL_FAILED', [
        'curl_errno' => curl_errno($ch),
        'curl_error' => curl_error($ch),
        'booking_id' => $booking_id,
        'phone'      => $phone,
    ]);
    echo "STK Curl Error: " . curl_error($ch);
    exit;
}

$result = json_decode($response, true);
curl_close($ch);

mpesa_log('INFO', 'STK_PUSH_RAW_RESPONSE', [
    'booking_id'   => $booking_id,
    'raw_response' => $response,
]);

/* -----------------------------
   HANDLE RESPONSE
------------------------------*/
if (isset($result['ResponseCode']) && $result['ResponseCode'] == "0") {

    $checkout_request_id = $result['CheckoutRequestID'] ?? null;

    mpesa_log('SUCCESS', 'STK_PUSH_ACCEPTED', [
        'booking_id'           => $booking_id,
        'checkout_request_id'  => $checkout_request_id,
        'merchant_request_id'  => $result['MerchantRequestID']  ?? 'N/A',
        'response_code'        => $result['ResponseCode'],
        'response_description' => $result['ResponseDescription'] ?? 'N/A',
        'customer_message'     => $result['CustomerMessage']     ?? 'N/A',
        'phone'                => $phone,
        'amount'               => (int)$deposit,
    ]);

    /* Always set payment_status to 'pending' (default), not null */
    $stmt = $pdo->prepare("
        UPDATE bookings
        SET checkout_request_id = ?,
            payment_status = 'pending'
        WHERE id = ?
    ");
    $stmt->execute([$checkout_request_id, $booking_id]);

    mpesa_log('INFO', 'DB_STATUS_UPDATED', [
        'booking_id'          => $booking_id,
        'checkout_request_id' => $checkout_request_id,
        'payment_status'      => 'pending',
    ]);

    echo "STK_SENT";

} else {

    mpesa_log('ERROR', 'STK_PUSH_REJECTED', [
        'booking_id'           => $booking_id,
        'phone'                => $phone,
        'amount'               => (int)$deposit,
        'response_code'        => $result['ResponseCode']        ?? 'N/A',
        'error_code'           => $result['errorCode']           ?? 'N/A',
        'error_message'        => $result['errorMessage']        ?? 'N/A',
        'response_description' => $result['ResponseDescription'] ?? 'N/A',
        'raw_response'         => $response,
    ]);

    echo $response;
}
?>
