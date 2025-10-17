<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ __('director.title') }} | ISFT Samarqand filiali</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* === ISFT BRAND TOKENS (Red + Gold) === */
    :root{
      --isft-red-primary:#b91c2e;
      --isft-red-dark:#6b0000;
      --isft-red-deep:#4c0000;
      --isft-gold:#ffd700;
      --isft-cream:#fff8f0;
      --isft-text:#1b1b1b;
      --isft-muted:#6b7280;
      --isft-card:#ffffff;
      --isft-bg:linear-gradient(180deg,#fff9f4 0%,#fff5ec 30%,#fff 100%);
      --shadow-lg:0 18px 50px rgba(107,0,0,.18);
      --shadow-md:0 12px 32px rgba(107,0,0,.12);
      --radius-xl:24px;
      --radius-lg:18px;
      --radius-md:14px;
      --tr:all .35s ease;
    }

    html{scroll-behavior:smooth}
    @media (prefers-reduced-motion: reduce){ html{scroll-behavior:auto} }

    body{
      font-family:"Poppins",system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
      background:var(--isft-bg);
      color:var(--isft-text);
      overflow-x:hidden;
    }

    /* Backdrop blur for modals */
    .modal-backdrop.show{
      backdrop-filter: blur(6px) saturate(110%);
      background: rgba(76,0,0,.25);
    }

    .bg-red-grad{
      background: radial-gradient(1200px 400px at 20% -10%, rgba(185,28,46,.12), transparent 60%),
                  radial-gradient(900px 350px at 120% -5%, rgba(255,215,0,.14), transparent 60%),
                  linear-gradient(180deg, #fff9f4, #fff);
    }
    .visually-hidden{
      position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;
    }

    /* Footer Links */
    .footer-section a{ color:inherit!important; text-decoration:none!important; }
    .footer-section a:hover{ color:var(--isft-red-primary)!important; }

    /* Page Container */
    .page-wrap{ max-width:1200px; margin:3rem auto 4rem; padding:0 1rem; }
    .main-container{
      background:#fff;
      border-radius:var(--radius-xl);
      padding:2.25rem;
      margin:0 auto;
      box-shadow:var(--shadow-lg);
      position:relative;
      overflow:hidden;
    }
    .main-container:before{
      content:"";
      position:absolute; inset:-2px; pointer-events:none;
      border-radius:calc(var(--radius-xl) + 2px);
      padding:2px;
      background:linear-gradient(135deg, rgba(255,215,0,.95), rgba(185,28,46,.95));
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
              mask-composite: exclude;
    }

    /* Header */
    .page-title{
      font-weight:800; letter-spacing:.2px; color:var(--isft-red-dark);
      display:flex; align-items:center; gap:.75rem; margin-bottom:1rem;
    }
    .page-title i{
      color:var(--isft-gold);
      filter: drop-shadow(0 3px 6px rgba(255,215,0,.35));
    }
    .subtitle{ color:var(--isft-muted); font-weight:500; margin-bottom:2rem; }

    /* Director Card */
    .director-card{
      display:grid; grid-template-columns: 300px 1fr auto; gap:2rem;
      align-items:center;
      background:linear-gradient(145deg,#ffffff 0%, #fff6ee 100%);
      border-radius:var(--radius-lg);
      padding:1.5rem;
      box-shadow:var(--shadow-md);
      margin-bottom:2rem;
    }
    @media (max-width: 992px){
      .director-card{ grid-template-columns: 1fr; text-align:center; }
    }

    .director-photo{
      border-radius:16px;
      background:linear-gradient(145deg,#fff2e3,#ffe9cf);
      padding:6px;
      border:1px solid rgba(185,28,46,.15);
      box-shadow:0 10px 30px rgba(185,28,46,.18);
      max-width:320px; margin-inline:auto;
    }
    .director-photo img{
      width:100%; border-radius:12px; display:block;
      aspect-ratio:3/4; object-fit:cover; object-position:top;
      filter:contrast(103%) saturate(108%);
      transition:transform .4s ease, filter .4s ease;
    }
    .director-photo img:hover{ transform:scale(1.02); filter:contrast(110%) saturate(115%); }

    .director-info h4{
      font-size:1.6rem; font-weight:800; color:var(--isft-red-dark); margin-bottom:.35rem;
    }
    .director-info .role{
      color:var(--isft-red-primary); font-weight:600; margin-bottom:1rem;
    }
    .director-info p{ margin:.3rem 0; color:#2a2a2a; }
    .contact a{ color:var(--isft-red-primary); text-decoration:none; font-weight:600; }
    .contact a:hover{ color:var(--isft-red-dark); }

    /* Charter Trigger */
    .charter{text-align:center;}
    .charter .pdf-icon{
      font-size:78px; line-height:1; color:var(--isft-red-primary);
      background:#fff3e0; border-radius:18px; padding:20px 26px;
      display:inline-block; cursor:pointer; transition: var(--tr);
      box-shadow:0 10px 26px rgba(185,28,46,.18);
    }
    .charter .pdf-icon:hover{
      color:#fff; background:linear-gradient(135deg, var(--isft-gold), var(--isft-red-primary));
      transform:translateY(-6px) scale(1.04);
      box-shadow:0 16px 40px rgba(185,28,46,.28);
    }
    .charter p{ margin-top:10px; font-weight:700; color:var(--isft-red-primary) }

    /* Director message */
    .director-message{
      background:linear-gradient(180deg,#fff7ea 0%, #fffdf7 100%);
      border-radius:var(--radius-lg);
      padding:2rem;
      border:1px solid rgba(185,28,46,.08);
    }
    .director-message p{ line-height:1.9; font-size:1.05rem; color:#2e2e2e; }
    .director-message span{ color:var(--isft-red-dark); font-weight:700 }
    .text-gold{ color:var(--isft-gold)!important; }

    /* Licenses (optional include) */
    .licenses-section{
      background: radial-gradient(900px 250px at 10% 0%, rgba(185,28,46,.08), transparent),
                  radial-gradient(900px 250px at 110% 0%, rgba(255,215,0,.12), transparent);
      padding:60px 0 80px; border-radius:var(--radius-lg); margin-top:2rem;
    }
    .licenses-section h2{
      color:var(--isft-red-dark); font-weight:800; text-align:center; margin-bottom:40px;
    }
    .license-card{
      background:#fff; border-radius:16px; padding:14px; border:1px solid rgba(185,28,46,.08);
      box-shadow:0 8px 22px rgba(107,0,0,.08); text-align:center; transition: var(--tr);
      cursor:pointer; height:100%;
    }
    .license-card:hover{
      transform:translateY(-7px);
      box-shadow:0 16px 40px rgba(107,0,0,.16);
      border-color:var(--isft-red-primary);
    }
    .license-img img{ border-radius:12px; width:100%; height:auto; display:block }
    .license-body h5{ color:var(--isft-red-dark); font-weight:700; margin:.75rem 0 .25rem }
    .license-body p{ color:var(--isft-muted); font-size:.95rem }

    /* Modern Fullscreen PDF Modal */
    .modal.fade.pdf-modal .modal-dialog{
      max-width: 95vw;
      width: 95vw;
    }
    @media (min-width: 1400px){
      .modal.fade.pdf-modal .modal-dialog{ max-width: 1200px; }
    }
    .pdf-modal .modal-content{
      border:none; border-radius:18px; overflow:hidden;
      box-shadow: 0 24px 60px rgba(76,0,0,.25);
    }
    .pdf-toolbar{
      background:linear-gradient(135deg, var(--isft-gold), var(--isft-red-primary));
      padding:.75rem 1rem;
      display:flex; align-items:center; justify-content:space-between;
      gap:.5rem;
    }
    .pdf-title{
      font-weight:800; color:#1b1b1b; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }
    .pdf-actions .btn{
      border:none; font-weight:600;
      background: rgba(255,255,255,.85);
    }
    .pdf-actions .btn:hover{
      background:#fff; transform: translateY(-1px);
      box-shadow:0 6px 16px rgba(0,0,0,.08);
    }
    .pdf-frame-wrap{
      position:relative; background:#000; min-height:70vh;
    }
    .pdf-skeleton{
      position:absolute; inset:0; display:grid; place-items:center;
      background: repeating-linear-gradient( 90deg, #1a1a1a, #1a1a1a 8px, #111 8px, #111 16px );
      color:#aaa; font-weight:600; letter-spacing:.03em;
    }
    .pdf-iframe{
      width:100%; height:80vh; border:none; display:none; background:#fff;
    }
    .pdf-fallback{
      display:none; position:absolute; inset:0; padding:1rem;
      background:#111; color:#eee;
    }
    .pdf-fallback .card{
      background:#1a1a1a; border:1px solid rgba(255,215,0,.25);
      color:#eee;
    }

    /* Subtle entrance */
    @keyframes floatUp{ from{transform:translateY(6px);opacity:.95} to{transform:translateY(0);opacity:1} }
    .main-container, .director-card, .director-message{ animation: floatUp .5s ease both; }

    /* Responsive tweaks */
    @media (max-width:576px){
      .page-wrap{ margin:2rem auto 3rem }
      .main-container{ padding:1.25rem }
      .director-photo{ max-width:85% }
      .charter .pdf-icon{ font-size:64px; padding:16px 20px }
    }
  </style>
</head>

<body class="bg-red-grad">
  {{-- === Navbar === --}}
  <header>@include('navbar')</header>

  <main class="page-wrap">
    <div class="main-container">
      <h1 class="page-title">
        <i class="bi bi-award-fill"></i>
        {{ __('director.title') }}
      </h1>
      <p class="subtitle">{{ __('director.subtitle') }}</p>

      <!-- === Director info === -->
      <section class="director-card" aria-labelledby="director-card-heading">
        <h2 id="director-card-heading" class="visually-hidden">{{ __('director.title') }}</h2>

        <div class="director-photo">
          <img src="{{ asset('assets/images/rectors/rectors1.jpg') }}"
               alt="{{ __('director.name') }}"
               loading="lazy" decoding="async">
        </div>

        <div class="director-info">
          <h4>{{ __('director.name') }}</h4>
          <p class="role">{{ __('director.position') }}</p>
          <div class="contact">
            <p><strong>{{ __('general.email') }}:</strong> <a href="mailto:info@isft.uz" aria-label="Email">info@isft.uz</a></p>
            <p><strong>{{ __('general.phone') }}:</strong> <a href="tel:+998917976667" aria-label="Phone">+998 91 797 66 67</a></p>
          </div>
        </div>

        <div class="charter">
          <button class="pdf-icon" data-bs-toggle="modal" data-bs-target="#pdfModal"
                  data-pdf="{{ asset('assets/pdf/notice/nizom/nizom.pdf') }}"
                  aria-label="{{ __('general.view_charter') }}">
            <i class="bi bi-file-earmark-text-fill"></i>
          </button>
          <p>{{ __('general.view_charter') }}</p>
        </div>
      </section>

      <!-- === Director message === -->
      <section class="director-message mt-3" aria-labelledby="director-message-heading">
        <h2 id="director-message-heading" class="visually-hidden">{{ __('director.message_title') }}</h2>
        <p>
          <span>{!! __('director.greeting') !!}</span><br><br>
          {!! __('director.intro') !!}<br><br>
          {!! __('director.about') !!}<br><br>
          {!! __('director.practice') !!}<br><br>
          {!! __('director.cooperation') !!}<br><br>
          {!! __('director.closing') !!}<br><br>
          <strong class="text-gold">{!! __('director.motto_title') !!}</strong>
          <em>“{{ __('director.motto_text') }}”</em>
        </p>
      </section>
    </div>

    <!-- === Litsenziyalar (agar mavjud bo‘lsa) === -->
    @include('litsenziya')
  </main>

  {{-- === Footer === --}}
  @include('footer')

  <!-- ==== MODERN PDF MODAL ==== -->
  <div class="modal fade pdf-modal" id="pdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="pdf-toolbar">
          <h5 class="pdf-title m-0">
            <i class="bi bi-file-earmark-richtext me-2"></i>{{ __('general.view_charter') }}
          </h5>
          <div class="pdf-actions d-flex gap-2">
            <a id="pdfOpenTab" href="#" target="_blank" class="btn btn-sm btn-outline-dark">
              <i class="bi bi-box-arrow-up-right me-1"></i> Open in new tab
            </a>
            <a id="pdfDownload" href="#" download class="btn btn-sm btn-outline-dark">
              <i class="bi bi-download me-1"></i> {{ __('general.download_charter') }}
            </a>
            <button id="pdfPrint" class="btn btn-sm btn-outline-dark" type="button">
              <i class="bi bi-printer me-1"></i> Print
            </button>
            <button type="button" class="btn btn-sm btn-dark" data-bs-dismiss="modal" aria-label="{{ __('general.close') }}">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>

        <div class="pdf-frame-wrap">
          <!-- Loading skeleton -->
          <div class="pdf-skeleton" id="pdfSkeleton">
            <span>Loading PDF…</span>
          </div>

          <!-- Fallback (if iframe blocked) -->
          <div class="pdf-fallback" id="pdfFallback" aria-live="polite">
            <div class="card h-100">
              <div class="card-body d-flex flex-column justify-content-center text-center">
                <i class="bi bi-shield-lock fs-1 mb-3 text-warning"></i>
                <h5 class="fw-bold mb-2">PDF viewer is blocked by the browser.</h5>
                <p class="mb-3">Please use the buttons above to open or download the document.</p>
                <div>
                  <a id="fallbackOpen" href="#" target="_blank" class="btn btn-warning me-2">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Open in new tab
                  </a>
                  <a id="fallbackDownload" href="#" download class="btn btn-outline-warning">
                    <i class="bi bi-download me-1"></i> {{ __('general.download_charter') }}
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- Iframe viewer -->
          <iframe id="pdfIFrame" class="pdf-iframe" title="ISFT Charter PDF"></iframe>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- PDF Modal Logic -->
  <script>
    (function(){
      const modalEl   = document.getElementById('pdfModal');
      const iframe    = document.getElementById('pdfIFrame');
      const skeleton  = document.getElementById('pdfSkeleton');
      const fallback  = document.getElementById('pdfFallback');
      const openBtn   = document.getElementById('pdfOpenTab');
      const dlBtn     = document.getElementById('pdfDownload');
      const printBtn  = document.getElementById('pdfPrint');
      const fbOpen    = document.getElementById('fallbackOpen');
      const fbDl      = document.getElementById('fallbackDownload');

      // Read source from trigger button
      modalEl.addEventListener('show.bs.modal', (e) => {
        const trigger = e.relatedTarget;
        const src = trigger?.getAttribute('data-pdf') || "{{ asset('assets/pdf/notice/nizom/nizom.pdf') }}";

        // Set links
        openBtn.href = src;
        dlBtn.href   = src;
        fbOpen.href  = src;
        fbDl.href    = src;

        // Reset states
        skeleton.style.display = 'grid';
        fallback.style.display = 'none';
        iframe.style.display   = 'none';
        iframe.removeAttribute('src');

        // Delay small to allow skeleton paint, then set src
        setTimeout(() => {
          // Let browser built-in viewer handle UI (keeps native toolbar)
          iframe.src = src + '#view=FitH';
        }, 100);
      });

      // When iframe loads, show it
      iframe.addEventListener('load', () => {
        skeleton.style.display = 'none';
        // Some browsers block pdf in iframe -> detect empty doc
        try {
          // If contentDocument is null or same-origin restriction occurs, still show iframe
          iframe.style.display = 'block';
        } catch (err) {
          // If any error, show fallback
          fallback.style.display = 'block';
        }
      });

      // Print by opening a new window (more reliable than iframe print for PDFs)
      printBtn.addEventListener('click', () => {
        const url = openBtn.href;
        const w = window.open(url, '_blank', 'noopener,noreferrer');
        if (!w) return; // pop-up blocked
        // Give it a moment to load then try print
        setTimeout(() => { try { w.print(); } catch(e){} }, 800);
      });

      // Cleanup on hide
      modalEl.addEventListener('hidden.bs.modal', () => {
        iframe.removeAttribute('src');
        iframe.style.display = 'none';
        skeleton.style.display = 'grid';
      });
    })();
  </script>
</body>
</html>
