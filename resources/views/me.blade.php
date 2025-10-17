<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ISFT Samarqand — Kompyuter injiniring kafedrasi</title>

  <link rel="stylesheet" href="./css/general.css">
  <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])

  <style>
    :root {
      --green: #006400;
      --light-green: #00b300;
      --soft-bg: #e8f5e9;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #f7fdf8, #f1fff2);
      color: #222;
      line-height: 1.7;
    }

    h1 {
      color: var(--green);
      font-weight: 700;
    }

    /* === Carousel === */
    .c-carousel-item {
      height: 420px;
    }
    .c-carousel-img {
      object-fit: cover;
      height: 100%;
      width: 100%;
      border-radius: 12px;
    }

    /* === Welcome Section === */
    .welcome-section {
      padding: 50px 35px;
      /* background: #fff; */
      border-radius: 14px;
      box-shadow: 0 8px 20px rgba(0, 100, 0, 0.1);
      margin-bottom: 3rem;
    }

    .welcome-message {
      font-size: 32px;
      font-weight: bold;
      color: var(--green);
      margin-bottom: 20px;
    }

    .welcome-section p {
      color: #333;
      text-align: justify;
    }

    /* === Head of Department Card === */
    .vc-message {
      padding: 25px;
      background-color: var(--soft-bg);
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      text-align: center;
      transition: all 0.3s ease;
    }

    .vc-message:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 18px rgba(0, 100, 0, 0.15);
    }

    .vc-message img {
      max-width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 15px;
      border: 3px solid var(--green);
      box-shadow: 0 4px 12px rgba(0, 100, 0, 0.2);
    }

    .vc-name {
      font-size: 20px;
      font-weight: 600;
      color: var(--green);
      margin-bottom: 8px;
    }

    .vc-designation {
      font-style: italic;
      color: #555;
      margin-bottom: 12px;
    }

    .btn-outline-success {
      border-color: var(--green);
      color: var(--green);
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-outline-success:hover {
      background: var(--green);
      color: #fff;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .c-carousel-item {
        height: 280px;
      }
    }
  </style>
</head>

<body>
  {{-- === Navbar === --}}
  <header>
    @include("navbar")
  </header>

  {{-- === Department Section === --}}
  <section class="container mt-4 mb-4">
    <h1 class="text-center mb-4">Kompyuter injiniring kafedrasi</h1>

    <div class="row welcome-section align-items-start justify-content-around">
      <!-- Chap qism: Carousel + Matn -->
      <div class="col-md-7">
        <div id="dept-carousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#dept-carousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#dept-carousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#dept-carousel" data-bs-slide-to="2"></button>
          </div>

          <div class="carousel-inner border border-success border-2 rounded">
            <div class="carousel-item active c-carousel-item">
              <img src="/assets/images/gallery/dept_gallery/it/1.jpg" class="c-carousel-img" alt="Laboratoriya">
            </div>
            <div class="carousel-item c-carousel-item">
              <img src="/assets/images/gallery/dept_gallery/it/2.jpg" class="c-carousel-img" alt="Talabalar darsi">
            </div>
            <div class="carousel-item c-carousel-item">
              <img src="/assets/images/gallery/dept_gallery/it/3.jpg" class="c-carousel-img" alt="Kompyuter xonasi">
            </div>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#dept-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#dept-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>

        <p class="pt-3">
          <strong>ISFT Samarqand filiali</strong> Kompyuter injiniring kafedrasi 2019-yildan buyon 
          zamonaviy axborot texnologiyalari va dasturiy injiniring sohalarida faoliyat yuritib kelmoqda.
          Kafedra maqsadi — innovatsion, raqamli va ijodiy fikrlovchi mutaxassislarni tayyorlash.
        </p>
        <p>
          Talabalar amaliyot jarayonida ISFT-LMS, ISFT-Research va NextCode Uzbekistan kabi
          platformalarda ishlash imkoniyatiga ega bo‘lib, dasturlash, algoritmlar, sun’iy intellekt,
          va ma’lumotlar bazalari bo‘yicha chuqur bilim oladilar.
        </p>

        <a href="{{ route('departments.index') }}" class="btn btn-outline-success mt-2">Batafsil ma’lumot</a>
      </div>

      <!-- O‘ng qism: Kafedra mudiri -->
      <div class="col-md-4">
        <div class="vc-message">
          <img src="/assets/images/teachers/{{$Head->image_path}}" alt="{{$Head->name}}">
          <p class="vc-name">{{$Head->name}}</p>
          <p class="vc-designation">Kompyuter injiniring kafedrasi mudiri</p>
          <p>
            "ISFTda biz texnologiyani o‘rganishdan tashqari, uni yaratish, sinovdan o‘tkazish va 
            jamiyatga foyda keltiradigan yechimlarga aylantirishni maqsad qilganmiz."
          </p>
          <a href="{{ route('vc-message') }}" class="btn btn-outline-success">To‘liq o‘qish</a>
        </div>
      </div>
    </div>
  </section>

  {{-- === Footer === --}}
  @include('footer')

</body>
</html>
<!DOCTYPE html>