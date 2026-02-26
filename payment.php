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

<!-- Contact Number -->
<div>
    <label class="block text-sm font-semibold">Contact Number</label>
    <div class="flex">
        <span class="border p-2 bg-gray-100 rounded-l">+254</span>
        <input type="text" name="contact_no" id="contactNo" placeholder="712345678"
            required maxlength="9"
            class="border-t border-b border-r p-2 w-full rounded-r">
    </div>
</div>

<!-- Phone -->
<div>
    <label class="block text-sm font-semibold">
        M-Pesa Number
        <span class="text-xs text-gray-400 font-normal">(auto-filled from contact — edit if paying with different number)</span>
    </label>
    <div class="flex">
        <span class="border p-2 bg-gray-100 rounded-l">+254</span>
        <input type="text" name="mpesa_no" id="mpesaNo" placeholder="712345678"
            required maxlength="9"
            class="border-t border-b border-r p-2 w-full rounded-r">
    </div>
    <p class="text-xs text-pink-500 mt-1 hidden" id="differentNote">
        ✏️ Editing M-Pesa number separately from contact.
    </p>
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
// Interval references stored globally so they can be cleared from anywhere
let countdownInterval = null;
let checkInterval     = null;

// ── Auto-fill M-Pesa from Contact Number ──────────────────────────────────────
let userEditedMpesa = false; // Tracks whether user manually changed the M-Pesa field

$(function(){

    const $contact = $('#contactNo');
    const $mpesa   = $('#mpesaNo');
    const $note    = $('#differentNote');

    // Mirror contact number into M-Pesa field as user types (if not manually edited)
    $contact.on('input', function(){
        if(!userEditedMpesa){
            $mpesa.val($(this).val());
        }
    });

    // Detect if user manually edits the M-Pesa field
    $mpesa.on('input', function(){
        if($(this).val() !== $contact.val() && $(this).val() !== ''){
            userEditedMpesa = true;
            $note.removeClass('hidden'); // Show "editing separately" note
        } else {
            userEditedMpesa = false;
            $note.addClass('hidden');
        }
    });

    // If M-Pesa field is cleared, re-sync with contact number
    $mpesa.on('blur', function(){
        if($(this).val() === ''){
            userEditedMpesa = false;
            $mpesa.val($contact.val());
            $note.addClass('hidden');
        }
    });

});
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Display a styled message box to the user.
 * @param {string} text  - Message content (HTML allowed)
 * @param {string} type  - 'success' | 'error' | 'info' | 'warning'
 */
function showMsg(text, type){
    var colors = {
        success : 'bg-green-100 text-green-700 border border-green-300',
        error   : 'bg-red-100 text-red-700 border border-red-300',
        info    : 'bg-blue-100 text-blue-700 border border-blue-300',
        warning : 'bg-yellow-100 text-yellow-700 border border-yellow-300'
    };
    $('#msg')
        .removeClass('hidden')
        .attr('class', 'text-sm mb-3 p-3 rounded ' + (colors[type] || colors.info))
        .html(text);
}

/**
 * Reset the form back to its original state.
 * Re-enables the Pay button, hides cancel button,
 * hides countdown bar, and clears all running intervals.
 */
function resetForm(){
    $('#payBtn').prop('disabled', false).text('Pay Now');
    $('#cancelBtn').addClass('hidden');
    $('#countdownWrap').addClass('hidden');
    clearInterval(countdownInterval);
    clearInterval(checkInterval);
}

/**
 * Start a visual countdown bar and timer.
 * @param {number}   seconds  - Total seconds to count down from
 * @param {function} onExpire - Callback fired when countdown reaches zero
 */
function startCountdown(seconds, onExpire){
    var remaining = seconds;

    // Show the countdown UI elements
    $('#countdownWrap').removeClass('hidden');
    $('#countdownSec').text(remaining);
    $('#countdownBar').css('width', '100%');

    // Tick every second
    countdownInterval = setInterval(function(){
        remaining--;

        // Update the visible second counter
        $('#countdownSec').text(remaining);

        // Shrink the progress bar proportionally
        var pct = (remaining / seconds) * 100;
        $('#countdownBar').css('width', pct + '%');

        // When time is up, stop the interval and fire the callback
        if(remaining <= 0){
            clearInterval(countdownInterval);
            onExpire();
        }
    }, 1000);
}

