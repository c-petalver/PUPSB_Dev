<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loading | PUP Statistics Bulletin</title>

  <style>
    :root {
      --pup-maroon: #800000;
      --pup-light: #fdf7f7;
      --gray-text: #666;
      --bling-glow: rgba(128, 0, 0, 0.6);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--pup-light);
      color: var(--pup-maroon);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      transition: opacity 0.6s ease;
    }

    .loader-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
    }

    /* Bling effect on logo */
    .logo {
      width: 80px;
      margin-bottom: 10px;
      animation: bling 1.2s infinite ease-in-out;
    }

    @keyframes bling {
      0% {
        filter: drop-shadow(0 0 0 var(--bling-glow));
        transform: scale(1);
      }
      50% {
        filter: drop-shadow(0 0 10px var(--bling-glow));
        transform: scale(1.05);
      }
      100% {
        filter: drop-shadow(0 0 0 var(--bling-glow));
        transform: scale(1);
      }
    }


    @keyframes spin {
      0%   { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    h1 {
      font-size: 20px;
      font-weight: 600;
    }

    p {
      font-size: 14px;
      color: var(--gray-text);
    }
  </style>
</head>
<body>
  <div class="loader-box">
    <img src="images/puplogo.png" alt="PUP Logo" class="logo"> 
    
    <div class="pup-spinner"></div>
    <h1>PUP Open Statistical Bulletin</h1>
    <p>Redirecting you to the Website...</p>
  </div>

  <script>
    setTimeout(() => {
      document.body.style.opacity = '0';
      setTimeout(() => {
        window.location.href = "{{ route('home') }}";
      }, 600);
    }, 2500);
  </script>
</body>
</html>
