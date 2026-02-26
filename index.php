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
<section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
  <!-- Slides Wrapper -->
  <div id="carousel" class="relative w-full h-full overflow-hidden">

    <!-- Slides -->
    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 opacity-0 bg-cover bg-center flex items-center justify-center"
         style="background-image: url('images/nail.jpg'); opacity: 1;">
      <div class="absolute inset-0 bg-black/30"></div>
      <div class="relative z-10 text-center text-white px-6 max-w-3xl">
        <h1 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Lucida Calligraphy', cursive;">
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
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Lucida Calligraphy', cursive;">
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
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Lucida Calligraphy', cursive;">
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
        <h2 class="text-4xl md:text-6xl font-bold mb-4" style="font-family:'Lucida Calligraphy', cursive;">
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
<!-- HAIRSTYLE GALLERY SECTION -->
<section class="relative -mt-40 z-20 py-10">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 mt-5 gap-6 max-w-6xl mx-auto px-6">
    <!-- Style 1 -->
    <div class="relative group">
      <img src="images/braids.webp"
           class="w-full h-72 object-cover">
      <div class="absolute bottom-0 left-0 w-full 
                  bg-gradient-to-t from-black/70 to-transparent 
                  p-4">
        <h4 class="text-white text-lg font-bold">
          Box Braids
        </h4>
      </div>
    </div>

    <!-- Style 2 -->
    <div class="relative group">
      <img src="images/locks.jpg"
           class="w-full h-72 object-cover">
      <div class="absolute bottom-0 left-0 w-full 
                  bg-gradient-to-t from-black/70 to-transparent 
                  p-4">
        <h4 class="text-white text-lg font-bold">
          Dreadlocks
        </h4>
      </div>
    </div>

    <!-- Style 3 -->
    <div class="relative group">
      <img src="images/gelstyling.webp"
           class="w-full h-72 object-cover">

      <div class="absolute bottom-0 left-0 w-full 
                  bg-gradient-to-t from-black/70 to-transparent 
                  p-4">
        <h4 class="text-white text-lg font-bold">
          Gel Styling
        </h4>
      </div>
    </div>

    <!-- Style 4 -->
    <div class="relative group">
      <img src="images/Hair_Salon_Styles_Small_Knotless_Box_Braids_01.webp"
           class="w-full h-72 object-cover">

      <div class="absolute bottom-0 left-0 w-full 
                  bg-gradient-to-t from-black/70 to-transparent 
                  p-4">
        <h4 class="text-white text-lg font-bold">
          Knotless Braids
        </h4>
      </div>
    </div>

  </div>

</section>

