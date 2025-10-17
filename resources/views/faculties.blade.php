<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fakultetlar | ISFT Samarqand filiali</title>

	<link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="./css/faculties.css">
	<link rel="stylesheet" href="./css/footer.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

    {{-- navbar --}}
    <header>
        @include('navbar')
    </header>

    {{-- === Qurilish muhandisligi fakulteti === --}}
    <section class="container mt-4 mb-4">
        <div class="row welcome-section">
            <div class="col-md-8">
                <h2 class="faculty-name">Qurilish muhandisligi fakulteti</h2>
                <p>
                    ISFT Samarqand filiali tarkibidagi Qurilish muhandisligi fakulteti bakalavr va magistratura yo‘nalishlarida zamonaviy ta’lim va ilmiy tadqiqotlarni olib boradi.
                    Fakultet o‘zining yuksak o‘quv sifati, amaliy loyihalar va innovatsion yondashuvi bilan tanilgan.
                    Fakultetda hozirda quyidagi bo‘limlar faoliyat yuritadi:
                    Qurilish muhandisligi, Arxitektura, Shaharsozlik va Qurilish boshqaruvi.
                    Talabalar nazariy bilim bilan bir qatorda loyihalash va amaliy qurilish jarayonlarida bevosita ishtirok etish imkoniyatiga ega.
                    Fakultetda yetuk mutaxassislar, ilmiy darajali o‘qituvchilar va amaliyotchi muhandislar dars beradi.
                </p>
                <hr>
                <h5 class="names">Bo‘limlar</h5>
                <ul class="list-unstyled departments">
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Qurilish muhandisligi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Shaharsozlik va hududiy rejalashtirish kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Qurilish boshqaruvi va texnologiyasi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Arxitektura kafedrasi</a></li>
                </ul>
                <hr>
                <h5 class="names">Aloqa ma’lumotlari</h5>
                <p class="card-text mb-1">{{$ceDean->name}}</p>
                <p class="card-text mb-1">Qurilish muhandisligi fakulteti dekani</p>
                <p class="card-text mb-1">Email: <a href="#">{{$ceDean->email}}</a></p>
                <p class="card-text mb-1">Telefon: +{{$ceDean->phone}}</p>
                <p class="card-text mb-1">Faks: +{{$ceDean->fax}}</p>
            </div>
            <div class="col-md-4 mt-3">
                <div class="message">
                    <img src="/assets/images/teachers/{{$ceDean->image_path}}" alt="">
                    <div class="details">
                        <p class="names">{{$ceDean->name}}</p>
                        <p class="designation">Qurilish muhandisligi fakulteti dekani</p>
                        <p>
                            “Qurilish muhandisligi fakulteti sahifasiga xush kelibsiz!
                            Bizning maqsadimiz – zamonaviy, ijodkor va raqobatbardosh muhandislarni tayyorlash.”
                        </p>
                        <div>
                            <a href="./message" class="btn btn-outline-success">Batafsil o‘qish</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Elektr va elektron muhandisligi fakulteti === --}}
    <section class="container mt-4 mb-4">
        <div class="row welcome-section">
            <div class="col-md-8">
                <h2 class="faculty-name">Elektr va elektron muhandisligi fakulteti</h2>
                <p>
                    Elektr va elektron muhandisligi fakulteti ISFT Samarqand filialining eng ilg‘or fakultetlaridan biri bo‘lib,
                    zamonaviy texnologiyalar, dasturlash va raqamli tizimlar bo‘yicha ta’lim beradi.
                    Talabalar amaliy mashg‘ulotlar, laboratoriyalar va ilmiy loyihalarda qatnashish orqali o‘z bilimlarini mustahkamlaydi.
                    Fakultetda yuqori malakali professor-o‘qituvchilar faoliyat yuritadi.
                    Ular zamonaviy texnik sohalarda yetakchi tajribaga ega va xalqaro tajribalarni o‘quv jarayoniga tatbiq etishmoqda.
                </p>
                <hr>
                <h5 class="names">Bo‘limlar</h5>
                <ul class="list-unstyled departments">
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Elektr muhandisligi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Kompyuter injiniringi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Elektronika va aloqa muhandisligi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Biotibbiyot muhandisligi kafedrasi</a></li>
                </ul>
                <hr>
                <h5 class="names">Aloqa ma’lumotlari</h5>
                <p class="card-text mb-1">{{$eeeDean->name}}</p>
                <p class="card-text mb-1">Elektr va elektron muhandisligi fakulteti dekani</p>
                <p class="card-text mb-1">Email: <a href="#">{{$eeeDean->email}}</a></p>
                <p class="card-text mb-1">Telefon: +{{$eeeDean->phone}}</p>
                <p class="card-text mb-1">Faks: +{{$eeeDean->fax}}</p>
            </div>
            <div class="col-md-4 mt-3">
                <div class="message">
                    <img src="/assets/images/teachers/{{$eeeDean->image_path}}" alt="" class="circle">
                    <div class="details">
                        <p class="names">{{$eeeDean->name}}</p>
                        <p class="designation">Elektr va elektron muhandisligi dekani</p>
                        <p>
                            “ISFT Samarqand filiali Elektr va elektron muhandisligi fakultetiga xush kelibsiz!
                            Bizning fakultet zamonaviy texnologiyalar va innovatsiyalar markazidir.”
                        </p>
                        <div>
                            <a href="./message" class="btn btn-outline-success">Batafsil o‘qish</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Mexanika muhandisligi fakulteti === --}}
    <section class="container mt-4 mb-4">
        <div class="row welcome-section">
            <div class="col-md-8">
                <h2 class="faculty-name">Mexanika muhandisligi fakulteti</h2>
                <p>
                    Mexanika muhandisligi fakulteti ISFT Samarqand filialining eng faol va istiqbolli bo‘limlaridan biridir.
                    Fakultetda mashinasozlik, energetika, avtomatlashtirish va ishlab chiqarish menejmenti yo‘nalishlarida mutaxassislar tayyorlanadi.
                    O‘quv jarayonida amaliy mashg‘ulotlar, ishlab chiqarish bilan hamkorlikdagi loyihalar va innovatsion yondashuv asosiy o‘rinda turadi.
                    Fakultet bitiruvchilari sanoat, transport, energetika va texnologik tizimlar sohasida faoliyat yuritishadi.
                </p>
                <hr>
                <h5 class="names">Bo‘limlar</h5>
                <ul class="list-unstyled departments">
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Mexanika muhandisligi kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Sanoat injiniringi va boshqaruv kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Energetika kafedrasi</a></li>
                    <li><a href="#" class="department-name"><i class="bi bi-book"></i> Kimyo-texnologiya kafedrasi</a></li>
                </ul>
                <hr>
                <h5 class="names">Aloqa ma’lumotlari</h5>
                <p class="card-text mb-1">{{$meDean->name}}</p>
                <p class="card-text mb-1">Mexanika muhandisligi fakulteti dekani</p>
                <p class="card-text mb-1">Email: <a href="mailto:{{$meDean['email']}}">{{$meDean['email']}}</a></p>
                <p class="card-text mb-1">Telefon: +{{$meDean->phone}}</p>
                <p class="card-text mb-1">Faks: +{{$meDean->fax}}</p>
            </div>
            <div class="col-md-4 mt-3">
                <div class="message">
                    <img src="/assets/images/teachers/{{$meDean->image_path}}" alt="">
                    <div class="details">
                        <p class="names">{{$meDean->name}}</p>
                        <p class="designation">Mexanika muhandisligi dekani</p>
                        <p>
                            “Mexanika muhandisligi fakulteti — texnika va innovatsiyalar markazi.
                            Bizning maqsadimiz – zamonaviy muhandislarni yetishtirish.”
                        </p>
                        <div>
                            <a href="./message" class="btn btn-outline-success">Batafsil o‘qish</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('footer')

</body>
</html>
