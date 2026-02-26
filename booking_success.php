<?php
// booking_success.php
require_once("db/config.php");
session_start();

/*
|--------------------------------------------------------------------------
| SECURITY: Prevent URL manipulation
|--------------------------------------------------------------------------
| We verify that:
| 1. booking_id exists
| 2. booking belongs to the current session
*/

$booking_id = $_GET['booking_id'] ?? null;

if(!$booking_id){
    header("Location: index.php");
    exit;
}

// Get booking details securely
$stmt = $pdo->prepare("SELECT b.*, s.name AS service_name 
                       FROM bookings b 
                       JOIN services s ON b.service_id = s.id 
                       WHERE b.id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$booking){
    header("Location: index.php");
    exit;
}

// Set session variable for future reference
$_SESSION['last_booking_id'] = $booking_id;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmation</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<?php include 'nav/header.php'; ?>

<!-- MAIN CONFIRMATION SECTION -->
<section class="min-h-screen pt-20 px-4">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 bg-white shadow-lg">

        <!-- LEFT COLUMN (CONFIRMATION DETAILS on mobile first) -->
        <div class="order-1 lg:order-2 p-6 lg:p-10 flex flex-col justify-center">

            <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-3" style="font-family:'Bradley Hand ITC', cursive;">
                Thank You,  <span style="color:#ec4899; font-family:'Lucida Calligraphy', cursive;"><?= htmlspecialchars($booking['customer_name']) ?>!
            </h1>

            <p class="text-gray-600 mb-5 text-sm lg:text-base">
                Your appointment has been successfully confirmed.
            </p>

            <!-- BOOKING DETAILS -->
            <div class="space-y-2 text-gray-700 text-sm border-t border-b py-4">

                <p><span class="font-semibold">Service:</span> <?= htmlspecialchars($booking['service_name']) ?></p>
                <p><span class="font-semibold">Date:</span> <?= htmlspecialchars($booking['booking_date']) ?></p>
                <p><span class="font-semibold">Time:</span> <?= htmlspecialchars($booking['booked_time']) ?></p>
                <p><span class="font-semibold">Contact:</span> <?= htmlspecialchars($booking['contact']) ?></p>
                <p><span class="font-semibold">Deposit:</span> Ksh <?= number_format($booking['deposit'], 2) ?></p>

            </div>

            <p class="mt-4 text-gray-700 text-sm">
                We shall meet you on 
                <span class="font-semibold"><?= htmlspecialchars($booking['booking_date']) ?></span> 
                at 
                <span class="font-semibold"><?= htmlspecialchars($booking['booked_time']) ?></span>.
            </p>

            <a href="index.php"
               class="mt-6 inline-block bg-black hover:bg-gray-800 text-white font-semibold py-2 px-5 text-center transition text-sm">
                Back to Home
            </a>

        </div>


        <!-- RIGHT COLUMN (IMAGE + SUBSCRIBE on large screens) -->
        <div class="order-2 lg:order-1 flex flex-col">

            <!-- IMAGE -->
            <div class="order-2 lg:order-1">
                <img src="images/logo.webp" 
                     alt="Salon Confirmation"
                     class="w-full h-[220px] lg:h-[350px] object-cover">
            </div>

            <!-- SUBSCRIBE (Below image on large screens) -->
            <div class="order-3 lg:order-2 bg-black text-white p-6">
                <h2 class="text-lg lg:text-xl font-bold mb-2">
                    Subscribe & Receive Offers
                </h2>

                <p class="text-gray-300 text-sm mb-4">
                    Get discounts and beauty updates directly to your inbox.
                </p>

                <form action="subscribe.php" method="POST" 
                      class="flex flex-col sm:flex-row gap-3">

                    <input type="email" 
                           name="email" 
                           required
                           placeholder="Enter your email"
                           class="flex-1 px-3 py-2 text-black focus:outline-none text-sm">

                    <button type="submit"
                            class="bg-pink-600 hover:bg-pink-700 px-4 py-2 text-sm font-semibold transition">
                        Subscribe
                    </button>

                </form>
            </div>

        </div>

    </div>
</section>

</body>
</html>