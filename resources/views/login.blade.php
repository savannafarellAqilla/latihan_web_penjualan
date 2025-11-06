<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | Ganci Y2K</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #000000, #434343);
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      background-color: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-header {
      background-color: #000;
      color: #fff;
      text-align: center;
      font-weight: 600;
      letter-spacing: 1px;
      padding: 20px 0;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #000;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.4);
    }

    .btn-dark {
      background-color: #000;
      border: none;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .btn-dark:hover {
      background-color: #222;
      transform: scale(1.02);
    }

    .card-footer {
      background-color: #f8f9fa;
      border-top: none;
      font-size: 0.9rem;
    }

    .login-icon {
      width: 70px;
      margin-bottom: 10px;
      filter: invert(1);
      opacity: 0.9;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-header">
            <img src="https://cdn-icons-png.flaticon.com/512/3094/3094855.png" class="login-icon" alt="Keychain Icon">
            <h4>Login Ganci Y2K</h4>
          </div>
          <div class="card-body p-4">
            @if(session('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
              @csrf
              <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
              </div>
              <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-dark">Masuk</button>
              </div>
            </form>
          </div>
          <div class="card-footer">
            <small>Gunakan username: <b>admin</b> dan password: <b>12345</b></small>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
