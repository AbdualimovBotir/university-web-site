<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>{{ $hall->hall_name }} | ISFT Samarqand filiali</title>

  <link rel="stylesheet" href="./css/general.css">
  <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">

  <style>
    :root {
      --primary-color: #006400;
      --light-bg: #f8f9fa;
      --card-bg: #ffffff;
      --text-color: #222;
      --shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    }

    body {
      background: var(--light-bg);
      font-family: "Poppins", sans-serif;
      color: var(--text-color);
      line-height: 1.8;
    }

    h1 {
      color: var(--primary-color);
      font-weight: 700;
    }

    p {
      text-align: justify;
      font-size: 15.5px;
    }

    .hall-picture {
      width: 100%;
      border-radius: 12px;
      box-shadow: var(--shadow);
      margin-bottom: 1.5rem;
      border: 3px solid var(--primary-color);
    }

    .c-card {
      background: var(--card-bg);
      border-radius: 10px;
      box-shadow: var(--shadow);
      transition: 0.3s;
    }

    .c-card:hover {
      transform: translateY(-5px);
    }

    .c-card .card-body {
      text-align: center;
    }

    .c-card img {
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .provost-info img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }

    .container {
      background: #fff;
      border-radius: 14px;
      box-shadow: var(--shadow);
      padding: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .provost-info {
        margin-top: 2rem;
      }
    }
  </style>

  @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
  {{-- === Navbar === --}}
  <header>
    @include('navbar')
  </header>

  {{-- === Hall Ma’lumotlari === --}}
  <div class="container my-5">
    <h1 class="text-center mb-4">{{ $hall->hall_name }}</h1>

    <div class="row">
      <div class="col-md-8">
        <img src="{{ asset('assets/images/halls/' . $hall->image_path) }}" 
             class="hall-picture" alt="{{ $hall->hall_name }} rasmi">

        <p>
          {{ $hall->description ?? "Ushbu zal ISFT Samarqand filialining talabalar uchun mo‘ljallangan zamonaviy yashash va o‘quv binolaridan biridir. Unda talabalar uchun barcha qulayliklar — kutubxona, o‘quv xonalar, dam olish joylari va sport maydonchalari mavjud." }}
        </p>
      </div>

      {{-- Provostlar --}}
      <div class="col-md-4">
        <div class="provost-info">

          <div class="card c-card border border-success border-2 mb-3">
            <img src="{{ asset('assets/images/teachers/' . $hall->provost->image_path) }}" alt="Provost">
            <div class="card-body">
              <h5 class="card-title text-success">{{ $hall->provost->name }}</h5>
              <p class="card-text">Provost (In Charge)</p>
              <p class="card-text">📞 {{ $hall->provost->phone }}</p>
              <p class="card-text">✉️ {{ $hall->provost->email }}</p>
            </div>
          </div>

          <div class="card c-card border border-success border-2 mb-3">
            <img src="{{ asset('assets/images/teachers/' . $hall->assistantProvost1->image_path) }}" alt="Assistant Provost 1">
            <div class="card-body">
              <h5 class="card-title text-success">{{ $hall->assistantProvost1->name }}</h5>
              <p class="card-text">Assistant Provost</p>
              <p class="card-text">📞 {{ $hall->assistantProvost1->phone }}</p>
              <p class="card-text">✉️ {{ $hall->assistantProvost1->email }}</p>
            </div>
          </div>

          <div class="card c-card border border-success border-2">
            <img src="{{ asset('assets/images/teachers/' . $hall->assistantProvost2->image_path) }}" alt="Assistant Provost 2">
            <div class="card-body">
              <h5 class="card-title text-success">{{ $hall->assistantProvost2->name }}</h5>
              <p class="card-text">Assistant Provost</p>
              <p class="card-text">📞 {{ $hall->assistantProvost2->phone }}</p>
              <p class="card-text">✉️ {{ $hall->assistantProvost2->email }}</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- === Footer === --}}
  @include('footer')

</body>
</html>
