<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ISFT Samarqand — Tizimga kirish</title>

  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <style>
    :root {
      --green: #006400;
      --light-green: #00b300;
      --bg-gradient: linear-gradient(135deg, #eaf7ea, #f9f9f9);
    }

    body {
      font-family: "Poppins", sans-serif;
      background: var(--bg-gradient);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .login-card {
      width: 100%;
      max-width: 430px;
      background: #ffffff;
      border-radius: 16px;
      padding: 3rem 2.2rem 2rem;
      box-shadow: 0 12px 35px rgba(0, 100, 0, 0.15);
      text-align: center;
      position: relative;
      overflow: hidden;
      animation: fadeIn 0.8s ease-in-out;
    }

    /* Pastel nur effekti */
    .login-card::before {
      content: "";
      position: absolute;
      top: -80px;
      right: -80px;
      width: 160px;
      height: 160px;
      background: radial-gradient(circle at center, rgba(0, 179, 0, 0.2), transparent 70%);
      border-radius: 50%;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* === LOGO === */
    .logo-box {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .logo-box img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #fff;
      box-shadow: 0 4px 15px rgba(0, 100, 0, 0.3);
      background: linear-gradient(135deg, #eaffea, #ffffff);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .logo-box img:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 25px rgba(0, 179, 0, 0.4);
    }

    h2 {
      color: var(--green);
      font-weight: 700;
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
    }

    .form-label {
      text-align: left;
      display: block;
      font-weight: 500;
      color: #333;
      margin-bottom: 6px;
    }

    .form-control {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 16px;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
      border-color: var(--green);
      box-shadow: 0 0 6px rgba(0, 100, 0, 0.2);
    }

    .btn-success {
      background: var(--green);
      color: #fff;
      border: none;
      border-radius: 8px;
      width: 100%;
      padding: 10px;
      font-weight: 600;
      transition: background 0.3s ease, transform 0.1s;
    }

    .btn-success:hover {
      background: var(--light-green);
      transform: scale(1.02);
    }

    .btn-outline {
      display: inline-block;
      margin-top: 15px;
      color: var(--green);
      border: 1px solid var(--green);
      border-radius: 8px;
      padding: 8px 14px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-outline:hover {
      background: var(--green);
      color: #fff;
    }

    small {
      display: block;
      margin-top: 12px;
      color: #777;
      font-size: 13px;
    }

    .alert {
      text-align: left;
      margin-bottom: 1.5rem;
    }
  </style>
</head>

<body>
  <div class="login-card">
    {{-- Dumaloq logo --}}
    <div class="logo-box">
      <img src="{{ asset('/assets/images/extras/logo.png') }}" alt="ISFT Samarqand logotipi">
    </div>

    <h2>Tizimga kirish</h2>

    {{-- Xatoliklar --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Login form --}}
    <form action="/login" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label for="rollNumber" class="form-label">ID (Roll raqami)</label>
        <input type="text" name="roll" class="form-control" id="rollNumber" placeholder="Masalan: 20230123" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label">Parol</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Parolingizni kiriting" required>
      </div>

      <button type="submit" class="btn btn-success">Kirish</button>
    </form>

    {{-- Bosh sahifaga qaytish --}}
    <a href="{{ route('home') }}" class="btn-outline mt-3">⬅ Bosh sahifaga qaytish</a>

    <small>© 2025 ISFT Samarqand filiali</small>
  </div>
</body>
</html>
<!DOCTYPE html>