/**
 * Handle "Cancel & Book Again" button click.
 * Stops all running intervals, marks the booking as cancelled
 * on the server to free the time slot, then redirects to booking page.
 */
$('#cancelBtn').click(function(){
    clearInterval(countdownInterval);
    clearInterval(checkInterval);

    // Notify the server to release the reserved booking slot
    $.post('cancel_booking.php', { booking_id: <?= (int)$booking_id ?> }, function(){
        showMsg('Booking cancelled. Redirecting...', 'warning');

        // Short delay so the user can read the message before redirect
        setTimeout(function(){
            window.location.href = 'booking.php';
        }, 1500);
    });
});

/**
 * Trigger the M-Pesa STK push after customer details have been saved.
 * Starts the 60-second countdown and begins polling for payment status.
 * @param {string} formData - Serialised form data to send to STK endpoint
 */
function triggerSTK(formData){

    showMsg('⏳ Sending M-Pesa request...', 'info');

    // POST form data to the STK push handler
    $.post('mpesa/mpesa_stk.php', formData, function(res){

        res = res.trim(); // Remove any accidental whitespace from server response

        if(res === "STK_SENT"){
            // STK prompt successfully sent to the customer's phone
            showMsg('📱 M-Pesa prompt sent! Enter your PIN on your phone within 60 seconds.', 'info');
            $('#cancelBtn').removeClass('hidden'); // Let the user cancel if needed

            // Start a 60-second countdown; if it expires, release the booking
            startCountdown(60, function(){
                // Countdown expired with no payment — clean up and redirect
                clearInterval(checkInterval);
                showMsg('⏰ No response received. Your booking has been released.', 'error');
                $('#cancelBtn').addClass('hidden');
                $('#countdownWrap').addClass('hidden');

                // Tell the server to cancel and free the booking slot
                $.post('cancel_booking.php', { booking_id: <?= (int)$booking_id ?> });

                setTimeout(function(){
                    window.location.href = 'booking.php';
                }, 2500);
            });

            // Begin polling the server every 3 seconds to check payment status
            checkStatus();

        } else {
            // STK push failed — show the server's error message and re-enable form
            showMsg('❌ ' + res, 'error');
            resetForm();
        }

    }).fail(function(){
        // Network or server error during STK push
        showMsg('❌ Server error. Please try again.', 'error');
        resetForm();
    });
}

/**
 * Handle payment form submission.
 * Two-step process:
 *   Step 1 — Save customer details (name, contact, email, M-Pesa, deposit) to DB
 *   Step 2 — Trigger M-Pesa STK push only after details are confirmed saved
 */
$('#payForm').submit(function(e){
    e.preventDefault(); // Prevent default HTML form submission

    // Disable button to prevent duplicate submissions
    $('#payBtn').prop('disabled', true).text('Processing...');
    $('#msg').addClass('hidden');

    // Capture serialised form data once to reuse in both steps
    var formData = $(this).serialize();

    showMsg('⏳ Saving your details...', 'info');

    // ── Step 1: Save customer details to DB ───────────────────────────────────
    $.post('customer_data_update.php', formData, function(res){

        res = res.trim();

        if(res !== 'SAVED'){
            // Server returned a validation or DB error — show it and stop
            showMsg('❌ ' + res, 'error');
            resetForm();
            return;
        }

        // ── Step 2: Details saved — now trigger the STK push ─────────────────
        triggerSTK(formData);

    }).fail(function(){
        // Network or server error while saving details
        showMsg('❌ Server error saving your details. Please try again.', 'error');
        resetForm();
    });
});

/**
 * Poll the server every 3 seconds to check if M-Pesa payment was completed.
 * Stops polling and acts accordingly when status is "paid" or "failed".
 */
function checkStatus(){
    let bookingId = <?= (int)$booking_id ?>;

    checkInterval = setInterval(function(){

        $.get('mpesa/check_payment.php?booking_id=' + bookingId, function(status){
            status = status.trim();

            if(status === "paid"){
                // Payment confirmed — stop all timers and redirect to success page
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
                // Payment was declined or user cancelled on their phone
                clearInterval(checkInterval);
                clearInterval(countdownInterval);
                showMsg('❌ Payment failed or was cancelled. Please try again.', 'error');
                resetForm(); // Re-enable form so user can retry
            }
        });

    }, 3000); // Poll every 3 seconds
}
</script>
</body>
</html>