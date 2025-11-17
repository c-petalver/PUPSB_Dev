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
    <div class="w-full flex flex-col md:flex-row items-start md:items-center p-4 gap-2 md:gap-0">
      <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-4 pl-4">
        <a href="{{route('home')}}" aria-label="PUP Main Page">
          <img src="{{ asset('images/puplogo.png') }}" alt="PUP Logo" class="h-14 w-auto max-w-full" />
        </a>
        <div class="logo-title leading-tight text-left">
          <h1 class="text-base sm:text-xl md:text-2xl">Polytechnic University of the Philippines</h1>
          <p class="text-sm sm:text-base">Statistical Bulletin</p>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="sticky top-0 bg-red-800 text-white w-full shadow-md z-50" x-data="{ mobileOpen: false }">
  <div class="w-full flex items-center justify-between px-4 py-3 relative">
      <!-- Hamburger button (mobile) -->
      <button @click="mobileOpen = !mobileOpen" class="md:hidden flex items-center px-2 py-1 border rounded text-white border-white focus:outline-none" :aria-expanded="mobileOpen ? 'true' : 'false'" aria-label="Toggle navigation">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      
      <!-- Spacer to push nav links to the right -->
      <div class="hidden md:flex flex-1"></div>
      
  <!-- Nav links -->
  <div class="hidden md:flex flex-row items-center gap-4 text-sm font-semibold pr-4">
        <a href="{{ route('home') }}" class="hover:text-gray-300 transition text-center">Home</a>
        
        <!-- Quick Access Buttons -->
        <a href="{{ url('/enrollmentdata') }}" class="hover:text-gray-300 transition text-center">Enrollment</a>
        <a href="{{ url('/graduationdata') }}" class="hover:text-gray-300 transition text-center">Graduate</a>
        <a href="{{ url('/genderdata') }}" class="hover:text-gray-300 transition text-center">Gender</a>
        
        <a href="#hero-section" class="hover:text-gray-300 transition text-center">About Us</a>
        <a href="#footer-section" class="hover:text-gray-300 transition text-center">Contact Us</a>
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
              <button onclick="
                console.log('Feedback button clicked'); 
                if (window.feedbackModalInstance) {
                  console.log('Opening modal...');
                  window.feedbackModalInstance.openModal();
                } else {
                  console.error('Modal instance not available');
                  alert('Modal not ready, please try again');
                }
              " class="block bg-gray-100 p-2 rounded hover:bg-gray-200 transition text-left w-full">Feedback</button>
            </div>
          </div>
        </div>
      </div>
  <!-- Mobile menu dropdown -->
  <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 top-full w-64 bg-red-800 text-white rounded-b-lg shadow-lg flex flex-col gap-2 py-3 px-4 z-40 md:hidden items-end text-right">
        <a href="{{ route('home') }}" class="hover:text-gray-300 transition text-left py-2">Home</a>
        
        <!-- Quick Access Buttons -->
        <a href="{{ url('/enrollmentdata') }}" class="hover:text-gray-300 transition text-left py-2">Enrollment</a>
        <a href="{{ url('/graduationdata') }}" class="hover:text-gray-300 transition text-left py-2">Graduate</a>
        <a href="{{ url('/genderdata') }}" class="hover:text-gray-300 transition text-left py-2">Gender</a>
        
        <a href="#hero-section" class="hover:text-gray-300 transition text-left py-2">About Us</a>
        <a href="#footer-section" class="hover:text-gray-300 transition text-left py-2">Contact Us</a>
        <!-- Services Dropdown (mobile) -->
        <div x-data="{ open: false }" class="relative">
          <button @click="open = !open" class="flex items-center gap-1 hover:text-gray-300 transition focus:outline-none w-full justify-between py-2" :aria-expanded="open ? 'true' : 'false'" aria-haspopup="true">
            <span>Services</span>
            <svg :class="{'rotate-180': open}" class="w-4 h-4 mt-0.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="bg-white text-black rounded-lg shadow-lg w-full mt-2 z-10">
            <div class="grid gap-2 p-2">
              <button onclick="
                console.log('Mobile Feedback button clicked'); 
                if (window.feedbackModalInstance) {
                  console.log('Opening modal...');
                  window.feedbackModalInstance.openModal();
                } else {
                  console.error('Modal instance not available');
                  alert('Modal not ready, please try again');
                }
              " class="block bg-gray-100 p-2 rounded hover:bg-gray-200 transition text-left w-full">Feedback</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>

</body>
</html>
