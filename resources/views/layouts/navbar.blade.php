<nav class="bg-blue-600 p-5 shadow-lg pt-7 pb-3">
  <div class="container mx-auto flex justify-between items-center">
    <!-- Logo dan Menu -->
    <div class="flex items-center space-x-8">
       <i class="fa-solid fa-car text-white text-3xl" class="h-14 object-cover rounded-lg shadow-md"></i>
      <div class="hidden md:flex space-x-6">
      <a href="home" class="text-white hover:text-yellow-300">Home</a>
      <a href="about" class="text-white hover:text-yellow-300">About</a>
      <a href="mobil" class="text-white hover:text-yellow-300">Merchandise</a>
      <a href="galery" class="text-white hover:text-yellow-300">Galeri</a>
      <a href="contact" class="text-white hover:text-yellow-300">Contact</a>
      <a href="events" class="text-white hover:text-yellow-300">Event</a>


    </div>

    


   </div>

    <!-- Judul Brand -->
    <div class="text-white font-bold text-2xl tracking-wide">
      Cars only
    </div>

    <!-- Mobile Menu Button -->
    <div class="md:hidden">
      <button id="menu-btn" class="text-white focus:outline-none">
        ☰
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="menu" class="hidden md:hidden mt-4 space-y-2 px-2">
    <a href="home" class="text-white hover:text-yellow-300 transition duration-300">Home</a>
    <a href="about" class="block text-white hover:text-yellow-300 transition duration-300">About</a>
    <a href="mobil" class="text-white hover:text-yellow-300 transition duration-300">Merchandise</a><br>
    <a href="galery" class="text-white hover:text-yellow-300 transition duration-300">Galeri</a>
    <a href="contact" class="block text-white hover:text-yellow-300 transition duration-300">Contact</a>
    <a href="events" class="block text-white hover:text-yellow-300 transition duration-300">Event</a>
  </div>
</nav>

<script>
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('menu');

  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>