<!-- SERVICES SECTION -->
<section id="services" class="py-20 bg-pink-50 to-white py-20 relative overflow-hidden">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

    <!-- LEFT SIDE IMAGE -->
    <div class="relative">
      <img src="images/dreadlocks.jpg" 
           alt="Premium Salon Experience"
           class="rounded-3xl shadow-2xl w-full object-cover">
      
      <!-- Urgency Badge -->
      <div class="absolute top-6 left-6 bg-pink-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg animate-pulse">
       BEST DEALS - LIMITED TIME!
      </div>
    </div>

    <!-- RIGHT SIDE CONTENT -->
    <div>
      <h3 class="text-4xl md:text-5xl font-extrabold text-pink-500 mb-4 leading-tight">
        Look Stunning. Feel Confident.
      </h3>

      <p class="text-lg text-gray-600 mb-6">
        Transform your style with our premium salon services. 
        Professional care, relaxing experience, and flawless results — at unbeatable prices.
      </p>

      <!-- SERVICES GRID -->
      <div class="grid sm:grid-cols-2 gap-6 mb-8">

        <!-- SERVICE 1 -->
        <div class="bg-white p-5 rounded-2xl shadow-lg border border-pink-100 hover:scale-105 transition">
          <div class="flex items-center gap-4">
            <img src="images/nails.webp" 
                 alt="Nail Service"
                 class="w-14 h-14 object-cover rounded-xl">
            <div>
              <h4 class="font-bold text-lg text-gray-800">Nail Art</h4>
              <p class="text-pink-600 font-bold">From Ksh 1000</p>
            </div>
          </div>
        </div>

        <!-- SERVICE 2 -->
        <div class="bg-white p-5 rounded-2xl shadow-lg border border-pink-100 hover:scale-105 transition">
          <div class="flex items-center gap-4">
            <img src="images/locks.jpg" 
                 alt="Dreadlocks"
                 class="w-14 h-14 object-cover rounded-xl">
            <div>
              <h4 class="font-bold text-lg text-gray-800">Dreadlocks</h4>
              <p class="text-pink-600 font-bold">From Ksh 3000</p>
            </div>
          </div>
        </div>

        <!-- SERVICE 3 -->
         <div class="bg-white p-5 rounded-2xl shadow-lg border border-pink-100 hover:scale-105 transition">
          <div class="flex items-center gap-4">
            <img src="images/haircut.webp" 
                 alt="Haircut"
                 class="w-14 h-14 object-cover rounded-xl">
            <div>
              <h4 class="font-bold text-lg text-gray-800">Haircuts & Styling</h4>
              <p class="text-pink-600 font-bold">From Ksh 800</p>
            </div>
          </div>
        </div>

        <!-- SERVICE 3 - BRAIDS -->
        <div class="bg-white p-5 rounded-2xl shadow-lg border border-pink-100 hover:scale-105 transition">
        <div class="flex items-center gap-4">
            <img src="images/braids.webp" 
                alt="Braiding Service"
                class="w-14 h-14 object-cover rounded-xl">
            <div>
            <h4 class="font-bold text-lg text-gray-800">Premium Braids</h4>
            <p class="text-pink-600 font-bold mt-1">From Ksh 2500</p>
            </div>
        </div>
        </div>
      </div>

      <!-- CTA BUTTONS -->
      <div class="flex flex-col sm:flex-row gap-4">
        <a href="booking.php"
           class="bg-pink-600 text-white px-8 py-4 rounded-full font-bold text-lg text-center shadow-lg hover:bg-pink-700 transition transform hover:scale-105">
           Book Your Spot Now
        </a>

        <a href="#contact"
           class="border-2 border-pink-600 text-pink-600 px-8 py-4 rounded-full font-bold text-lg text-center hover:bg-pink-600 hover:text-white transition">
           Get Free Consultation
        </a>
      </div>

      <!-- Social Proof -->
      <p class="text-sm text-gray-500 mt-6">
        ⭐ Trusted by 500+ happy clients • Professional stylists • Safe & hygienic environment
      </p>

    </div>

  </div>
</section>

<!-- ABOUT SECTION WITH STATIC BACKGROUND -->
<section id="about" 
         class="relative py-24 bg-fixed bg-center bg-cover"
         style="background-image: url('images/dreadlocks.jpg');">

  <!-- Dark Overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-60"></div>

  <!-- Content Wrapper -->
  <div class="relative z-10 max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center px-6">

    <!-- LEFT CONTENT -->
    <div class="text-white">
      <h2 class="text-3xl md:text-4xl font-bold text-pink-400 mb-6">
        Why Choose Best Salon?
      </h2>
      <p class="mb-6 text-gray-200">
        At Best Salon, we combine professional expertise with passion for beauty.
        Our team ensures every client leaves feeling confident, elegant, and satisfied.
      </p>

      <ul class="space-y-4">
        <li class="flex items-center gap-3">
          <span class="text-pink-400 text-xl">✔</span>
          <span>Certified & Experienced Stylists</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="text-pink-400 text-xl">✔</span>
          <span>Clean & Luxurious Environment</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="text-pink-400 text-xl">✔</span>
          <span>Affordable Premium Pricing</span>
        </li>
        <li class="flex items-center gap-3">
          <span class="text-pink-400 text-xl">✔</span>
          <span>Fast & Easy Online Booking</span>
        </li>
      </ul>
      </br>
      <!-- CTA BUTTONS -->
      <div class="flex flex-col sm:flex-row gap-4">
        <a href="booking.php"
           class="bg-pink-600 text-white px-8 py-4 rounded-full font-bold text-lg text-center shadow-lg hover:bg-pink-700 transition transform hover:scale-105">
           Book Your Spot Now
        </a>
      </div>
    </div>

    <!-- RIGHT IMAGE (OVERLAPS NICELY) -->
    <div class="relative">
      <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f"
           class="rounded-3xl shadow-2xl border-4 border-white transform md:translate-y-12">
    </div>

  </div>
