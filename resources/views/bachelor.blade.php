<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('bach.subtitle') }}">
    <title>{{ __('bach.title') }} - ISFT</title>

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ==================== CSS Variables ==================== */
        :root{
            --isft-burgundy:#6B1A1F;--isft-maroon:#4A0E13;--isft-wine:#8B2631;--isft-crimson:#A53548;
            --isft-gold:#C9A961;--isft-gold-light:#D4B67A;--isft-bronze:#9B7B4F;
            --isft-cream:#FAF8F5;--isft-beige:#F0EBE3;--isft-gray:#4A4A4A;--isft-gray-light:#757575;--isft-white:#FFFFFF;
            --isft-success:#2D5F3F;--isft-info:#2C5282;--isft-warning:#8B5A00;
            --shadow-sm:0 2px 4px rgba(107,26,31,.08);--shadow-md:0 4px 12px rgba(107,26,31,.12);--shadow-lg:0 8px 24px rgba(107,26,31,.16);
            --radius-sm:6px;--radius-md:10px;--radius-lg:16px;
            --gradient-hero:linear-gradient(135deg,var(--isft-maroon) 0%,var(--isft-burgundy) 50%,var(--isft-wine) 100%);
            --gradient-card:linear-gradient(to bottom,var(--isft-white),var(--isft-cream));
        }

        *{scroll-padding-top:100px}
        html{scroll-behavior:smooth}
        @media (prefers-reduced-motion:reduce){*{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}html{scroll-behavior:auto}}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;color:var(--isft-gray);background-color:var(--isft-cream);line-height:1.7}

        /* ==================== Hero ==================== */
        .hero-section{background:var(--gradient-hero);color:var(--isft-white);padding:80px 0 60px;position:relative;overflow:hidden}
        .hero-section::before{content:'';position:absolute;inset:0;background:url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h60v60H0z" fill="none"/><path d="M30 0L60 30L30 60L0 30z" fill="rgba(255,255,255,0.03)"/></svg>') repeat;opacity:.3}
        .hero-section .container{position:relative;z-index:1}
        .hero-title{font-size:2.5rem;font-weight:700;margin-bottom:1rem;text-shadow:2px 2px 4px rgba(0,0,0,.2)}
        .hero-subtitle{font-size:1.25rem;opacity:.95;font-weight:300}

        /* ==================== Layout ==================== */
        .main-content{display:flex;gap:2rem;margin-top:-40px;padding-bottom:4rem}
        .toc-wrapper{flex:0 0 280px;position:sticky;top:100px;align-self:flex-start;max-height:calc(100vh - 120px);overflow-y:auto}
        .toc-card{background:var(--isft-white);border-radius:var(--radius-md);box-shadow:var(--shadow-md);padding:1.5rem}
        .toc-title{color:var(--isft-burgundy);font-size:1.1rem;font-weight:600;margin-bottom:1rem;padding-bottom:.5rem;border-bottom:2px solid var(--isft-gold)}
        .toc-list{list-style:none;padding:0;margin:0}
        .toc-list li{margin-bottom:.5rem}
        .toc-link{display:block;padding:.6rem 1rem;color:var(--isft-gray);text-decoration:none;border-radius:var(--radius-sm);border-left:3px solid transparent;transition:all .3s ease;font-size:.95rem}
        .toc-link:hover{background-color:var(--isft-beige);color:var(--isft-burgundy);border-left-color:var(--isft-gold)}
        .toc-link.active{background-color:rgba(107,26,31,.08);color:var(--isft-burgundy);border-left-color:var(--isft-gold);border-left-width:4px;font-weight:600}

        .toc-mobile{display:none;background:var(--isft-white);border-radius:var(--radius-md);box-shadow:var(--shadow-md);margin-bottom:2rem}
        .toc-mobile .accordion-button{background-color:var(--isft-burgundy);color:var(--isft-white);font-weight:600}
        .toc-mobile .accordion-button:not(.collapsed){background-color:var(--isft-maroon);box-shadow:none}
        .toc-mobile .accordion-body{padding:1rem}

        .content-wrapper{flex:1;min-width:0}
        .content-section{background:var(--isft-white);border-radius:var(--radius-lg);box-shadow:var(--shadow-md);padding:2.5rem;margin-bottom:2rem;transition:transform .3s ease,box-shadow .3s ease}
        .content-section:hover{transform:translateY(-2px);box-shadow:var(--shadow-lg)}
        .section-title{color:var(--isft-burgundy);font-size:1.8rem;font-weight:700;margin-bottom:1.5rem;padding-bottom:.75rem;border-bottom:3px solid var(--isft-gold)}
        .section-subtitle{color:var(--isft-wine);font-size:1.3rem;font-weight:600;margin-top:2rem;margin-bottom:1rem}

        /* ==================== Utilities ==================== */
        .badge-gold{background-color:var(--isft-gold);color:var(--isft-maroon);font-weight:600;padding:.5rem 1rem;font-size:.9rem}
        .alert-burgundy{background-color:rgba(107,26,31,.08);border-left:4px solid var(--isft-burgundy);color:var(--isft-gray);padding:1.25rem;border-radius:var(--radius-sm)}
        .alert-burgundy .bi{color:var(--isft-burgundy);margin-right:.5rem}

        .table-wrapper{overflow-x:auto;margin:1.5rem 0;border-radius:var(--radius-md);box-shadow:var(--shadow-sm)}
        .custom-table{margin-bottom:0}
        .custom-table thead{background:var(--gradient-hero);color:var(--isft-white)}
        .custom-table thead th{font-weight:600;padding:1rem;border:none;vertical-align:middle}
        .custom-table tbody tr{transition:background-color .2s ease}
        .custom-table tbody tr:nth-child(even){background-color:var(--isft-cream)}
        .custom-table tbody tr:hover{background-color:rgba(107,26,31,.05)}
        .custom-table tbody td{padding:1rem;vertical-align:middle;border-color:var(--isft-beige)}
        .table-caption{caption-side:top;color:var(--isft-burgundy);font-weight:600;padding:.75rem 0}

        .custom-list{list-style:none;padding-left:0}
        .custom-list li{padding:.75rem 0 .75rem 2rem;position:relative}
        .custom-list li::before{content:'\F26A';font-family:'bootstrap-icons';position:absolute;left:0;color:var(--isft-gold);font-weight:bold}

        .numbered-list{counter-reset:list-counter;list-style:none;padding-left:0}
        .numbered-list li{counter-increment:list-counter;padding:.75rem 0 .75rem 3rem;position:relative}
        .numbered-list li::before{content:counter(list-counter);position:absolute;left:0;width:2rem;height:2rem;background:var(--gradient-hero);color:var(--isft-white);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem}

        .btn-burgundy{background:var(--gradient-hero);color:var(--isft-white);border:none;padding:.75rem 2rem;font-weight:600;border-radius:var(--radius-md);transition:all .3s ease;box-shadow:var(--shadow-sm)}
        .btn-burgundy:hover{background:var(--isft-maroon);transform:translateY(-2px);box-shadow:var(--shadow-md);color:var(--isft-white)}
        .btn-outline-burgundy{border:2px solid var(--isft-burgundy);color:var(--isft-burgundy);background:transparent;padding:.75rem 2rem;font-weight:600;border-radius:var(--radius-md);transition:all .3s ease}
        .btn-outline-burgundy:hover{background:var(--isft-burgundy);color:var(--isft-white)}

        .cta-section{background:var(--gradient-hero);color:var(--isft-white);padding:3rem 2rem;border-radius:var(--radius-lg);text-align:center;box-shadow:var(--shadow-lg);margin:2rem 0}
        .cta-section h3{font-size:1.8rem;margin-bottom:1.5rem}
        .btn-cta{background:var(--isft-gold);color:var(--isft-maroon);border:none;padding:1rem 3rem;font-size:1.1rem;font-weight:700;border-radius:var(--radius-md);transition:all .3s ease;box-shadow:0 4px 12px rgba(0,0,0,.2)}
        .btn-cta:hover{background:var(--isft-gold-light);transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,.3);color:var(--isft-maroon)}

        /* ==================== PDF Modal ==================== */
        .modal-burgundy .modal-header{background:var(--gradient-hero);color:var(--isft-white);border-bottom:none}
        .modal-burgundy .modal-title{font-weight:600}
        .modal-burgundy .btn-close{filter:brightness(0) invert(1)}
        .pdf-toolbar{background-color:var(--isft-beige);padding:1rem;border-radius:var(--radius-sm);margin-bottom:1rem;display:flex;gap:.5rem;flex-wrap:wrap}
        .pdf-toolbar .btn{flex:1;min-width:120px}
        .pdf-viewer-container{position:relative;min-height:600px;border-radius:var(--radius-md);overflow:hidden;background-color:var(--isft-beige)}
        .pdf-skeleton{padding:2rem}
        .skeleton-line{height:20px;background:linear-gradient(90deg,var(--isft-cream) 25%,var(--isft-beige) 50%,var(--isft-cream) 75%);background-size:200% 100%;animation:skeleton-loading 1.5s infinite;border-radius:4px;margin-bottom:1rem}
        @keyframes skeleton-loading{0%{background-position:200% 0}100%{background-position:-200% 0}}
        .pdf-iframe{width:100%;height:600px;border:none;display:none}
        .pdf-iframe.loaded{display:block}
        .pdf-fallback{display:none;padding:3rem;text-align:center;color:var(--isft-gray)}
        .pdf-fallback.show{display:block}

        /* ==================== Responsive ==================== */
        @media (max-width:1199px){.toc-wrapper{flex:0 0 250px}}
        @media (max-width:991px){
            .hero-title{font-size:2rem}.hero-subtitle{font-size:1.1rem}
            .main-content{flex-direction:column}
            .toc-wrapper{display:none}
            .toc-mobile{display:block}
            .content-section{padding:1.5rem}
            .section-title{font-size:1.5rem}
        }
        @media (max-width:767px){
            .hero-title{font-size:1.75rem}.hero-section{padding:60px 0 40px}
            .custom-table{font-size:.9rem}
            .custom-table thead th,.custom-table tbody td{padding:.75rem .5rem}
            .pdf-toolbar .btn{font-size:.85rem;padding:.5rem .75rem}
            .btn-cta{padding:.875rem 2rem;font-size:1rem}
        }

        /* ==================== A11y ==================== */
        *:focus-visible{outline:2px solid var(--isft-gold);outline-offset:2px}
        .skip-link{position:absolute;top:-40px;left:0;background:var(--isft-burgundy);color:var(--isft-white);padding:.5rem 1rem;text-decoration:none;z-index:100}
        .skip-link:focus{top:0}
        .text-burgundy{color:var(--isft-burgundy)}
        .spinner-border.text-burgundy{border-color:var(--isft-burgundy);border-right-color:transparent}
    </style>
