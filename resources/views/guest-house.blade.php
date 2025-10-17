<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ __('dorm.title') }}</title>
  <meta name="theme-color" content="#b91c2e" />

  <!-- Fonts (Poppins) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    /* === ISFT BRAND TOKENS (Medical style: Red + Gold) === */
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

    /* Backdrop blur for modals */
    .modal-backdrop.show{
      backdrop-filter: blur(6px) saturate(110%);
      background: rgba(76,0,0,.25);
    }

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

    /* ===== Manager Card ===== */
    .manager-card{
      display:grid; grid-template-columns:minmax(240px,300px) 1fr minmax(140px,180px);
      gap:2rem; align-items:center;
      background:linear-gradient(145deg,#ffffff 0%, #fff6ee 100%);
      border-radius:var(--r-lg);
      padding:1.5rem; box-shadow:var(--shadow-md); margin-bottom:2rem;
      animation:floatUp .5s ease both;
    }
    @media (max-width: 992px){ .manager-card{ grid-template-columns:1fr; text-align:center } }

    .manager-photo{
      border-radius:16px; background:linear-gradient(145deg,#fff2e3,#ffe9cf);
      padding:6px; border:1px solid rgba(185,28,46,.15);
      box-shadow:0 10px 30px rgba(185,28,46,.18);
      max-width:320px; margin-inline:auto;
    }
    .manager-photo img{
      width:100%; border-radius:12px; display:block; aspect-ratio:3/4; object-fit:cover; object-position:center;
      filter:contrast(103%) saturate(108%); transition: transform .4s ease, filter .4s ease;
    }
    @supports not (aspect-ratio: 1/1){ .manager-photo img{ height:420px } }
    .manager-photo img:hover{ transform:scale(1.02); filter:contrast(110%) saturate(115%); }

    .manager-info h4{ font-size:1.6rem; font-weight:800; color:var(--isft-red-dark); margin-bottom:.35rem; }
    .manager-info p{ margin:.3rem 0; color:#2a2a2a; }
    .manager-info a{ color:var(--isft-red-primary); font-weight:600; text-decoration:none; }
    .manager-info a:hover{ color:var(--isft-red-dark); }

    .pdf-trigger{text-align:center;}
    .pdf-icon{
      font-size:78px; line-height:1; color:var(--isft-red-primary); background:#fff3e0;
      border-radius:18px; padding:20px 26px; display:inline-block; cursor:pointer; transition:var(--tr);
      box-shadow:0 10px 26px rgba(185,28,46,.18);
    }
    .pdf-icon:hover{
      color:#fff; background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      transform:translateY(-6px) scale(1.04); box-shadow:0 16px 40px rgba(185,28,46,.28);
    }
    .pdf-trigger p{ margin-top:10px; font-weight:700; color:var(--isft-red-primary) }

    /* Intro */
    .intro{
      background:linear-gradient(180deg,#fff7ea 0%, #fffdf7 100%);
      border-radius:var(--r-lg);
      padding:1.5rem 1.75rem; border:1px solid rgba(185,28,46,.08); text-align:center;
      box-shadow:0 8px 20px rgba(107,0,0,.06); margin-bottom:2rem;
      font-size:1.05rem;
      animation:floatUp .5s ease both;
    }

    /* Services (cards) */
    .facility{
      background: radial-gradient(600px 180px at 10% 0%, rgba(185,28,46,.08), transparent),
                  radial-gradient(600px 180px at 100% 0%, rgba(255,215,0,.14), transparent),
                  linear-gradient(135deg,#fffaf4,#fff5ea);
      padding:2rem; border-radius:20px; box-shadow:0 6px 25px rgba(107,0,0,.06);
      animation:floatUp .5s ease both;
    }
    .facility h3{
      text-align:center; margin:0 0 1.25rem; font-weight:800; color:var(--isft-red-dark);
    }
    .facility h3::after{
      content:""; display:block; width:110px; height:4px; margin:10px auto 0; border-radius:4px;
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
    }
    .service-grid{
      display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:1.5rem;
    }
    .service-item{
      background:#fff; border-radius:18px; padding:1.75rem 1.5rem; text-align:center; transition:all .35s ease;
      border:1px solid rgba(185,28,46,.08); box-shadow:0 6px 16px rgba(107,0,0,.05);
      transform:translateZ(0);
    }
    .service-item:hover{
      transform:translateY(-8px);
      border-color:var(--isft-red-primary);
      box-shadow:0 16px 32px rgba(107,0,0,.16);
      background:#fff8f1;
    }

    .icon-wrapper{
      width:76px; height:76px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      margin:0 auto 1rem; background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      color:#1b1b1b; font-size:34px; box-shadow:0 10px 22px rgba(107,0,0,.18);
      position:relative; overflow:hidden; transition:transform .35s ease;
    }
    .service-item:hover .icon-wrapper{ animation:pulse .9s ease-in-out infinite; }
    .service-item:hover .icon-wrapper i{ transform: rotate(8deg); transition: transform .35s ease; }

    .icon-wrapper::after{
      content:""; position:absolute; top:-120%; left:-120%;
      width:200%; height:200%;
      background: linear-gradient(120deg, transparent 45%, rgba(255,255,255,.45) 50%, transparent 55%);
      transform: rotate(25deg);
      transition: transform .8s ease, opacity .8s ease;
      opacity:.0;
    }
    .service-item:hover .icon-wrapper::after{
      transform: translate(40%,40%) rotate(25deg);
      opacity:1;
    }

    .service-item h4{ font-weight:700; color:var(--isft-red-dark); margin:.5rem 0 .25rem; }
    .service-item p{ color:#2a2a2a; font-size:.95rem; }

    footer a{ color:inherit!important; text-decoration:none!important; transition:.3s; }
    footer a:hover{ color:var(--isft-gold)!important; text-decoration:underline!important; }

    /* ===== Modern PDF Modal ===== */
    .modal.fade.pdf .modal-dialog{ max-width:95vw; width:95vw; }
    @media (min-width:1400px){ .modal.fade.pdf .modal-dialog{ max-width:1200px; } }
    .pdf .modal-content{ border:none; border-radius:18px; overflow:hidden; box-shadow:0 24px 60px rgba(76,0,0,.25); }
    .pdf-toolbar{
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      padding:.7rem 1rem; display:flex; align-items:center; justify-content:space-between; gap:.5rem;
    }
    .pdf-title{ font-weight:800; color:#1b1b1b; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .pdf-actions .btn{ border:none; font-weight:600; background:rgba(255,255,255,.9); }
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
    @keyframes pulse{ 0%,100%{transform:scale(1)} 50%{transform:scale(1.06)} }
  </style>
</head>
<body>
  {{-- Navbar --}}
  <header>@include('navbar')</header>

  <main class="page-wrap">
    <div class="main" id="main-content" role="main">
      <h1 class="title"><i class="bi bi-house-door-fill"></i>{{ __('dorm.title') }}</h1>
      <p class="subtitle">{{ __('dorm.subtitle') ?? '' }}</p>

      <!-- === Manager === -->
      <section class="manager-card" aria-labelledby="manager-heading">
        <h2 id="manager-heading" class="visually-hidden">{{ __('dorm.manager.section_title') ?? __('dorm.manager.name') }}</h2>

        <div class="manager-photo">
          <img src="{{ asset('assets/images/extras/3x4.jpg') }}" alt="{{ __('dorm.manager.name') }}" loading="lazy" decoding="async" />
        </div>

        <div class="manager-info">
          <h4>{{ __('dorm.manager.name') }}</h4>
          <p><strong>{{ __('dorm.manager.position_title') }}</strong> {{ __('dorm.manager.position') }}</p>
          <p><strong>{{ __('dorm.manager.hours_title') }}</strong> {{ __('dorm.manager.hours') }}</p>
          <p><strong>{{ __('dorm.manager.phone_title') }}</strong>
            <a href="tel:+998502259774" aria-label="{{ __('dorm.manager.phone_title') }}">+998 50 225 97 74</a>
          </p>
          <p><strong>{{ __('dorm.manager.email_title') }}</strong>
            <a href="mailto:dorm@isft.uz" aria-label="{{ __('dorm.manager.email_title') }}">dorm@isft.uz</a>
          </p>
        </div>

        <div class="pdf-trigger">
          <button class="pdf-icon"
                  data-bs-toggle="modal"
                  data-bs-target="#rulesModal"
                  data-pdf="{{ asset('assets/pdf/yotoqxona_qoidalari.pdf') }}"
                  aria-label="{{ __('dorm.rules_caption') }}"
                  type="button">
            <i class="bi bi-file-earmark-pdf-fill"></i>
          </button>
          <p>{{ __('dorm.rules_caption') }}</p>
        </div>
      </section>

      <!-- === Intro === -->
      <div class="intro">{!! __('dorm.intro') !!}</div>

      <!-- === Services === -->
      <section class="facility mt-4" aria-labelledby="services-heading">
        <h3 id="services-heading">{{ __('dorm.services_title') }}</h3>
        <div class="service-grid">
          @foreach(__('dorm.services') as $index => $service)
            @php
              // Agar configda icon kelgan bo‘lsa o‘shani olamiz, bo‘lmasa index bo‘yicha fallback tanlaymiz
              $fallback = match($index){
                0 => 'bi-wifi',
                1 => 'bi-shield-lock-fill',
                2 => 'bi-wrench-adjustable',
                3 => 'bi-cup-hot',
                4 => 'bi-journal-check',
                5 => 'bi-moon-stars-fill',
                6 => 'bi-brightness-high-fill',
                7 => 'bi-bag-check-fill',
                default => 'bi-house-heart-fill'
              };
              $icon = $service['icon'] ?? $fallback;
            @endphp
            <article class="service-item" aria-label="{{ $service['title'] }}">
              <div class="icon-wrapper"><i class="bi {{ $icon }}" aria-hidden="true"></i></div>
              <h4>{{ $service['title'] }}</h4>
              <p>{{ $service['desc'] }}</p>
            </article>
          @endforeach
        </div>
      </section>
    </div>
  </main>

  @include('footer')

  <!-- ==== MODERN PDF MODAL ==== -->
  <div class="modal fade pdf" id="rulesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="pdf-toolbar">
          <h5 class="pdf-title m-0">
            <i class="bi bi-file-earmark-richtext me-2"></i>{{ __('dorm.rules_caption') }}
          </h5>
          <div class="pdf-actions d-flex gap-2">
            <a id="pdfOpenTab" href="#" target="_blank" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('dorm.open_in_new_tab') ?? __('library.open_in_new_tab') }}
            </a>
            <a id="pdfDownload" href="#" download class="btn btn-sm btn-outline-dark">
              <i class="bi bi-download me-1"></i> {{ __('dorm.download') }}
            </a>
            <button id="pdfPrint" class="btn btn-sm btn-outline-dark" type="button">
              <i class="bi bi-printer me-1"></i> {{ __('dorm.print') ?? __('library.print') }}
            </button>
            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal" aria-label="{{ __('dorm.close') ?? __('library.close') }}">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <div class="pdf-wrap">
          <div class="pdf-skeleton" id="pdfSkeleton"><span>{{ __('dorm.loading_pdf') ?? __('library.loading_pdf') }}</span></div>

          <div class="pdf-fallback" id="pdfFallback" aria-live="polite">
            <div class="card h-100">
              <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-shield-lock fs-1 mb-3 text-warning"></i>
                <h5 class="fw-bold mb-2">{{ __('dorm.pdf_blocked_title') ?? __('library.pdf_blocked_title') }}</h5>
                <p class="mb-3">{{ __('dorm.pdf_blocked_hint') ?? __('library.pdf_blocked_hint') }}</p>
                <div>
                  <a id="fallbackOpen" href="#" target="_blank" class="btn btn-warning me-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('dorm.open_in_new_tab') ?? __('library.open_in_new_tab') }}
                  </a>
                  <a id="fallbackDownload" href="#" download class="btn btn-outline-warning">
                    <i class="bi bi-download me-1"></i> {{ __('dorm.download') }}
                  </a>
                </div>
              </div>
            </div>
          </div>

          <iframe id="pdfIFrame" class="pdf-iframe" title="{{ __('dorm.rules_caption') }}"></iframe>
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
        const src = e.relatedTarget?.getAttribute('data-pdf') || "{{ asset('assets/pdf/yotoqxona_qoidalari.pdf') }}";

        openBtn.href = src; dlBtn.href = src; fbOpen.href = src; fbDl.href = src;

        skeleton.style.display = 'grid';
        fallback.style.display = 'none';
        iframe.style.display   = 'none';
        iframe.removeAttribute('src');

        setTimeout(() => { iframe.src = src + '#view=FitH'; }, 110);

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

      printBtn.addEventListener('click', () => {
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
