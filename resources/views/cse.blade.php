<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bosh sahifa | ISFT Samarqand filiali</title>

    <link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="{{ asset('./css/footer.css') }}">

    <style>
      .c-carousel-item {
          height: 450px;
      }
      .c-carousel-img{
          object-fit: cover;
          height: 100%;
          width: 100%;
      }

      .welcome-section {
          padding: 50px 0;
          background-color: #e3f9e0;
          border-radius: 10px;
          box-shadow: 0 0 20px rgba(0,0,0,0.1);
      }
      .welcome-message {
          font-size: 32px;
          font-weight: bold;
          color: #006400;
          margin-bottom: 30px;
      }
      .vc-message {
          padding: 30px;
          background-color: #f8f9fa;
          border-radius: 10px;
          box-shadow: 0 0 10px rgba(0,0,0,0.1);
      }
      .vc-message img {
          max-width: 150px;
          height: auto;
          border-radius: 50%;
          margin-bottom: 20px;
      }
      .vc-name {
          font-size: 20px;
          font-weight: bold;
          color: #006400;
          margin-bottom: 10px;
      }
      .vc-designation {
          font-style: italic;
          color: #555;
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
      <h1 class="text-center mb-4" style="color: #006400">Kompyuter fanlari va muhandisligi</h1>
      <div class="row welcome-section align-items-start justify-content-around">
          <div class="col-md-7">
              <div id="hero-section" class="carousel slide" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slayd 1"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slayd 2"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slayd 3"></button>
                  </div>
                  <div class="carousel-inner border border-success border-2 rounded">
                      <div class="carousel-item active c-carousel-item" data-bs-interval="10000">
                          <img src="/assets/images/gallery/dept_gallery/cse/1.jpg" class="d-block w-100  c-carousel-img" alt="Slayd 1">
                      </div>
                      <div class="carousel-item c-carousel-item" data-bs-interval="2000">
                          <img src="/assets/images/gallery/dept_gallery/cse/2.jpg" class="d-block w-100 c-carousel-img" alt="Slayd 2">
                      </div>
                      <div class="carousel-item c-carousel-item">
                          <img src="/assets/images/gallery/dept_gallery/cse/3.jpg" class="d-block w-100 c-carousel-img" alt="Slayd 3">
                      </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#hero-section" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Oldingisi</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#hero-section" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Keyingisi</span>
                  </button>
              </div>
              <p class="pt-3">
                  ISFT Samarqand filialining Kompyuter fanlari va muhandisligi kafedrasi zamonaviy raqamli texnologiyalarni o‘rgatish, innovatsion g‘oyalarni amaliyotga tatbiq etish va ilmiy-tadqiqot faoliyatini rivojlantirish maqsadida tashkil etilgan.
                  Kafedra bakalavriat va magistratura bosqichlari uchun ta’lim dasturlarini taklif etadi. Talabalar nazariy bilimlarni amaliy mashg‘ulotlar orqali mustahkamlaydilar.
                  Shuningdek, zamonaviy laboratoriyalar, loyihaviy ishlar va IT startaplar orqali talabalarga amaliy tajriba beriladi.
              </p>
              <div>
                  <a href="{{route('welcome')}}" class="btn btn-outline-success mb-3">Batafsil o‘qish</a>
              </div>
          </div>

          <div class="col-md-4">
              <div class="vc-message text-center">
                  <img src="/assets/images/teachers/{{$Head->image_path}}" alt="Kafedra mudiri">
                  <div class="vc-details">
                      <p class="vc-name">{{$Head->name}}</p>
                      <p class="vc-designation">Kompyuter fanlari va muhandisligi kafedrasi mudiri</p>
                      <p>
                          “ISFT Samarqand filialining Kompyuter fanlari va muhandisligi kafedrasiga xush kelibsiz. Bizning maqsadimiz – zamonaviy IT sohasida yetakchi mutaxassislarni tayyorlash, ularni amaliy ko‘nikmalar bilan qurollantirish va innovatsion fikrlashni rivojlantirishdir.”
                      </p>
                      <div>
                          <a href="{{route('vc-message')}}" class="btn btn-outline-success">Batafsil ma’lumot</a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>

  @include('footer')

</body>
</html>
