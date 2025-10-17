<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ISFT Samarqand filiali | Qurilish muhandisligi</title>

    <link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">

    <style>
      /* === Karusel === */
      .c-carousel-item {
          height: 450px;
      }
      .c-carousel-img {
          object-fit: cover;
          height: 100%;
          width: 100%;
      }

      /* === Xush kelibsiz bo‘limi === */
      .welcome-section {
          padding: 50px 0;
          background-color: #e8f5e9; /* ISFT och yashil fon */
          border-radius: 20px;
          box-shadow: 0 0 25px rgba(0, 100, 0, 0.15);
          transition: all 0.3s ease;
      }
      .welcome-section:hover {
          box-shadow: 0 0 30px rgba(0, 100, 0, 0.25);
      }

      /* === Bo‘lim sarlavhasi === */
      h1 {
          color: #006400;
          font-weight: 700;
          letter-spacing: 0.5px;
          text-shadow: 0 2px 3px rgba(0,0,0,0.1);
      }

      /* === Rahbar xabari bo‘limi === */
      .vc-message {
          padding: 30px;
          background-color: #ffffff;
          border-radius: 20px;
          box-shadow: 0 0 20px rgba(0,0,0,0.08);
          text-align: center;
          transition: all 0.3s ease;
      }
      .vc-message:hover {
          transform: translateY(-4px);
          box-shadow: 0 0 25px rgba(0,100,0,0.2);
      }
      .vc-message img {
          max-width: 160px;
          height: auto;
          border-radius: 50%;
          margin-bottom: 20px;
          border: 3px solid #198754;
          box-shadow: 0 0 10px rgba(0,100,0,0.2);
      }
      .vc-name {
          font-size: 20px;
          font-weight: 700;
          color: #006400;
          margin-bottom: 8px;
      }
      .vc-designation {
          font-style: italic;
          color: #555;
          margin-bottom: 15px;
      }

      /* === Tugmalar === */
      .btn-outline-success {
          border-radius: 10px;
          font-weight: 500;
          transition: all 0.3s ease;
      }
      .btn-outline-success:hover {
          background-color: #006400;
          color: #fff;
          box-shadow: 0 4px 10px rgba(0,100,0,0.2);
      }

      /* === Matn === */
      p {
          font-size: 16px;
          color: #333;
          line-height: 1.7;
      }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar --}}
    <header>
      @include("navbar")
    </header>

    <section class="container mt-4 mb-4">
      <h1 class="text-center mb-4">Qurilish muhandisligi kafedrasi</h1>
      <div class="row welcome-section align-items-start justify-content-around">
          <div class="col-md-7">
              <!-- === Karusel === -->
              <div id="hero-section" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#hero-section" data-bs-slide-to="0" class="active" aria-current="true" aria-label="1-slayd"></button>
                    <button type="button" data-bs-target="#hero-section" data-bs-slide-to="1" aria-label="2-slayd"></button>
                    <button type="button" data-bs-target="#hero-section" data-bs-slide-to="2" aria-label="3-slayd"></button>
                </div>

                <div class="carousel-inner border border-success border-2 rounded">
                  <div class="carousel-item active c-carousel-item" data-bs-interval="5000">
                    <img src="/assets/images/gallery/dept_gallery/ce/1.jpg" class="d-block w-100 c-carousel-img" alt="Qurilish muhandisligi">
                  </div>
                  <div class="carousel-item c-carousel-item" data-bs-interval="5000">
                    <img src="/assets/images/gallery/dept_gallery/ce/2.jpg" class="d-block w-100 c-carousel-img" alt="Qurilish muhandisligi">
                  </div>
                  <div class="carousel-item c-carousel-item">
                    <img src="/assets/images/gallery/dept_gallery/ce/3.jpg" class="d-block w-100 c-carousel-img" alt="Qurilish muhandisligi">
                  </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#hero-section" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Oldingi</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hero-section" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Keyingi</span>
                </button>
              </div>

              <!-- === Matn === -->
              <p class="pt-3">
                ISFT Samarqand filiali tarkibidagi Qurilish muhandisligi kafedrasi talabalarga nazariy bilim va amaliy ko‘nikmalarni uyg‘un holda berishni maqsad qiladi. Kafedra o‘z faoliyatini zamonaviy ta’lim texnologiyalari, tajribali o‘qituvchilar va ilg‘or ilmiy yondashuvlar asosida olib boradi.
                <br><br>
                Talabalar zamonaviy laboratoriyalar, loyihalash dasturlari va amaliy mashg‘ulotlar orqali o‘z sohasida yuqori malakali mutaxassis bo‘lib yetishadilar.
              </p>

              <div>
                  <a href="{{route('welcome')}}" class="btn btn-outline-success mb-3">Batafsil o‘qish</a>
              </div>
          </div>

          <!-- === Kafedra mudiri haqida === -->
          <div class="col-md-4">
              <div class="vc-message">
                  <img src="/assets/images/teachers/{{$Head->image_path}}" alt="Kafedra mudiri rasmi">
                  <div class="vc-details">
                      <p class="vc-name">{{$Head->name}}</p>
                      <p class="vc-designation">Qurilish muhandisligi kafedrasi mudiri</p>
                      <p>
                        “Hurmatli talabalar! ISFT Samarqand filialining Qurilish muhandisligi kafedrasiga xush kelibsiz.
                        Biz sizga sifatli ta’lim, amaliy ko‘nikmalar va zamonaviy texnologiyalar bilan ta’minlangan muhitni taqdim etamiz.”
                      </p>
                      <div>
                          <a href="{{route('vc-message')}}" class="btn btn-outline-success">To‘liq o‘qish</a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </section>

    @include('footer')
</body>
</html>
