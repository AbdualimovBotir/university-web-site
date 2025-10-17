<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ISFT Samarqand — Ro‘yxatdan o‘tish</title>

  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <style>
    :root {
      --green: #006400;
      --light-green: #00b300;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e9f9e8, #ffffff);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .signup-wrapper {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 100, 0, 0.15);
      padding: 2.5rem;
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-circle {
      width: 100px;
      height: 100px;
      background: linear-gradient(135deg, var(--green), var(--light-green));
      border-radius: 50%;
      margin: 0 auto 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0, 100, 0, 0.25);
    }

    .logo-circle img {
      width: 60%;
      height: 60%;
      border-radius: 50%;
      object-fit: cover;
      background: white;
      padding: 5px;
    }

    h2 {
      color: var(--green);
      font-weight: 700;
      margin-bottom: 1.5rem;
    }

    .form-label {
      text-align: left;
      display: block;
      font-weight: 500;
      color: #333;
      margin-bottom: 5px;
    }

    .form-control {
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 10px 12px;
      width: 100%;
      margin-bottom: 15px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--green);
      box-shadow: 0 0 5px rgba(0,100,0,0.2);
      outline: none;
    }

    .btn-success {
      background: var(--green);
      color: #fff;
      border: none;
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .btn-success:hover {
      background: var(--light-green);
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
      transition: 0.3s;
    }

    .btn-outline:hover {
      background: var(--green);
      color: #fff;
    }

    small {
      display: block;
      margin-top: 15px;
      color: #777;
      font-size: 13px;
    }
  </style>
</head>

<body>
  <div class="signup-wrapper">
    <div class="logo-circle">
      <img src="/assets/images/extras/logo.png" alt="ISFT Logo">
    </div>

    <h2>Ro‘yxatdan o‘tish</h2>

    <form action="/register" method="POST">
      @csrf
      <div class="mb-3 text-start">
        <label for="rollNumber" class="form-label">ID (Roll raqami)</label>
        <input type="text" name="roll" class="form-control" id="rollNumber" placeholder="Masalan: 20230123" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label">Parol</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Parolingizni kiriting" required>
      </div>

      <button type="submit" class="btn-success">Ro‘yxatdan o‘tish</button>
    </form>

    <a href="{{ route('home') }}" class="btn-outline mt-3">⬅ Bosh sahifaga qaytish</a>

    <small>© 2025 ISFT Samarqand filiali. Barcha huquqlar himoyalangan.</small>
  </div>
</body>
</html>
