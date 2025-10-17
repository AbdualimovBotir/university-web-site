<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Bosh sahifa | ISFT Samarqand filiali</title>

  <link rel="stylesheet" href="./css/general.css">
  <link rel="stylesheet" href="./css/footer.css">

  @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

  {{-- navbar --}}
  <header>
    @include('navbar')
  </header>

  <div class="container mt-4">
    <h1 class="display-5 text-center" style="color: #006400;">ISFT Samarqand filiali — Kelajak texnologiyalari maktabi</h1>

    <div class="mx-5 my-4 fs-6 p-4 rounded" style="background:#e3f9e0; box-shadow: 0 0 20px rgba(0,0,0,0.1); line-height:1.8;">
      <p><span class="lead fw-bold text-success">ISFT Samarqand filiali</span> — zamonaviy axborot texnologiyalari, dasturlash, dizayn, ta’lim va menejment yo‘nalishlarida faoliyat yurituvchi innovatsion oliy ta’lim muassasasi hisoblanadi. Bizning asosiy maqsadimiz — raqobatbardosh, ijodkor va xalqaro mehnat bozorida talab yuqori bo‘lgan mutaxassislarni tayyorlashdir.</p>

      <p>ISFT (International School of Future Technologies) tizimi xalqaro ta’lim standartlariga asoslangan bo‘lib, talabalarga nazariy bilim bilan bir qatorda amaliy ko‘nikmalarni ham beradi. Samarqand filiali 2020-yillarda tashkil etilgan bo‘lib, bugungi kunda zamonaviy kampus, laboratoriyalar, o‘quv markazlari, dizayn studiyalari va IT-lablar bilan jihozlangan.</p>

      <p>Universitetimizda quyidagi asosiy yo‘nalishlar bo‘yicha bakalavr ta’limi olib boriladi:</p>
      <ul>
        <li>💻 Axborot texnologiyalari va dasturlash</li>
        <li>🏫 Pedagogika va til ta’limi</li>
        <li>💼 Iqtisodiyot, menejment va biznes boshqaruvi</li>
        <li>🎨 Dizayn va arxitektura</li>
        <li>🔬 Texnik fanlar va muhandislik asoslari</li>
      </ul>

      <p>Har bir ta’lim yo‘nalishi xalqaro o‘quv dasturlari asosida ishlab chiqilgan bo‘lib, talabalarga amaliy mashg‘ulotlar, loyihaviy ishlar va startap tashabbuslari orqali o‘z salohiyatlarini namoyon etish imkonini beradi. ISFT Samarqand o‘z talabalarini nafaqat bilimli, balki tashabbuskor, kreativ va zamonaviy texnologiyalarni qo‘llay oladigan shaxs sifatida tayyorlaydi.</p>

      <p>Universitetimiz o‘qituvchilari — xalqaro tajribaga ega, fan doktori, professor va amaliy soha mutaxassislaridan iborat. Shuningdek, ISFT dunyoning turli universitetlari hamda IT kompaniyalari bilan hamkorlik qilib, talabalar uchun stajirovka, onlayn kurslar va xalqaro almashinuv dasturlarini taqdim etadi.</p>

      <p>ISFT Samarqand talabalari uchun yaratilgan sharoitlar:
      <ul>
        <li>🧠 Zamonaviy o‘quv dasturlari va modulli ta’lim tizimi</li>
        <li>💡 IT-laboratoriyalar, dizayn markazlari va til xonalar</li>
        <li>🌍 Xalqaro sertifikatlar olish imkoniyati</li>
        <li>🤝 Mahalliy va xorijiy kompaniyalar bilan hamkorlik</li>
        <li>🎓 Ishga joylashish va startaplar uchun qo‘llab-quvvatlash dasturi</li>
      </ul>
      </p>

      <p>Bizning shiorimiz:  
        <span class="fw-bold text-success">"O‘rgan. Yarat. Ilhomlantir."</span>  
        ISFT Samarqand — bu nafaqat ta’lim, balki kelajakni yaratish maydoni.  
        <br><br>
        <strong>ISFT Samarqand filiali</strong> sizni bilim, innovatsiya va raqamli tafakkur olamiga chorlaydi.
      </p>
    </div>
  </div>

  @include('footer')

</body>
</html>