</section>


<!-- DIRECTOR'S MESSAGE SECTION -->
<section class="py-16 bg-pink-50">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

    <!-- Director Image -->
    <div>
      <img src="images/sis.webp" alt="Director of Best Salon" class="w-full rounded-lg shadow-lg">
    </div>

    <!-- Message and Details -->
    <div>
      <h2 class="text-3xl font-bold text-pink-600 mb-6">Message from Our Director</h2>
      <p class="text-gray-700 italic mb-4">
        At Best Salon, we believe every client deserves to feel beautiful and confident. Our team is committed to delivering the highest quality services in a welcoming and professional environment. Thank you for trusting us with your style and self-care.
      </p>
      <p class="text-gray-800 font-semibold mt-4">
        — Douglas Mwangi Njuguna, Director
      </p>
      <p class="text-gray-600 mt-2">
        Best Salon, Mpeketoni, Kenya
      </p></br>
      <!-- CTA BUTTONS -->
      <div class="flex flex-col sm:flex-row gap-4">
        <a href="booking.php"
           class="bg-pink-600 text-white px-8 py-4 rounded-full font-bold text-lg text-center shadow-lg hover:bg-pink-700 transition transform hover:scale-105">
           Book Your Spot Now
        </a>
      </div>
    </div>
  </div>
</section>
<!-- FLOATING FEATURE IMAGES -->
<div class="relative mt-20 lg:mt-0 z-20">
    
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 -mt-20 md:-mt-28">
            
            <!-- Card 1 -->
            <div class="bg-white shadow-xl overflow-hidden">
                <img src="images/nail deco.webp" 
                     class="w-full h-58 object-cover" 
                     alt="Professional Styling">
                <div class="p-3 bg-transparent">
                    <h5 class="text-sm font-semibold text-gray-800">Nail Art</h5>
                    <p class="text-xs text-gray-600">Transform your nails with our expert nail art services. We use premium quality products and techniques to create stunning, long-lasting designs tailored to your unique style and preferences.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white shadow-xl overflow-hidden">
                <img src="images/Gel Styling.webp" 
                     class="w-full h-58 object-cover" 
                     alt="Hair Treatment">
                <div class="p-3 bg-transparent">
                    <h5 class="text-sm font-semibold text-gray-800">Gel Styling</h5>
                    <p class="text-xs text-gray-600">Apply gel evenly to damp hair, comb through, style as desired, then blow-dry for a sleek, long-lasting finish.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white shadow-xl overflow-hidden">
                <img src="images/edge controler.webp" 
                     class="w-full h-58 object-cover" 
                     alt="Braiding Services">
                <div class="p-3 bg-transparent">
                    <h5 class="text-sm font-semibold text-gray-800">Baby Hair Styling</h5>
                    <p class="text-xs text-gray-600">Define and frame your face with perfectly styled baby hairs. Adds instant polish, enhances your facial features, and creates a polished, professional look that elevates any hairstyle.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white shadow-xl overflow-hidden">
                <img src="images/facescrab.webp" 
                     class="w-full h-58 object-cover" 
                     alt="Premium Service">
                <div class="p-3 bg-transparent">
                    <h5 class="text-sm font-semibold text-gray-800">Face Treatment</h5>
                    <p class="text-xs text-gray-600">Cleanse face thoroughly, apply thin gania layer evenly, massage gently in circular motions for two minutes, leave on for five minutes, rinse with lukewarm water, pat dry, and moisturize skin.</p>
                </div>
            </div>

        </div>
    </div>

