@php
    use App\Models\bulletinModel;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Capstone</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js for interactivity -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        :root {
            --maroon: #800000;
            --maroon-light: #a03030;
        }

        [x-cloak] { display: none !important; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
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

        @media (max-width: 768px) {
            .logo-title h1 {
                font-size: 1.25rem;
            }
            
            .logo-title p {
                font-size: 0.875rem;
            }
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">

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
<nav class="sticky top-0 bg-red-800 text-white w-full shadow-md z-50">
  <div class="w-full flex items-center justify-end px-4 py-3">
    <div class="flex flex-row items-center gap-4 text-sm font-semibold">
      <a href="{{ route('home') }}" class="hover:text-gray-300 transition">Home</a>
      <a href="{{ url('/enrollmentdata') }}" class="hover:text-gray-300 transition">Enrollment</a>
      <a href="{{ url('/graduationdata') }}" class="hover:text-gray-300 transition">Graduate</a>
      <a href="{{ url('/genderdata') }}" class="hover:text-gray-300 transition">Gender</a>
    </div>
  </div>
</nav>

<!-- Main Content -->
<main id="hero-section" class="flex-grow w-full px-2 sm:px-4 md:px-6 py-6 md:py-8">
    @yield('content')
</main>

<!-- Footer Section -->
<footer id="footer-section" class="bg-gray-900 text-white pt-10 px-6 pb-6">
    <div class="mx-auto grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8 text-sm">
        <!-- Commenting out Online Services, Downloads, and Quick Links sections -->
        <!--
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Online Services</h3>
                    <ul class="space-y-1">
                        <li><a href="#" class="hover:text-[var(--maroon)]">PUP SINTA</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">PUP WebMail</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">PUP iApply</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">SIS for Students</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">SIS for Faculty</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Downloads</h3>
                    <ul class="space-y-1">
                        <li><a href="#" class="hover:text-[var(--maroon)]">For Students</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">For Faculty and Employees</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-3">Quick Links</h3>
                    <ul class="space-y-1">
                        <li><a href="#" class="hover:text-[var(--maroon)]">About PUP</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">Admission Information</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">Campuses</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">Academic Programs</a></li>
                        <li><a href="#" class="hover:text-[var(--maroon)]">Transparency Seal</a></li>
                    </ul>
                </div>
        -->
        <div>
            <h3 class="text-lg font-semibold text-white mb-3">Keep in Touch</h3>
            <p class="mb-2"><strong>Phone:</strong> (+63 2) 5335-1PUP (5335-1787) or 5335-1777</p>
            <p class="mb-2"><strong>Email:</strong> <a href="mailto:inquire@pup.edu.ph" class="hover:text-[var(--maroon)]">inquire@pup.edu.ph</a></p>
            <p class="mt-2 text-xs text-gray-400">PUPWebSite 10</p>
        </div>
    </div>
    <div class="border-t border-gray-700 mt-8 pt-4 text-center text-xs text-gray-400">
        <p class="mb-1">Terms of Use | Privacy Statement</p>
        <p>&copy; 1998–2025 Polytechnic University of the Philippines. All Rights Reserved.</p>
    </div>
</footer>

<!-- GOVPH Footer -->
<!--
<footer class="bg-black text-white text-sm px-6 py-8">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="flex items-start gap-3">
            <img src="{{ asset('images/b.png') }}" alt="PH Seal" class="w-40 h-50">
            <div>
                <h4 class="font-semibold text-white mb-1">Republic of the Philippines</h4>
                <p>All content is in the public domain unless otherwise stated.</p>
            </div>
        </div>
        <div class="flex items-start gap-3">
            <img src="{{ asset('images/image.png') }}" alt="GOVPH Logo" class="w-40 h-45">
            <div>
                <h4 class="font-semibold text-white mb-1">About GOVPH</h4>
                <p>Learn more about the Philippine government, its structure, how government works and the people behind it.</p>
            </div>
        </div>
        <div>
            <h4 class="font-semibold text-white mb-2">Government Links</h4>
            <ul class="space-y-1">
                <li><a href="https://www.officialgazette.gov.ph/" target="_blank" class="hover:text-yellow-400">Official Gazette</a></li>
                <li><a href="https://data.gov.ph/" target="_blank" class="hover:text-yellow-400">Open Data Portal</a></li>
                <li><a href="https://op-proper.gov.ph/" target="_blank" class="hover:text-yellow-400">Office of the President</a></li>
                <li><a href="https://ovp.gov.ph/" target="_blank" class="hover:text-yellow-400">Office of the Vice President</a></li>
                <li><a href="https://senate.gov.ph/" target="_blank" class="hover:text-yellow-400">Senate of the Philippines</a></li>
                <li><a href="https://congress.gov.ph/" target="_blank" class="hover:text-yellow-400">House of Representatives</a></li>
                <li><a href="https://sc.judiciary.gov.ph/" target="_blank" class="hover:text-yellow-400">Supreme Court</a></li>
                <li><a href="https://ca.judiciary.gov.ph/" target="_blank" class="hover:text-yellow-400">Court of Appeals</a></li>
                <li><a href="https://sb.judiciary.gov.ph/" target="_blank" class="hover:text-yellow-400">Sandiganbayan</a></li>
            </ul>
        </div>
    </div>
</footer>
-->

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
