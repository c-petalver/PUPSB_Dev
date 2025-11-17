<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PUP Statistics Bulletin</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Alpine.js with Collapse Plugin -->
  <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    /* Hide scrollbar but allow scrolling */
    html {
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* IE and Edge */
    }
    html::-webkit-scrollbar {
      display: none; /* Chrome, Safari, Opera */
    }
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

    /* Feedback Modal Styles */
    [x-cloak] { display: none !important; }
    
    .modal-backdrop-overlay {
      background-color: rgba(0, 0, 0, 0.8) !important;
      backdrop-filter: blur(2px);
    }
  </style>
</head>

<body class="flex flex-col min-h-screen overflow-x-hidden">

  @include('partials.navbar')

  <!-- Hero Section: PUP Online Statistical Bulletin with Image -->
  <section id="hero-section" class="w-full flex flex-col-reverse md:flex-row items-center justify-start gap-6 md:gap-4 py-8 md:py-16 px-4 sm:px-6" style="background-color: var(--gray-bg);">
    <div class="flex flex-col md:justify-center md:pl-8 md:ml-12 text-left w-full md:w-2/3 order-2 md:order-1 mt-6 md:mt-0">
      <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-7xl text-[var(--maroon)] mb-2 leading-tight">
        PUP Online<br>
        <span class="block text-2xl xs:text-3xl sm:text-5xl md:text-7xl text-[var(--maroon)] font-normal mt-1">Statistical Bulletin</span>
      </h1>
      <div class="h-6 md:h-8"></div>
      <p class="max-w-2xl text-gray-700 text-base xs:text-lg sm:text-2xl mb-6">
        The PUP Online Statistical Bulletin is a centralized open data platform designed to present comprehensive information on student demographics, enrollment statistics, and graduation statistics. It promotes open data use for research and planning, with easy access and proper source attribution.
      </p>
      
      <!-- Search Bar (aligned with hero text) -->
      <form method="GET" action="{{ route('datasets.search') }}" class="w-full max-w-2xl" onsubmit="return true;">
        <div class="relative w-full">
          <input type="search" name="query" placeholder="Search Datasets (Enrollment, Graduation, Gender)" value="{{ request('query') }}"
            class="px-4 py-3 bg-gray-200 text-black rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] w-full text-base sm:text-lg pr-12 shadow-sm" />
          <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-linecap="round" />
            </svg>
          </span>
        </div>
      </form>
    </div>
    <div class="flex-shrink-0 flex justify-start items-center w-full md:w-1/3 mb-4 md:mb-0 order-1 md:order-2 pl-4 md:pl-8">
      <img src="/images/statbulletin.png" alt="Statistics Bulletin Icon" class="w-40 h-40 xs:w-56 xs:h-56 sm:w-72 sm:h-72 md:w-[28rem] md:h-[28rem] object-contain" loading="lazy">
    </div>
  </section>

  <main class="flex-grow">

  <div class="bg-red-800 text-white text-center text-lg sm:text-xl font-bold py-3 mb-6 sm:mb-8 w-full">
    PUP OpenStatistic Data
  </div>

  <div class="w-full px-2 sm:px-4 md:px-6 py-6 md:py-8">

  <!-- Centered Cards Row -->
  <div class="flex flex-col sm:flex-row gap-6 justify-center items-stretch w-full mb-8">
        <!-- Enrollment Card -->
        <a href="{{ url('/enrollmentdata') }}" class="w-full sm:w-72 max-w-xs block">
          <div class="bg-white border-2 border-[var(--maroon)] rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-5 flex flex-col items-center hover:bg-[var(--hover-bg)] group h-full">
            <div class="w-12 h-12 mb-2 flex items-center justify-center rounded-full bg-[var(--maroon)] text-white text-2xl group-hover:bg-[var(--maroon-light)] transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 7v-6m0 0l-9-5m9 5l9-5" /></svg>
            </div>
            <div class="font-bold text-lg text-[var(--maroon)] group-hover:text-[var(--maroon-light)]">Enrollment</div>
            <div class="text-gray-600 text-sm mt-1 text-center">View student enrollment statistics</div>
          </div>
        </a>
        <!-- Graduates Card -->
        <a href="{{ url('/graduationdata') }}" class="w-full sm:w-72 max-w-xs block">
          <div class="bg-white border-2 border-[var(--maroon)] rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-5 flex flex-col items-center hover:bg-[var(--hover-bg)] group h-full">
            <div class="w-12 h-12 mb-2 flex items-center justify-center rounded-full bg-[var(--maroon)] text-white text-2xl group-hover:bg-[var(--maroon-light)] transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 01-8 0M12 14v7m-7-7a7 7 0 0114 0v7H5v-7z" /></svg>
            </div>
            <div class="font-bold text-lg text-[var(--maroon)] group-hover:text-[var(--maroon-light)]">Graduation</div>
            <div class="text-gray-600 text-sm mt-1 text-center">See graduation data and trends</div>
          </div>
        </a>
        <!-- Gender Card -->
        <a href="{{ url('/genderdata') }}" class="w-full sm:w-72 max-w-xs block">
          <div class="bg-white border-2 border-[var(--maroon)] rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 p-5 flex flex-col items-center hover:bg-[var(--hover-bg)] group h-full">
            <div class="w-12 h-12 mb-2 flex items-center justify-center rounded-full bg-[var(--maroon)] text-white text-2xl group-hover:bg-[var(--maroon-light)] transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-7 h-7"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-2.21 0-4 1.79-4 4v1h8v-1c0-2.21-1.79-4-4-4z" /></svg>
            </div>
            <div class="font-bold text-lg text-[var(--maroon)] group-hover:text-[var(--maroon-light)]">Gender</div>
            <div class="text-gray-600 text-sm mt-1 text-center">Analyze gender distribution</div>
          </div>
        </a>
      </div>

  <!-- Content Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start w-full bg-white">
  <!-- Left Column: Demographics & Statistics -->
  <div class="flex flex-col gap-4">
         

        <!-- Right Column: Latest Release -->
        {{-- <div class="flex flex-col gap-4">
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
        </div> --}}

      </div>
    </div>
  </main>

