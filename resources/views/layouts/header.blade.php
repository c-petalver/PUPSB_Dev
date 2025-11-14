<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Capstone</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >

  <style>
    /* Page background so the glass effect is visible */
    /* body {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
    } */

    /* Logo and Navbar wrapper */
    .header-wrapper {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      background-color: white;
    }

    .header-image { max-width: 133px; height: auto; }
    .logo-title { font-size: 28px; font-weight: bold; color: maroon; }
    .logo-title h1 { font-size: 36px; margin: 0; }
    .logo-title p  { font-size: 20px; margin-top: 5px; }

    /* Navbar */
    .navbar { position: sticky; top: 0; z-index: 1000; background-color: maroon; }
    .navbar-nav .nav-link { color: white; }
    .navbar-nav .nav-link:hover { color: #f8f9fa; }

    /* Search Bar */
    .search-bar { display: flex; align-items: center; }
    .search-bar input  { max-width: 300px; }
    .search-bar button { background-color: maroon; color: white; border: none; }
    .search-bar button:hover { background-color: darkred; }

    /* Footer */
    .bottom-border { background-color: black; color: white; padding: 20px 0; text-align: center; }
    .contact-info a   { color: #fff; text-decoration: none; }
    .contact-info a:hover { text-decoration: underline; }

    /* Mobile */
    @media (max-width: 768px) {
      .navbar-nav { text-align: center; width: 100%; margin-top: 10px; }
      .navbar .nav-link { margin: 5px 0; }
      .header-image     { max-width: 100px; }
      .search-bar       { margin-top: 10px; }
    }

    /* ─── Glass‐card effect for statistic cards ─── */
    .glass-card {
      background: rgba(255,255,255,0.15);
      -webkit-backdrop-filter: blur(18px);
      backdrop-filter: blur(18px);
      background-clip: padding-box;
      border-radius: 1rem;
      box-shadow: 0 8px 30px rgba(0,0,0,0.2);
      border: 1px solid rgba(255,255,255,0.25);
      transform: scale(0.9);
      opacity: 0;
      transition: transform 0.6s ease, opacity 0.6s ease;
    }
    .glass-card.show {
      transform: scale(1);
      opacity: 1;
    }
    .glass-card:hover {
      transform: scale(1.03);
      box-shadow: 0 12px 40px rgba(128,0,0,0.35);
    }
  </style>

  {{-- still available if you need to push more CSS elsewhere --}}
  @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
  <!-- Header -->
  <header>
    <div class="header-wrapper">
      <div class="d-flex align-items-center">
        <img src="{{ asset('images/images.png') }}" alt="Header Image" class="header-image">
        <div class="logo-title ms-3">
          <h1>Polytechnic University of the Philippines</h1>
          <p>Statistics Bulletin</p>
        </div>
      </div>
      <div class="search-bar">
        <form class="d-flex" action="{{ route('search') }}" method="GET">
          <input class="form-control me-2" type="search" name="query" placeholder="Search..." aria-label="Search">
          <button class="btn" type="submit">Search</button>
        </form>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="container mt-5 flex-fill">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bottom-border mt-auto">
    <div class="contact-info">
      <p>Contact Us: codejira@gmail.com | Phone: (123) 456-7890</p>
      <p>
        Follow us on Social Media:
        <a href="#">Facebook</a> |
        <a href="#">Twitter</a> |
        <a href="#">Instagram</a>
      </p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
