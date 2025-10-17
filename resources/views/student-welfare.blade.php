<!DOCTYPE html>
<html lang="{{ app()->getLocale() ?? 'uz' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ISFT Samarqand — {{ __('welfare.title') ?? 'Talabalar Farovonligi Markazi' }}</title>
  <meta name="theme-color" content="#b91c2e" />

  <!-- Fonts (Poppins) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* === ISFT BRAND TOKENS (Medical: Red + Gold) === */
    :root{
      --isft-red-primary:#b91c2e;
      --isft-red-dark:#6b0000;
      --isft-gold:#ffd700;
      --isft-text:#1b1b1b;
      --isft-muted:#6b7280;
      --card:#ffffff;
      --bg:linear-gradient(180deg,#fff9f4 0%,#fff5ec 28%,#fff 100%);
      --shadow-lg:0 18px 50px rgba(107,0,0,.18);
      --shadow-md:0 12px 32px rgba(107,0,0,.12);
      --r-xl:24px; --r-lg:18px;
      --tr:all .35s ease;
    }

    html{scroll-behavior:smooth}
    @media (prefers-reduced-motion: reduce){ html{scroll-behavior:auto} }

    body{
      font-family:"Poppins",system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
      background:var(--bg); color:var(--isft-text); overflow-x:hidden;
    }

    /* Modal backdrop blur (medical) */
    .modal-backdrop.show{ backdrop-filter: blur(6px) saturate(110%); background: rgba(76,0,0,.25); }

    /* ===== Page Shell ===== */
    .page-wrap{ max-width:1200px; margin:3rem auto 4rem; padding:0 1rem; }
    .main{
      background:var(--card); border-radius:var(--r-xl); padding:2.25rem;
      box-shadow:var(--shadow-lg); position:relative; overflow:hidden;
    }
    .main:before{
      content:""; position:absolute; inset:-2px; border-radius:calc(var(--r-xl) + 2px);
      padding:2px; background:linear-gradient(135deg, rgba(255,215,0,.95), rgba(185,28,46,.95));
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor; mask-composite: exclude; pointer-events:none;
    }

    /* Header */
    .title{
      font-weight:800; color:var(--isft-red-dark); display:flex; align-items:center; gap:.75rem;
    }
    .title i{ color:var(--isft-gold); filter:drop-shadow(0 3px 6px rgba(255,215,0,.35)); }
    .subtitle{ color:var(--isft-muted); margin:.25rem 0 1.75rem; }

    /* === Chef (manager) card — medical palette === */
    .chef-card{
      display:grid; grid-template-columns:minmax(240px,300px) 1fr minmax(140px,180px);
      gap:2rem; align-items:center;
      background:linear-gradient(145deg,#ffffff 0%, #fff6ee 100%);
      border-radius:var(--r-lg); padding:1.6rem; box-shadow:var(--shadow-md);
      margin-bottom:2.2rem; animation:floatUp .5s ease both;
    }
    @media (max-width: 992px){ .chef-card{ grid-template-columns:1fr; text-align:center } }

    .chef-photo{
      border-radius:16px; background:linear-gradient(145deg,#fff2e3,#ffe9cf);
      padding:6px; border:1px solid rgba(185,28,46,.15); box-shadow:0 10px 30px rgba(185,28,46,.18);
      max-width:320px; margin-inline:auto;
    }
    .chef-photo img{
      width:100%; border-radius:12px; display:block; aspect-ratio:3/4; object-fit:cover; object-position:center;
      filter:contrast(103%) saturate(108%); transition: transform .4s ease, filter .4s ease;
    }
    @supports not (aspect-ratio: 1/1){ .chef-photo img{ height:420px } }
    .chef-photo img:hover{ transform:scale(1.02); filter:contrast(110%) saturate(115%); }

    .chef-info h4{ font-size:1.6rem; font-weight:800; color:var(--isft-red-dark); margin-bottom:.35rem; }
    .chef-info p{ margin:.35rem 0; color:#2a2a2a; }
    .chef-info a{ color:var(--isft-red-primary); font-weight:600; text-decoration:none; }
    .chef-info a:hover{ color:var(--isft-red-dark); }

    .pdf-trigger{text-align:center;}
    .pdf-icon{
      font-size:82px; line-height:1; color:var(--isft-red-primary); background:#fff3e0;
      border-radius:18px; padding:18px 24px; display:inline-block; cursor:pointer; transition:var(--tr);
      box-shadow:0 10px 26px rgba(185,28,46,.18);
    }
    .pdf-icon:hover{
      color:#fff; background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      transform:translateY(-6px) scale(1.04); box-shadow:0 16px 40px rgba(185,28,46,.28);
    }
    .pdf-caption{ margin-top:10px; font-weight:700; color:var(--isft-red-primary) }

    /* === Info box === */
    .info-section{
      background:linear-gradient(180deg,#fff7ea 0%, #fffdf7 100%);
      border-radius:var(--r-lg); padding:1.5rem 1.75rem; border:1px solid rgba(185,28,46,.08);
      box-shadow:0 8px 20px rgba(107,0,0,.06); margin-bottom:2.2rem; line-height:1.8; animation:floatUp .5s ease both;
    }

    /* === Section title === */
    .section-title{
      text-align:center; margin:2.6rem 0 1.4rem; position:relative; color:var(--isft-red-dark); font-weight:800;
    }
    .section-title::after{
      content:""; display:block; width:110px; height:4px; margin:10px auto 0; border-radius:4px;
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
    }

    /* === Gallery === */
    .gallery{
      display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:1.5rem; margin-bottom:2.6rem;
    }
    .gallery img{
      width:100%; height:250px; object-fit:cover; border-radius:14px;
      box-shadow:0 10px 26px rgba(107,0,0,.12); transition:all .45s ease;
      filter:contrast(108%) saturate(110%);
    }
    .gallery img:hover{ transform:scale(1.05); filter:brightness(1.1); }

    /* === Menu table === */
    .menu-table{ background:#fff; border-radius:14px; box-shadow:0 10px 26px rgba(107,0,0,.12); overflow:hidden; }
    .menu-table thead{ background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary)); color:#1b1b1b; }
    .menu-table th, .menu-table td{ padding:1rem; text-align:center; }

    /* === Split image text blocks === */
    .image-section{
      display:flex; align-items:center; justify-content:space-between; gap:2rem; margin-bottom:2.6rem; flex-wrap:wrap;
    }
    .image-section img{
      width:100%; max-width:560px; height:320px; border-radius:14px; object-fit:cover;
      box-shadow:0 10px 26px rgba(107,0,0,.12); transition:.35s; filter:contrast(108%) brightness(1.05);
    }
    .image-section img:hover{ transform:scale(1.03); filter:brightness(1.14); }
    .image-section p{ flex:1; min-width:250px; line-height:1.8; text-align:justify; }

    /* Footer links */
    footer a{ color:inherit!important; text-decoration:none!important; transition:.3s; }
    footer a:hover{ color:var(--isft-gold)!important; text-decoration:underline!important; }

    /* ===== Modern PDF Modal (toolbar + guard + fallback) ===== */
    .modal.fade.pdf .modal-dialog{ max-width:95vw; width:95vw; }
    @media (min-width:1400px){ .modal.fade.pdf .modal-dialog{ max-width:1200px; } }
    .pdf .modal-content{ border:none; border-radius:18px; overflow:hidden; box-shadow:0 24px 60px rgba(76,0,0,.25); }
    .pdf-toolbar{
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      padding:.75rem 1rem; display:flex; align-items:center; justify-content:space-between; gap:.5rem;
    }
    .pdf-title{ font-weight:800; color:#1b1b1b; margin:0; }
    .pdf-actions .btn{ border:none; font-weight:600; background:rgba(255,255,255,.88); }
    .pdf-actions .btn:hover{ background:#fff; transform:translateY(-1px); box-shadow:0 6px 16px rgba(0,0,0,.08); }
    .pdf-wrap{ position:relative; background:#000; min-height:70vh; }
    .pdf-skeleton{
      position:absolute; inset:0; display:grid; place-items:center;
      background: repeating-linear-gradient(90deg, #1a1a1a, #1a1a1a 8px, #111 8px, #111 16px);
      color:#aaa; font-weight:600; letter-spacing:.03em;
    }
    .pdf-iframe{ width:100%; height:80vh; border:none; display:none; background:#fff; }
    .pdf-fallback{ display:none; position:absolute; inset:0; padding:1rem; background:#111; color:#eee; }
    .pdf-fallback .card{ background:#1a1a1a; border:1px solid rgba(255,215,0,.25); color:#eee; }

    /* Animations */
    @keyframes floatUp{ from{transform:translateY(6px);opacity:0} to{transform:translateY(0);opacity:1} }
  </style>
</head>
<body>
  {{-- Navbar --}}
  <header>@include('navbar')</header>

  <main class="page-wrap">
    <div class="main" id="main-content" role="main">
      <h1 class="title"><i class="bi bi-cup-hot-fill"></i>{{ __('welfare.title') ?? 'Talabalar Farovonligi Markazi' }}</h1>
      <p class="subtitle">{{ __('welfare.subtitle') ?? 'Oshxona, sahna va sport maydonchasi haqida maʼlumot' }}</p>

      <!-- === Chef (manager) === -->
      <section class="chef-card" aria-labelledby="chef-heading">
        <h2 id="chef-heading" class="visually-hidden">{{ __('welfare.chef.section_title') ?? 'Oshpaz haqida' }}</h2>

        <div class="chef-photo">
          <img src="{{ asset('assets/images/extras/3x4.jpg') }}" alt="{{ __('welfare.chef.name') ?? 'Bosh oshpaz' }}" loading="lazy" decoding="async">
        </div>

        <div class="chef-info">
          <h4>{{ __('welfare.chef.name') ?? 'John Doe' }}</h4>
          <p><strong>{{ __('welfare.chef.role_title') ?? 'Lavozimi:' }}</strong> {{ __('welfare.chef.role') ?? 'Bosh oshpaz' }}</p>
          <p><strong>{{ __('welfare.chef.exp_title') ?? 'Ish tajribasi:' }}</strong> {{ __('welfare.chef.exp') ?? '15 yil' }}</p>
          <p><strong>{{ __('welfare.chef.hours_title') ?? 'Ish vaqti:' }}</strong> {{ __('welfare.chef.hours') ?? 'Dushanba–Juma, 08:00–18:00' }}</p>
          <p><strong>{{ __('welfare.chef.phone_title') ?? 'Telefon:' }}</strong> <a href="tel:+998901234567">{{ __('welfare.chef.phone') ?? '+998 90 123 45 67' }}</a></p>
          <p><strong>{{ __('welfare.chef.email_title') ?? 'Email:' }}</strong> <a href="mailto:cafe@isft.uz">{{ __('welfare.chef.email') ?? 'cafe@isft.uz' }}</a></p>
        </div>

        <div class="pdf-trigger">
          <button class="pdf-icon"
                  data-bs-toggle="modal"
                  data-bs-target="#rulesModal"
                  data-pdf="{{ asset('assets/pdf/oshxona_tartib_qoidalari.pdf') }}"
                  aria-label="{{ __('welfare.rules.caption') ?? 'Oshxona ichki tartib-qoidalari' }}"
                  type="button">
            <i class="bi bi-file-earmark-pdf-fill"></i>
          </button>
          <p class="pdf-caption">{{ __('welfare.rules.caption') ?? 'Oshxona ichki tartib-qoidalari' }}</p>
        </div>
      </section>

      <!-- === Info === -->
      <div class="info-section">
        {!! __('welfare.about_html') ?? '<p><strong>ISFT Samarqand filiali markaziy oshxonasi</strong> — talabalar, o‘qituvchilar va xodimlar uchun mo‘ljallangan qulay joy. Oshxonada milliy va yevropa taomlari, sog‘lom ovqatlanish uchun maxsus menyu taqdim etiladi. Taomlar sifatli, arzon va gigiyenik sharoitda tayyorlanadi.</p>' !!}
      </div>

      <!-- === Gallery === -->
      <h3 class="section-title"><i class="bi bi-images me-2"></i>{{ __('welfare.gallery_title') ?? 'Oshxona manzaralari' }}</h3>
      <div class="gallery">
        <img src="{{ asset('assets/images/extras/cafe1.jpg') }}" alt="Oshxona 1">
        <img src="{{ asset('assets/images/extras/cafe2.jpg') }}" alt="Oshxona 2">
        <img src="{{ asset('assets/images/extras/cafe3.jpg') }}" alt="Oshxona 3">
        <img src="{{ asset('assets/images/extras/cafe4.jpg') }}" alt="Oshxona 4">
      </div>

      <!-- === Weekly Menu === -->
      <h3 class="section-title"><i class="bi bi-egg-fried me-2"></i>{{ __('welfare.menu_title') ?? 'Taomnoma (haftalik menyu)' }}</h3>
      <div class="table-responsive">
        <table class="table table-bordered menu-table align-middle text-center">
          <thead>
            <tr>
              <th>{{ __('welfare.menu.day') ?? 'Kun' }}</th>
              <th>{{ __('welfare.menu.breakfast') ?? 'Nonushta' }}</th>
              <th>{{ __('welfare.menu.lunch') ?? 'Tushlik' }}</th>
              <th>{{ __('welfare.menu.dinner') ?? 'Kechki ovqat' }}</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>{{ __('welfare.days.mon') ?? 'Dushanba' }}</td><td>Omelet, non, choy</td><td>Palov, salat, kompot</td><td>Qovurma lag‘mon, salat</td></tr>
            <tr><td>{{ __('welfare.days.tue') ?? 'Seshanba' }}</td><td>Bo‘tqa, non, choy</td><td>Go‘shtli sho‘rva, pyure</td><td>Manti, salat, choy</td></tr>
            <tr><td>{{ __('welfare.days.wed') ?? 'Chorshanba' }}</td><td>Tuxum, non, sutli choy</td><td>Baliq, sabzavot salati</td><td>Makaron, go‘sht sousi</td></tr>
            <tr><td>{{ __('welfare.days.thu') ?? 'Payshanba' }}</td><td>Smetanali bo‘tqa, non</td><td>Dimlama, salat, kompot</td><td>Lag‘mon, choy</td></tr>
            <tr><td>{{ __('welfare.days.fri') ?? 'Juma' }}</td><td>Non, asal, choy</td><td>Palov, salat, sharbat</td><td>Shashlik, lavash, choy</td></tr>
          </tbody>
        </table>
      </div>

      <!-- === Stage === -->
      <h3 class="section-title"><i class="bi bi-music-note-beamed me-2"></i>{{ __('welfare.stage_title') ?? 'Sahna' }}</h3>
      <div class="image-section">
        <img src="{{ asset('assets/images/extras/stage1.jpg') }}" alt="Sahna manzarasi">
        <p>{!! __('welfare.stage_html') ?? '<strong>ISFT Samarqand filialining ochiq sahnasi</strong> — ijodiy chiqishlar, konsertlar, teatr va musiqiy tadbirlar uchun yaratilgan zamonaviy maydon. Sifatli yoritish va ovoz tizimlari bilan jihozlangan.' !!}</p>
      </div>

      <!-- === Football field === -->
      <h3 class="section-title"><i class="bi bi-trophy-fill me-2"></i>{{ __('welfare.field_title') ?? 'Futbol maydoni' }}</h3>
      <div class="image-section">
        <p>{!! __('welfare.field_html') ?? '<strong>Futbol maydoni</strong> — talabalarning sog‘lom turmush tarzi, sport musobaqalari va jamoaviy mashg‘ulotlar uchun xizmat qiladi. Sun’iy qoplama va kechki yoritish tizimi mavjud.' !!}</p>
        <img src="{{ asset('assets/images/extras/field.jpg') }}" alt="Futbol maydoni">
      </div>
    </div>
  </main>

  {{-- Footer --}}
  @include('footer')

  <!-- ==== MODERN PDF MODAL (medical style) ==== -->
  <div class="modal fade pdf" id="rulesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="pdf-toolbar">
          <h5 class="pdf-title m-0">
            <i class="bi bi-file-earmark-richtext me-2"></i>{{ __('welfare.rules.caption') ?? 'Oshxona ichki tartib-qoidalari' }}
          </h5>
          <div class="pdf-actions d-flex gap-2">
            <a id="pdfOpenTab" href="#" target="_blank" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('welfare.rules.open') ?? 'Yangi oynada ochish' }}
            </a>
            <a id="pdfDownload" href="#" download class="btn btn-sm btn-outline-dark">
              <i class="bi bi-download me-1"></i> {{ __('welfare.rules.download') ?? 'Yuklab olish' }}
            </a>
            <button id="pdfPrint" class="btn btn-sm btn-outline-dark" type="button">
              <i class="bi bi-printer me-1"></i> {{ __('welfare.rules.print') ?? 'Chop etish' }}
            </button>
            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal" aria-label="{{ __('general.close') ?? 'Yopish' }}">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <div class="pdf-wrap">
          <!-- Loading skeleton -->
          <div class="pdf-skeleton" id="pdfSkeleton"><span>{{ __('welfare.rules.loading') ?? 'PDF yuklanmoqda…' }}</span></div>

          <!-- Fallback (iframe bloklansa) -->
          <div class="pdf-fallback" id="pdfFallback" aria-live="polite">
            <div class="card h-100">
              <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-shield-lock fs-1 mb-3 text-warning"></i>
                <h5 class="fw-bold mb-2">{{ __('welfare.rules.blocked_title') ?? 'Brauzer PDF ko‘rishni blokladi' }}</h5>
                <p class="mb-3">{{ __('welfare.rules.blocked_hint') ?? 'Yuqoridagi tugmalar orqali hujjatni oching yoki yuklab oling.' }}</p>
                <div>
                  <a id="fallbackOpen" href="#" target="_blank" class="btn btn-warning me-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('welfare.rules.open') ?? 'Yangi oynada ochish' }}
                  </a>
                  <a id="fallbackDownload" href="#" download class="btn btn-outline-warning">
                    <i class="bi bi-download me-1"></i> {{ __('welfare.rules.download') ?? 'Yuklab olish' }}
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Iframe viewer -->
          <iframe id="pdfIFrame" class="pdf-iframe" title="{{ __('welfare.rules.caption') ?? 'Oshxona qoidalari' }}"></iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- PDF Modal Logic (guard + fallback) -->
  <script>
    (function(){
      const modalEl   = document.getElementById('rulesModal');
      const iframe    = document.getElementById('pdfIFrame');
      const skeleton  = document.getElementById('pdfSkeleton');
      const fallback  = document.getElementById('pdfFallback');
      const openBtn   = document.getElementById('pdfOpenTab');
      const dlBtn     = document.getElementById('pdfDownload');
      const printBtn  = document.getElementById('pdfPrint');
      const fbOpen    = document.getElementById('fallbackOpen');
      const fbDl      = document.getElementById('fallbackDownload');

      modalEl.addEventListener('show.bs.modal', (e) => {
        if (modalEl._pdfGuard) clearTimeout(modalEl._pdfGuard);

        const src = e.relatedTarget?.getAttribute('data-pdf') || "{{ asset('assets/pdf/oshxona_tartib_qoidalari.pdf') }}";

        openBtn.href = src; dlBtn.href = src; fbOpen.href = src; fbDl.href = src;

        skeleton.style.display = 'grid';
        fallback.style.display = 'none';
        iframe.style.display   = 'none';
        iframe.removeAttribute('src');

        // Slight delay to paint skeleton first
        setTimeout(() => { iframe.src = src + '#view=FitH'; }, 110);

        // Guard: if viewer is blocked -> show fallback
        modalEl._pdfGuard = setTimeout(() => {
          if (iframe.style.display !== 'block') {
            skeleton.style.display = 'none';
            fallback.style.display = 'block';
          }
        }, 5000);
      });

      iframe.addEventListener('load', () => {
        skeleton.style.display = 'none';
        try { iframe.style.display = 'block'; }
        catch { fallback.style.display = 'block'; }
        if (modalEl._pdfGuard) clearTimeout(modalEl._pdfGuard);
      });

      printBtn.addEventListener('click', (ev) => {
        ev.preventDefault();
        const url = openBtn.href;
        const w = window.open(url, '_blank', 'noopener,noreferrer');
        if (!w) return;
        setTimeout(() => { try { w.print(); } catch(e){} }, 800);
      });

      modalEl.addEventListener('hidden.bs.modal', () => {
        iframe.removeAttribute('src');
        iframe.style.display = 'none';
        skeleton.style.display = 'grid';
        if (modalEl._pdfGuard) clearTimeout(modalEl._pdfGuard);
      });
    })();
  </script>
</body>
</html>
