<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('mag.subtitle') }}">
    <title>{{ __('mag.title') }} - ISFT</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* ==================== CSS Variables ==================== */
        :root {
            /* Primary Deep Red Palette */
            --isft-burgundy: #6B1A1F;
            --isft-maroon: #4A0E13;
            --isft-wine: #8B2631;
            --isft-crimson: #A53548;
            
            /* Gold Accents */
            --isft-gold: #C9A961;
            --isft-gold-light: #D4B67A;
            --isft-bronze: #9B7B4F;
            
            /* Neutrals */
            --isft-cream: #FAF8F5;
            --isft-beige: #F0EBE3;
            --isft-gray: #4A4A4A;
            --isft-gray-light: #757575;
            --isft-white: #FFFFFF;
            
            /* Functional Colors */
            --isft-success: #2D5F3F;
            --isft-info: #2C5282;
            --isft-warning: #8B5A00;
            
            /* Shadows */
            --shadow-sm: 0 2px 4px rgba(107, 26, 31, 0.08);
            --shadow-md: 0 4px 12px rgba(107, 26, 31, 0.12);
            --shadow-lg: 0 8px 24px rgba(107, 26, 31, 0.16);
            
            /* Border Radius */
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            
            /* Gradients */
            --gradient-hero: linear-gradient(135deg, var(--isft-maroon) 0%, var(--isft-burgundy) 50%, var(--isft-wine) 100%);
            --gradient-card: linear-gradient(to bottom, var(--isft-white), var(--isft-cream));
        }

        /* ==================== Global Styles ==================== */
        * {
            scroll-padding-top: 100px;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            html {
                scroll-behavior: auto;
            }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--isft-gray);
            background-color: var(--isft-cream);
            line-height: 1.7;
        }

        /* ==================== Hero Section ==================== */
        .hero-section {
            background: var(--gradient-hero);
            color: var(--isft-white);
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h60v60H0z" fill="none"/><path d="M30 0L60 30L30 60L0 30z" fill="rgba(255,255,255,0.03)"/></svg>');
            opacity: 0.3;
        }

        .hero-section .container {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero-subtitle {
            font-size: 1.25rem;
            opacity: 0.95;
            font-weight: 300;
        }

        /* ==================== Main Layout ==================== */
        .main-content {
            display: flex;
            gap: 2rem;
            margin-top: -40px;
            padding-bottom: 4rem;
        }

        /* ==================== Table of Contents ==================== */
        .toc-wrapper {
            flex: 0 0 280px;
            position: sticky;
            top: 100px;
            align-self: flex-start;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }

        .toc-card {
            background: var(--isft-white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            padding: 1.5rem;
        }

        .toc-title {
            color: var(--isft-burgundy);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--isft-gold);
        }

        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .toc-list li {
            margin-bottom: 0.5rem;
        }

        .toc-link {
            display: block;
            padding: 0.6rem 1rem;
            color: var(--isft-gray);
            text-decoration: none;
            border-radius: var(--radius-sm);
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .toc-link:hover {
            background-color: var(--isft-beige);
            color: var(--isft-burgundy);
            border-left-color: var(--isft-gold);
        }

        .toc-link.active {
            background-color: rgba(107, 26, 31, 0.08);
            color: var(--isft-burgundy);
            border-left-color: var(--isft-gold);
            border-left-width: 4px;
            font-weight: 600;
        }

        /* Mobile TOC */
        .toc-mobile {
            display: none;
            background: var(--isft-white);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            margin-bottom: 2rem;
        }

        .toc-mobile .accordion-button {
            background-color: var(--isft-burgundy);
            color: var(--isft-white);
            font-weight: 600;
        }

        .toc-mobile .accordion-button:not(.collapsed) {
            background-color: var(--isft-maroon);
            box-shadow: none;
        }

        .toc-mobile .accordion-body {
            padding: 1rem;
        }

        /* ==================== Content Section ==================== */
        .content-wrapper {
            flex: 1;
            min-width: 0;
        }

        .content-section {
            background: var(--isft-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            padding: 2.5rem;
            margin-bottom: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .content-section:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .section-title {
            color: var(--isft-burgundy);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid var(--isft-gold);
        }

        .section-subtitle {
            color: var(--isft-wine);
            font-size: 1.3rem;
            font-weight: 600;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        /* ==================== Badges & Alerts ==================== */
        .badge-gold {
            background-color: var(--isft-gold);
            color: var(--isft-maroon);
            font-weight: 600;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .alert-burgundy {
            background-color: rgba(107, 26, 31, 0.08);
            border-left: 4px solid var(--isft-burgundy);
            color: var(--isft-gray);
            padding: 1.25rem;
            border-radius: var(--radius-sm);
        }

        .alert-burgundy .bi {
            color: var(--isft-burgundy);
            margin-right: 0.5rem;
        }

        /* ==================== Tables ==================== */
        .table-wrapper {
            overflow-x: auto;
            margin: 1.5rem 0;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }

        .custom-table {
            margin-bottom: 0;
        }

        .custom-table thead {
            background: var(--gradient-hero);
            color: var(--isft-white);
        }

        .custom-table thead th {
            font-weight: 600;
            padding: 1rem;
            border: none;
            vertical-align: middle;
        }

        .custom-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .custom-table tbody tr:nth-child(even) {
            background-color: var(--isft-cream);
        }

        .custom-table tbody tr:hover {
            background-color: rgba(107, 26, 31, 0.05);
        }

        .custom-table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: var(--isft-beige);
        }

        .table-caption {
            caption-side: top;
            color: var(--isft-burgundy);
            font-weight: 600;
            padding: 0.75rem 0;
        }

        /* ==================== Lists ==================== */
        .custom-list {
            list-style: none;
            padding-left: 0;
        }

        .custom-list li {
            padding: 0.75rem 0;
            padding-left: 2rem;
            position: relative;
        }

        .custom-list li::before {
            content: '\F26A';
            font-family: 'bootstrap-icons';
            position: absolute;
            left: 0;
            color: var(--isft-gold);
            font-weight: bold;
        }

        .numbered-list {
            counter-reset: list-counter;
            list-style: none;
            padding-left: 0;
        }

        .numbered-list li {
            counter-increment: list-counter;
            padding: 0.75rem 0 0.75rem 3rem;
            position: relative;
        }

        .numbered-list li::before {
            content: counter(list-counter);
            position: absolute;
            left: 0;
            width: 2rem;
            height: 2rem;
            background: var(--gradient-hero);
            color: var(--isft-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* ==================== Buttons ==================== */
        .btn-burgundy {
            background: var(--gradient-hero);
            color: var(--isft-white);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-burgundy:hover {
            background: var(--isft-maroon);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: var(--isft-white);
        }

        .btn-outline-burgundy {
            border: 2px solid var(--isft-burgundy);
            color: var(--isft-burgundy);
            background: transparent;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            transition: all 0.3s ease;
        }

        .btn-outline-burgundy:hover {
            background: var(--isft-burgundy);
            color: var(--isft-white);
        }

        /* ==================== CTA Section ==================== */
        .cta-section {
            background: var(--gradient-hero);
            color: var(--isft-white);
            padding: 3rem 2rem;
            border-radius: var(--radius-lg);
            text-align: center;
            box-shadow: var(--shadow-lg);
            margin: 2rem 0;
        }

        .cta-section h3 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .btn-cta {
            background: var(--isft-gold);
            color: var(--isft-maroon);
            border: none;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: var(--radius-md);
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .btn-cta:hover {
            background: var(--isft-gold-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            color: var(--isft-maroon);
        }

        /* ==================== PDF Modal ==================== */
        .modal-burgundy .modal-header {
            background: var(--gradient-hero);
            color: var(--isft-white);
            border-bottom: none;
        }

        .modal-burgundy .modal-title {
            font-weight: 600;
        }

        .modal-burgundy .btn-close {
            filter: brightness(0) invert(1);
        }

        .pdf-toolbar {
            background-color: var(--isft-beige);
            padding: 1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pdf-toolbar .btn {
            flex: 1;
            min-width: 120px;
        }

        .pdf-viewer-container {
            position: relative;
            min-height: 600px;
            border-radius: var(--radius-md);
            overflow: hidden;
            background-color: var(--isft-beige);
        }

        .pdf-skeleton {
            padding: 2rem;
        }

        .skeleton-line {
            height: 20px;
            background: linear-gradient(90deg, var(--isft-cream) 25%, var(--isft-beige) 50%, var(--isft-cream) 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s infinite;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .pdf-iframe {
            width: 100%;
            height: 600px;
            border: none;
            display: none;
        }

        .pdf-iframe.loaded {
            display: block;
        }

        .pdf-fallback {
            display: none;
            padding: 3rem;
            text-align: center;
            color: var(--isft-gray);
        }

        .pdf-fallback.show {
            display: block;
        }

        /* ==================== Responsive Design ==================== */
        @media (max-width: 1199px) {
            .toc-wrapper {
                flex: 0 0 250px;
            }
        }

        @media (max-width: 991px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .main-content {
                flex-direction: column;
            }

            .toc-wrapper {
                display: none;
            }

            .toc-mobile {
                display: block;
            }

            .content-section {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 767px) {
            .hero-title {
                font-size: 1.75rem;
            }

            .hero-section {
                padding: 60px 0 40px;
            }

            .custom-table {
                font-size: 0.9rem;
            }

            .custom-table thead th,
            .custom-table tbody td {
                padding: 0.75rem 0.5rem;
            }

            .pdf-toolbar .btn {
                font-size: 0.85rem;
                padding: 0.5rem 0.75rem;
            }

            .btn-cta {
                padding: 0.875rem 2rem;
                font-size: 1rem;
            }
        }

        /* ==================== Focus & Accessibility ==================== */
        *:focus-visible {
            outline: 2px solid var(--isft-gold);
            outline-offset: 2px;
        }

        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--isft-burgundy);
            color: var(--isft-white);
            padding: 0.5rem 1rem;
            text-decoration: none;
            z-index: 100;
        }

        .skip-link:focus {
            top: 0;
        }
    </style>
</head>
<body>
    <!-- Skip to content link for accessibility -->
    <a href="#main-content" class="skip-link">{{ __('mag.skip_to_content') }}</a>

    <!-- Navbar -->
    @include('navbar')

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">{{ __('mag.title') }}</h1>
            <p class="hero-subtitle">{{ __('mag.subtitle') }}</p>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="container">
        <div class="main-content">
            
            <!-- Desktop TOC (Sticky Sidebar) -->
            <aside class="toc-wrapper" aria-label="{{ __('mag.toc.title') }}">
                <nav class="toc-card">
                    <h2 class="toc-title">{{ __('mag.toc.title') }}</h2>
                    <ul class="toc-list">
                        <li><a href="#about" class="toc-link">{{ __('mag.toc.about') }}</a></li>
                        <li><a href="#period" class="toc-link">{{ __('mag.toc.period') }}</a></li>
                        <li><a href="#majors" class="toc-link">{{ __('mag.toc.majors') }}</a></li>
                        <li><a href="#quota" class="toc-link">{{ __('mag.toc.quota') }}</a></li>
                        <li><a href="#apply" class="toc-link">{{ __('mag.toc.apply') }}</a></li>
                        <li><a href="#exam" class="toc-link">{{ __('mag.toc.exam') }}</a></li>
                        <li><a href="#tuition" class="toc-link">{{ __('mag.toc.tuition') }}</a></li>
                        <li><a href="#grants" class="toc-link">{{ __('mag.toc.grants') }}</a></li>
                    </ul>
                </nav>
            </aside>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                
                <!-- Mobile TOC (Collapsible) -->
                <div class="toc-mobile accordion" id="tocMobileAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#tocMobileContent">
                                <i class="bi bi-list-ul me-2"></i>
                                {{ __('mag.toc.title') }}
                            </button>
                        </h2>
                        <div id="tocMobileContent" class="accordion-collapse collapse" data-bs-parent="#tocMobileAccordion">
                            <div class="accordion-body">
                                <ul class="toc-list">
                                    <li><a href="#about" class="toc-link">{{ __('mag.toc.about') }}</a></li>
                                    <li><a href="#period" class="toc-link">{{ __('mag.toc.period') }}</a></li>
                                    <li><a href="#majors" class="toc-link">{{ __('mag.toc.majors') }}</a></li>
                                    <li><a href="#quota" class="toc-link">{{ __('mag.toc.quota') }}</a></li>
                                    <li><a href="#apply" class="toc-link">{{ __('mag.toc.apply') }}</a></li>
                                    <li><a href="#exam" class="toc-link">{{ __('mag.toc.exam') }}</a></li>
                                    <li><a href="#tuition" class="toc-link">{{ __('mag.toc.tuition') }}</a></li>
                                    <li><a href="#grants" class="toc-link">{{ __('mag.toc.grants') }}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 1: About ISFT -->
                <section id="about" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-building me-2"></i>
                        {{ __('mag.about.title') }}
                    </h2>
                    <p>{{ __('mag.about.p1') }}</p>
                    <p>{{ __('mag.about.p2') }}</p>
                    <div class="alert-burgundy">
                        <i class="bi bi-info-circle-fill"></i>
                        <strong>{{ __('mag.about.note') }}:</strong> {{ __('mag.about.p3') }}
                    </div>
                </section>

                <!-- Section 2: Period -->
                <section id="period" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-calendar-range me-2"></i>
                        {{ __('mag.period.title') }}
                    </h2>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">{{ __('mag.period.reg_open') }}</h5>
                                <p class="mb-0">
                                    <span class="badge-gold badge">
                                        <time datetime="2025-04-21">{{ __('mag.period.open_text') }}</time>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">{{ __('mag.period.reg_close') }}</h5>
                                <p class="mb-0">
                                    <span class="badge-gold badge">
                                        <time datetime="2025-08-30">{{ __('mag.period.close_text') }}</time>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="alert-burgundy">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <ul class="mb-0 mt-2">
                            <li>{{ __('mag.period.notes.winter') }}</li>
                            <li>{{ __('mag.period.notes.study') }}</li>
                            <li>{{ __('mag.period.notes.time') }}</li>
                            <li>{{ __('mag.period.notes.schedule') }}</li>
                        </ul>
                    </div>
                </section>

                <!-- Section 3: Majors -->
                <section id="majors" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-mortarboard me-2"></i>
                        {{ __('mag.majors.title') }}
                    </h2>
                    
                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('mag.majors.title') }}">
                            <caption class="table-caption">{{ __('mag.majors.caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('mag.majors.th.0') }}</th>
                                    <th scope="col">{{ __('mag.majors.th.1') }}</th>
                                    <th scope="col">{{ __('mag.majors.th.2') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>70110901 - Xorijiy til va adabiyoti</td>
                                    <td>2 yil</td>
                                    <td>o'zbek</td>
                                </tr>
                                <tr>
                                    <td>70410201 - Buxgalteriya hisobi</td>
                                    <td>2 yil</td>
                                    <td>o'zbek</td>
                                </tr>
                                <tr>
                                    <td>70110102 - Pedagogika</td>
                                    <td>2 yil</td>
                                    <td>o'zbek</td>
                                </tr>
                                <tr>
                                    <td>70410506 – Davlat moliyaviy nazorat va auditi</td>
                                    <td>2 yil</td>
                                    <td>o'zbek</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Section 4: Quota -->
                <section id="quota" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-pie-chart me-2"></i>
                        {{ __('mag.quota.title') }}
                    </h2>
                    
                    <div class="alert-burgundy mb-3">
                        <i class="bi bi-info-circle-fill"></i>
                        {{ __('mag.quota.note') }}
                    </div>

                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('mag.quota.title') }}">
                            <caption class="table-caption">{{ __('mag.quota.caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('mag.quota.th.0') }}</th>
                                    <th scope="col">{{ __('mag.quota.th.1') }}</th>
                                    <th scope="col">{{ __('mag.quota.th.2') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>70110901 - Xorijiy til va adabiyoti</td>
                                    <td>20</td>
                                    <td>20</td>
                                </tr>
                                <tr>
                                    <td>70110102 - Pedagogika</td>
                                    <td>30</td>
                                    <td>20</td>
                                </tr>
                                <tr>
                                    <td>70410201 - Buxgalteriya hisobi</td>
                                    <td>30</td>
                                    <td>20</td>
                                </tr>
                                <tr>
                                    <td>70410506 – Davlat moliyaviy nazorat va auditi</td>
                                    <td>30</td>
                                    <td>20</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert-burgundy mt-3">
                        <i class="bi bi-asterisk"></i>
                        <small>{{ __('mag.quota.footnote') }}</small>
                    </div>
                </section>

                <!-- Section 5: Application Process -->
                <section id="apply" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        {{ __('mag.apply.title') }}
                    </h2>

                    <h3 class="section-subtitle">{{ __('mag.apply.req_title') }}</h3>
                    <ul class="custom-list">
                        <li>Rektor nomiga ariza</li>
                        <li>Shaxsni tasdiqlovchi hujjat (pasport, yashash guvohnomasi) nusxasi</li>
                        <li>Tugallangan tayanch (bakalavr) OTM to'g'risida ma'lumot (diplom va ilova) nusxasi</li>
                        <li>Shaxsiy mobil telefon raqami (SMS xabarnoma qabul qilish imkoniga ega)</li>
                    </ul>

                    <h3 class="section-subtitle">{{ __('mag.apply.steps_title') }}</h3>
                    <ol class="numbered-list">
                        <li>admission.isft.uz saytiga kirish</li>
                        <li>O'qish tilini tanlash, mobil raqamni kiritish</li>
                        <li>Mobil qurilmaga jo'natilgan SMS-xabarnomadagi maxfiy kalit so'zni kiritish</li>
                        <li>Passport seriyasini, tug'ilgan sanani kiritish</li>
                        <li>Shaxsiy kabinet xavfsizligi uchun parol yaratish</li>
                        <li>IELTS, CEFR yoki Milliy sertifikatlarni joylashtirish (agar bo'lsa)</li>
                        <li>Magistratura mutaxassisliklarini tanlash</li>
                        <li>Barcha kiritilgan ma'lumotlarni to'g'riligini tekshirish hamda tasdiqlash</li>
                    </ol>

                    <div class="alert-burgundy mt-4">
                        <i class="bi bi-check-circle-fill"></i>
                        <p class="mb-2"><strong>{{ __('mag.apply.success') }}</strong></p>
                        <p class="mb-0">Barcha kiritilgan ma'lumotlar tasdiqlangandan so'ng, mobil qurilmaga ro'yxatdan muvaffaqiyatli o'tganlik to'g'risida SMS-xabarnoma jo'natiladi.</p>
                    </div>

                    <h3 class="section-subtitle">{{ __('mag.apply.post_title') }}</h3>
                    <ul class="custom-list">
                        <li><strong>Login:</strong> mobil telefon raqam</li>
                        <li><strong>Parol:</strong> admission.isft.uz saytidan ro'yxatdan o'tishda yaratilgan parol</li>
                        <li><strong>Kontraktni yuklab olish:</strong> onlayn (intranet.isft.uz)</li>
                    </ul>
                </section>

                <!-- Section 6: Exam Requirements -->
                <section id="exam" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-clipboard-check me-2"></i>
                        {{ __('mag.exam.title') }}
                    </h2>

                    <p>{{ __('mag.exam.intro') }}</p>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">
                                    <i class="bi bi-chat-dots"></i> {{ __('mag.exam.schedule.interview_label') }}
                                </h5>
                                <p class="mb-0">
                                    <time datetime="2025-08-15">2025-08-15</time> dan 
                                    <time datetime="2025-08-25">2025-08-25</time> gacha
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h5 class="text-muted mb-2">
                                    <i class="bi bi-calendar-check"></i> {{ __('mag.exam.schedule.mandate_label') }}
                                </h5>
                                <p class="mb-0">
                                    <time datetime="2025-08-30">2025-08-30</time>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="table-wrapper">
                        <table class="table custom-table table-hover" aria-label="{{ __('mag.exam.title') }}">
                            <caption class="table-caption">{{ __('mag.exam.table_caption') }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">№</th>
                                    <th scope="col">Magistratura mutaxassisliklari nomi</th>
                                    <th scope="col">Mutaxassislik fanlari</th>
                                    <th scope="col">+ diplom ilovasi balli</th>
                                    <th scope="col">Chet tili*</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>70110901 - Xorijiy til va adabiyoti</td>
                                    <td>Xorijiy til va adabiyoti</td>
                                    <td>Oliy ta'lim muassasasi bitiruvchisining umumiy reytingi yoki o'zlashtirish ko'rsatkichi</td>
                                    <td><span class="badge bg-success">C1</span></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>70410201 - Buxgalteriya hisobi</td>
                                    <td>Buxgalteriya va auditi, iqtisodiyot nazariyasi, moliyaviy nazorat</td>
                                    <td>Oliy ta'lim muassasasi bitiruvchisining umumiy reytingi yoki o'zlashtirish ko'rsatkichi</td>
                                    <td><span class="badge bg-info">B2</span></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>70110102 - Pedagogika</td>
                                    <td>Pedagogika va psixologiya</td>
                                    <td>Oliy ta'lim muassasasi bitiruvchisining umumiy reytingi yoki o'zlashtirish ko'rsatkichi</td>
                                    <td><span class="badge bg-warning text-dark">B1</span></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>70410506 – Davlat moliyaviy nazorat va auditi</td>
                                    <td>Buxgalteriya va auditi, moliyaviy nazorat, iqtisodiyot nazariyasi</td>
                                    <td>Oliy ta'lim muassasasi bitiruvchisining umumiy reytingi yoki o'zlashtirish ko'rsatkichi</td>
                                    <td><span class="badge bg-info">B2</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="section-subtitle mt-4">{{ __('mag.exam.lang_bonus_title') }}</h3>
                    <div class="alert-burgundy">
                        <i class="bi bi-star-fill"></i>
                        <p class="mb-2"><strong>Xorijiy tilni bilish darajasini belgilovchi milliy yoki xalqaro sertifikatlar mavjud bo'lgan talabgorlarga kirish sinovlari jarayonida qo'shimcha 100 ballgacha qo'shiladi:</strong></p>
                        <ul class="mb-0">
                            <li><strong>70110901 - Xorijiy til va adabiyoti:</strong> C1 – 90 ball, C2 – 100 ball</li>
                            <li><strong>70110102 – Pedagogika:</strong> B1 – 90 ball, C1 – 100 ball</li>
                            <li><strong>70410201 - Buxgalteriya hisobi:</strong> B2 – 90 ball, C1 – 100 ball</li>
                            <li><strong>70410506 – Davlat moliyaviy nazorat va auditi:</strong> B2 – 90 ball, C1 – 100 ball</li>
                        </ul>
                    </div>

                    <h3 class="section-subtitle mt-4">{{ __('mag.exam.scoring_title') }}</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">0 - 100</h4>
                                <p class="mb-0 small">Kirish sinovi</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">55 - 100</h4>
                                <p class="mb-0 small">Diplom ilovasi (o'zlashtirish)</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 bg-light rounded text-center">
                                <h4 class="text-burgundy mb-2">0 - 100</h4>
                                <p class="mb-0 small">Xorijiy til sertifikati (qo'shimcha)</p>
                            </div>
                        </div>
                    </div>

                    <div class="alert-burgundy mt-3">
                        <i class="bi bi-calculator"></i>
                        <strong>Maksimal ball:</strong> 300 (Kirish sinovi + O'zlashtirish + Til sertifikati)
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <p class="mb-0 small">
                            <i class="bi bi-file-text"></i>
                            <strong>Ma'lumot:</strong> O'zbekiston Respublikasi Prezidentining 2024-yil 24-maydagi PF-81-son Farmoni 4-bandiga muvofiq, xorijiy tilni bilish darajasini belgilovchi milliy yoki xalqaro sertifikatlar mavjud bo'lgan talabgorlar kirish sinovlari jarayonida katta ustunlikka ega.
                        </p>
                    </div>
                </section>

                <!-- Section 7: Tuition -->
                <section id="tuition" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-currency-exchange me-2"></i>
                        {{ __('mag.tuition.title') }}
                    </h2>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-4 bg-light rounded text-center">
                                <h5 class="text-muted mb-3">{{ __('mag.tuition.amount_label') }}</h5>
                                <h3 class="text-burgundy mb-2">65 BHM</h3>
                                <p class="mb-0">2025-yil: <strong>22 100 000 so'm</strong></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-4 bg-light rounded text-center">
                                <h5 class="text-muted mb-3">Oilaviy chegirma</h5>
                                <h3 class="text-burgundy mb-2">10%</h3>
                                <p class="mb-0">2+ oila a'zosi uchun</p>
                            </div>
                        </div>
                    </div>

                    <div class="alert-burgundy">
                        <i class="bi bi-percent"></i>
                        <strong>Oilaviy chegirma:</strong> {{ __('mag.tuition.discount') }}
                    </div>
                </section>

                <!-- Section 8: Grants -->
                <section id="grants" class="content-section">
                    <h2 class="section-title">
                        <i class="bi bi-award me-2"></i>
                        {{ __('mag.grants.title') }}
                    </h2>

                    <div class="alert-burgundy">
                        <i class="bi bi-info-circle-fill"></i>
                        {{ __('mag.grants.content') }}
                    </div>
                </section>

                <!-- CTA Section -->
                <section class="cta-section">
                    <h3>
                        <i class="bi bi-rocket-takeoff me-2"></i>
                        Magistratura dasturiga qo'shiling!
                    </h3>
                    <p class="mb-4">ISFTda kelajagingizni qurishni boshlang. Hoziroq ro'yxatdan o'ting va professional ta'lim oling.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('admission') }}" class="btn btn-cta">
                            <i class="bi bi-pencil-square me-2"></i>
                            {{ __('mag.cta_apply') }}
                        </a>
                        <button type="button" class="btn btn-outline-burgundy btn-lg" 
                                data-bs-toggle="modal" 
                                data-bs-target="#pdfModal" 
                                data-pdf="{{ asset('assets/pdf/mag_reglament.pdf') }}">
                            <i class="bi bi-file-pdf me-2"></i>
                            {{ __('mag.pdf.open') }}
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
                    <h5 class="modal-title" id="pdfModalLabel">
                        <i class="bi bi-file-pdf me-2"></i>
                        {{ __('mag.pdf.modal_title') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('mag.pdf.close') }}"></button>
                </div>
                <div class="modal-body">
                    <!-- PDF Toolbar -->
                    <div class="pdf-toolbar">
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfOpenNew">
                            <i class="bi bi-box-arrow-up-right me-1"></i>
                            {{ __('mag.pdf.open_new') }}
                        </button>
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfDownload">
                            <i class="bi bi-download me-1"></i>
                            {{ __('mag.pdf.download') }}
                        </button>
                        <button type="button" class="btn btn-outline-burgundy btn-sm" id="pdfPrint">
                            <i class="bi bi-printer me-1"></i>
                            {{ __('mag.pdf.print') }}
                        </button>
                    </div>

                    <!-- PDF Viewer Container -->
                    <div class="pdf-viewer-container">
                        <!-- Loading Skeleton -->
                        <div class="pdf-skeleton" id="pdfSkeleton">
                            <div class="skeleton-line" style="width: 100%;"></div>
                            <div class="skeleton-line" style="width: 95%;"></div>
                            <div class="skeleton-line" style="width: 98%;"></div>
                            <div class="skeleton-line" style="width: 92%;"></div>
                            <div class="skeleton-line" style="width: 97%;"></div>
                            <div class="skeleton-line" style="width: 94%;"></div>
                            <div class="skeleton-line" style="width: 96%;"></div>
                            <div class="skeleton-line" style="width: 93%;"></div>
                            <div class="text-center mt-4">
                                <div class="spinner-border text-burgundy" role="status">
                                    <span class="visually-hidden">{{ __('mag.pdf.loading') }}</span>
                                </div>
                                <p class="mt-2">{{ __('mag.pdf.loading') }}</p>
                            </div>
                        </div>

                        <!-- PDF Iframe -->
                        <iframe id="pdfIframe" class="pdf-iframe" title="{{ __('mag.pdf.modal_title') }}"></iframe>

                        <!-- Fallback Message -->
                        <div class="pdf-fallback" id="pdfFallback">
                            <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: var(--isft-burgundy);"></i>
                            <h5 class="mt-3">{{ __('mag.pdf.blocked') }}</h5>
                            <p>{{ __('mag.pdf.fallback_text') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('footer')

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ==================== Table of Contents Scroll Spy ====================
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('.content-section');
            const tocLinks = document.querySelectorAll('.toc-link');
            
            // Intersection Observer for scroll spy
            const observerOptions = {
                root: null,
                rootMargin: '-100px 0px -70% 0px',
                threshold: 0
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.getAttribute('id');
                        tocLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === `#${id}`) {
                                link.classList.add('active');
                            }
                        });
                    }
                });
            }, observerOptions);

            sections.forEach(section => {
                observer.observe(section);
            });

            // Smooth scroll for TOC links
            tocLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    
                    if (targetSection) {
                        targetSection.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                        // Close mobile accordion if open
                        const mobileAccordion = document.querySelector('#tocMobileContent');
                        if (mobileAccordion && mobileAccordion.classList.contains('show')) {
                            const bsCollapse = bootstrap.Collapse.getInstance(mobileAccordion);
                            if (bsCollapse) {
                                bsCollapse.hide();
                            }
                        }
                    }
                });
            });
        });

        // ==================== PDF Modal Functionality ====================
        const pdfModal = document.getElementById('pdfModal');
        const pdfIframe = document.getElementById('pdfIframe');
        const pdfSkeleton = document.getElementById('pdfSkeleton');
        const pdfFallback = document.getElementById('pdfFallback');
        const pdfOpenNewBtn = document.getElementById('pdfOpenNew');
        const pdfDownloadBtn = document.getElementById('pdfDownload');
        const pdfPrintBtn = document.getElementById('pdfPrint');

        let currentPdfUrl = '';

        // When modal is shown
        pdfModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            currentPdfUrl = button.getAttribute('data-pdf');

            // Reset states
            pdfSkeleton.style.display = 'block';
            pdfIframe.classList.remove('loaded');
            pdfFallback.classList.remove('show');

            // Load PDF
            if (currentPdfUrl) {
                pdfIframe.src = currentPdfUrl + '#view=FitH';
                
                // Set timeout for fallback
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

        // When modal is hidden
        pdfModal.addEventListener('hide.bs.modal', function() {
            pdfIframe.src = '';
            currentPdfUrl = '';
        });

        // Open in new tab
        pdfOpenNewBtn.addEventListener('click', function() {
            if (currentPdfUrl) {
                window.open(currentPdfUrl, '_blank');
            }
        });

        // Download PDF
        pdfDownloadBtn.addEventListener('click', function() {
            if (currentPdfUrl) {
                const link = document.createElement('a');
                link.href = currentPdfUrl;
                link.download = 'magistratura_reglamenti.pdf';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });

        // Print PDF
        pdfPrintBtn.addEventListener('click', function() {
            if (currentPdfUrl) {
                const printWindow = window.open(currentPdfUrl, '_blank');
                if (printWindow) {
                    printWindow.onload = function() {
                        printWindow.print();
                    };
                }
            }
        });
    </script>

    <style>
        .text-burgundy {
            color: var(--isft-burgundy);
        }
        
        .spinner-border.text-burgundy {
            border-color: var(--isft-burgundy);
            border-right-color: transparent;
        }
    </style>
</body>
</html>