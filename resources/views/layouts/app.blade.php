<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title','Laravel App')</title>

  <!-- Immediate dark mode detection script to prevent flash -->
  <script>
    (function() {
      const darkMode = localStorage.getItem('darkMode');
      if (darkMode === 'true') {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    })();
  </script>

  <!-- BOOTSTRAP CSS (no integrity so it won’t get blocked) -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    /* Global Dark Mode Overrides */
    [data-theme="dark"] {
      --bs-body-bg: #1a1a1a;
      --bs-body-color: #ffffff;
      --bs-border-color: #404040;
    }
    
    /* Fix sidebar boundary line */
    [data-theme="dark"] .sidebar {
      border-right: 1px solid #404040 !important;
    }
    
    /* Ensure seamless transition between sidebar and content */
    [data-theme="dark"] .content {
      background-color: #1a1a1a !important;
      border-left: none !important;
    }
    
    [data-theme="dark"] .app {
      background-color: #1a1a1a !important;
    }
    
    [data-theme="dark"] .glass-card {
      background: rgba(45, 45, 45, 0.9) !important;
      border: 1px solid #404040 !important;
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .stat-card {
      background: rgba(45, 45, 45, 0.9) !important;
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .welcome-section {
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .welcome-title {
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .admin-info {
      color: #ffc107 !important; /* Keep the accent color visible */
    }
    
    [data-theme="dark"] .main-content-wrapper {
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
    }
    
    [data-theme="dark"] body {
      background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #404040 100%) !important;
    }
    
    [data-theme="dark"] .container,
    [data-theme="dark"] .container-fluid {
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .table-dark {
      --bs-table-bg: #2d2d2d;
      --bs-table-striped-bg: #404040;
      --bs-table-color: #ffffff;
    }
    
    [data-theme="dark"] .bg-light {
      background-color: #3d3d3d !important;
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .text-dark {
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .border-info {
      border-color: #17a2b8 !important;
    }
    
    [data-theme="dark"] .search-input {
      background: #3d3d3d !important;
      border-color: #555555 !important;
      color: #ffffff !important;
    }
    
    [data-theme="dark"] .search-input:focus {
      background: #3d3d3d !important;
      border-color: #1877f2 !important;
      color: #ffffff !important;
    }
    
    /* Enhanced table styling for consistency */
    [data-theme="dark"] .table {
      --bs-table-bg: #2d2d2d;
      --bs-table-striped-bg: #404040;
      --bs-table-color: #ffffff;
      --bs-table-border-color: #404040;
    }
    
    [data-theme="dark"] .table > :not(caption) > * > * {
      background-color: var(--bs-table-bg);
      color: var(--bs-table-color);
      border-bottom-color: var(--bs-table-border-color);
    }
    
    [data-theme="dark"] .table-bordered > :not(caption) > * {
      border-width: 1px 0;
    }
    
    [data-theme="dark"] .table-bordered > :not(caption) > * > * {
      border-width: 0 1px;
    }
    
    /* Responsive layout adjustments */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 10px !important;
        }
        .card {
            margin-bottom: 1rem;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .btn-group-sm > .btn, .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.76rem;
        }
        .modal-dialog {
            margin: 0.5rem;
        }
    }

    /* Collapsible sidebar for mobile */
    @media (max-width: 992px) {
        #sidebar {
            position: fixed;
            left: -250px;
            top: 0;
            height: 100vh;
            z-index: 1000;
            transition: 0.3s;
        }
        #sidebar.active {
            left: 0;
        }
        #content {
            width: 100%;
        }
        .sidebar-toggle {
            display: block !important;
        }
    }
  </style>
</head>
<body>
  <div class="app">
    @include('partials.sidebar')
    <div class="content">
      @yield('content')
    </div>
  </div>

  <!-- BOOTSTRAP BUNDLE (includes Popper) -->
  <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
  </script>

  <!-- Your global JS (but wrap its code so it doesn’t blow up when elements are missing) -->
  <script src="{{ asset('js/main.js') }}"></script>

  {{-- page‑specific scripts (our AJAX modal) --}}
  @stack('scripts')
</body>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const sidebarItems = document.querySelectorAll('.sidebar .menu li');

    sidebarItems.forEach(item => {
      const dropdown = item.querySelector('.dropdown');
      const link = item.querySelector('a');

      if (dropdown && link) {
        item.addEventListener('mouseenter', () => {
          const rect = link.getBoundingClientRect();
          dropdown.style.position = 'fixed';
          dropdown.style.left = rect.left + 'px';
          dropdown.style.top = rect.bottom + 'px';
          dropdown.style.display = 'flex';
        });

        item.addEventListener('mouseleave', () => {
          dropdown.style.display = 'none';
        });
      }
    });
  });
</script>

</html>
