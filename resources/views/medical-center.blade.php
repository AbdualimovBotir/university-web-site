<!DOCTYPE html>
<html lang="{{ app()->getLocale() ?? 'uz' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ __('medical.title') }} | ISFT Samarqand</title>
  <meta name="description" content="{{ __('medical.meta_description') ?? '' }}">
  <meta name="theme-color" content="#b91c2e" />

  <!-- OpenGraph / Twitter -->
  <meta property="og:title" content="{{ __('medical.title') }} | ISFT Samarqand">
  <meta property="og:description" content="{{ __('medical.meta_description') ?? '' }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ app()->getLocale() ?? 'uz' }}">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* === ISFT BRAND TOKENS (Red + Gold) === */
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
    .modal-backdrop.show{ backdrop-filter: blur(6px) saturate(110%); background: rgba(76,0,0,.25); }

    /* Page shell */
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

    /* Staff card (nurse) */
    .staff-card{
      display:grid; grid-template-columns: 300px 1fr auto; gap:2rem; align-items:center;
      background:linear-gradient(145deg,#fff 0%, #fff6ee 100%); border-radius:var(--r-lg);
      padding:1.5rem; box-shadow:var(--shadow-md); margin-bottom:2rem;
      animation:floatUp .5s ease both;
    }
    @media (max-width: 992px){ .staff-card{ grid-template-columns:1fr; text-align:center; } }

    .staff-photo{
      border-radius:16px; background:linear-gradient(145deg,#fff2e3,#ffe9cf); padding:6px;
      border:1px solid rgba(185,28,46,.15); box-shadow:0 10px 30px rgba(185,28,46,.18);
      max-width:320px; margin-inline:auto;
    }
    .staff-photo img{
      width:100%; border-radius:12px; display:block; aspect-ratio:3/4; object-fit:cover; object-position:top;
      filter:contrast(103%) saturate(108%); transition: transform .4s ease, filter .4s ease;
    }
    .staff-photo img:hover{ transform:scale(1.02); filter:contrast(110%) saturate(115%); }

    .staff-info h4{ font-weight:800; color:var(--isft-red-dark); margin-bottom:.35rem; }
    .staff-info .role{ color:var(--isft-red-primary); font-weight:600; margin-bottom:1rem; }
    .staff-info p{ margin:.3rem 0; }
    .staff-info a{ color:var(--isft-red-primary); font-weight:600; text-decoration:none; }
    .staff-info a:hover{ color:var(--isft-red-dark); }

    .staff-cert{text-align:center;}
    .pdf-trigger{
      font-size:78px; line-height:1; color:var(--isft-red-primary); background:#fff3e0;
      border-radius:18px; padding:20px 26px; display:inline-block; cursor:pointer; transition:var(--tr);
      box-shadow:0 10px 26px rgba(185,28,46,.18);
    }
    .pdf-trigger:hover{
      color:#fff; background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      transform:translateY(-6px) scale(1.04); box-shadow:0 16px 40px rgba(185,28,46,.28);
    }
    .staff-cert p{ margin-top:10px; font-weight:700; color:var(--isft-red-primary); }

    /* Intro */
    .intro{
      background:linear-gradient(180deg,#fff7ea 0%, #fffdf7 100%); border-radius:var(--r-lg);
      padding:1.5rem 1.75rem; border:1px solid rgba(185,28,46,.08); text-align:center;
      box-shadow:0 8px 20px rgba(107,0,0,.06); margin-bottom:2rem;
      animation:floatUp .5s ease both;
    }

    /* Services */
    .facility h3{ text-align:center; margin:2.25rem 0 1.25rem; font-weight:800; color:var(--isft-red-dark); }
    .facility h3::after{
      content:""; display:block; width:110px; height:4px; margin:10px auto 0; border-radius:4px;
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
    }

    .service-grid{
      display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:1.5rem;
      background: radial-gradient(600px 180px at 10% 0%, rgba(185,28,46,.08), transparent),
                  radial-gradient(600px 180px at 100% 0%, rgba(255,215,0,.14), transparent);
      padding:1.5rem; border-radius:20px; box-shadow:0 6px 25px rgba(107,0,0,.06);
    }
    .service-item{
      background:#fff; border-radius:18px; padding:1.5rem; text-align:center; transition:all .35s ease;
      border:1px solid rgba(185,28,46,.08); box-shadow:0 6px 16px rgba(107,0,0,.05);
      transform:translateZ(0);
      animation:floatUp .5s ease both;
    }
    .service-item:hover{
      transform: translateY(-8px);
      box-shadow:0 16px 32px rgba(107,0,0,.16);
      border-color: var(--isft-red-primary);
    }

    .icon{
      width:76px; height:76px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      margin:0 auto 1rem; background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      color:#1b1b1b; font-size:34px; box-shadow:0 10px 22px rgba(107,0,0,.18);
      position:relative; overflow:hidden; transition:transform .35s ease;
    }
    .service-item:hover .icon{ animation: pulse .9s ease-in-out infinite; }
    .service-item:hover .icon i{ transform: rotate(10deg); transition: transform .35s ease; }

    .icon::after{
      content:""; position:absolute; top:-120%; left:-120%;
      width:200%; height:200%;
      background: linear-gradient(120deg, transparent 45%, rgba(255,255,255,.45) 50%, transparent 55%);
      transform: rotate(25deg);
      transition: transform .8s ease, opacity .8s ease;
      opacity:.0;
    }
    .service-item:hover .icon::after{
      transform: translate(40%,40%) rotate(25deg);
      opacity:1;
    }

    @keyframes floatUp{ from{transform:translateY(6px);opacity:.0} to{transform:translateY(0);opacity:1} }
    @keyframes pulse{ 0%,100%{transform:scale(1)} 50%{transform:scale(1.06)} }

    .service-item h4{ font-weight:700; color:var(--isft-red-dark); margin:.5rem 0 .25rem; }
    .service-item p{ color:#2a2a2a; font-size:.95rem; }

    /* Footer links */
    footer a{ color:inherit!important; text-decoration:none!important; transition:.3s; }
    footer a:hover{ color:var(--isft-gold)!important; text-decoration:underline!important; }

    /* Modern PDF modal */
    .modal.fade.pdf .modal-dialog{ max-width:95vw; width:95vw; }
    @media (min-width:1400px){ .modal.fade.pdf .modal-dialog{ max-width:1200px; } }
    .pdf .modal-content{ border:none; border-radius:18px; overflow:hidden; box-shadow:0 24px 60px rgba(76,0,0,.25); }
    .pdf-toolbar{
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      padding:.7rem 1rem; display:flex; align-items:center; justify-content:space-between; gap:.5rem;
    }
    .pdf-title{ font-weight:800; color:#1b1b1b; margin:0; }
    .pdf-actions .btn{ border:none; font-weight:600; background:rgba(255,255,255,.85); }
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
  </style>
</head>
<body>
  {{-- Navbar --}}
  <header>@include('navbar')</header>

  <main class="page-wrap">
    <div class="main" id="main-content" role="main">
      <h1 class="title"><i class="bi bi-hospital-fill"></i>{{ __('medical.title') }}</h1>
      <p class="subtitle">{{ __('medical.subtitle') ?? '' }}</p>

      {{-- Staff (Hamshira / Tibbiyot xodimi) --}}
      <section class="staff-card" aria-labelledby="nurse-card-heading">
        <h2 id="nurse-card-heading" class="visually-hidden">{{ __('medical.nurse.name') }}</h2>

        <div class="staff-photo">
          <img src="{{ asset('assets/images/extras/3x4.jpg') }}"
               alt="{{ __('medical.nurse.name') }}" loading="lazy" decoding="async">
        </div>

        <div class="staff-info">
          <h4>{{ __('medical.nurse.name') }}</h4>
          <p class="role">{{ __('medical.nurse.role') }}</p>
          <p><strong>{{ __('medical.nurse.experience') }}:</strong> {{ __('medical.nurse.years') }}</p>
          <p><strong>{{ __('medical.nurse.hours') }}:</strong> {{ __('medical.nurse.schedule') }}</p>
          <p><strong>{{ __('medical.nurse.phone') }}:</strong> <a href="tel:+998915535267">+998 91 553 52 67</a></p>
          <p><strong>{{ __('medical.nurse.email') }}:</strong> <a href="mailto:clinic@isft.uz">clinic@isft.uz</a></p>
        </div>

        <div class="staff-cert">
          <button class="pdf-trigger"
                  data-bs-toggle="modal"
                  data-bs-target="#pdfModal"
                  data-pdf="{{ asset('assets/pdf/hamshiralik_sertifikati.pdf') }}"
                  aria-label="{{ __('medical.nurse.certificate') }}"
                  type="button">
            <i class="bi bi-file-earmark-pdf-fill"></i>
          </button>
          <p>{{ __('medical.nurse.certificate') }}</p>
        </div>
      </section>

      {{-- Intro --}}
      <div class="intro">{!! __('medical.intro') !!}</div>

      <div class="text-center mb-4">
        <img src="{{ asset('assets/images/extras/kmc.jpg') }}" class="img-fluid rounded-4 shadow" alt="ISFT Medical Center" loading="lazy" decoding="async">
      </div>

      {{-- Services --}}
      <section class="facility" aria-labelledby="services-heading">
        <h3 id="services-heading">{{ __('medical.services_title') }}</h3>
        <div class="service-grid">
          @foreach(__('medical.services') as $index => $service)
            <article class="service-item" aria-label="{{ $service['title'] }}">
              <div class="icon">
                @switch($index)
                  @case(0) <i class="bi bi-file-earmark-medical-fill" aria-hidden="true"></i> @break
                  @case(1) <i class="bi bi-heart-pulse-fill" aria-hidden="true"></i> @break
                  @case(2) <i class="bi bi-journal-medical" aria-hidden="true"></i> @break
                  @case(3) <i class="bi bi-people-fill" aria-hidden="true"></i> @break
                  @case(4) <i class="bi bi-chat-dots-fill" aria-hidden="true"></i> @break
                  @case(5) <i class="bi bi-truck-front-fill" aria-hidden="true"></i> @break
                  @case(6) <i class="bi bi-activity" aria-hidden="true"></i> @break
                  @case(7) <i class="bi bi-capsule-pill" aria-hidden="true"></i> @break
                  @default <i class="bi bi-hospital" aria-hidden="true"></i>
                @endswitch
              </div>
              <h4>{{ $service['title'] }}</h4>
              <p>{{ $service['desc'] }}</p>
            </article>
          @endforeach
        </div>
      </section>
    </div>
  </main>

  {{-- Footer --}}
  @include('footer')

  {{-- Modern PDF Modal (Open/Download/Print + skeleton + fallback) --}}
  <div class="modal fade pdf" id="pdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="pdf-toolbar">
          <h5 class="pdf-title m-0">
            <i class="bi bi-file-earmark-richtext me-2"></i>{{ __('medical.nurse.certificate') }}
          </h5>
          <div class="pdf-actions d-flex gap-2">
            <a id="pdfOpenTab" href="#" target="_blank" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('medical.nurse.open_in_new_tab') ?? 'Open in new tab' }}
            </a>
            <a id="pdfDownload" href="#" download class="btn btn-sm btn-outline-dark">
              <i class="bi bi-download me-1"></i> {{ __('medical.nurse.download') }}
            </a>
            <button id="pdfPrint" class="btn btn-sm btn-outline-dark" type="button">
              <i class="bi bi-printer me-1"></i> {{ __('medical.nurse.print') ?? 'Print' }}
            </button>
            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal" aria-label="{{ __('general.close') ?? 'Close' }}">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <div class="pdf-wrap">
          <!-- Loading skeleton -->
          <div class="pdf-skeleton" id="pdfSkeleton" aria-live="polite"><span>Loading PDF…</span></div>

          <!-- Fallback (iframe bloklansa) -->
          <div class="pdf-fallback" id="pdfFallback" aria-live="polite">
            <div class="card h-100">
              <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-shield-lock fs-1 mb-3 text-warning"></i>
                <h5 class="fw-bold mb-2">{{ __('medical.nurse.pdf_blocked_title') ?? 'PDF viewer is blocked by the browser.' }}</h5>
                <p class="mb-3">{{ __('medical.nurse.pdf_blocked_hint') ?? 'Please use the buttons above to open or download the document.' }}</p>
                <div>
                  <a id="fallbackOpen" href="#" target="_blank" class="btn btn-warning me-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('medical.nurse.open_in_new_tab') ?? 'Open in new tab' }}
                  </a>
                  <a id="fallbackDownload" href="#" download class="btn btn-outline-warning">
                    <i class="bi bi-download me-1"></i> {{ __('medical.nurse.download') }}
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Iframe viewer -->
          <iframe id="pdfIFrame" class="pdf-iframe" title="Certificate PDF"></iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- PDF Modal Logic (guard + fallback) -->
  <script>
    (function(){
      const modalEl  = document.getElementById('pdfModal');
      const iframe   = document.getElementById('pdfIFrame');
      const skeleton = document.getElementById('pdfSkeleton');
      const fallback = document.getElementById('pdfFallback');
      const openTab  = document.getElementById('pdfOpenTab');
      const dlBtn    = document.getElementById('pdfDownload');
      const printBtn = document.getElementById('pdfPrint');
      const fbOpen   = document.getElementById('fallbackOpen');
      const fbDl     = document.getElementById('fallbackDownload');

      modalEl.addEventListener('show.bs.modal', (e) => {
        // clear old guard if any
        if (modalEl._pdfGuard) clearTimeout(modalEl._pdfGuard);

        const src = e.relatedTarget?.getAttribute('data-pdf') || "{{ asset('assets/pdf/hamshiralik_sertifikati.pdf') }}";

        openTab.href = src; dlBtn.href = src; fbOpen.href = src; fbDl.href = src;

        skeleton.style.display = 'grid';
        fallback.style.display = 'none';
        iframe.style.display   = 'none';
        iframe.removeAttribute('src');

        setTimeout(() => { iframe.src = src + '#view=FitH'; }, 120);

        // guard timeout — if viewer blocked, show fallback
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
        const url = openTab.href;
        const w = window.open(url, '_blank', 'noopener,noreferrer');
        if (!w) return;
        setTimeout(() => { try{ w.print(); }catch(e){} }, 800);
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
