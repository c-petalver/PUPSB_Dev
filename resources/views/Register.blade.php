<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PUP Office Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <style>
    /* Full page container with background */
    .full-bg {
      min-height: 100vh;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    /* The card that contains the maroon + white form */
    .registration-card {
      display: flex;
      flex-wrap: wrap;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* Left Section (Maroon) */
    .left-section {
      background-color: #800000;
      color: white;
      padding: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      flex: 1;
    }

    /* Right Section (White Form) */
    .right-section {
      flex: 1;
      padding: 3rem;
      background-color: #fff; /* Opaque white so the background doesn't show through */
      border-left: 1px solid rgba(0, 0, 0, 0.1);
    }

    /* Button Styling */
    .btn-maroon {
      background-color: #800000;
      color: white;
      font-size: 1.2rem;
      padding: 10px;
      border-radius: 6px;
      border: none;
    }
    .btn-maroon:hover {
      background-color: #640000;
    }
  </style>
</head>
<body>

<!-- Main Container with random background -->
<div id="mainContainer" class="full-bg d-flex align-items-center justify-content-center">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Registration Card -->
        <div class="registration-card">
          
          <!-- Left Section (Maroon) -->
          <div class="left-section">
            <h1 class="fw-bold text-center">
              PUP <br>
              <span class="text-light">Office Registration</span>
            </h1>
          </div>

          <!-- Right Section (Form) -->
          <div class="right-section">
            <form>
              <!-- First and Last Name -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <input type="text" class="form-control form-control-lg" placeholder="First name">
                </div>
                <div class="col-md-6 mb-3">
                  <input type="text" class="form-control form-control-lg" placeholder="Last name">
                </div>
              </div>

              <!-- Email input -->
              <div class="mb-3">
                <input type="email" class="form-control form-control-lg" placeholder="Email address">
              </div>

              <!-- Password input -->
              <div class="mb-3">
                <input type="password" class="form-control form-control-lg" placeholder="Password">
              </div>

              <!-- Faculty number input -->
              <div class="mb-3">
                <input type="text" class="form-control form-control-lg" placeholder="Faculty number">
              </div>

              <!-- Office role input -->
              <div class="mb-3">
                <input type="text" class="form-control form-control-lg" placeholder="Office role">
              </div>

              <!-- Checkbox -->
              <div class="form-check d-flex justify-content-center mb-4">
                <input class="form-check-input me-2" type="checkbox" id="newsletterCheck" checked>
                <label class="form-check-label" for="newsletterCheck">
                  Keep account logged in
                </label>
              </div>

              <!-- Submit button -->
              <button type="submit" class="btn w-100 btn-maroon">
                Sign up
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Random Background Script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Define an array of image paths (replace with your actual filenames)
    const images = [
      '{{ asset("images/login-bg1.jpg") }}',
      '{{ asset("images/login-bg2.jpg") }}',
      '{{ asset("images/login-bg3.jpg") }}'
    ];

    // Pick a random image
    const randomImage = images[Math.floor(Math.random() * images.length)];

    // Apply the background image to the main container
    const mainContainer = document.getElementById('mainContainer');
    mainContainer.style.backgroundImage = `url('${randomImage}')`;
  });
</script>

</body>
</html>
