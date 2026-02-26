<?php
require_once("db/config.php");

$sql = "SELECT services.*, categories.name AS category_name 
        FROM services
        JOIN categories ON services.category_id = categories.id
        ORDER BY categories.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$services = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Best Salon | Beauty & Style</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-pink-50 text-gray-800">
<?php include 'nav/header.php'; ?>
<!-- HERO CAROUSEL -->
<section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
  <!-- Slides Wrapper -->
  <div id="carousel" class="relative w-full h-full overflow-hidden">

    <!-- Slides -->
    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0 bg-cover bg-center flex items-center justify-center"
         style="background-image: url('images/nail.jpg'); opacity: 1;">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="relative z-10 text-center text-white px-6 max-w-3xl">
        <h1 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Bradley Hand ITC', cursive;">
          Discover Your Beauty at Our Salon
        </h1>
        <p class="text-lg md:text-xl mb-6">
          Experience luxurious nails, dreadlocks, and professional haircuts designed to enhance your natural beauty and leave you feeling confident and refreshed.
        </p>
        <a href="booking.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-bold hover:bg-pink-100 transition shadow-lg">
          Book Appointment
        </a>
      </div>
    </div>

    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0 bg-cover bg-center flex items-center justify-center"
         style="background-image: url('images/la.webp');">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="relative z-10 text-center text-white px-6 max-w-3xl">
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Bradley Hand ITC', cursive;">
          Premium <span class="text-pink-200">Hair Care</span>
        </h2>
        <p class="text-lg md:text-xl mb-6">
          Expert haircuts, styling, and treatments that bring out your best look, tailored for every hair type and preference.
        </p>
        <a href="booking.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-bold hover:bg-pink-100 transition shadow-lg">
          Book Appointment
        </a>
      </div>
    </div>

    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0 bg-cover bg-center flex items-center justify-center"
         style="background-image: url('images/sis.webp');">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="relative z-10 text-center text-white px-6 max-w-3xl">
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Bradley Hand ITC', cursive;">
          Beautiful <span class="text-pink-200">Makeup</span>
        </h2>
        <p class="text-lg md:text-xl mb-6">
          Enhance your natural features with professional makeup services designed to make you shine on any occasion.
        </p>
        <a href="booking.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-bold hover:bg-pink-100 transition shadow-lg">
          Book Appointment
        </a>
      </div>
    </div>

    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0 bg-cover bg-center flex items-center justify-center"
         style="background-image: url('images/massage.jpg');">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="relative z-10 text-center text-white px-6 max-w-3xl">
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Bradley Hand ITC', cursive;">
          Relax & <span class="text-pink-200">Rejuvenate</span>
        </h2>
        <p class="text-lg md:text-xl mb-6">
          Spa treatments and pampering services to refresh your body and mind, leaving you completely relaxed and renewed.
        </p>
        <a href="booking.php" class="bg-white text-pink-600 px-8 py-3 rounded-full font-bold hover:bg-pink-100 transition shadow-lg">
          Book Appointment
        </a>
      </div>
    </div>

    <!-- Arrows -->
    <button id="prev" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/30 text-white px-4 py-2 rounded-full hover:bg-black/50 transition">
      &#10094;
    </button>
    <button id="next" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/30 text-white px-4 py-2 rounded-full hover:bg-black/50 transition">
      &#10095;
    </button>

  </div>
</section>

<!-- SERVICES SECTION (Overlapping Hero) -->
<section class="relative -mt-24 md:-mt-32 z-20 pb-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="bg-gradient-to-br from-pink-100 via-pink-200 to-pink-300 
                rounded-t-3xl shadow-2xl pt-12 pb-16 px-6">

      <div class="text-center mb-0">
          <h1 class="text-3xl font-bold text-pink-700 mb-2">
              Our Services
          </h1>
         <!--  <p class="text-gray-700 text-sm">
              Professional care with love & perfection
          </p>
      </div-->

      <!-- GRID: 2 on phone, 4 on laptop -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

          <?php foreach ($services as $service): ?>
          <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">

              <!-- IMAGE -->
              <div class="h-60">
                  <img src="<?= htmlspecialchars($service['image']); ?>"
                       alt="<?= htmlspecialchars($service['name']); ?>"
                       class="w-full h-full object-cover">
              </div>

              <!-- CONTENT -->
              <div class="p-3 space-y-2">

                  <h2 class="text-sm font-bold text-gray-800 truncate">
                      <?= htmlspecialchars($service['name']); ?>
                  </h2>

                  <div class="flex justify-between items-center text-xs">

                      <span class="text-pink-600 font-semibold">
                          KES <?= number_format($service['price']); ?>
                      </span>

                      <span class="text-gray-500">
                          <?= htmlspecialchars($service['duration']); ?> mins
                      </span>

                  </div>

                  <a href="booking.php"
                     class="block text-center bg-pink-500 hover:bg-pink-600 text-white text-xs py-2 rounded-lg transition">
                     Book
                  </a>

              </div>
          </div>
          <?php endforeach; ?>

      </div>
    </div>
  </div>
</section>

<script>
  const slides = document.querySelectorAll('.carousel-slide');
  let current = 0;
  const intervalTime = 10000; // 10 seconds per slide (~40-word paragraph read)
  let slideInterval;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.style.opacity = i === index ? '1' : '0';
    });
    current = index;
  }

  function nextSlide() {
    showSlide((current + 1) % slides.length);
  }

  function prevSlide() {
    showSlide((current - 1 + slides.length) % slides.length);
  }

  document.getElementById('next').addEventListener('click', () => {
    nextSlide();
    resetInterval();
  });

  document.getElementById('prev').addEventListener('click', () => {
    prevSlide();
    resetInterval();
  });

  function resetInterval() {
    clearInterval(slideInterval);
    slideInterval = setInterval(nextSlide, intervalTime);
  }

  // Start
  showSlide(current);
  slideInterval = setInterval(nextSlide, intervalTime);
</script>

</body>
</html>