</head>
<body>
    <!-- Skip to content -->
    <a href="#main-content" class="skip-link">{{ __('bach.skip_to_content') }}</a>

    <!-- Navbar -->
    @include('navbar')

    <!-- Hero -->
    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">{{ __('bach.title') }}</h1>
            <p class="hero-subtitle">{{ __('bach.subtitle') }}</p>
        </div>
    </header>

    <!-- Main -->
    <main id="main-content" class="container">
        <div class="main-content">

            <!-- TOC Desktop -->
            <aside class="toc-wrapper" aria-label="{{ __('bach.toc.title') }}">
                <nav class="toc-card">
                    <h2 class="toc-title">{{ __('bach.toc.title') }}</h2>
                    <ul class="toc-list">
                        <li><a href="#about" class="toc-link">{{ __('bach.toc.about') }}</a></li>
                        <li><a href="#period" class="toc-link">{{ __('bach.toc.period') }}</a></li>
                        <li><a href="#majors" class="toc-link">{{ __('bach.toc.majors') }}</a></li>
                        <li><a href="#quota" class="toc-link">{{ __('bach.toc.quota') }}</a></li>
                        <li><a href="#apply" class="toc-link">{{ __('bach.toc.apply') }}</a></li>
                        <li><a href="#exam" class="toc-link">{{ __('bach.toc.exam') }}</a></li>
                        <li><a href="#tuition" class="toc-link">{{ __('bach.toc.tuition') }}</a></li>
                        <li><a href="#grants" class="toc-link">{{ __('bach.toc.grants') }}</a></li>
                    </ul>
                </nav>
            </aside>

            <!-- Content -->
            <div class="content-wrapper">

                <!-- TOC Mobile -->
                <div class="toc-mobile accordion" id="tocMobileAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tocMobileContent">
                                <i class="bi bi-list-ul me-2"></i>{{ __('bach.toc.title') }}
                            </button>
                        </h2>
                        <div id="tocMobileContent" class="accordion-collapse collapse" data-bs-parent="#tocMobileAccordion">
                            <div class="accordion-body">
                                <ul class="toc-list">
                                    <li><a href="#about" class="toc-link">{{ __('bach.toc.about') }}</a></li>
                                    <li><a href="#period" class="toc-link">{{ __('bach.toc.period') }}</a></li>
                                    <li><a href="#majors" class="toc-link">{{ __('bach.toc.majors') }}</a></li>
                                    <li><a href="#quota" class="toc-link">{{ __('bach.toc.quota') }}</a></li>
                                    <li><a href="#apply" class="toc-link">{{ __('bach.toc.apply') }}</a></li>
                                    <li><a href="#exam" class="toc-link">{{ __('bach.toc.exam') }}</a></li>
                                    <li><a href="#tuition" class="toc-link">{{ __('bach.toc.tuition') }}</a></li>
                                    <li><a href="#grants" class="toc-link">{{ __('bach.toc.grants') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 1) About -->
                <section id="about" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-building me-2"></i>{{ __('bach.about.title') }}
                    </h2>
                    <p>{{ __('bach.about.p1') }}</p>
                    <p>{{ __('bach.about.p2') }}</p>
                    <div class="alert-burgundy">
                        <i class="bi bi-info-circle-fill"></i>
                        <strong>{{ __('bach.about.note') }}:</strong> {{ __('bach.about.p3') }}
                    </div>
                </section>

                <!-- 2) Period -->
                <section id="period" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-calendar-range me-2"></i>{{ __('bach.period.title') }}
                    </h2>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">{{ __('bach.period.reg_open') }}</h5>
                                <p class="mb-0">
                                    <span class="badge-gold badge">
                                        <time datetime="2025-06-01">{{ __('bach.period.open_text') }}</time>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">{{ __('bach.period.reg_close') }}</h5>
                                <p class="mb-0">
                                    <span class="badge-gold badge">
                                        <time datetime="2025-08-20">{{ __('bach.period.close_text') }}</time>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="alert-burgundy">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <ul class="mb-0 mt-2">
                            <li>{{ __('bach.period.notes.documents') }}</li>
                            <li>{{ __('bach.period.notes.study_mode') }}</li>
                            <li>{{ __('bach.period.notes.time') }}</li>
                            <li>{{ __('bach.period.notes.schedule') }}</li>
                        </ul>
                    </div>
                </section>

                <!-- 3) Majors -->
                <section id="majors" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-mortarboard me-2"></i>{{ __('bach.majors.title') }}
                    </h2>

                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('bach.majors.title') }}">
                            <caption class="table-caption">{{ __('bach.majors.caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('bach.majors.th.0') }}</th>
                                    <th scope="col">{{ __('bach.majors.th.1') }}</th>
                                    <th scope="col">{{ __('bach.majors.th.2') }}</th>
                                    <th scope="col">{{ __('bach.majors.th.3') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>60610100 — Kompyuter injiniringi (Software)</td>
                                    <td>4 {{ __('bach.years') }}</td>
                                    <td>o'zbek / ingliz</td>
                                    <td>Algoritmlar, Dasturlash, Ma’lumotlar bazasi</td>
                                </tr>
                                <tr>
                                    <td>60410100 — Buxgalteriya hisobi va audit</td>
                                    <td>4 {{ __('bach.years') }}</td>
                                    <td>o'zbek</td>
                                    <td>Buxgalteriya, Audit, Moliya</td>
                                </tr>
                                <tr>
                                    <td>60110100 — Boshlang‘ich ta’lim</td>
                                    <td>4 {{ __('bach.years') }}</td>
                                    <td>o'zbek</td>
                                    <td>Pedagogika, Psixologiya, Metodika</td>
                                </tr>
                                <tr>
                                    <td>60230100 — Xorijiy til (Ingliz tili)</td>
                                    <td>4 {{ __('bach.years') }}</td>
                                    <td>o'zbek / ingliz</td>
                                    <td>Lingvistika, Adabiyot, Til amaliyoti</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 4) Quota -->
                <section id="quota" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-pie-chart me-2"></i>{{ __('bach.quota.title') }}
                    </h2>

                    <div class="alert-burgundy mb-3">
                        <i class="bi bi-info-circle-fill"></i>{{ __('bach.quota.note') }}
                    </div>

                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('bach.quota.title') }}">
                            <caption class="table-caption">{{ __('bach.quota.caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('bach.quota.th.0') }}</th>
                                    <th scope="col">{{ __('bach.quota.th.1') }}</th>
                                    <th scope="col">{{ __('bach.quota.th.2') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Kompyuter injiniringi</td><td>100</td><td>20</td></tr>
                                <tr><td>Buxgalteriya va audit</td><td>80</td><td>15</td></tr>
                                <tr><td>Boshlang‘ich ta’lim</td><td>90</td><td>15</td></tr>
                                <tr><td>Xorijiy til (Ingliz tili)</td><td>70</td><td>10</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert-burgundy mt-3">
                        <i class="bi bi-asterisk"></i>
                        <small>{{ __('bach.quota.footnote') }}</small>
                    </div>
                </section>

                <!-- 5) Apply -->
                <section id="apply" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-file-earmark-text me-2"></i>{{ __('bach.apply.title') }}
                    </h2>

                    <h3 class="section-subtitle">{{ __('bach.apply.req_title') }}</h3>
                    <ul class="custom-list">
                        <li>{{ __('bach.apply.req.0') }}</li>
                        <li>{{ __('bach.apply.req.1') }}</li>
                        <li>{{ __('bach.apply.req.2') }}</li>
                        <li>{{ __('bach.apply.req.3') }}</li>
                    </ul>

                    <h3 class="section-subtitle">{{ __('bach.apply.steps_title') }}</h3>
                    <ol class="numbered-list">
                        <li>admission.isft.uz — {{ __('bach.apply.steps.0') }}</li>
                        <li>{{ __('bach.apply.steps.1') }}</li>
                        <li>{{ __('bach.apply.steps.2') }}</li>
                        <li>{{ __('bach.apply.steps.3') }}</li>
                        <li>{{ __('bach.apply.steps.4') }}</li>
                        <li>{{ __('bach.apply.steps.5') }}</li>
                        <li>{{ __('bach.apply.steps.6') }}</li>
                        <li>{{ __('bach.apply.steps.7') }}</li>
                    </ol>

                    <div class="alert-burgundy mt-4">
                        <i class="bi bi-check-circle-fill"></i>
                        <p class="mb-2"><strong>{{ __('bach.apply.success') }}</strong></p>
                        <p class="mb-0">{{ __('bach.apply.success_text') }}</p>
                    </div>
                </section>

                <!-- 6) Exam -->
                <section id="exam" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-clipboard-check me-2"></i>{{ __('bach.exam.title') }}
                    </h2>

                    <p>{{ __('bach.exam.intro') }}</p>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2"><i class="bi bi-calendar-event"></i> {{ __('bach.exam.schedule.label') }}</h5>
                                <p class="mb-0">
                                    <time datetime="2025-08-05">2025-08-05</time> — <time datetime="2025-08-15">2025-08-15</time>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2"><i class="bi bi-calendar-check"></i> {{ __('bach.exam.schedule.results') }}</h5>
                                <p class="mb-0"><time datetime="2025-08-20">2025-08-20</time></p>
                            </div>
                        </div>
                    </div>

                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('bach.exam.title') }}">
                            <caption class="table-caption">{{ __('bach.exam.table_caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">№</th>
                                    <th scope="col">{{ __('bach.exam.th.major') }}</th>
                                    <th scope="col">{{ __('bach.exam.th.subjects') }}</th>
                                    <th scope="col">{{ __('bach.exam.th.bonus') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Kompyuter injiniringi</td>
                                    <td>Matematika, Fizika, Informatika</td>
                                    <td>{{ __('bach.exam.bonus.cs') }}</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Buxgalteriya va audit</td>
                                    <td>Matematika, Iqtisodiyot asoslari, Ona tili</td>
                                    <td>{{ __('bach.exam.bonus.acc') }}</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Boshlang‘ich ta’lim</td>
                                    <td>Ona tili va adabiyot, Tarix, Matematika</td>
                                    <td>{{ __('bach.exam.bonus.ped') }}</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Xorijiy til (Ingliz)</td>
                                    <td>Ingliz tili, Tarix, Matematika</td>
                                    <td>{{ __('bach.exam.bonus.lang') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="section-subtitle mt-4">{{ __('bach.exam.lang_bonus_title') }}</h3>
                    <div class="alert-burgundy">
                        <i class="bi bi-star-fill"></i>
                        <p class="mb-2"><strong>{{ __('bach.exam.lang_bonus_intro') }}</strong></p>
                        <ul class="mb-0">
                            <li>{{ __('bach.exam.lang_bonus.0') }}</li>
                            <li>{{ __('bach.exam.lang_bonus.1') }}</li>
                            <li>{{ __('bach.exam.lang_bonus.2') }}</li>
                        </ul>
                    </div>

                    <h3 class="section-subtitle mt-4">{{ __('bach.exam.scoring_title') }}</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">0 - 100</h4>
                                <p class="mb-0 small">{{ __('bach.exam.scoring.exam') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">0 - 100</h4>
                                <p class="mb-0 small">{{ __('bach.exam.scoring.certificate') }}</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">0 - 300</h4>
                                <p class="mb-0 small">{{ __('bach.exam.scoring.total') }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 7) Tuition -->
                <section id="tuition" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-currency-exchange me-2"></i>{{ __('bach.tuition.title') }}
                    </h2>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-4 bg-light rounded text-center">
                                <h5 class="text-muted mb-3">{{ __('bach.tuition.amount_label') }}</h5>
                                <h3 class="text-burgundy mb-2">{{ __('bach.tuition.amount_value') }}</h3>
                                <p class="mb-0">2025: <strong>{{ __('bach.tuition.amount_sum') }}</strong></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-4 bg-light rounded text-center">
                                <h5 class="text-muted mb-3">{{ __('bach.tuition.discount_label') }}</h5>
                                <h3 class="text-burgundy mb-2">10%</h3>
                                <p class="mb-0">{{ __('bach.tuition.discount_note') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="alert-burgundy">
                        <i class="bi bi-percent"></i>
                        <strong>{{ __('bach.tuition.discount_title') }}:</strong> {{ __('bach.tuition.discount') }}
                    </div>
                </section>

                <!-- 8) Grants -->
                <section id="grants" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-award me-2"></i>{{ __('bach.grants.title') }}
                    </h2>
                    <div class="alert-burgundy">
                        <i class="bi bi-info-circle-fill"></i>{{ __('bach.grants.content') }}
                    </div>
                </section>

                <!-- CTA -->
                <section class="cta-section">
                    <h3><i class="bi bi-rocket-takeoff me-2"></i>{{ __('bach.cta.title') }}</h3>
                    <p class="mb-4">{{ __('bach.cta.subtitle') }}</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('admission') }}" class="btn btn-cta">
                            <i class="bi bi-pencil-square me-2"></i>{{ __('bach.cta_apply') }}
                        </a>
                        <button type="button" class="btn btn-outline-burgundy btn-lg"
                                data-bs-toggle="modal" data-bs-target="#pdfModal"
                                data-pdf="{{ asset('assets/pdf/bachelor_reglament.pdf') }}">
                            <i class="bi bi-file-pdf me-2"></i>{{ __('bach.pdf.open') }}
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <!-- PDF Modal -->
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-burgundy">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel"><i class="bi bi-file-pdf me-2"></i>{{ __('bach.pdf.modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('bach.pdf.close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="pdf-toolbar">
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfOpenNew">
                            <i class="bi bi-box-arrow-up-right me-1"></i>{{ __('bach.pdf.open_new') }}
                        </button>
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfDownload">
                            <i class="bi bi-download me-1"></i>{{ __('bach.pdf.download') }}
                        </button>
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfPrint">
                            <i class="bi bi-printer me-1"></i>{{ __('bach.pdf.print') }}
                        </button>
                    </div>

                    <div class="pdf-viewer-container">
                        <div class="pdf-skeleton" id="pdfSkeleton">
                            <div class="skeleton-line" style="width:100%"></div>
                            <div class="skeleton-line" style="width:95%"></div>
                            <div class="skeleton-line" style="width:98%"></div>
                            <div class="skeleton-line" style="width:92%"></div>
                            <div class="skeleton-line" style="width:97%"></div>
                            <div class="skeleton-line" style="width:94%"></div>
                            <div class="skeleton-line" style="width:96%"></div>
                            <div class="skeleton-line" style="width:93%"></div>
                            <div class="text-center mt-4">
                                <div class="spinner-border text-burgundy" role="status">
                                    <span class="visually-hidden">{{ __('bach.pdf.loading') }}</span>
                                </div>
                                <p class="mt-2">{{ __('bach.pdf.loading') }}</p>
                            </div>
                        </div>

                        <iframe id="pdfIframe" class="pdf-iframe" title="{{ __('bach.pdf.modal_title') }}"></iframe>

                        <div class="pdf-fallback" id="pdfFallback">
                            <i class="bi bi-exclamation-triangle" style="font-size:3rem;color:var(--isft-burgundy)"></i>
                            <h5 class="mt-3">{{ __('bach.pdf.blocked') }}</h5>
                            <p>{{ __('bach.pdf.fallback_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ===== Scroll Spy for TOC =====
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('.content-section');
            const tocLinks = document.querySelectorAll('.toc-link');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        tocLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === `#${id}`) link.classList.add('active');
                        });
                    }
                });
            }, { root: null, rootMargin: '-100px 0px -70% 0px', threshold: 0 });

            sections.forEach(section => observer.observe(section));

            tocLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        const mobileAcc = document.querySelector('#tocMobileContent');
                        if (mobileAcc && mobileAcc.classList.contains('show')) {
                            const bsCollapse = bootstrap.Collapse.getInstance(mobileAcc);
                            if (bsCollapse) bsCollapse.hide();
                        }
                    }
                });
            });
        });

        // ===== PDF Modal =====
        const pdfModal = document.getElementById('pdfModal');
        const pdfIframe = document.getElementById('pdfIframe');
        const pdfSkeleton = document.getElementById('pdfSkeleton');
        const pdfFallback = document.getElementById('pdfFallback');
        const pdfOpenNewBtn = document.getElementById('pdfOpenNew');
        const pdfDownloadBtn = document.getElementById('pdfDownload');
        const pdfPrintBtn = document.getElementById('pdfPrint');

        let currentPdfUrl = '';

        pdfModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            currentPdfUrl = button.getAttribute('data-pdf') || '';

            pdfSkeleton.style.display = 'block';
            pdfIframe.classList.remove('loaded');
            pdfFallback.classList.remove('show');

            if (currentPdfUrl) {
                pdfIframe.src = currentPdfUrl + '#view=FitH';
                const fallbackTimeout = setTimeout(() => {
                    if (!pdfIframe.classList.contains('loaded')) {
                        pdfSkeleton.style.display = 'none';
                        pdfFallback.classList.add('show');
                    }
                }, 5000);

                pdfIframe.onload = function() {
                    clearTimeout(fallbackTimeout);
                    pdfSkeleton.style.display = 'none';
                    pdfIframe.classList.add('loaded');
                };
                pdfIframe.onerror = function() {
                    clearTimeout(fallbackTimeout);
                    pdfSkeleton.style.display = 'none';
                    pdfFallback.classList.add('show');
                };
            }
        });

        pdfModal.addEventListener('hide.bs.modal', function() {
            pdfIframe.src = '';
            currentPdfUrl = '';
        });

        pdfOpenNewBtn.addEventListener('click', function(){ if (currentPdfUrl) window.open(currentPdfUrl, '_blank'); });
        pdfDownloadBtn.addEventListener('click', function(){
            if (!currentPdfUrl) return;
            const a = document.createElement('a');
            a.href = currentPdfUrl; a.download = 'bachelor_reglament.pdf';
            document.body.appendChild(a); a.click(); document.body.removeChild(a);
        });
        pdfPrintBtn.addEventListener('click', function(){
            if (!currentPdfUrl) return;
            const w = window.open(currentPdfUrl, '_blank');
            if (w) w.onload = function(){ w.print(); };
        });
    </script>
</body>
</html>