</div>
     <!-- TESTIMONIAL SECTION -->
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">

    <h3 class="text-3xl md:text-4xl font-bold text-center text-pink-600 mb-12">
      What Our Clients Say
    </h3>

    <div class="grid md:grid-cols-3 gap-10">

      <!-- Review 1 -->
      <div class="bg-pink-50 p-8 rounded-2xl shadow-lg text-center">
        <img src="images/wigs.webp"
             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-4 border-pink-500">

        <h4 class="font-bold text-lg text-gray-800">
          Sarah Wanjiku
        </h4>

        <!-- Rating -->
        <div class="text-yellow-400 text-xl my-2">
          ★★★★★
        </div>

        <p class="italic text-gray-600">
          “Best salon experience I’ve ever had! The staff are professional,
          friendly and my hairstyle lasted for weeks.”
        </p>
      </div>

      <!-- Review 2 -->
      <div class="bg-pink-50 p-8 rounded-2xl shadow-lg text-center">
        <img src="images/locks.jpg"
             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-4 border-pink-500">

        <h4 class="font-bold text-lg text-gray-800">
          Mercy mutheu
        </h4>

        <!-- Rating -->
        <div class="text-yellow-400 text-xl my-2">
          ★★★★★
        </div>

        <p class="italic text-gray-600">
          “I loved my nails and dreadlocks styling. The attention to detail
          is unmatched. Highly recommend Best Salon!”
        </p>
      </div>

      <!-- Review 3 -->
      <div class="bg-pink-50 p-8 rounded-2xl shadow-lg text-center">
        <img src="images/haircut.webp"
             class="w-20 h-20 rounded-full mx-auto mb-4 object-cover border-4 border-pink-500">

        <h4 class="font-bold text-lg text-gray-800">
          Brian Otieno
        </h4>

        <!-- Rating -->
        <div class="text-yellow-400 text-xl my-2">
          ★★★★☆
        </div>

        <p class="italic text-gray-600">
          “Very clean environment and excellent customer service.
          I always leave feeling confident and refreshed.”
        </p>
      </div>

    </div>
  </div>
</section>

<!-- Sticky Social Icons -->
<div class="fixed bottom-5 left-3 flex flex-col space-y-3 z-30">
  <!-- Facebook -->
  <a href="https://www.facebook.com/YourPage" target="_blank" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-blue-600 transition-colors">
    <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/8.13.0/facebook.svg" alt="Facebook" class="w-6 h-6"/>
  </a>
  
  <!-- Instagram -->
  <a href="https://www.instagram.com/YourPage" target="_blank" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-pink-500 transition-colors">
    <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/8.13.0/instagram.svg" alt="Instagram" class="w-6 h-6"/>
  </a>

  <!-- Twitter -->
  <a href="https://www.twitter.com/YourPage" target="_blank" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-blue-400 transition-colors">
    <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/8.13.0/twitter.svg" alt="Twitter" class="w-6 h-6"/>
  </a>

  <!-- LinkedIn -->
  <a href="https://www.linkedin.com/in/YourPage" target="_blank" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-blue-700 transition-colors">
    <img src="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/8.13.0/linkedin.svg" alt="LinkedIn" class="w-6 h-6"/>
  </a>
</div>

<!-- FOOTER SECTION -->
<footer class="bg-pink-100 text-gray-700 py-12">
  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-8">
    
    <!-- About / Brand -->
    <div>
      <h3 class="text-2xl font-bold text-pink-600 mb-4">Best Salon</h3>
      <p class="text-gray-600">
        Your one-stop destination for premium salon services. We care about your style and comfort.
      </p>
    </div>

    <!-- Quick Links -->
    <div>
      <h4 class="text-xl font-semibold text-pink-500 mb-4">Quick Links</h4>
      <ul class="space-y-2">
        <li><a href="#services" class="hover:text-pink-700 transition">Services</a></li>
        <li><a href="#about" class="hover:text-pink-700 transition">About Us</a></li>
        <li><a href="#contact" class="hover:text-pink-700 transition">Contact</a></li>
        <li><a href="#booking" class="hover:text-pink-700 transition">Book Now</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div>
      <h4 class="text-xl font-semibold text-pink-500 mb-4">Contact Us</h4>
      <ul class="space-y-2 text-gray-600">
        <li>📞 +254 768 466 612</li>
        <li>✉️ douglasnjuguna76@gmail.com</li>
        <li>🏠 Mpeketoni, Kenya</li>
      </ul>
      <div class="flex space-x-4 mt-4">
        <a href="#" class="text-pink-600 hover:text-pink-800 transition">Facebook</a>
        <a href="#" class="text-pink-600 hover:text-pink-800 transition">Instagram</a>
        <a href="#" class="text-pink-600 hover:text-pink-800 transition">Twitter</a>
      </div>
    </div>

  </div>

  <div class="text-center mt-8 text-gray-500">
    &copy; 2026 Best Salon. All rights reserved.
  </div>
</footer>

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