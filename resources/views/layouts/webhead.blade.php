@php
    use App\Models\bulletinModel;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PUP Online Statistical Bulletin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js for interactivity -->
    <script src="//unpkg.com/alpinejs" defer></script>
    
    <!-- Custom CSS -->
    @vite([
    'resources/js/app.js',
    'resources/js/enrollment/main.js',
    'resources/css/custom.css'
    ])

</head>

<body class="flex flex-col min-h-screen">

<!-- Header -->
<header>
    <div class="header-wrapper flex flex-col md:flex-row justify-between items-center p-4 md:p-6 bg-white">
        <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 w-full md:w-auto">
            <a title="PUP MAIN PAGE" href="https://pupstatisticalbulletin.ojt-ims-bsit.net/home">
                <img src="{{ asset('images/puplogo.png') }}" class="header-image max-w-full h-16 sm:h-20 md:h-24" alt="PUP Logo">
            </a>
            <div class="logo-title text-center sm:text-left">
                <h1 class="text-lg sm:text-2xl md:text-3xl">Polytechnic University of the Philippines</h1>
                <p class="text-base sm:text-lg md:text-xl">Statistical Bulletin</p>
            </div>
        </div>
        <div class="search-bar w-full md:w-auto mt-2 md:mt-0">
            <form class="flex flex-col sm:flex-row gap-2" method="GET" action="{{ route('bulletin.all') }}">
                <input class="form-control px-4 py-2 rounded bg-gray-200 text-black focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] w-full sm:w-auto" type="search" name="search" placeholder="Search..." value="{{ request('search') }}">
                <button class="btn text-white px-4 py-2 rounded font-semibold" style="background-color: var(--maroon);" type="submit">Search</button>
            </form>
        </div>
    </div>
</header>

<!-- Navigation -->
<nav class="sticky top-0 bg-red-800 text-white w-full shadow-md z-50">
    <div class="max-w-screen-xl mx-auto flex flex-row flex-wrap justify-end items-center px-4 py-3 gap-4 text-sm font-semibold">
        <a href="{{ route('home') }}" class="hover:text-gray-300 text-center">Home</a>

        <!-- Services Dropdown using Alpine.js -->
        <div x-data="{ open: false, closeTimeout: null }" class="relative"
             @mouseenter="clearTimeout(closeTimeout); open = true"
             @mouseleave="closeTimeout = setTimeout(() => open = false, 200)">
            <button @click="open = !open" class="flex items-center hover:text-gray-300 focus:outline-none justify-center"
                    @mouseenter="clearTimeout(closeTimeout); open = true">
                Services
                <svg class="ml-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5.5 7l4.5 5 4.5-5h-9z"/></svg>
            </button>
            <div x-cloak x-show="open" x-transition @mouseenter="clearTimeout(closeTimeout); open = true" @mouseleave="closeTimeout = setTimeout(() => open = false, 200)" @click.outside="open = false" class="absolute right-0 mt-2 bg-white text-black rounded-lg shadow-lg w-48 z-10 p-4">
                <div class="grid gap-2">
                    <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200" @click="open = false">Data Request</a>
                    <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200" @click="open = false">Feedback</a>
                    <a href="#" class="block bg-gray-100 p-2 rounded hover:bg-gray-200" @click="open = false">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="flex-grow w-full px-2 sm:px-4 md:px-6 py-6 md:py-8">
    @yield('content')
</main>

<!-- Footer Section -->
<footer class="bg-gray-900 text-white pt-10 px-6 pb-6">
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
@stack('scripts')
</body>
</html>
