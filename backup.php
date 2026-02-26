<?php
session_start();
require_once("db/config.php");

/* ------------------------------
   VALIDATE BOOKING ID ONLY
--------------------------------*/
$booking_id = $_GET['booking_id'] ?? null;

if (!$booking_id || !is_numeric($booking_id)) {
    die("Invalid access.");
}

/* ------------------------------
   FETCH BOOKING USING BOOKING ID
--------------------------------*/
$stmt = $pdo->prepare("
    SELECT b.*, s.name AS service_name, s.price
    FROM bookings b
    JOIN services s ON b.service_id = s.id
    WHERE b.id = ?
");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking not found.");
}

/* ------------------------------
   SET STATUS TO PENDING
--------------------------------*/
$pdo->prepare("
    UPDATE bookings 
    SET booking_status='pending',
        payment_status='pending'
    WHERE id=?
")->execute([$booking_id]);

$deposit = $booking['price'] / 2;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Complete Payment</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100">

<section class="min-h-screen flex items-center pt-16 px-4">
<div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 bg-white shadow-lg w-full">

    <!-- LEFT IMAGE -->
    <div class="h-60 lg:h-[450px]">
        <img src="images/conditioner.jpg"
             class="w-full h-full object-cover"
             alt="Payment">
    </div>

    <!-- RIGHT CONTENT -->
    <div class="p-6">

        <h2 class="text-xl font-bold mb-4 text-gray-700">
            Confirm & Pay Deposit
        </h2>

        <!-- Booking Summary -->
        <div class="text-sm mb-4 border-b pb-3 bg-pink-50 rounded p-3">
            <p><strong>Service:</strong> <?= htmlspecialchars($booking['service_name']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($booking['booking_date']) ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($booking['booked_time']) ?></p>
            <p class="text-pink-600 font-bold mt-1"><strong>Deposit:</strong> Ksh <?= number_format($deposit, 2) ?></p>
        </div>

        <!-- Status Message Box -->
        <div id="msg" class="text-sm mb-3 p-3 rounded hidden"></div>

        <!-- Countdown Bar (hidden initially) -->
        <div id="countdownWrap" class="hidden mb-3">
            <p class="text-xs text-gray-500 mb-1">Waiting for M-Pesa PIN... <span id="countdownSec">10</span>s</p>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="countdownBar" class="bg-pink-500 h-2 rounded-full transition-all duration-1000" style="width:100%"></div>
            </div>
        </div>

        <form id="payForm">

            <input type="hidden" name="booking_id"    value="<?= (int)$booking_id ?>">
            <input type="hidden" name="service_id"    value="<?= (int)$booking['service_id'] ?>">
            <input type="hidden" name="service_name"  value="<?= htmlspecialchars($booking['service_name']) ?>">
            <input type="hidden" name="amount"        value="<?= $deposit ?>">

            <div class="space-y-3">

                <!-- Customer Name -->
                <div>
                    <label class="block text-sm font-semibold">Full Name</label>
                    <input type="text" name="customer_name" required
                        class="border p-2 w-full outline-none rounded">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold">M-Pesa Number</label>
                    <div class="flex">
                        <span class="border p-2 bg-gray-100 rounded-l">+254</span>
                        <input type="text" name="mpesa_no" placeholder="712345678"
                            required maxlength="9"
                            class="border-t border-b border-r p-2 w-full rounded-r">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold">Email (optional)</label>
                    <input type="email" name="email"
                        class="border p-2 w-full outline-none rounded">
                </div>

                <button type="submit"
                    id="payBtn"
                    class="bg-pink-500 hover:bg-pink-600 transition text-white w-full py-2 font-semibold rounded">
                    Pay Now
                </button>

                <!-- Cancel button (hidden until STK sent) -->
                <button type="button" id="cancelBtn"
                    class="hidden border border-gray-400 text-gray-600 w-full py-2 font-semibold rounded hover:bg-gray-100 transition">
                    Cancel &amp; Book Again
                </button>

            </div>
        </form>

    </div>
</div>
</section>

<script>
let countdownInterval = null;
let checkInterval     = null;

function showMsg(text, type){
    var colors = {
        success : 'bg-green-100 text-green-700 border border-green-300',
        error   : 'bg-red-100 text-red-700 border border-red-300',
        info    : 'bg-blue-100 text-blue-700 border border-blue-300',
        warning : 'bg-yellow-100 text-yellow-700 border border-yellow-300'
    };
    $('#msg').removeClass('hidden').attr('class','text-sm mb-3 p-3 rounded ' + (colors[type] || colors.info)).html(text);
}

function resetForm(){
    $('#payBtn').prop('disabled', false).text('Pay Now');
    $('#cancelBtn').addClass('hidden');
    $('#countdownWrap').addClass('hidden');
    clearInterval(countdownInterval);
    clearInterval(checkInterval);
}

function startCountdown(seconds, onExpire){
    var remaining = seconds;
    $('#countdownWrap').removeClass('hidden');
    $('#countdownSec').text(remaining);
    $('#countdownBar').css('width','100%');

    countdownInterval = setInterval(function(){
        remaining--;
        $('#countdownSec').text(remaining);
        var pct = (remaining / seconds) * 100;
        $('#countdownBar').css('width', pct + '%');

        if(remaining <= 0){
            clearInterval(countdownInterval);
            onExpire();
        }
    }, 1000);
}

$('#cancelBtn').click(function(){
    clearInterval(countdownInterval);
    clearInterval(checkInterval);

    // Mark booking as cancelled so slot is freed
    $.post('cancel_booking.php', { booking_id: <?= (int)$booking_id ?> }, function(){
        showMsg('Booking cancelled. Redirecting...', 'warning');
        setTimeout(function(){
            window.location.href = 'booking.php';
        }, 1500);
    });
});

$('#payForm').submit(function(e){
    e.preventDefault();

    $('#payBtn').prop('disabled', true).text('Processing...');
    $('#msg').addClass('hidden');
    showMsg('⏳ Sending M-Pesa request...', 'info');

    $.post('mpesa/mpesa_stk.php', $(this).serialize(), function(res){

        res = res.trim();

        if(res === "STK_SENT"){
            showMsg('📱 M-Pesa prompt sent! Enter your PIN on your phone within 60 seconds.', 'info');
            $('#cancelBtn').removeClass('hidden');

            // Start 60-second countdown
            startCountdown(60, function(){
                // Time expired — cancel and redirect
                clearInterval(checkInterval);
                showMsg('⏰ No response received. Your booking has been released.', 'error');
                $('#cancelBtn').addClass('hidden');
                $('#countdownWrap').addClass('hidden');

                $.post('cancel_booking.php', { booking_id: <?= (int)$booking_id ?> });

                setTimeout(function(){
                    window.location.href = 'booking.php';
                }, 2500);
            });

            checkStatus();

        } else {
            showMsg('❌ ' + res, 'error');
            resetForm();
        }

    }).fail(function(){
        showMsg('❌ Server error. Please try again.', 'error');
        resetForm();
    });
});

function checkStatus(){
    let bookingId = <?= (int)$booking_id ?>;

    checkInterval = setInterval(function(){

        $.get('mpesa/check_payment.php?booking_id=' + bookingId, function(status){
            status = status.trim();

            if(status === "paid"){
                clearInterval(checkInterval);
                clearInterval(countdownInterval);
                $('#countdownWrap').addClass('hidden');
                $('#cancelBtn').addClass('hidden');
                showMsg('✅ Payment confirmed! Redirecting...', 'success');

                setTimeout(function(){
                    window.location.href = 'booking_success.php?booking_id=' + bookingId;
                }, 1500);
            }

            if(status === "failed"){
                clearInterval(checkInterval);
                clearInterval(countdownInterval);
                showMsg('❌ Payment failed or was cancelled. Please try again.', 'error');
                resetForm();
            }
        });

    }, 3000);
}
</script>

</body>
</html>