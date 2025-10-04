<!DOCTYPE html>
<html lang="en" class="light-style" dir="ltr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 - Page Not Found | Sneat Template</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Public Sans', sans-serif;
      margin: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
      overflow: hidden;
      position: relative;
    }

    /* Floating Circles Background */
    .circle {
      position: absolute;
      border-radius: 50%;
      opacity: 0.15;
      animation: float 8s infinite ease-in-out;
      z-index: 0;
    }

    /* Generate multiple bubbles with different sizes, positions and animation duration */
    .circle:nth-child(1) { width: 120px; height: 120px; background: #667eea; top: 10%; left: 5%; animation-duration: 10s; }
    .circle:nth-child(2) { width: 80px; height: 80px; background: #764ba2; top: 70%; left: 20%; animation-duration: 12s; }
    .circle:nth-child(3) { width: 200px; height: 200px; background: #ff6a88; top: 50%; left: 75%; animation-duration: 15s; }
    .circle:nth-child(4) { width: 50px; height: 50px; background: #f6d365; top: 30%; left: 50%; animation-duration: 9s; }
    .circle:nth-child(5) { width: 100px; height: 100px; background: #43cea2; top: 60%; left: 80%; animation-duration: 11s; }
    .circle:nth-child(6) { width: 70px; height: 70px; background: #ffb347; top: 20%; left: 60%; animation-duration: 13s; }
    .circle:nth-child(7) { width: 150px; height: 150px; background: #ff6a88; top: 40%; left: 30%; animation-duration: 14s; }
    .circle:nth-child(8) { width: 90px; height: 90px; background: #667eea; top: 80%; left: 10%; animation-duration: 16s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) translateX(0px); }
      50% { transform: translateY(-30px) translateX(20px); }
    }

    .error-card {
      position: relative;
      text-align: center;
      max-width: 650px;
      z-index: 1;
      animation: fadeInUp 0.8s ease-in-out;
      padding: 4rem;
      color: #2d3748;
    }

    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .error-card h1 {
      font-size: 5rem;
      font-weight: 900;
      background: linear-gradient(to right, #667eea, #764ba2);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 1rem;
      animation: pop 1s ease-in-out;
    }

    @keyframes pop {
      0% { transform: scale(0.7); opacity: 0; }
      50% { transform: scale(1.2); opacity: 1; }
      100% { transform: scale(1); }
    }

    .error-card h2 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .error-card p {
      font-size: 1.2rem;
      color: #4a5568;
      margin-bottom: 2rem;
      animation: fadeIn 1s ease forwards 0.5s;
      opacity: 0;
    }

    @keyframes fadeIn {
      to { opacity: 1; }
    }

    .error-card img {
      max-width: 70%;
      margin-top: 1.5rem;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-15px); }
    }

    .btn-primary {
      background: linear-gradient(90deg, #667eea, #764ba2);
      border: none;
      padding: 0.8rem 2rem;
      font-size: 1.1rem;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      box-shadow: 0 8px 20px rgba(118,75,162,0.4);
      transform: translateY(-2px);
    }

    @media (max-width: 576px) {
      .error-card h1 { font-size: 3rem; }
      .error-card h2 { font-size: 1.5rem; }
      .error-card p { font-size: 1rem; }
      .error-card img { max-width: 90%; }
    }
  </style>
</head>
<body>

  <!-- Floating circles -->
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>
  <div class="circle"></div>

  <div class="error-card">
    <h1>404</h1>
    <h2>Page Not Found</h2>
    <p>Oops! 😖 The page you are looking for does not exist or has been moved.</p>
    <a href="{{ route('dashboard.home') }}" class="btn btn-primary">Back to Home</a>
    <div>
      <img src="{{ asset('assets/img/illustrations/page-misc-error-light.png') }}" 
           alt="Page Not Found" 
           class="img-fluid mt-4" />
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
