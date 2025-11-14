<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PUP Statistics Bulletin</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --maroon: #800000;
      --maroon-light: #a03030;
      --gray-bg: #f9f9f9;
      --gray-text: #343a40;
      --gray-border: #dcdcdc;
      --hover-bg: #f2f2f2;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--gray-bg);
      color: var(--gray-text);
    }

    .dropdown-toggle {
      padding: 0.5rem;
      background-color: #f3f4f6;
      border: 1px solid var(--gray-border);
      border-radius: 0.375rem;
      margin-bottom: 0.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 500;
    }

    .dropdown-options {
      display: block;
      padding-left: 1rem;
      margin-bottom: 1rem;
    }

    .dropdown-options a {
      display: block;
      padding: 0.25rem 0;
      color: var(--gray-text);
      text-decoration: none;
    }

    .dropdown-options a:hover {
      color: var(--maroon);
    }

    .arrow {
      transform: rotate(90deg); /* Downward arrow (▾) look */
    }
  </style>
</head>

<body class="flex flex-col min-h-screen">

  @include('partials.navbar')
  @include('partials.carousel')

  <main class="flex-grow">
    <div class="w-full px-2 sm:px-4 md:px-6 py-6 md:py-8 bg-white">
      <div class="bg-[var(--maroon)] text-white text-center text-lg sm:text-xl font-bold py-3 rounded mb-6 sm:mb-8">
        PUP OpenStatistic Data
      </div>

      <!-- Search Bar -->
      <div class="flex flex-col md:flex-row justify-center md:justify-end mb-8 md:mb-10 gap-2">
        <form method="GET" action="{{ route('bulletin.all') }}" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
          <input type="search" name="search" placeholder="Search..." value="{{ request('search') }}"
            class="px-4 py-2 bg-gray-200 text-black rounded focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] w-full sm:w-auto" />
          <button type="submit"
            class="px-4 py-2 bg-[var(--maroon)] hover:bg-[var(--maroon-light)] text-white font-semibold rounded w-full sm:w-auto">
            Search
          </button>
        </form>
      </div>

      <!-- Content Grid -->
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 px-0 sm:px-3 items-start">

        <!-- Left Column: Demographics & Statistics -->
        <div class="flex flex-col gap-4">
          <h2 class="text-base sm:text-lg font-bold text-[var(--maroon)]">Demographic and Statistics</h2>

<div class="bg-white border border-yellow-300 rounded p-4 sm:p-6 w-full max-w-full sm:max-w-md">
  <h3 class="text-xl sm:text-2xl font-bold text-[var(--maroon)] mb-4">Student</h3>

  <!-- Enrollment Section -->
  <div class="mb-4">
    <a href="{{ url('/enrollmentdata') }}" 
       class="block w-full p-3 sm:p-4 bg-gradient-to-r from-[var(--maroon)] to-[var(--maroon-light)] text-white font-semibold text-base sm:text-lg rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300 text-center">
      Enrollment
    </a>
  </div>

  <!-- Graduates Section -->
  <div class="mb-4">
    <a href="{{ url('/graduationdata') }}" 
       class="block w-full p-3 sm:p-4 bg-gradient-to-r from-[var(--maroon)] to-[var(--maroon-light)] text-white font-semibold text-base sm:text-lg rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300 text-center">
      Graduation
    </a>
  </div>

   <!-- Gender Section -->
  <div>
    <a href="{{ url('/genderdata') }}" 
       class="block w-full p-3 sm:p-4 bg-gradient-to-r from-[var(--maroon)] to-[var(--maroon-light)] text-white font-semibold text-base sm:text-lg rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300 text-center">
      Gender Distribution
    </a>
  </div>
</div>

        </div>

        <!-- Right Column: Latest Release -->
        <div class="flex flex-col gap-4">
          <h2 class="text-base sm:text-lg font-bold text-[var(--maroon)]">Announcement</h2>

          <div class="relative w-full h-40 sm:h-48 overflow-hidden rounded shadow">
            <div id="carousel" class="w-full h-full flex transition-transform duration-500">
              <div class="relative w-full h-40 sm:h-48 flex-shrink-0">
                <img src="images/a.png" class="w-full h-full object-cover" alt="Release 1">
                <a href="https://example.com/release1" target="_blank" class="absolute inset-0"></a>
              </div>
            </div>
          </div>

          <p class="text-xs sm:text-sm text-gray-700">
            View the newly released statistics on PUP graduates and enrollment trends from the Academic Year 2023–2024.
            Stay informed with the latest updates!
          </p>

          <a href="https://www.pup.edu.ph/" target="_blank"
            class="inline-block px-4 py-2 text-black rounded text-xs sm:text-sm font-semibold">
            Read More
          </a>
        </div>

      </div>
    </div>
  </main>

 <!-- PUP Footer -->
<footer class="bg-gray-900 text-white  pt-10 px-6 pb-6">
  <div class=" mx-auto grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8 text-sm">

    <!-- Online Services, Downloads, and Quick Links sections commented out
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
        <li><a href="#" class="hover:text-[var(--maroon)]">Bid Notices and Invitation</a></li>
        <li><a href="#" class="hover:text-[var(--maroon)]">International Affairs</a></li>
        <li><a href="#" class="hover:text-[var(--maroon)]">Jobs for PUPians</a></li>
        <li><a href="#" class="hover:text-[var(--maroon)]">Research and Extension</a></li>
      </ul>
    </div>
    -->

    <!-- Contact Info -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Keep in Touch</h3>
      <p class="mb-2">
        <strong>Phone:</strong> (+63 2) 5335-1PUP (5335-1787) or 5335-1777
      </p>
      <p class="mb-2">
        <strong>Email:</strong> <a href="mailto:inquire@pup.edu.ph" class="hover:text-[var(--maroon)]">inquire@pup.edu.ph</a>
      </p>
      <p class="mt-2 text-xs text-gray-400">
        PUPWebSite 10
      </p>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="border-t border-gray-700 mt-8 pt-4 text-center text-xs text-gray-400">
    <p class="mb-1">Terms of Use | Privacy Statement </p>
    <p>&copy; 1998–2025 Polytechnic University of the Philippines. All Rights Reserved.</p>
  </div>
</footer>

<!-- GOVPH Footer
<footer class="bg-black text-white text-sm px-6 py-8">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">

    Republic of the Philippines
    <div class="flex items-start gap-3">
      <img src="images/b.png" alt="PH Seal" class="w-40 h-50">
      <div>
        <h4 class="font-semibold text-white mb-1">Republic of the Philippines</h4>
        <p>All content is in the public domain unless otherwise stated.</p>
      </div>
    </div>

    About GOVPH -->
    <!-- <div class="flex items-start gap-3">
      <img src="images/image.png" alt="GOVPH Logo" class="w-40 h-45">
      <div>
        <h4 class="font-semibold text-white mb-1">About GOVPH</h4>
        <p>Learn more about the Philippine government, its structure, how government works and the people behind it.</p>
      </div>
    </div>

    Government Links -->
    <!-- <div>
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
    </div> -->
  <!-- </div>
</footer> 

  <!-- Carousel Script -->
 <script>
   function toggleDropdown(optionsId, arrowId) {
  const options = document.getElementById(optionsId);
  const arrow = document.getElementById(arrowId);

  options.classList.toggle('show');

  if (arrow.classList.contains('rotate-90')) {
    arrow.classList.remove('rotate-90');
  } else {
    arrow.classList.add('rotate-90');
  }
}

</script>

</body>
</html>
