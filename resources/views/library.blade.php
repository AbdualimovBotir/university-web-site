<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ __('library.title') }}</title>
  <meta name="description" content="{{ __('library.meta_description') }}">
  <meta name="theme-color" content="#b91c2e" />

  <!-- OpenGraph / Twitter -->
  <meta property="og:title" content="{{ __('library.title') }}">
  <meta property="og:description" content="{{ __('library.meta_description') }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="{{ app()->getLocale() }}">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

    /* Reduced motion guard */
    @media (prefers-reduced-motion: reduce){
      .pdf-icon, .gallery-img img, .service-item, .pdf-actions .btn, .icon, .icon i { transition:none !important; animation:none !important; }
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

    /* ===== Librarian Card ===== */
    .librarian-card{
      display:grid; grid-template-columns:minmax(240px,300px) 1fr minmax(140px,180px);
      gap:2rem; align-items:center;
      background:linear-gradient(145deg,#ffffff 0%, #fff6ee 100%);
      border-radius:var(--r-lg);
      padding:1.5rem; box-shadow:var(--shadow-md); margin-bottom:2rem;
    }
    @media (max-width: 992px){ .librarian-card{ grid-template-columns:1fr; text-align:center } }

    .librarian-photo{
      border-radius:16px; background:linear-gradient(145deg,#fff2e3,#ffe9cf);
      padding:6px; border:1px solid rgba(185,28,46,.15);
      box-shadow:0 10px 30px rgba(185,28,46,.18);
      max-width:320px; margin-inline:auto;
    }
    .librarian-photo img{
      width:100%; border-radius:12px; display:block; aspect-ratio:3/4; object-fit:cover; object-position:center;
      filter:contrast(103%) saturate(108%); transition: transform .4s ease, filter .4s ease;
    }
    @supports not (aspect-ratio: 1/1){ .librarian-photo img{ height:420px } }
    .librarian-photo img:hover{ transform:scale(1.02); filter:contrast(110%) saturate(115%); }

    .librarian-info h4{ font-size:1.6rem; font-weight:800; color:var(--isft-red-dark); margin-bottom:.35rem; }
    .librarian-info p{ margin:.3rem 0; color:#2a2a2a; }
    .librarian-info a{ color:var(--isft-red-primary); font-weight:600; text-decoration:none; }
    .librarian-info a:hover{ color:var(--isft-red-dark); }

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
    }

    /* Gallery */
    .library-gallery-section{
      background: radial-gradient(900px 250px at 10% 0%, rgba(185,28,46,.08), transparent),
                  radial-gradient(900px 250px at 110% 0%, rgba(255,215,0,.12), transparent);
      padding:2rem; border-radius:var(--r-lg); box-shadow:0 6px 25px rgba(107,0,0,.08);
    }
    .gallery-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:2rem; justify-content:center; }
    .gallery-item{text-align:center}
    .gallery-img{ position:relative; overflow:hidden; border-radius:16px; box-shadow:0 6px 18px rgba(107,0,0,.1) }
    .gallery-img img{
      width:100%; height:260px; object-fit:cover; border-radius:16px; transition:all .5s ease;
    }
    .gallery-img:hover img{ transform:scale(1.05); filter:brightness(1.1) }
    .gallery-img .overlay{
      position:absolute; inset:0; background:rgba(107,0,0,.45); opacity:0; transition:opacity .4s ease;
      display:flex; align-items:center; justify-content:center;
    }
    .gallery-img:hover .overlay{ opacity:1 }
    .gallery-img .overlay i{ color:#fff; font-size:2rem }
    .gallery-caption{ margin-top:.7rem; font-weight:600; color:var(--isft-red-dark); font-size:1.05rem }

    /* ===== Services (animated medical capsule, but library icons) ===== */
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
      animation: floatUp .45s ease both;
    }
    .service-item:hover{
      transform: translateY(-8px);
      box-shadow:0 16px 32px rgba(107,0,0,.16);
      border-color: var(--isft-red-primary);
    }
    .icon{
      width:76px; height:76px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      margin:0 auto 1rem;
      background:linear-gradient(135deg,var(--isft-gold),var(--isft-red-primary));
      color:#1b1b1b; font-size:34px;
      box-shadow:0 10px 22px rgba(107,0,0,.18);
      transition:transform .35s ease, filter .35s ease;
      position:relative; overflow:hidden;
    }
    .service-item:hover .icon{ animation: pulse .9s ease-in-out infinite; }
    .service-item:hover .icon i{ transform: rotate(10deg); transition: transform .35s ease; }

    @keyframes floatUp{ from{transform:translateY(8px);opacity:.0} to{transform:translateY(0);opacity:1} }
    @keyframes pulse{ 0%,100%{transform:scale(1)} 50%{transform:scale(1.06)} }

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
    .pdf-fallback .card{ background:#1a1a1a; border:1px solid rgba(255,215,0,.25); color:#eee }
  </style>
</head>
<body>
  {{-- Navbar --}}
  <header>@include('navbar')</header>

  <main class="page-wrap">
    <div class="main" role="main" id="main-content">
      <!-- Sarlavha — kutubxona uchun mosroq ikon -->
      <h1 class="title"><i class="bi bi-journal-richtext"></i>{{ __('library.title') }}</h1>
      <p class="subtitle">{{ __('library.subtitle') }}</p>

      <!-- === Librarian (medical-styled card) === -->
      <section class="librarian-card" aria-labelledby="librarian-heading">
        <h2 id="librarian-heading" class="visually-hidden">{{ __('library.librarian.section_title') }}</h2>

        <div class="librarian-photo">
          <img src="{{ asset('assets/images/library/kutubxonachi.jpg') }}"
               alt="{{ __('library.librarian.name') }}" loading="lazy" decoding="async">
        </div>

        <div class="librarian-info">
          <h4>{{ __('library.librarian.name') }}</h4>
          <p><strong>{{ __('library.librarian.role_title') }}</strong> {{ __('library.librarian.role') }}</p>
          <p><strong>{{ __('library.librarian.exp_title') }}</strong> {{ __('library.librarian.experience') }}</p>
          <p><strong>{{ __('library.librarian.hours_title') }}</strong> {{ __('library.librarian.hours') }}</p>
          <p><strong>{{ __('library.librarian.phone_title') }}</strong>
            <a href="tel:+998945368828" aria-label="{{ __('library.librarian.phone_title') }}">+998 94 536 88 28</a>
          </p>
          <p><strong>{{ __('library.librarian.email_title') }}</strong>
            <a href="mailto:library@isft.uz" aria-label="{{ __('library.librarian.email_title') }}">library@isft.uz</a>
          </p>
        </div>

        <div class="pdf-trigger">
          <button class="pdf-icon"
                  data-bs-toggle="modal"
                  data-bs-target="#libraryPdf"
                  data-pdf="{{ asset('assets/pdf/library_certificate.pdf') }}"
                  aria-label="{{ __('library.librarian.certificate') }}"
                  type="button">
            <i class="bi bi-file-earmark-pdf-fill"></i>
          </button>
          <p>{{ __('library.librarian.certificate') }}</p>
        </div>
      </section>

      <!-- === Intro === -->
      <div class="intro">{{ __('library.intro') }}</div>

      <!-- === Gallery === -->
      <section class="library-gallery-section mt-4 mb-5" aria-labelledby="gallery-heading">
        <h3 id="gallery-heading" class="text-center mb-4 fw-bold" style="color:var(--isft-red-dark)">{{ __('library.gallery_title') }}</h3>
        <div class="gallery-grid">
          <div class="gallery-item">
            <div class="gallery-img">
              <img src="{{ asset('assets/images/library/kitobxon1.JPG') }}" alt="{{ __('library.gallery_alt.0') }}">
              <div class="overlay"><i class="bi bi-eye-fill"></i></div>
            </div>
            <p class="gallery-caption">{{ __('library.gallery.0') }}</p>
          </div>
          <div class="gallery-item">
            <div class="gallery-img">
              <img src="{{ asset('assets/images/library/kitobxon1.JPG') }}" alt="{{ __('library.gallery_alt.1') }}">
              <div class="overlay"><i class="bi bi-eye-fill"></i></div>
            </div>
            <p class="gallery-caption">{{ __('library.gallery.1') }}</p>
          </div>
          <div class="gallery-item">
            <div class="gallery-img">
              <img src="{{ asset('assets/images/library/kitobxon1.JPG') }}" alt="{{ __('library.gallery_alt.2') }}">
              <div class="overlay"><i class="bi bi-eye-fill"></i></div>
            </div>
            <p class="gallery-caption">{{ __('library.gallery.2') }}</p>
          </div>
          <div class="gallery-item">
            <div class="gallery-img">
              <img src="{{ asset('assets/images/library/kitobxon1.JPG') }}" alt="{{ __('library.gallery_alt.3') }}">
              <div class="overlay"><i class="bi bi-eye-fill"></i></div>
            </div>
            <p class="gallery-caption">{{ __('library.gallery.3') }}</p>
          </div>
        </div>
      </section>

      <!-- === Services (better library icons + medical animation) === -->
      <section class="facility" aria-labelledby="services-heading">
        <h3 id="services-heading" style="text-align:center; margin:2.25rem 0 1.25rem; font-weight:800; color:var(--isft-red-dark);">
          {{ __('library.services_title') }}
        </h3>
        <div class="service-grid">
          @foreach(__('library.services') as $index => $service)
            <article class="service-item" aria-label="{{ $service['title'] }}">
              <div class="icon">
                @switch($index)
                  @case(0) <i class="bi bi-bookshelf" aria-hidden="true"></i> @break
                  @case(1) <i class="bi bi-bookmark-star-fill" aria-hidden="true"></i> @break
                  @case(2) <i class="bi bi-journal-richtext" aria-hidden="true"></i> @break
                  @case(3) <i class="bi bi-people-fill" aria-hidden="true"></i> @break
                  @case(4) <i class="bi bi-headset" aria-hidden="true"></i> @break
                  @case(5) <i class="bi bi-truck-front-fill" aria-hidden="true"></i> @break
                  @case(6) <i class="bi bi-wifi" aria-hidden="true"></i> @break
                  @case(7) <i class="bi bi-laptop" aria-hidden="true"></i> @break
                  @default  <i class="bi bi-book-half" aria-hidden="true"></i>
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

  @include('footer')

  <!-- ==== MODERN PDF MODAL ==== -->
  <div class="modal fade pdf" id="libraryPdf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="pdf-toolbar">
          <h5 class="pdf-title m-0">
            <i class="bi bi-file-earmark-richtext me-2"></i>{{ __('library.librarian.certificate') }}
          </h5>
          <div class="pdf-actions d-flex gap-2">
            <a id="pdfOpenTab" href="#" target="_blank" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('library.open_in_new_tab') }}
            </a>
            <a id="pdfDownload" href="#" download class="btn btn-sm btn-outline-dark">
              <i class="bi bi-download me-1"></i> {{ __('library.download') }}
            </a>
            <button id="pdfPrint" class="btn btn-sm btn-outline-dark" type="button">
              <i class="bi bi-printer me-1"></i> {{ __('library.print') }}
            </button>
            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal" aria-label="{{ __('library.close') }}">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <div class="pdf-wrap">
          <div class="pdf-skeleton" id="pdfSkeleton" aria-live="polite">
            <span>{{ __('library.loading_pdf') }}</span>
          </div>

          <div class="pdf-fallback" id="pdfFallback" aria-live="polite">
            <div class="card h-100">
              <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-shield-lock fs-1 mb-3 text-warning"></i>
                <h5 class="fw-bold mb-2">{{ __('library.pdf_blocked_title') }}</h5>
                <p class="mb-3">{{ __('library.pdf_blocked_hint') }}</p>
                <div>
                  <a id="fallbackOpen" href="#" target="_blank" class="btn btn-warning me-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> {{ __('library.open_in_new_tab') }}
                  </a>
                  <a id="fallbackDownload" href="#" download class="btn btn-outline-warning">
                    <i class="bi bi-download me-1"></i> {{ __('library.download') }}
                  </a>
                </div>
              </div>
            </div>
          </div>

          <iframe id="pdfIFrame" class="pdf-iframe" title="{{ __('library.librarian.certificate') }}"></iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- PDF Modal Logic with guard -->
  <script>
    (function(){
      const modalEl   = document.getElementById('libraryPdf');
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

        const trigger = e.relatedTarget;
        const src = trigger?.getAttribute('data-pdf') || "{{ asset('assets/pdf/library_certificate.pdf') }}";

        openBtn.href = src; dlBtn.href = src; fbOpen.href = src; fbDl.href = src;

        skeleton.style.display = 'grid';
        fallback.style.display = 'none';
        iframe.style.display   = 'none';
        iframe.removeAttribute('src');

        setTimeout(() => { iframe.src = src + '#view=FitH'; }, 100);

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
