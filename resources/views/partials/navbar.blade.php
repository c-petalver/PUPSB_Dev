<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PUP Statistics Menu</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Alpine.js CDN -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    .logo-title h1 {
      font-size: 1.5rem;
      font-weight: bold;
      color: maroon;
      margin: 0;
    }

    .logo-title p {
      font-size: 1rem;
      color: maroon;
      margin: 0;
    }

  [x-cloak] { display: none !important; }
  </style>
</head>
<body class="bg-gray-50 m-0 p-0">

  <!-- Header -->
  <header class="bg-white shadow w-full">
    <div class="max-w-screen-xl mx-auto flex flex-col md:flex-row items-center justify-between p-4 gap-2 md:gap-0">
      <div class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-4 w-full md:w-auto">
        <a href="{{route('home')}}" aria-label="PUP Main Page">
          <img src="images/puplogo.png" alt="PUP Logo" class="h-14 w-auto max-w-full" />
        </a>
        <div class="logo-title leading-tight text-center sm:text-left">
          <h1 class="text-base sm:text-xl md:text-2xl">Polytechnic University of the Philippines</h1>
          <p class="text-sm sm:text-base">Statistical Bulletin</p>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="sticky top-0 bg-red-800 text-white w-full shadow-md z-50">
    <div class="max-w-screen-xl mx-auto flex flex-row flex-wrap justify-end items-center px-4 py-3 gap-4 text-sm font-semibold">
      <a href="#" class="hover:text-gray-300 transition text-center">Home</a>

      <!-- Services Dropdown (Alpine.js powered) -->
      <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
        <button @click="open = !open" class="flex items-center gap-1 hover:text-gray-300 transition focus:outline-none justify-center" :aria-expanded="open ? 'true' : 'false'" aria-haspopup="true">
          Services
          <svg class="w-4 h-4 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
  <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 bg-white text-black rounded-lg shadow-lg w-48 mt-2 z-10">
          <div class="grid gap-2 p-2">
            <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200 transition">Data Request</a>
            <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200 transition">Feedback</a>
            <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200 transition">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

</body>
</html>
