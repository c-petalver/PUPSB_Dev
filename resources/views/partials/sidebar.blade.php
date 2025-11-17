{{-- resources/views/partials/sidebar.blade.php --}}
<!-- Boxicons for icons -->
<link
  href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
  rel="stylesheet"
/>
<style>
  /* ==== RESET ==== */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  html, body {
    height: 100%;
    font-family: Arial, sans-serif;
    overflow-x: hidden; /* Prevent horizontal scroll globally */
  }

  /* ==== SIDEBAR ==== */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background-color: maroon;
    border-right: 1px solid #fff;
    display: flex;
    flex-direction: column;
    z-index: 100001 !important;
    transition: width 0.3s ease;
  }

  /* Collapsed sidebar styles */
  .sidebar.collapsed {
    width: 60px;
  }
  .sidebar.collapsed .logo img {
    max-height: 36px;
  }
  .sidebar.collapsed .logo div {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.15s ease, visibility 0.15s ease; /* Quick fade-out when collapsing */
  }
  .sidebar.collapsed .menu li > a span.label,
  .sidebar.collapsed .menu li .dropdown li a span.label,
  .sidebar.collapsed .user-section .user-info .name,
  .sidebar.collapsed .user-section .user-info .role,
  .sidebar.collapsed .user-section form button.logout-button span {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.15s ease, visibility 0.15s ease; /* Quick fade-out when collapsing */
  }
  .sidebar.collapsed .menu li > a {
    justify-content: center;
    padding: 15px 10px;
  }
  .sidebar.collapsed .menu li .dropdown {
    left: 60px;
  }
  .sidebar.collapsed .menu li > a i.bx-chevron-down {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.15s ease, visibility 0.15s ease; /* Quick fade-out when collapsing */
  }

  /* Smooth text transitions for expanded sidebar */
  .sidebar .logo div {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease 0.1s, visibility 0.3s ease 0.1s; /* Delayed fade-in when expanding */
  }
  
  .sidebar .menu li > a span.label,
  .sidebar .menu li .dropdown li a span.label,
  .sidebar .user-section .user-info .name,
  .sidebar .user-section .user-info .role,
  .sidebar .user-section form button.logout-button span {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease 0.1s, visibility 0.3s ease 0.1s; /* Delayed fade-in when expanding */
  }
  
  .sidebar .menu li > a i.bx-chevron-down {
    opacity: 1;
    visibility: visible;
    transition: opacity 0.3s ease 0.1s, visibility 0.3s ease 0.1s; /* Delayed fade-in when expanding */
  }

  /* Toggle button */
  .sidebar-toggle {
    position: absolute;
    right: -12px;
    top: 20px;
    background: maroon;
    color: white;
    border: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 100002;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  }

  /* Dark mode toggle button */
  .dark-mode-toggle {
    position: absolute;
    right: -12px;
    top: 50px;
    background: maroon;
    color: white;
    border: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 100002;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
  }

  .dark-mode-toggle:hover {
    background: #a50000;
    transform: scale(1.1);
  }
    /* Hide toggle button on small screens */
    @media (max-width: 900px) {
      .sidebar-toggle,
      .dark-mode-toggle {
        display: none !important;
      }
    }

  /* ==== DARK MODE STYLES ==== */
  :root {
    --bg-color: #ffffff;
    --text-color: #000000;
    --card-bg: #ffffff;
    --card-border: #e0e0e0;
    --input-bg: #ffffff;
    --input-border: #d0d0d0;
    --modal-bg: #ffffff;
    --table-bg: #ffffff;
    --table-border: #dee2e6;
    --table-hover: #f5f5f5;
    --navbar-bg: #ffffff;
    --alert-bg: #f8f9fa;
  }

  [data-theme="dark"] {
    --bg-color: #1a1a1a;
    --text-color: #ffffff;
    --card-bg: #2d2d2d;
    --card-border: #404040;
    --input-bg: #3d3d3d;
    --input-border: #555555;
    --modal-bg: #2d2d2d;
    --table-bg: #2d2d2d;
    --table-border: #404040;
    --table-hover: #404040;
    --navbar-bg: #2d2d2d;
    --alert-bg: #3d3d3d;
  }

  /* Apply dark mode styles with smooth transitions */
  body, html {
    transition: background-color 0.3s ease, color 0.3s ease;
  }

  /* Apply dark mode styles */
  [data-theme="dark"] body {
    background-color: var(--bg-color) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .content {
    background-color: var(--bg-color) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .card {
    background-color: var(--card-bg) !important;
    border-color: var(--card-border) !important;
    color: var(--text-color) !important;
    transition: background-color 0.3s ease, border-color 0.3s ease;
  }

  [data-theme="dark"] .card-header {
    background-color: var(--card-bg) !important;
    border-color: var(--card-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .card-body {
    background-color: var(--card-bg) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .modal-content {
    background-color: var(--modal-bg) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .modal-header {
    background-color: var(--modal-bg) !important;
    border-color: var(--card-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .modal-body {
    background-color: var(--modal-bg) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .modal-footer {
    background-color: var(--modal-bg) !important;
    border-color: var(--card-border) !important;
  }

  [data-theme="dark"] .table {
    background-color: var(--table-bg) !important;
    color: var(--text-color) !important;
    --bs-table-bg: var(--table-bg);
    --bs-table-color: var(--text-color);
    --bs-table-border-color: var(--table-border);
  }

  [data-theme="dark"] .table th,
  [data-theme="dark"] .table td {
    border-color: var(--table-border) !important;
    color: var(--text-color) !important;
    background-color: var(--table-bg) !important;
  }

  [data-theme="dark"] .table-hover tbody tr:hover {
    background-color: var(--table-hover) !important;
  }

  [data-theme="dark"] .form-control {
    background-color: var(--input-bg) !important;
    border-color: var(--input-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .form-control:focus {
    background-color: var(--input-bg) !important;
    border-color: #80bdff !important;
    color: var(--text-color) !important;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
  }

  [data-theme="dark"] .form-select {
    background-color: var(--input-bg) !important;
    border-color: var(--input-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .form-check-input {
    background-color: var(--input-bg) !important;
    border-color: var(--input-border) !important;
  }

  /* File input specific styling */
  [data-theme="dark"] .form-control[type="file"] {
    background-color: var(--input-bg) !important;
    border-color: var(--input-border) !important;
    color: var(--text-color) !important;
  }
  
  [data-theme="dark"] .form-control[type="file"]::-webkit-file-upload-button {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: #ffffff !important;
    border: 1px solid #6c757d !important;
    padding: 0.375rem 0.75rem !important;
    margin-right: 0.75rem !important;
    border-radius: 0.25rem !important;
  }
  
  [data-theme="dark"] .form-control[type="file"]::-webkit-file-upload-button:hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
  }
  
  /* Firefox file input button */
  [data-theme="dark"] .form-control[type="file"]::file-selector-button {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
    color: #ffffff !important;
    border: 1px solid #6c757d !important;
    padding: 0.375rem 0.75rem !important;
    margin-right: 0.75rem !important;
    border-radius: 0.25rem !important;
  }
  
  [data-theme="dark"] .form-control[type="file"]::file-selector-button:hover {
    background-color: #5a6268 !important;
    border-color: #545b62 !important;
  }

  [data-theme="dark"] .alert {
    background-color: var(--alert-bg) !important;
    border-color: var(--card-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .navbar {
    background-color: var(--navbar-bg) !important;
  }

  [data-theme="dark"] .dropdown-menu {
    background-color: var(--modal-bg) !important;
    border-color: var(--card-border) !important;
  }

  [data-theme="dark"] .dropdown-item {
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .dropdown-item:hover {
    background-color: var(--table-hover) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .btn-outline-secondary {
    color: var(--text-color) !important;
    border-color: var(--input-border) !important;
  }

  [data-theme="dark"] .btn-outline-secondary:hover {
    background-color: var(--input-border) !important;
    color: var(--bg-color) !important;
  }

  [data-theme="dark"] .pagination .page-link {
    background-color: var(--card-bg) !important;
    border-color: var(--card-border) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .pagination .page-link:hover {
    background-color: var(--table-hover) !important;
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .pagination .page-item.active .page-link {
    background-color: #007bff !important;
    border-color: #007bff !important;
  }

  [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, 
  [data-theme="dark"] h4, [data-theme="dark"] h5, [data-theme="dark"] h6 {
    color: var(--text-color) !important;
  }

  [data-theme="dark"] p, [data-theme="dark"] span, [data-theme="dark"] div {
    color: var(--text-color) !important;
  }

  [data-theme="dark"] .text-muted {
    color: #adb5bd !important;
  }

  [data-theme="dark"] .border {
    border-color: var(--card-border) !important;
  }
  
  /* Sidebar specific dark mode styling */
  [data-theme="dark"] .sidebar {
    background-color: #800000 !important; /* Keep maroon sidebar */
    border-right: 1px solid #404040 !important;
  }
  /* Body margin transition */
  body {
    margin-left: 250px !important;
    transition: margin-left 0.3s ease;
    overflow-x: hidden; /* Prevent horizontal scroll during transition */
  }
  body.sidebar-collapsed {
    margin-left: 60px !important;
  }
  
  /* Ensure smooth transition for all content areas */
  .content, .main-content, .main-content-wrapper {
    transition: margin-left 0.3s ease;
    overflow-x: hidden; /* Prevent horizontal scroll during transition */
  }

  /* Mobile Bottom Navigation */
  .mobile-bottom-nav {
    display: none;
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 70px;
    background: #800000;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    z-index: 1002; /* Higher than overlay */
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
  }

  .mobile-nav-container {
    display: flex;
    height: 100%;
    align-items: center;
    justify-content: space-around;
    padding: 0 20px;
  }

  .mobile-nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    font-size: 10px;
    font-weight: 500;
    min-width: 60px;
    padding: 8px 4px;
    border-radius: 8px;
    transition: all 0.2s ease;
  }

  .mobile-nav-item i {
    font-size: 20px;
    margin-bottom: 4px;
  }

  .mobile-nav-item:hover,
  .mobile-nav-item.active {
    background: rgba(255, 255, 255, 0.1);
    color: #ffd700;
  }

  .mobile-nav-item.menu-active {
    background: rgba(255, 255, 255, 0.2);
    color: #ffd700;
  }

  /* Mobile Menu Overlay */
  .mobile-menu-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: calc(100% - 70px); /* Leave space for bottom nav */
    background: rgba(0, 0, 0, 0.5);
    z-index: 1001;
  }

  .mobile-menu-overlay.show {
    display: block;
  }

  .mobile-menu-panel {
    position: absolute;
    right: 0;
    top: 0;
    width: 280px;
    height: 100%;
    background: #800000;
    transform: translateX(100%);
    transition: transform 0.3s ease;
    overflow-y: auto;
  }

  .mobile-menu-overlay.show .mobile-menu-panel {
    transform: translateX(0);
  }

  .mobile-menu-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
  }

  .mobile-menu-header .user-info {
    color: #fff;
  }

  .mobile-menu-header .user-name {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 5px;
  }

  .mobile-menu-header .user-role {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.8);
  }

  .mobile-menu-items {
    padding: 10px 0;
  }

  .mobile-menu-item {
    display: block;
    padding: 15px 20px;
    color: #fff;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    transition: background 0.2s ease;
  }

  .mobile-menu-item:hover {
    background: rgba(255, 255, 255, 0.1);
  }

  .mobile-menu-item i {
    font-size: 18px;
    margin-right: 12px;
    width: 20px;
    text-align: center;
  }

  .mobile-menu-close {
    position: absolute;
    top: 15px;
    right: 15px;
    background: none;
    border: none;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
  }
  
  /* Logo area */
  .sidebar .logo {
    text-align: center;
    padding: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .sidebar .logo img {
    max-height: 45px;
    margin-bottom: 10px;
  }
  /* Main menu */
  .sidebar .menu {
    list-style: none;
    padding: 10px 0;
    flex: 1;
    overflow-y: hidden;
    overflow-x: hidden; /* Prevent horizontal overflow in menu */
  }
  .sidebar .menu li {
    position: relative;
    overflow: hidden; /* Prevent overflow from menu items */
  }
  .sidebar .menu li > a {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    color: #fff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.2s ease;
    cursor: pointer;
    white-space: nowrap;
    border-left: 3px solid transparent;
    overflow: hidden; /* Prevent text overflow */
  }
  .sidebar .menu li > a i {
    font-size: 18px;
    margin-right: 10px;
    width: 20px;
    text-align: center;
  }

  /* Dropdown submenu (hidden by default) */
.sidebar .menu li .dropdown {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 200px;
  background-color: #8b0000;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 4px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  z-index: 100002 !important;
  flex-direction: column;
  overflow: hidden; /* Prevent dropdown overflow */
  padding: 5px 0;
  margin-top: 2px;
}

/* When sidebar is collapsed, show dropdown to the right */
.sidebar.collapsed .menu li .dropdown {
  position: fixed;
  left: 60px;
  top: auto;
  overflow: hidden; /* Prevent overflow in collapsed state */
}

  /* Force disable hover behavior */
  .sidebar .menu li:hover > .dropdown,
  .sidebar .menu li:focus > .dropdown,
  .sidebar .menu li:focus-within > .dropdown {
      display: none !important;
  }

  /* Only show dropdown when it has .show class */
  .sidebar .menu li .dropdown.show {
      display: flex !important;
  }

  /* Remove any transition/animation on dropdown */
  .sidebar .menu li .dropdown {
      transition: none !important;
  }

  .sidebar .menu li .dropdown li a {
    padding: 12px 20px;
    font-size: 15px;
    color: #fff;
    text-decoration: none;
    display: flex;
    align-items: center;
    transition: background 0.2s, color 0.2s;
    white-space: nowrap;
    background: none;
    overflow: hidden; /* Prevent dropdown item overflow */
  }
  .sidebar .menu li .dropdown li a i {
    font-size: 18px;
    margin-right: 8px;
  }

  /* Add this new class for showing dropdown */
  .sidebar .menu li .dropdown.show {
      display: flex;
  }

  /* Make dropdown appear above page content */
  .sidebar .menu li .dropdown {
    pointer-events: auto;
  }
  /* Ensure dropdown is above page content */
  .sidebar .menu li .dropdown {
    z-index: 9999;
  }

  /* ==== USER INFO / LOGOUT ==== */
  .sidebar .user-section {
    padding: 15px;
    color: #fff;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: rgba(0, 0, 0, 0.15);
    margin-top: auto;
  }
  .sidebar .user-section .user-info {
    display: flex;
    flex-direction: column;
    line-height: 1.3;
  }
  .sidebar .user-section .user-info .role {
    font-weight: 600;
    font-size: 13px;
    opacity: 0.9;
  }
  .sidebar .user-section .user-info .name {
    font-size: 14px;
    font-weight: 500;
  }
  .sidebar .user-section form button.logout-button {
    background-color: transparent;
    border: 1px solid rgba(255, 255, 255, 0.3);
    cursor: pointer;
    color: #fff;
    font-size: 13px;
    padding: 6px 12px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    transition: all 0.2s ease;
  }
  .sidebar .user-section form button.logout-button i {
    margin-right: 6px;
  }

  /* Responsive: collapse sidebar to icons only */
  @media (max-width: 900px) {
    .sidebar {
      width: 60px;
      min-width: 60px;
    }
    body {
      margin-left: 60px !important;
    }
    .main-content {
      margin-left: 60px !important;
    }
    .sidebar .logo img {
      max-height: 36px;
    }
    .sidebar .menu li > a span.label,
    .sidebar .menu li .dropdown li a span.label,
    .sidebar .user-section .user-info .name,
    .sidebar .user-section .user-info .role {
      display: none;
    }
    .sidebar .menu li > a {
      justify-content: center;
      padding: 15px 10px;
    }
    .sidebar .menu li .dropdown {
      left: 0;
      min-width: 160px;
    }
      /* Always collapsed on small screens */
      .sidebar {
        width: 60px !important;
        min-width: 60px !important;
      }
      .sidebar:not(.collapsed) {
        width: 60px !important;
        min-width: 60px !important;
      }
      body {
        margin-left: 60px !important;
      }
      .main-content {
        margin-left: 60px !important;
      }
  }
  @media (max-width: 600px) {
    .sidebar {
      width: 48px;
      min-width: 48px;
    }
    body {
      margin-left: 48px !important;
    }
    .main-content {
      margin-left: 48px !important;
    }
    .sidebar .logo img {
      max-height: 28px;
    }
    .sidebar .menu li .dropdown {
      left: 0;
      min-width: 120px;
      
    }
.content {
  position: relative !important;
  margin-left: 250px !important;
  z-index: 1 !important;
  overflow: visible !important;
  min-height: 100vh;
}
.app, .content {
  position: relative !important;
  overflow: visible !important;
  z-index: 1 !important;
}

      /* Always collapsed on very small screens */
      .sidebar {
        width: 48px !important;
        min-width: 48px !important;
      }
      .sidebar:not(.collapsed) {
        width: 48px !important;
        min-width: 48px !important;
      }
      body {
        margin-left: 48px !important;
      }
      .main-content {
        margin-left: 48px !important;
      }


    
  }
  
  /* Mobile responsive styles */
  @media (max-width: 900px) {
    .sidebar {
      display: none !important;
    }
    body {
      margin-left: 0 !important;
      padding-bottom: 70px;
    }
    .main-content {
      margin-left: 0 !important;
      padding-bottom: 70px;
    }
    .mobile-bottom-nav {
      display: block;
    }
  }

  @media (max-width: 768px) {
    .mobile-menu-panel {
      width: 100%;
    }
    .mobile-nav-item {
      font-size: 9px;
      min-width: 50px;
    }
    .mobile-nav-item i {
      font-size: 18px;
    }
  }
  
</style>

<aside class="sidebar">
  <div class="logo">
    <img src="{{ asset('images/puplogo.png') }}" alt="PUP Logo" />
    <div style="color: #fff; font-size: 18px; font-weight: bold; margin-top: 10px;">
      PUP Online Statistical Bulletin
    </div>
  </div>
  <ul class="menu">
    {{-- Dashboard --}}
    <li>
      <a href="{{ route('admin.dashboard') }}">
        <i class="bx bx-home"></i>
        <span class="label">Dashboard</span>
      </a>
    </li>

    {{-- Management --}}
   <li>
          <a href="{{ route('admin.upload.form') }}">
            <i class="bx bx-upload"></i>
            <span class="label">Import Statistics</span>
          </a>
        </li>

    {{-- Maintenance --}} 
    <li tabindex="0">
      <a href="javascript:void(0);" tabindex="-1">
        <i class="bx bx-wrench"></i>
        <span class="label">Maintenance</span>
        <i class="bx bx-chevron-down" style="margin-left:auto;"></i>
      </a>
      <ul class="dropdown">
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('File_View'))
            <li>
              <a href="{{ route('statistics.maintenance') }}">
                <i class="bx bx-folder"></i>
                <span class="label">File Management</span>
              </a>
            </li>
            @endif

            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Campus_Manage'))
            <li>
              <a href="{{ route('campuses.index') }}">
                <i class="bx bx-building-house"></i>
                <span class="label">Campus Management</span>
              </a>
            </li>
            @endif
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('SchoolYear_Manage'))
            <li>
              <a href="{{ route('management.school-years.index') }}">
                <i class="bx bx-calendar"></i>
                <span class="label">School Year Management</span>
              </a>
            </li>
            @endif
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Semester_Manage'))
            <li>
              <a href="{{ route('management.semesters.index') }}">
                <i class="bx bx-time"></i>
                <span class="label">Semester Management</span>
              </a>
            </li>
            @endif
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Program_Manage'))
            <li>
              <a href="{{ route('management.programs.index') }}">
                <i class="bx bx-collection"></i>
                <span class="label">Program Management</span>
              </a>
            </li>
            @endif
            @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Template_Manage'))
            <!-- <li>
              <a href="{{ route('management.templates.index') }}">
                <i class="bx bx-file-blank"></i>
                <span class="label">Templates</span>
              </a>
            </li>
            @endif
            <li>
              <a href="{{ route('bulletin.posts.index') }}">
                <i class="bx bx-news"></i>
                <span class="label">Bulletin Post</span>
              </a>
            </li> -->
      </ul>
    </li>
       

    {{-- Printables --}}
    <!-- <li>
      <a href="{{ route('printables') }}">
        <i class="bx bx-printer"></i>
        <span class="label">Printables</span>
      </a>
    </li> -->

    {{-- Email Notification --}}
    <li>
      <a href="{{ route('email.notification') }}">
        <i class="bx bx-envelope"></i>
        <span class="label">Compose Email</span>
      </a>
    </li>

    {{-- Analytics --}}
    <!-- @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Analytics_Access'))
    <li>
      <a href="{{ route('analytics') }}">
        <i class="bx bx-analyse"></i>
        <span class="label">Analytics</span>
      </a>
    </li>
    @endif -->

    {{-- Logs --}}
    @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('AuditLog_View'))
    <li tabindex="0">
      <a href="javascript:void(0);" tabindex="-1">
        <i class="bx bx-list-ul"></i>
        <span class="label">Logs</span>
        <i class="bx bx-chevron-down" style="margin-left:auto;"></i>
      </a>
      <ul class="dropdown">
        <li>
          <a href="{{ route('audit.logs') }}">
            <i class="bx bx-shield-quarter"></i>
            <span class="label">Audit Logs</span>
          </a>
        </li>
      </ul>
    </li>
    @endif

    {{-- Users Management (Permission-based) --}}
    @if(auth()->guard('admin')->user() && (
        auth()->guard('admin')->user()->hasPermission('User_Manage') ||
        auth()->guard('admin')->user()->hasPermission('Role_Manage') ||
        auth()->guard('admin')->user()->hasPermission('Permission_Manage')))
    <li tabindex="0">
      <a href="javascript:void(0);" tabindex="-1">
        <i class="bx bx-user"></i>
        <span class="label">User Management</span>
        <i class="bx bx-chevron-down" style="margin-left:auto;"></i>
      </a>
      <ul class="dropdown">
        @if(auth()->guard('admin')->user()->hasPermission('User_Manage'))
        <li>
          <a href="{{ route('dan.usersdb') }}">
            <i class="bx bx-user"></i>
            <span class="label">Users</span>
          </a>
        </li>
        @endif
        @if(auth()->guard('admin')->user()->hasPermission('Role_Manage'))
        <li>
          <a href="{{ route('dan.roles') }}">
            <i class="bx bx-group"></i>
            <span class="label">Roles</span>
          </a>
        </li>
        @endif
        @if(auth()->guard('admin')->user()->hasPermission('Permission_Manage'))
        <li>
          <a href="{{ route('dan.userpermission') }}">
            <i class="bx bx-lock"></i>
            <span class="label">Permissions</span>
          </a>
        </li>
        @endif
      </ul>
    </li>
    @endif

    {{-- Security Management --}}
    <li tabindex="0">
      <a href="javascript:void(0);" tabindex="-1">
        <i class="bx bx-shield"></i>
        <span class="label">Security</span>
        <i class="bx bx-chevron-down" style="margin-left:auto;"></i>
      </a>
      <ul class="dropdown">
        <li>
          <a href="{{ route('admin.security.dashboard') }}">
            <i class="bx bx-tachometer"></i>
            <span class="label">Security Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.security.events') }}">
            <i class="bx bx-notification"></i>
            <span class="label">Security Events</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.security.trusted-devices') }}">
            <i class="bx bx-devices"></i>
            <span class="label">Trusted Devices</span>
          </a>
        </li>
      </ul>
    </li>
    {{-- Feedback Management --}}
    <li>
      <a href="{{ route('admin.feedback.index') }}">
        <i class="bx bx-message-dots"></i>
        <span class="label">Feedback Management</span>
      </a>
    </li>
    
    {{-- Backup & Restore (standalone) --}}
<li>
  <a href="{{ route('admin.backup') }}">
    <i class="bx bx-cloud-upload"></i>
    <span class="label">Backup & Restore</span>
  </a>
</li>
</ul>
  <div class="user-section">
    @if(auth()->guard('admin')->check())
      <div class="user-info">
        @php
          $admin = auth()->guard('admin')->user();
          $role = $admin->roles()->first(); // Get the first role assigned to admin
        @endphp
        <span class="role">{{ $role ? $role->role_type : 'User' }}</span>
        <span class="name">{{ $admin->first_name }}</span>
      </div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout-button">
          <i class="bx bx-log-out"></i>
          <span>Logout</span>
        </button>
      </form>
    @else
      <div class="user-info">
        <span class="role">Guest</span>
        <span class="name">Guest</span>
      </div>
    @endif
  </div>
  <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle sidebar">
    <i class='bx bx-chevron-left' id="sidebarToggleIcon"></i>
  </button>
  <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle dark mode">
    <i class='bx bx-moon' id="darkModeIcon"></i>
  </button>
</aside>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav">
  <div class="mobile-nav-container">
    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="bx bx-home"></i>
      <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.upload.form') }}" class="mobile-nav-item {{ request()->routeIs('admin.upload.form') ? 'active' : '' }}">
      <i class="bx bx-upload"></i>
      <span>Import</span>
    </a>
    <a href="javascript:void(0);" class="mobile-nav-item" id="hamburgerMenuItem" onclick="toggleMobileMenu()">
      <i class="bx bx-menu"></i>
      <span>Menu</span>
    </a>
  </div>
</nav>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay" onclick="closeMobileMenu()">
  <div class="mobile-menu-panel" onclick="event.stopPropagation()">
    <button class="mobile-menu-close" onclick="closeMobileMenu()">
      <i class="bx bx-x"></i>
    </button>
    
    <div class="mobile-menu-header">
      @if(auth()->guard('admin')->check())
        @php
          $admin = auth()->guard('admin')->user();
          $role = $admin->roles()->first();
        @endphp
        <div class="user-info">
          <div class="user-name">{{ $admin->first_name }}</div>
          <div class="user-role">{{ $role ? $role->role_type : 'User' }}</div>
        </div>
      @endif
    </div>

    <div class="mobile-menu-items">
      <!-- Dark Mode Toggle at the top -->
      <div class="mobile-menu-item" onclick="toggleDarkMode()" style="cursor: pointer; background: rgba(255, 255, 255, 0.1); margin-bottom: 5px;">
        <i class="bx bx-moon" id="mobileDarkModeIcon"></i>
        <span id="mobileDarkModeText">Dark Mode</span>
      </div>
      <!-- Maintenance -->
      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('File_View'))
      <a href="{{ route('statistics.maintenance') }}" class="mobile-menu-item">
        <i class="bx bx-folder"></i>
        File Management
      </a>
      @endif
      
      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Campus_Manage'))
      <a href="{{ route('campuses.index') }}" class="mobile-menu-item">
        <i class="bx bx-building-house"></i>
        Campus Management
      </a>
      @endif

      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('SchoolYear_Manage'))
      <a href="{{ route('management.school-years.index') }}" class="mobile-menu-item">
        <i class="bx bx-calendar"></i>
        School Year Management
      </a>
      @endif

      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Program_Manage'))
      <a href="{{ route('management.programs.index') }}" class="mobile-menu-item">
        <i class="bx bx-book"></i>
        Program Management
      </a>
      @endif

      <!-- Logs -->
      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('AuditLog_View'))
      <a href="{{ route('audit.logs') }}" class="mobile-menu-item">
        <i class="bx bx-shield-quarter"></i>
        Audit Logs
      </a>
      @endif

      <!-- User Management -->
      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('User_Manage'))
      <a href="{{ route('dan.usersdb') }}" class="mobile-menu-item">
        <i class="bx bx-user"></i>
        Users
      </a>
      @endif

      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Role_Manage'))
      <a href="{{ route('dan.roles') }}" class="mobile-menu-item">
        <i class="bx bx-group"></i>
        Roles
      </a>
      @endif

      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Permission_Manage'))
      <a href="{{ route('dan.userpermission') }}" class="mobile-menu-item">
        <i class="bx bx-key"></i>
        Permissions
      </a>
      @endif

      <!-- Security -->
      @if(auth()->guard('admin')->user() && auth()->guard('admin')->user()->hasPermission('Security_Manage'))
      <a href="{{ route('admin.security.dashboard') }}" class="mobile-menu-item">
        <i class="bx bx-shield"></i>
        Security Dashboard
      </a>
      <a href="{{ route('admin.security.events') }}" class="mobile-menu-item">
        <i class="bx bx-notification"></i>
        Security Events
      </a>
      <a href="{{ route('admin.security.trusted-devices') }}" class="mobile-menu-item">
        <i class="bx bx-devices"></i>
        Trusted Devices
      </a>
      @endif

      <!-- Feedback Management -->
      <a href="{{ route('admin.feedback.index') }}" class="mobile-menu-item">
        <i class="bx bx-message-dots"></i>
        Feedback Management
      </a>

      <!-- Backup & Restore -->
      <a href="{{ route('admin.backup') }}" class="mobile-menu-item">
        <i class="bx bx-cloud-upload"></i>
        Backup & Restore
      </a>

      <!-- Logout -->
      @if(auth()->guard('admin')->check())
      <div style="border-top: 2px solid rgba(255, 255, 255, 0.2); margin-top: 10px; padding-top: 10px;">
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
          @csrf
          <button type="submit" class="mobile-menu-item" style="width: 100%; background: none; border: none; text-align: left; color: #ff6b6b; font-weight: bold;">
            <i class="bx bx-log-out"></i>
            Logout
          </button>
        </form>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- Do NOT include <div class="main-content"> here. 
    Instead, in your main layout (e.g. layouts/app.blade.php), use: --}}

{{-- 
@include('partials.sidebar')
<div class="main-content">
  @yield('content')
</div>
--}}

<script>
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const body = document.body;
    const toggleBtn = document.querySelector('.sidebar-toggle i');
    
  // Prevent expanding/collapsing on small screens
  if (window.innerWidth <= 900) return;
  sidebar.classList.toggle('collapsed');
  body.classList.toggle('sidebar-collapsed');
  // Toggle the chevron icon direction
  if (sidebar.classList.contains('collapsed')) {
    toggleBtn.classList.remove('bx-chevron-left');
    toggleBtn.classList.add('bx-chevron-right');
    localStorage.setItem('sidebarState', 'collapsed');
  } else {
    toggleBtn.classList.remove('bx-chevron-right');
    toggleBtn.classList.add('bx-chevron-left');
    localStorage.setItem('sidebarState', 'expanded');
  }
}

function toggleDarkMode() {
    const html = document.documentElement;
    const darkModeIcon = document.getElementById('darkModeIcon');
    const mobileDarkModeIcon = document.getElementById('mobileDarkModeIcon');
    const mobileDarkModeText = document.getElementById('mobileDarkModeText');
    
    // Toggle dark mode
    if (html.getAttribute('data-theme') === 'dark') {
        html.removeAttribute('data-theme');
        
        // Update desktop icon
        if (darkModeIcon) {
            darkModeIcon.classList.remove('bx-sun');
            darkModeIcon.classList.add('bx-moon');
        }
        
        // Update mobile icon and text
        if (mobileDarkModeIcon) {
            mobileDarkModeIcon.classList.remove('bx-sun');
            mobileDarkModeIcon.classList.add('bx-moon');
        }
        if (mobileDarkModeText) {
            mobileDarkModeText.textContent = 'Dark Mode';
        }
        
        localStorage.setItem('darkMode', 'false');
    } else {
        html.setAttribute('data-theme', 'dark');
        
        // Update desktop icon
        if (darkModeIcon) {
            darkModeIcon.classList.remove('bx-moon');
            darkModeIcon.classList.add('bx-sun');
        }
        
        // Update mobile icon and text
        if (mobileDarkModeIcon) {
            mobileDarkModeIcon.classList.remove('bx-moon');
            mobileDarkModeIcon.classList.add('bx-sun');
        }
        if (mobileDarkModeText) {
            mobileDarkModeText.textContent = 'Light Mode';
        }
        
        localStorage.setItem('darkMode', 'true');
    }
}

// Restore sidebar state on page load
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('.sidebar');
  const body = document.body;
  const html = document.documentElement;
  const darkModeIcon = document.getElementById('darkModeIcon');
  
  // Restore dark mode state
  const darkMode = localStorage.getItem('darkMode');
  if (darkMode === 'true') {
    html.setAttribute('data-theme', 'dark');
    if (darkModeIcon) {
      darkModeIcon.classList.remove('bx-moon');
      darkModeIcon.classList.add('bx-sun');
    }
    
    // Update mobile elements if they exist
    const mobileDarkModeIcon = document.getElementById('mobileDarkModeIcon');
    const mobileDarkModeText = document.getElementById('mobileDarkModeText');
    if (mobileDarkModeIcon) {
      mobileDarkModeIcon.classList.remove('bx-moon');
      mobileDarkModeIcon.classList.add('bx-sun');
    }
    if (mobileDarkModeText) {
      mobileDarkModeText.textContent = 'Light Mode';
    }
  } else {
    html.removeAttribute('data-theme');
    if (darkModeIcon) {
      darkModeIcon.classList.remove('bx-sun');
      darkModeIcon.classList.add('bx-moon');
    }
    
    // Update mobile elements if they exist
    const mobileDarkModeIcon = document.getElementById('mobileDarkModeIcon');
    const mobileDarkModeText = document.getElementById('mobileDarkModeText');
    if (mobileDarkModeIcon) {
      mobileDarkModeIcon.classList.remove('bx-sun');
      mobileDarkModeIcon.classList.add('bx-moon');
    }
    if (mobileDarkModeText) {
      mobileDarkModeText.textContent = 'Dark Mode';
    }
  }
  
  // Always collapsed on small screens
  if (window.innerWidth <= 900) {
    sidebar.classList.add('collapsed');
    body.classList.add('sidebar-collapsed');
    return;
  }
  // Otherwise restore state
  const sidebarState = localStorage.getItem('sidebarState');
  if (sidebarState === 'collapsed') {
    sidebar.classList.add('collapsed');
    body.classList.add('sidebar-collapsed');
  } else {
    sidebar.classList.remove('collapsed');
    body.classList.remove('sidebar-collapsed');
  }
});

// Replace the existing dropdown JavaScript with this:
document.addEventListener('DOMContentLoaded', () => {
    const dropdownTriggers = document.querySelectorAll('.menu li > a[href="javascript:void(0);"]');
    
    dropdownTriggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation(); // Stop event from bubbling up
            
            const dropdown = trigger.nextElementSibling;
            const isCurrentlyShown = dropdown.classList.contains('show');
            
            // Close all dropdowns
            document.querySelectorAll('.dropdown').forEach(d => {
                d.classList.remove('show');
            });
            
            // Toggle current dropdown
            if (!isCurrentlyShown) {
                dropdown.classList.add('show');
            }
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.menu li')) {
            document.querySelectorAll('.dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
  // On window resize, force collapsed state on small screens
  window.addEventListener('resize', () => {
    const sidebar = document.querySelector('.sidebar');
    const body = document.body;
    if (window.innerWidth <= 900) {
      sidebar.classList.add('collapsed');
      body.classList.add('sidebar-collapsed');
    } else {
      // Restore state from localStorage
      const sidebarState = localStorage.getItem('sidebarState');
      if (sidebarState === 'collapsed') {
        sidebar.classList.add('collapsed');
        body.classList.add('sidebar-collapsed');
      } else {
        sidebar.classList.remove('collapsed');
        body.classList.remove('sidebar-collapsed');
      }
    }
  });
});

// Mobile menu functions
function toggleMobileMenu() {
  const overlay = document.getElementById('mobileMenuOverlay');
  if (overlay) {
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
}

function closeMobileMenu() {
  const overlay = document.getElementById('mobileMenuOverlay');
  if (overlay) {
    overlay.classList.remove('show');
    document.body.style.overflow = '';
  }
}

// Make functions globally available
window.toggleMobileMenu = toggleMobileMenu;
window.closeMobileMenu = closeMobileMenu;

// Close mobile menu on escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closeMobileMenu();
  }
});

// Handle window resize for mobile menu
window.addEventListener('resize', () => {
  if (window.innerWidth > 900) {
    closeMobileMenu();
  }
});
</script>
