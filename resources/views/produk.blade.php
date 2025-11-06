<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Produk Penjualan | Ganci Y2K</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #000000, #1a1a1a);
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    .navbar {
      background-color: #000 !important;
      box-shadow: 0 2px 15px rgba(255, 255, 255, 0.05);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.3rem;
      letter-spacing: 1px;
      color: #fff !important;
      text-transform: uppercase;
    }

    .btn-outline-light {
      border-color: #fff;
      color: #fff;
      border-radius: 12px;
      transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
      background-color: #fff;
      color: #000;
    }

    h2 {
      color: #fff;
      letter-spacing: 1px;
      text-transform: uppercase;
      text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    }

    .card {
      background: #fff;
      color: #000;
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.4s ease;
      box-shadow: 0 5px 20px rgba(255, 255, 255, 0.05);
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 30px rgba(255, 255, 255, 0.1);
    }

    .card-title {
      font-weight: 600;
      margin-top: 10px;
      color: #000;
    }

    .text-muted {
      color: #555 !important;
    }

    .btn-dark {
      background-color: #000;
      border: none;
      border-radius: 25px;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
    }

    .btn-dark:hover {
      background-color: #222;
      transform: scale(1.05);
    }

    .card img {
      height: 200px;
      object-fit: cover;
      filter: grayscale(20%);
      transition: all 0.3s ease;
    }

    .card:hover img {
      filter: grayscale(0%);
      transform: scale(1.03);
    }

    footer {
      text-align: center;
      color: #aaa;
      padding: 20px 0;
      margin-top: 30px;
      font-size: 0.9rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    footer a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
    }

    footer a:hover {
      color: #ccc;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">Ganci Y2K</a>
      <div class="d-flex">
        <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Konten -->
  <div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold">🖤 Daftar Produk Ganci Y2K 🤍</h2>
    <div class="row justify-content-center">
      @php
        $produk = [
          ['id' => 1, 'nama' => 'Ganci Billiard', 'foto' => 'image/1.ganci billiard.jpg', 'harga' => 'Rp10.000'],
          ['id' => 2, 'nama' => 'Ganci Akrilik', 'foto' => 'image/2.ganci akrilik.jpg', 'harga' => 'Rp12.000'],
          ['id' => 3, 'nama' => 'Ganci Photocard', 'foto' => 'image/3.ganci photocard.jpg', 'harga' => 'Rp15.000'],
          ['id' => 4, 'nama' => 'Ganci Mobil', 'foto' => 'image/4.ganci mobil.jpg', 'harga' => 'Rp11.000'],
          ['id' => 5, 'nama' => 'Ganci Music', 'foto' => 'image/5.ganci music.jpg', 'harga' => 'Rp13.000'],
          ['id' => 6, 'nama' => 'Ganci 1997', 'foto' => 'image/6.ganci 1997.jpg', 'harga' => 'Rp14.000'],
          ['id' => 7, 'nama' => 'Ganci Sepatu', 'foto' => 'image/7.ganci sepatu.jpg', 'harga' => 'Rp10.000'],
          ['id' => 8, 'nama' => 'Ganci Kamera', 'foto' => 'image/8.ganci kamera.jpg', 'harga' => 'Rp15.000'],
          ['id' => 9, 'nama' => 'Ganci Spiderman', 'foto' => 'image/9.ganci spiderman.jpg', 'harga' => 'Rp17.000'],
          ['id' => 10, 'nama' => 'Ganci Love', 'foto' => 'image/10.ganci love.jpg', 'harga' => 'Rp12.000']
        ];
      @endphp

      @foreach($produk as $item)
      <div class="col-md-3 mb-4">
        <div class="card text-center shadow-sm">
          <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
          <div class="card-body">
            <h5 class="card-title">{{ $item['nama'] }}</h5>
            <p class="text-muted">{{ $item['harga'] }}</p>
            <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-dark">Beli Sekarang</a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <footer>
    © 2025 <a href="#">Ganci Y2K</a> | All Rights Reserved
  </footer>

</body>
</html>
