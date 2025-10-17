<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ISFT Samarqand filiali — Foto galereya</title>

    <link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">

    <style> 
      :root {
        --primary-color: #006400;
        --secondary-color: #00b300;
        --light-bg: #f8f9fa;
        --shadow: 0 6px 15px rgba(0, 100, 0, 0.15);
      }

      body {
        background-color: var(--light-bg);
        font-family: "Poppins", sans-serif;
        color: #222;
        line-height: 1.6;
      }

      h1 {
        color: var(--primary-color);
        font-weight: 700;
      }

      .img-fluid {
        border-radius: 15px;
        box-shadow: var(--shadow);
      }

      .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
      }

      .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 100, 0, 0.25);
      }

      .card-img-top {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        height: 220px;
        object-fit: cover;
        border-bottom: 3px solid var(--primary-color);
      }

      .card-body {
        background: #ffffff;
        text-align: center;
        padding: 1rem;
      }

      .card-text {
        font-weight: 500;
        color: var(--primary-color);
      }

      .container {
        padding-bottom: 3rem;
      }

      .title-underline {
        width: 80px;
        height: 4px;
        background: var(--primary-color);
        margin: 0.5rem auto 2rem;
        border-radius: 5px;
      }

      .gallery-intro {
        max-width: 850px;
        margin: 0 auto 2rem;
        text-align: center;
        color: #444;
        font-size: 1.05rem;
      }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- === Navbar === --}}
    <header>
      @include("navbar")
    </header>

    {{-- === Galereya bo‘limi === --}}
    <div class="container my-5">
      <h1 class="text-center mb-2">ISFT Samarqand Filiali</h1>
      <div class="title-underline"></div>
      <p class="gallery-intro">
        ISFT Samarqand filiali hayotidan lavhalar: o‘quv jarayonlari, talabalar tadbirlari, yotoqxonalar, 
        laboratoriyalar va kampus manzaralari bilan tanishing.
      </p>
    
      <div class="row">
        <div class="col">
          <img src="{{ asset('/assets/images/gallery/0.jpg') }}" 
               class="img-fluid mb-4 border border-success border-2" 
               alt="ISFT asosiy bino">
        </div>
      </div>
    
      <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/1.jpg') }}" class="card-img-top" alt="1-rasm">
            <div class="card-body">
              <p class="card-text">Asosiy kirish darvozasi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/2.jpg') }}" class="card-img-top" alt="2-rasm">
            <div class="card-body">
              <p class="card-text">Mehmonlar uyi va qabul binosi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/3.jpg') }}" class="card-img-top" alt="3-rasm">
            <div class="card-body">
              <p class="card-text">ISFT belgisi va logotipi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/4.jpg') }}" class="card-img-top" alt="4-rasm">
            <div class="card-body">
              <p class="card-text">Talabalar markazi va o‘quv binosi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/5.jpg') }}" class="card-img-top" alt="5-rasm">
            <div class="card-body">
              <p class="card-text">Yodgorlik majmuasi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/6.jpg') }}" class="card-img-top" alt="6-rasm">
            <div class="card-body">
              <p class="card-text">ISFT ko‘li atrofi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/7.jpg') }}" class="card-img-top" alt="7-rasm">
            <div class="card-body">
              <p class="card-text">Rektorat binosi</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/8.jpg') }}" class="card-img-top" alt="8-rasm">
            <div class="card-body">
              <p class="card-text">Bog‘ va dam olish maskani</p>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card h-100">
            <img src="{{ asset('/assets/images/gallery/9.jpg') }}" class="card-img-top" alt="9-rasm">
            <div class="card-body">
              <p class="card-text">Talabalar festivali va tadbirlar</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- === Footer === --}}
    @include('footer')

</body>
</html>
