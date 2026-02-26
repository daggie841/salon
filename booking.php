<?php
require_once("db/config.php");

// Get services
$services = $pdo->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);

// Handle AJAX slot loading ONLY
if(isset($_GET['service_id']) && isset($_GET['date'])){

    $service_id = (int)$_GET['service_id'];
    $date = $_GET['date'];

    $stmt = $pdo->prepare("SELECT capacity_per_hour FROM services WHERE id=?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$service){
        echo json_encode([]);
        exit;
    }

    $capacity = (int)$service['capacity_per_hour'];

    // Get booked slots
    $stmt = $pdo->prepare("
        SELECT booked_time, COUNT(*) as booked_count 
        FROM bookings 
        WHERE service_id=? AND booking_date=? AND booking_status='active'
        GROUP BY booked_time
    ");
    $stmt->execute([$service_id, $date]);

    $bookings = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $bookings[$row['booked_time']] = (int)$row['booked_count'];
    }

    $start_hour = 8;
    $end_hour = 18;

    $available_slots = [];
    $now = new DateTime();
    $today = $now->format("Y-m-d");

    for($h = $start_hour; $h < $end_hour; $h++){
        $time = sprintf("%02d:00:00", $h);

        // Hide past time and expired booking windows
        if($date == $today){
            $slotDateTime = new DateTime($date . " " . $time);

            // Booking window closes 20 minutes into the slot
            $cutoffDateTime = clone $slotDateTime;
            $cutoffDateTime->modify('+20 minutes');

            // Skip slot if we're past the 20-min cutoff
            if($now >= $cutoffDateTime){
                continue;
            }
        }

        $booked = $bookings[$time] ?? 0;
        $available = $capacity - $booked;

        if($booked >= $capacity){
            $available_slots[] = [
                'time' => $time,
                'booking_status' => 'full',
                'booked' => $booked,
                'capacity' => $capacity,
                'available' => $available
            ];
        } else {
            $available_slots[] = [
                'time' => $time,
                'booking_status' => 'active',
                'booked' => $booked,
                'capacity' => $capacity,
                'available' => $available
            ];
        }
    }

    echo json_encode($available_slots);
    exit;
}
// Handle form POST — save booking before payment
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $service_id  = (int)$_POST['service_id'];
    $booking_date = $_POST['booking_date'];
    $booked_time  = $_POST['booked_time'];

    // Re-check capacity to prevent over-booking
    $stmt = $pdo->prepare("SELECT capacity_per_hour FROM services WHERE id=?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$service){
        die("Invalid service selected.");
    }

    $capacity = (int)$service['capacity_per_hour'];

    $stmt = $pdo->prepare("
        SELECT COUNT(*) as booked_count 
        FROM bookings 
        WHERE service_id=? AND booking_date=? AND booked_time=? AND booking_status='active'
    ");
    $stmt->execute([$service_id, $booking_date, $booked_time]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if((int)$row['booked_count'] >= $capacity){
        die("Sorry, this slot just became fully booked. Please go back and choose another slot.");
    }

    // Insert booking as 'pending' (not yet paid)
    $stmt = $pdo->prepare("
        INSERT INTO bookings (service_id, booking_date, booked_time, booking_status, created_at)
        VALUES (?, ?, ?, 'pending', NOW())
    ");
    $stmt->execute([$service_id, $booking_date, $booked_time]);

    $booking_id = $pdo->lastInsertId();

    // Redirect to payment with just the booking ID
    header("Location: payment.php?booking_id=" . $booking_id);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salon Booking</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-gray-100">

<?php include 'nav/header.php'; ?>

<!-- MAIN SECTION -->
<section class="min-h-screen flex items-center pt-20 px-4">

    <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl shadow-xl overflow-hidden">

        <!-- LEFT IMAGE -->
        <div class="relative h-64 lg:h-[500px]">
            <img src="images/gelstyling.webp" 
                 alt="Salon Booking"
                 class="w-full h-full object-cover">

            <div class="absolute bottom-6 left-6 text-white">
                <h2 class="text-2xl font-bold">Relax. Refresh. Renew.</h2>
                <p class="text-sm opacity-90">Professional salon experience</p>
            </div>
        </div>

            <div class="p-8 lg:p-12 flex flex-col justify-center">

            <h1 class="text-3xl font-bold text-pink-600 mb-6">
                Book Your Service
            </h1>

            <form method="POST" action="booking.php">

                <!-- Service -->
                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Select Service</label>
                    <select name="service_id" id="service" required
                        class="border p-3 w-full rounded-lg focus:ring-2 focus:ring-pink-400 outline-none">
                        <option value="">-- Choose Service --</option>
                        <?php foreach($services as $s): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= $s['name'] ?> (Ksh:<?= $s['price'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Date -->
                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Select Date</label>
                    <input type="date" name="booking_date" id="date" required
                        class="border p-3 w-full rounded-lg focus:ring-2 focus:ring-pink-400 outline-none"/>
                </div>

                <!-- Slots -->
                <div id="slots" class="mb-6"></div>

                <input type="hidden" name="booked_time" id="selected_time">
                <input type="hidden" name="capacity_per_hour" id="capacity_per_hour">

                <button type="submit"
                    class="bg-pink-500 hover:bg-pink-600 transition text-white px-4 py-2 rounded-lg font-semibold w-full"
                    id="bookBtn" disabled>
                    Continue to Payment
                </button>

            </form>
        </div>
    </div>

</section>

<script>
$(document).ready(function () {
    // Set minimum date to today
    var today = new Date().toISOString().split('T')[0];
    $('#date').attr('min', today);

    // Bind change events
    $('#service, #date').on('change', function () {
        loadSlots();
    });
});

var SLOT_CUTOFF_MINUTES = 20;
var slotRefreshTimer = null;

function formatTime(timeStr) {
    try {
        var parts = timeStr.split(':');
        var hour = parseInt(parts[0]);
        var minutes = parts[1];
        var ampm = hour >= 12 ? 'PM' : 'AM';
        var display = (hour % 12 || 12) + ':' + minutes + ' ' + ampm;
        return display;
    } catch(e) {
        return timeStr; // fallback to raw if formatting fails
    }
}

function isSlotExpired(slotTime, selectedDate) {
    var today = new Date().toISOString().split('T')[0];
    if (selectedDate !== today) return false;

    var now = new Date();
    var slotDateTime = new Date(selectedDate + 'T' + slotTime);
    var cutoff = new Date(slotDateTime.getTime() + SLOT_CUTOFF_MINUTES * 60000);
    return now >= cutoff;
}

function minutesUntilCutoff(slotTime, selectedDate) {
    var today = new Date().toISOString().split('T')[0];
    if (selectedDate !== today) return null;

    var now = new Date();
    var slotDateTime = new Date(selectedDate + 'T' + slotTime);
    var cutoff = new Date(slotDateTime.getTime() + SLOT_CUTOFF_MINUTES * 60000);
    return Math.floor((cutoff - now) / 60000);
}

function loadSlots() {
    var service = $('#service').val();
    var date = $('#date').val();

    console.log('loadSlots called — service:', service, 'date:', date); // DEBUG

    if (!service || !date) {
        $('#slots').html('');
        $('#bookBtn').prop('disabled', true);
        return;
    }

    // Clear previous selection
    $('#selected_time').val('');
    $('#bookBtn').prop('disabled', true);
    $('#slots').html('<p class="text-gray-400 italic animate-pulse">Loading slots...</p>');

    $.ajax({
        url: 'booking.php',
        method: 'GET',
        data: { service_id: service, date: date },
        dataType: 'json', // ← tells jQuery to auto-parse JSON
        success: function(slots) {
            console.log('Slots received:', slots); // DEBUG

            // Client-side expired filter (safety net)
            slots = slots.filter(function(slot) {
                return !isSlotExpired(slot.time, date);
            });

            console.log('Slots after filter:', slots.length); // DEBUG

            renderSlots(slots, date);
            startAutoRefresh();
        },
        error: function(xhr, status, error) {
            console.error('AJAX error:', status, error);         // DEBUG
            console.error('Response text:', xhr.responseText);   // DEBUG
            $('#slots').html('<p class="text-red-500 font-semibold">⚠ Failed to load slots. Check console for details.</p>');
        }
    });
}

function renderSlots(slots, date) {
    var html = '<p class="font-semibold mb-2">Available Time Slots:</p>';

    if (!slots || slots.length === 0) {
        html += '<p class="text-red-500 font-semibold">No slots available for this day.</p>';
        $('#slots').html(html);
        return;
    }

    html += '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3">';

    $.each(slots, function(i, slot) {
        var displayTime = formatTime(slot.time);
        var minsLeft    = minutesUntilCutoff(slot.time, date);
        var closingSoon = (minsLeft !== null && minsLeft >= 0 && minsLeft <= SLOT_CUTOFF_MINUTES);

        if (slot.booking_status === 'full') {
            html += `
                <div class="p-2 border rounded-lg bg-red-100 text-red-600 text-center text-sm font-semibold">
                    ${displayTime}<br>
                    <span class="text-xs">FULL (${slot.capacity}/${slot.capacity})</span>
                </div>`;

        } else if (closingSoon) {
            html += `
                <button type="button"
                    class="slot-btn p-2 border-2 border-orange-400 rounded-lg bg-orange-50 hover:bg-orange-100 transition text-center"
                    data-time="${slot.time}">
                    <span class="font-semibold text-orange-700">${displayTime}</span><br>
                    <span class="text-xs text-orange-600">${slot.available}/${slot.capacity} left</span><br>
                    <span class="text-xs font-bold text-orange-500">⚠ Closes in ${minsLeft} min</span>
                </button>`;

        } else {
            html += `
                <button type="button"
                    class="slot-btn p-2 border rounded-lg hover:bg-pink-100 transition text-center"
                    data-time="${slot.time}">
                    <span class="font-semibold">${displayTime}</span><br>
                    <span class="text-xs text-gray-500">${slot.available}/${slot.capacity} available</span>
                </button>`;
        }
    });

    html += '</div>';
    html += '<p class="text-xs text-gray-400 mt-3">⏱ Slots auto-refresh every minute.</p>';

    $('#slots').html(html);

    // Click handler for slot buttons
    $(document).off('click', '.slot-btn').on('click', '.slot-btn', function () {
        $('.slot-btn').removeClass('bg-pink-200 border-pink-400');
        $(this).addClass('bg-pink-200 border-pink-400');
        $('#selected_time').val($(this).data('time'));
        $('#bookBtn').prop('disabled', false);
    });
}

function startAutoRefresh() {
    clearInterval(slotRefreshTimer);
    slotRefreshTimer = setInterval(function () {
        if ($('#service').val() && $('#date').val()) {
            loadSlots();
        }
    }, 60000);
}
</script>
</body>
</html>