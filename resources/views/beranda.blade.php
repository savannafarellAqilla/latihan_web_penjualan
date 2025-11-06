<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda | Ganci Y2K</title>
  <link 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #000000, #3a3a3a);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: #000 !important;
      box-shadow: 0 2px 10px rgba(255, 255, 255, 0.08);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.3rem;
      letter-spacing: 1px;
    }

    .btn-outline-light {
      border-color: #fff;
      color: #fff;
      transition: all 0.3s ease;
      border-radius: 10px;
    }

    .btn-outline-light:hover {
      background-color: #fff;
      color: #000;
    }

    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 50px 20px;
    }

    .hero h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 15px;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .hero p {
      font-size: 1.1rem;
      color: #e0e0e0;
      margin-bottom: 30px;
    }

    .hero img {
      width: 180px;
      animation: float 3s ease-in-out infinite;
      filter: brightness(0) invert(1) drop-shadow(0 0 10px rgba(255,255,255,0.5));
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    footer {
      text-align: center;
      padding: 15px;
      background-color: #111;
      font-size: 0.9rem;
      color: #aaa;
    }

    footer a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
    }

    footer a:hover {
      color: #bbb;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('beranda') }}">Ganci Y2K</a>
      <div class="d-flex">
        <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
      </div>
    </div>
  </nav>

  <section class="hero">
    <h1>Selamat Datang di Toko Kalcer</h1>
    <p>Silakan login untuk melihat koleksi gantungan kunci Y2K kami.</p>
    <img 
      src="https://cdn-icons-png.flaticon.com/512/3094/3094855.png" 
      alt="Keychain Icon">
  </section>

  <footer>
    © 2025 <a href="#">Ganci Y2K</a> | All Rights Reserved
  </footer>
</body>
</html>
