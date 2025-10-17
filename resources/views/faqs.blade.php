<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tez-tez so‘raladigan savollar | ISFT Samarqand filiali</title>

    <link rel="stylesheet" href="./css/faqs.css">
    <link rel="stylesheet" href="./css/general.css">
    <link rel="stylesheet" href="./css/footer.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

    {{-- === Navbar === --}}
    <header>
        @include('navbar')
    </header>

    <div class="container mt-4 mb-5">
        <h3 class="display-5 text-center fw-bold" style="color: #006400;">Tez-tez so‘raladigan savollar</h3>
        
        <div class="row">
            {{-- === Umumiy savollar === --}}
            <div class="faq-section mt-4">
                <h2>Umumiy ma’lumotlar</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h3>Ish vaqtingiz qanday?</h3>
                        <p>Bizning ofis dushanbadan jumagacha soat 09:00 dan 17:00 gacha ishlaydi.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Kampusda to‘xtash joyi (avtoturargoh) bormi?</h3>
                        <p>Ha, filial hududida bir nechta avtoturargohlar mavjud.</p>
                    </div>
                </div>
            </div>

            {{-- === Bakalavr bo‘limi === --}}
            <div class="faq-section">
                <h2>Bakalavr yo‘nalishlari</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h3>Bakalavr dasturlariga qanday qilib ariza topshira olaman?</h3>
                        <p>Ariza topshirish jarayoni ISFT Samarqand filiali rasmiy saytida onlayn tarzda amalga oshiriladi.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Bakalavr dasturlariga qabul talablari qanday?</h3>
                        <p>Qabul talablari yo‘nalishga qarab farq qiladi. Batafsil ma’lumotni rasmiy veb-saytdan bilib olishingiz mumkin.</p>
                    </div>
                </div>
            </div>

            {{-- === Magistratura bo‘limi === --}}
            <div class="faq-section">
                <h2>Magistratura</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h3>Magistratura talabalari uchun grantlar mavjudmi?</h3>
                        <p>Ha, o‘qishdagi yutuqlar va ijtimoiy holatga qarab grant va stipendiyalar mavjud.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Magistratura uchun yotoqxona olish tartibi qanday?</h3>
                        <p>Yotoqxona uchun ariza topshirish filialning yotoqxona portali orqali amalga oshiriladi.</p>
                    </div>
                </div>
            </div>

            {{-- === Sertifikat va hujjatlar === --}}
            <div class="faq-section">
                <h2>Sertifikat va hujjatlar bilan bog‘liq</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h3>Rasmiy transkriptni qanday olish mumkin?</h3>
                        <p>Rasmiy transkriptni o‘quv ishlari bo‘limi orqali so‘rab olishingiz mumkin.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Diplomning dublikat nusxasini qanday olish mumkin?</h3>
                        <p>Dublikat diplom olish uchun filial veb-saytida joylashgan so‘rov formasini to‘ldiring.</p>
                    </div>
                </div>
            </div>

            {{-- === Kutubxona bilan bog‘liq === --}}
            <div class="faq-section">
                <h2>Kutubxona xizmatlari</h2>
                <div class="faq-list">
                    <div class="faq-item">
                        <h3>Kutubxona ish vaqti qanday?</h3>
                        <p>Kutubxona dushanbadan jumagacha 08:00 dan 22:00 gacha, shanba va yakshanba kunlari 10:00 dan 18:00 gacha ochiq.</p>
                    </div>
                    <div class="faq-item">
                        <h3>Kitoblarni qanday olish mumkin?</h3>
                        <p>Kitoblarni o‘zingizning talaba guvohnomangiz orqali olishingiz mumkin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- === Footer === --}}
    @include('footer')

</body>
</html>
