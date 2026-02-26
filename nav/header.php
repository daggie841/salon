<?php
// header.php
?>
<header class="shadow-md w-full z-50 fixed top-0 left-0 right-0">
  <div class="max-w-7xl mx-auto flex justify-between items-center p-4 bg-black/50">
    <div class="flex items-center space-x-3">
      <img src="images/logo.webp" alt="Best Salon Logo" class="h-10">
      <h1 class="text-2xl font-bold text-white" style="font-family:'Lucida Calligraphy', cursive;">
        Best Salon
      </h1>
    </div>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex space-x-6 items-center">
      <a href="index.php" class="font-bold text-white hover:text-pink-300 block">Home</a>
      <a href="shop.php" class="font-bold text-white hover:text-pink-300">Shop</a>
      <a href="services.php" class="font-bold text-white hover:text-pink-300">Services</a>
      <a href="#about" class="font-bold text-white hover:text-pink-300">About</a>
      <a href="#contact" class="font-bold text-white hover:text-pink-300">Contact</a>
      <a href="https://wa.me/254768466612?text=Hello%20Best%20salon"
         class="text-green-500 hover:text-green-700 w-10 h-10 rounded-md flex items-center justify-center text-2xl"
         aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      <a href="booking.php" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 font-bold">
        Book Now
      </a>
    </nav>

    <!-- Mobile Hamburger -->
    <button id="menuBtn" class="md:hidden text-white text-3xl">
      ☰
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden absolute top-full right-0 bg-black/80 w-1/2 p-4 space-y-3 rounded-bl-2xl rounded-br-2xl shadow-lg">
    <a href="index.php" class="font-bold text-white hover:text-pink-300 block">Home</a>
    <a href="shop.php" class="font-bold text-white hover:text-pink-300 block">Shop</a>
    <a href="services.php" class="font-bold text-white hover:text-pink-300 block">Services</a>
    <a href="#about" class="font-bold text-white hover:text-pink-300 block">About</a>
    <a href="#contact" class="font-bold text-white hover:text-pink-300 block">Contact</a>
    <a href="booking.php" class="block bg-pink-600 text-white px-4 py-2 rounded-lg text-center font-bold">
      Book Now
    </a>
  </div>
</header>

<!-- Mobile Menu JS -->
<script>
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');

// Toggle mobile menu
menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});

// Hide menu when clicking outside
document.addEventListener('click', (e) => {
    if (!mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
        mobileMenu.classList.add('hidden');
    }
});

// Hide menu when scrolling
window.addEventListener('scroll', () => {
    mobileMenu.classList.add('hidden');
});
</script>