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
        .hall-picture {
            width: 100%;
            height: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .provost-info img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            margin-top: 0.5rem;
            margin-left: 0.5rem;
        }
        .c-card {
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: #f8f9fa;
            border-radius: 10px;
        }
        p {
            text-align: justify;
            line-height: 1.7;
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
    
    <div class="container my-5">
        <h1 class="text-center mb-4 fw-bold" style="color: #006400;">{{ $hall->hall_name }}</h1>
     
        <div class="row">
            <div class="col-md-8">
                <img src="{{ asset('assets/images/halls/' . $hall->image_path) }}" 
                     class="hall-picture border border-success border-2" 
                     alt="Yotoqxona rasmi">

                <p>
                    <strong>{{ $hall->hall_name }}</strong> — ISFT Samarqand filialining eng faol va talabalarga qulay yotoqxonasidir. 
                    Bu yerda talabalar nafaqat yashash, balki o‘qish va shaxsiy rivojlanish uchun barcha zarur sharoitlarga ega. 
                    Yotoqxonada toza va xavfsiz muhit, bepul Wi-Fi, o‘quv xonasi, kutubxona, dam olish joylari hamda sport uchun maydonchalar mavjud.
                </p>

                <p>
                    Talabalar turli ijtimoiy va madaniy tadbirlarda faol ishtirok etadilar. 
                    Yotoqxona hududida “Student Club Room” faoliyat yuritadi, unda talabalar ingliz tili amaliyoti, IT loyihalar va ijtimoiy tashabbuslarda qatnashadilar.
                </p>

                <p>
                    Har yili o‘tkaziladigan “Yil talabasi” va “Eng namunali xona” tanlovlari orqali talabalar faoliyatlari rag‘batlantiriladi. 
                    Shuningdek, yotoqxona hovlisida kichik bog‘ va dam olish maskani mavjud bo‘lib, bu joy talabalar uchun ilhom manbaiga aylangan.
                </p>
            </div>

            {{-- === Provost va yordamchilar === --}}
            <div class="col-md-4">
                <div class="provost-info">
                    <div class="card c-card border border-success border-2">
                        <img src="{{ asset('assets/images/teachers/' . $hall->provost->image_path) }}" 
                             class="card-img-top" alt="Provost rasmi">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #006400;">{{ $hall->provost->name }}</h5>
                            <p class="card-text">Yotoqxona mudiri</p>
                            <p class="card-text">Tel: {{ $hall->provost->phone }}</p>
                            <p class="card-text">Email: {{ $hall->provost->email }}</p>
                        </div>
                    </div>

                    <div class="card c-card mt-3 border border-success border-2">
                        <img src="{{ asset('assets/images/teachers/' . $hall->assistantProvost1->image_path) }}" 
                             class="card-img-top" alt="Yordamchi provost">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #006400;">{{ $hall->assistantProvost1->name }}</h5>
                            <p class="card-text">Yordamchi provost</p>
                            <p class="card-text">Tel: {{ $hall->assistantProvost1->phone }}</p>
                            <p class="card-text">Email: {{ $hall->assistantProvost1->email }}</p>
                        </div>
                    </div>

                    <div class="card c-card mt-3 border border-success border-2">
                        <img src="{{ asset('assets/images/teachers/' . $hall->assistantProvost2->image_path) }}" 
                             class="card-img-top" alt="Yordamchi provost">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #006400;">{{ $hall->assistantProvost2->name }}</h5>
                            <p class="card-text">Yordamchi provost</p>
                            <p class="card-text">Tel: {{ $hall->assistantProvost2->phone }}</p>
                            <p class="card-text">Email: {{ $hall->assistantProvost2->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('footer')
</body>
</html>
