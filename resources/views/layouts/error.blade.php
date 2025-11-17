<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title','Error')</title>

  <!-- Immediate dark mode detection script to prevent flash -->
  <script>
    (function() {
      const darkMode = localStorage.getItem('darkMode');
      if (darkMode === 'true') {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    })();
  </script>

  <!-- BOOTSTRAP CSS -->
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
  >

  <!-- Global styles -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

  <style>
    /* Keep dark theme parity with the main layout */
    [data-theme="dark"] {
      --bs-body-bg: #1a1a1a;
      --bs-body-color: #ffffff;
      --bs-border-color: #404040;
    }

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

    [data-theme="dark"] .welcome-section,
    [data-theme="dark"] .welcome-title {
      color: #ffffff !important;
    }

    [data-theme="dark"] .admin-info {
      color: #ffc107 !important;
    }

    [data-theme="dark"] .main-content-wrapper,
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

    [data-theme="dark"] .border-info { border-color: #17a2b8 !important; }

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
    [data-theme="dark"] .table-bordered > :not(caption) > * { border-width: 1px 0; }
    [data-theme="dark"] .table-bordered > :not(caption) > * > * { border-width: 0 1px; }

    /* Basic responsive tweaks for error pages */
    @media (max-width: 768px) {
      .container-fluid { padding: 10px !important; }
      .card { margin-bottom: 1rem; }
      .modal-dialog { margin: 0.5rem; }
    }
  </style>
</head>
<body>
  <div class="app">
    <div class="content">
      @yield('content')
    </div>
  </div>

  <!-- BOOTSTRAP BUNDLE -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Global JS (should be safe without sidebar) -->
  <script src="{{ asset('js/main.js') }}"></script>

  @stack('scripts')
</body>
</html>