<!-- FAQ Section -->
<section class="w-full flex flex-col items-center py-8 mt-12 px-2 sm:px-4 md:px-6" id="faq-section">
  <h2 class="text-2xl sm:text-3xl font-bold text-center mb-8 text-gray-900">FAQs</h2>
  <div class="w-full max-w-3xl flex flex-col gap-4">
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>What is the PUP Online Statistical Bulletin?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        The PUP Online Statistical Bulletin is a web-based platform that presents official university statistics in an interactive and visually engaging way. It allows users to access, analyze, and download statistical data related to PUP’s enrollment, graduates, faculty, research outputs, and other institutional indicators.
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>Who can access the Statistical Bulletin?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        The system is accessible to students, faculty, administrators, researchers, and the general public who wish to view official statistics of the Polytechnic University of the Philippines. However, certain datasets may be restricted to authorized personnel for confidentiality.
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>What types of data are available in the Bulletin?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        <ul class="list-disc pl-6">
          <li>Enrollment statistics by campus, college, and program</li>
          <li>Graduate output and employability</li>
          <li>Faculty demographics and qualifications</li>
          <li>Research and extension services</li>
          <li>University performance indicators and historical trends</li>
        </ul>
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>How often is the data updated?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        The data is typically updated every semester or annually, depending on the data source and availability from the university’s records and offices (e.g., Registrar, HRD, Research Office, Planning Office).
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>Can I download or export data and reports?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        Yes. Users can download statistical reports and dashboards in PDF or Excel formats. The system also supports custom report generation with charts and graphs for presentations or research purposes.
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>Can I upload my own data for analysis?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        Authorized administrators can upload statistical datasets (Excel or PDF) into the system. Uploaded data goes through an ETL process that cleans, transforms, and visualizes it in the dashboard for analysis.
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>How accurate is the information presented?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        All data presented in the Bulletin are official figures gathered from PUP’s institutional databases and validated by the concerned university offices. Any revisions or updates are logged for transparency.
      </div>
    </div>
    <div x-data="{ open: false }" class="rounded-lg shadow-md">
      <button @click="open = !open" class="w-full text-left px-6 py-4 bg-[var(--maroon)] text-white font-semibold rounded-lg focus:outline-none focus:ring-2 focus:ring-[var(--maroon)] flex justify-between items-center">
        <span>How can I report errors or request new data?</span>
        <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
      </button>
      <div x-show="open" x-collapse class="bg-white text-black px-6 py-4 rounded-b-lg border-t border-gray-200">
        Users may submit feedback or data requests through the “Contact Us” page of the system or directly email the administrators at <span class="underline">[official PUP email address]</span>. Reported issues are reviewed and resolved promptly.
      </div>
    </div>
  </div>
</section>

 <!-- PUP Footer -->
@include('partials.footer')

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
    {{-- <div>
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
</footer> --}}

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

<!-- Include Feedback Modal -->
<div x-data="feedbackModal()" 
     x-init="window.feedbackModalInstance = $data">
  @include('components.feedback-modal')
</div>

<script>
// Feedback modal functionality
document.addEventListener('DOMContentLoaded', () => {
  // Initialize feedback modal when ready
  setTimeout(() => {
    if (window.feedbackModalInstance) {
      // Modal instance is ready for use
    }
  }, 500);
});
</script>

</body>


</html>

