<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('history.meta_description') }}">
    <meta name="keywords" content="{{ __('history.meta_keywords') }}">
    <title>{{ __('history.meta_title') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #b91c2e;
            --dark: #6b0000;
            --accent: #ffd700;
            --text: #1b1b1b;
            --muted: #6b7280;
            --bg: linear-gradient(180deg, #fff9f4 0%, #fff5ec 28%, #fff 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }
        
        body {
            font-family: "Poppins", sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(185, 28, 46, .95), rgba(107, 0, 0, .9)),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23b91c2e" width="1200" height="600"/><g fill="%23ffd700" opacity="0.1"><circle cx="100" cy="100" r="80"/><circle cx="1100" cy="500" r="120"/><circle cx="600" cy="300" r="150"/></g></svg>');
            background-size: cover;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-top: 70px;
            padding: 4rem 2rem;
            text-align: center;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 50%, rgba(255, 215, 0, .2), transparent 60%);
            animation: pulse 15s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 0.8; }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            animation: fadeInUp 1s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 30px;
            border: 2px solid rgba(255, 215, 0, 0.3);
        }
        
        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 5rem);
            font-weight: 900;
            text-shadow: 0 4px 20px rgba(0, 0, 0, .5);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #fff, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero p {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            opacity: .95;
            max-width: 800px;
            margin: 0 auto 2.5rem;
        }
        
        .hero-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 3rem auto;
        }
        
        .hero-stat {
            padding: 1.5rem;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 2px solid rgba(255, 215, 0, .3);
            transition: all .3s ease;
            cursor: pointer;
        }
        
        .hero-stat:hover {
            transform: translateY(-10px) scale(1.05);
            background: rgba(255, 255, 255, .2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .3);
        }
        
        .hero-stat strong {
            display: block;
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            background: linear-gradient(135deg, #ffd700, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        /* Section Title */
        .section-title {
            text-align: center;
            font-weight: 900;
            color: var(--dark);
            font-size: clamp(2rem, 4vw, 3rem);
            margin: 5rem 0 1.5rem;
            position: relative;
            padding-bottom: 1.5rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 140px;
            height: 5px;
            border-radius: 5px;
            background: linear-gradient(135deg, var(--accent), var(--primary));
        }

        /* Intro Section */
        .intro-section {
            background: #fff;
            border-radius: 30px;
            padding: 3rem;
            margin: 3rem 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
        }
        
        .intro-section h2 {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .intro-section p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text);
            margin-bottom: 1rem;
        }
        
        .intro-section .lead {
            font-size: 1.25rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .features-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .features-list li {
            padding: 1rem;
            background: rgba(185, 28, 46, 0.05);
            border-radius: 10px;
            border-left: 4px solid var(--accent);
            transition: .3s;
        }
        
        .features-list li:hover {
            transform: translateX(10px);
            background: rgba(185, 28, 46, 0.1);
        }

        /* Mission & Vision */
        .mission-vision {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .mission-box, .vision-box {
            background: linear-gradient(135deg, var(--primary), var(--dark));
            color: #fff;
            padding: 3rem 2rem;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            position: relative;
            overflow: hidden;
        }
        
        .mission-box::before, .vision-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 70% 30%, rgba(255, 215, 0, .3), transparent 60%);
        }
        
        .mission-box h3, .vision-box h3 {
            position: relative;
            z-index: 1;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .mission-box p, .vision-box p {
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        /* Values */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .value-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
            text-align: center;
            transition: all .3s ease;
            border: 2px solid transparent;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }
        
        .value-card .icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .value-card h3 {
            color: var(--primary);
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
        
        .value-card p {
            color: var(--muted);
            line-height: 1.6;
        }

        /* Timeline */
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 4rem auto;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, var(--accent), var(--primary));
            transform: translateX(-50%);
            border-radius: 4px;
        }
        
        .timeline-item {
            display: flex;
            justify-content: flex-end;
            padding-right: calc(50% + 3rem);
            position: relative;
            margin-bottom: 4rem;
            opacity: 0;
            transform: translateX(-50px);
            transition: all .6s cubic-bezier(.2, .7, .2, 1);
        }
        
        .timeline-item.right {
            justify-content: flex-start;
            padding-right: 0;
            padding-left: calc(50% + 3rem);
            transform: translateX(50px);
        }
        
        .timeline-item.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .timeline-content {
            background: #fff;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
            max-width: 500px;
            border: 2px solid transparent;
            transition: all .4s ease;
        }
        
        .timeline-content:hover {
            border-color: var(--accent);
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }
        
        .timeline-year {
            position: absolute;
            left: 50%;
            top: 0;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, var(--accent), var(--primary));
            color: #1b1b1b;
            font-weight: 900;
            padding: .8rem 2rem;
            border-radius: 50px;
            font-size: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
            z-index: 2;
        }
        
        .timeline-content h3 {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .timeline-content p {
            line-height: 1.7;
            color: var(--text);
        }
        
        .timeline-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 1rem;
        }
        
        .timeline-stat {
            background: rgba(185, 28, 46, 0.1);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary);
        }

        /* License Info */
        .license-box {
            background: #fff;
            border: 3px solid var(--primary);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
        }
        
        .license-box h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .license-detail {
            display: flex;
            justify-content: space-between;
            padding: .8rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .license-detail:last-child {
            border: none;
        }

        /* Programs List */
        .programs-list {
            background: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
            margin: 2rem 0;
        }
        
        .program-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .program-item:last-child {
            border: none;
        }
        
        .badge {
            background: var(--accent);
            color: #1b1b1b;
            padding: .3rem .8rem;
            border-radius: 20px;
            font-size: .9rem;
            font-weight: 600;
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .card {
            background: rgba(255, 255, 255, .7);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2.5rem;
            border: 2px solid rgba(255, 255, 255, .5);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .1);
            transition: all .4s ease;
            cursor: pointer;
        }
        
        .card:hover {
            transform: translateY(-15px) scale(1.02);
            border-color: var(--accent);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }
        
        .card-icon {
            width: 90px;
            height: 90px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
        }
        
        .card h3 {
            color: var(--dark);
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Achievements */
        .achievements {
            background: linear-gradient(135deg, rgba(185, 28, 46, .05), rgba(255, 215, 0, .05));
            border-radius: 30px;
            padding: 4rem 2rem;
            margin: 4rem 0;
        }
        
        .achievement-item {
            background: #fff;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border-left: 5px solid var(--accent);
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
            transition: .3s;
        }
        
        .achievement-item:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }
        
        .achievement-item h3 {
            color: var(--primary);
            margin-bottom: .5rem;
        }

        /* Partners Grid */
        .partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .partner-logo {
            background: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .1);
            transition: .3s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            text-align: center;
        }
        
        .partner-logo:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }

        /* Statistics */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }
        
        .stat-box {
            background: #fff;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .1);
            border: 2px solid var(--accent);
        }
        
        .stat-box .number {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: .5rem;
        }
        
        .stat-box .label {
            color: var(--muted);
            font-weight: 600;
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--dark));
            color: #fff;
            border-radius: 30px;
            padding: 5rem 3rem;
            text-align: center;
            margin: 5rem 0;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 70% 30%, rgba(255, 215, 0, .3), transparent 60%);
        }
        
        .cta h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .cta p {
            position: relative;
            z-index: 1;
            font-size: 1.3rem;
            margin: 1.5rem 0;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin: 2rem 0;
            position: relative;
            z-index: 1;
        }
        
        .btn {
            background: var(--accent);
            color: #1b1b1b;
            font-weight: 800;
            padding: 1.2rem 3rem;
            border-radius: 50px;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
            display: inline-block;
            text-decoration: none;
        }
        
        .btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .3);
        }
        
        .btn-white {
            background: #fff;
            color: var(--primary);
        }

        /* Responsive */
        @media(max-width: 768px) {
            .timeline::before {
                left: 30px;
            }
            
            .timeline-item,
            .timeline-item.right {
                padding-left: 80px;
                padding-right: 0;
            }
            
            .timeline-year {
                left: 30px;
            }
            
            .mission-vision {
                grid-template-columns: 1fr;
            }
            
            .values-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @include('navbar')

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">{{ __('history.hero_badge') }}</div>
            <h1>{{ __('history.hero_title') }}</h1>
            <p>{{ __('history.hero_description') }}</p>
            
            <div class="hero-stats">
                @foreach(__('history.stats') as $stat)
                <div class="hero-stat">
                    <strong>{{ $stat['value'] }}{{ $stat['suffix'] }}</strong>
                    <span>{{ $stat['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Intro Section -->
        <section class="intro-section">
            <h2>{{ __('history.intro_title') }}</h2>
            {!! __('history.intro_html') !!}
        </section>

        <!-- Mission & Vision -->
        <div class="mission-vision">
            <div class="mission-box">
                <h3>🎯 {{ __('history.mission_title') }}</h3>
                <p>{{ __('history.mission') }}</p>
            </div>
            <div class="vision-box">
                <h3>🔮 {{ __('history.vision_title') }}</h3>
                <p>{{ __('history.vision') }}</p>
            </div>
        </div>

        <!-- Values -->
        <h2 class="section-title">{{ __('history.values_title') }}</h2>
        <div class="values-grid">
            @foreach(__('history.values') as $value)
            <div class="value-card">
                <div class="icon">{{ $value['icon'] }}</div>
                <h3>{{ $value['title'] }}</h3>
                <p>{{ $value['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Timeline -->
        <section id="tarix">
            <h2 class="section-title">{{ __('history.timeline_title') }}</h2>
            <p style="text-align:center;color:var(--muted);margin-bottom:3rem;font-size:1.2rem">
                {{ __('history.timeline_subtitle') }}
            </p>
            
            <div class="timeline">
                @foreach(__('history.blocks') as $index => $block)
                <div class="timeline-item {{ $index % 2 === 0 ? '' : 'right' }}">
                    <div class="timeline-year">{{ $block['year'] }}</div>
                    <div class="timeline-content">
                        <h3>{!! $block['title'] !!}</h3>
                        <p>{!! $block['desc'] !!}</p>
                        @if(isset($block['stats']))
                        <div class="timeline-stats">
                            @foreach($block['stats'] as $stat)
                            <span class="timeline-stat">{{ $stat }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <!-- License Info -->
        <section>
            <h2 class="section-title">📜 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'License Information' : 'Litsenziya Ma\'lumotlari' }}</h2>
            <div class="license-box">
                <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'LICENSE № 444624' : 'LITSENZIYA № 444624' }}</h3>
                <div class="license-detail">
                    <strong>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Issue Date:' : 'Berilgan sana:' }}</strong>
                    <span>18.10.2024</span>
                </div>
                <div class="license-detail">
                    <strong>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Registry Number:' : 'Reestr raqami:' }}</strong>
                    <span>L-44091535</span>
                </div>
                <div class="license-detail">
                    <strong>STIR:</strong>
                    <span>303974882</span>
                </div>
                <div class="license-detail">
                    <strong>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Address:' : 'Manzil:' }}</strong>
                    <span>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Tashkent region, Kibray district, Bobur MFY, Universitet street, 7' : 'Toshkent viloyati, Qibray tumani, Bobur MFY, Universitet ko\'chasi, 7-uy' }}</span>
                </div>
                <div class="license-detail">
                    <strong>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Branch Address:' : 'Faoliyat manzili:' }}</strong>
                    <span>{{ __('history.cta_address') }}</span>
                </div>
            </div>

            <!-- Programs -->
            <div class="programs-list">
                <h3 style="color:var(--primary);margin-bottom:1rem">📖 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Educational Programs' : 'Ta\'lim yo\'nalishlari' }}</h3>
                <div class="program-item">
                    <span>08.00.07 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Finance, money circulation and credit' : 'Moliya, pul muomalasi va kredit' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor' : 'Bakalavr' }}</span>
                </div>
                <div class="program-item">
                    <span>08.00.08 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Accounting, economic analysis and audit' : 'Buxgalteriya hisobi, iqtisodiy tahlil va audit' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor' : 'Bakalavr' }}</span>
                </div>
                <div class="program-item">
                    <span>08.00.11 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Marketing' : 'Marketing' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor' : 'Bakalavr' }}</span>
                </div>
                <div class="program-item">
                    <span>09.00.01 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Ontology, epistemology and logic' : 'Ontologiya, gnoseologiya va mantiq' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor' : 'Bakalavr' }}</span></div>
                <div class="program-item">
                    <span>09.00.04 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Social philosophy' : 'Ijtimoiy falsafa' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor' : 'Bakalavr' }}</span>
                </div>
                <div class="program-item">
                    <span>19.00.05 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Social psychology. Ethnopsychology' : 'Ijtimoiy psixologiya. Etnopsixologiya' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor/Master' : 'Bakalavr/Magistr' }}</span>
                </div>
                <div class="program-item">
                    <span>19.00.06 - {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Age and pedagogical psychology. Developmental psychology' : 'Yosh va pedagogik psixologiya. Rivojlanish psixologiyasi' }}</span>
                    <span class="badge">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Bachelor/Master' : 'Bakalavr/Magistr' }}</span>
                </div>
            </div>
        </section>

        <!-- Achievements -->
        <section id="yutuqlar">
            <h2 class="section-title">{{ __('history.achievements_title') }}</h2>
            <p style="text-align:center;color:var(--muted);margin-bottom:3rem;font-size:1.2rem">
                {{ __('history.achievements_subtitle') }}
            </p>
            
            <div class="cards-grid">
                @foreach(__('history.achievements') as $achievement)
                <div class="card">
                    <div class="card-icon">{{ $achievement['icon'] }}</div>
                    <h3>{{ $achievement['title'] }}</h3>
                    <p>{{ $achievement['desc'] }}</p>
                    <span style="display:inline-block;margin-top:1rem;padding:.5rem 1rem;background:var(--accent);color:#1b1b1b;border-radius:20px;font-weight:700;font-size:.9rem">
                        {{ $achievement['year'] }}
                    </span>
                </div>
                @endforeach
            </div>

            <div class="achievements">
                <h3 style="color:var(--primary);font-size:2rem;margin-bottom:2rem;text-align:center">
                    📈 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Government Recognition' : 'Davlatimizning e\'tirofi' }}
                </h3>
                <div class="achievement-item">
                    <h3>🥈 {{ __('history.title') === 'ISFT Samarkand Branch History' ? '2nd Place - "Most Students" Nomination' : '2-o\'rin - "Eng ko\'p talaba" nominatsiyasi' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Won 2nd place in the "Best Educational Institutions of 2024" competition by the Ministry of Higher Education, Science and Innovation of the Republic of Uzbekistan.' : 'O\'zbekiston Respublikasi Oliy ta\'lim, fan va innovatsiyalar vazirligining "Yilning eng yaxshi ta\'lim muassasalari-2024" tanlovida 2-o\'rinni egalladi.' }}</p>
                </div>
                <div class="achievement-item">
                    <h3>✅ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'State Accreditation' : 'Davlat akkreditatsiyasi' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'ISFT institute demonstrates organizational and pedagogical quality indicators confirmed by the state.' : 'ISFT instituti tashkiliy va pedagogik sifat ko\'rsatkichlarini davlat tomonidan tasdiqlanganligini namoyish etadi.' }}</p>
                </div>
                <div class="achievement-item">
                    <h3>📜 {{ __('history.title') === 'ISFT Samarkand Branch History' ? '100 GRANT Positions' : '100 GRANT o\'rinlari' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Included in the Presidential Education Scholarships list! The highest grant program available in Uzbekistan.' : 'Prezident ta\'lim stipendiyalari ro\'yxatiga kiritilgan! O\'zbekistondagi eng yuqori grant dasturi mavjud.' }}</p>
                </div>
            </div>
        </section>

        <!-- Partners -->
        <section id="hamkorlar">
            <h2 class="section-title">🤝 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Partners' : 'Xalqaro Hamkorlar' }}</h2>
            <p style="text-align:center;color:var(--muted);margin-bottom:3rem;font-size:1.2rem">
                {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Partnership with 12+ international universities - Double Degree programs!' : '12+ xalqaro universitet bilan hamkorlik - Double Degree dasturlari!' }}
            </p>
            
            <div class="partners-grid">
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">University of Warwick</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇬🇧 United Kingdom</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">UCSI University</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇲🇾 Malaysia</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">UPM</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇲🇾 Universiti Putra Malaysia</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">AlmaU</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇰🇿 Kazakhstan</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">Istanbul Aydin</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇹🇷 Turkey</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">SIAS University</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇨🇳 China</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">Songwon University</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇰🇷 South Korea</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">UMS</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇲🇾 Universiti Malaysia Sabah</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">ZIBS</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇨🇳 Zhejiang University</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">Alanya University</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇹🇷 Turkey</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">UPSI</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇲🇾 Sultan Idris University</p>
                    </div>
                </div>
                <div class="partner-logo">
                    <div>
                        <strong style="color:var(--primary);font-size:1.3rem">EduFi</strong>
                        <p style="color:var(--muted);margin-top:.5rem">🇮🇩 Indonesia Partnership</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics -->
        <section>
            <h2 class="section-title">{{ __('history.stats_title') }}</h2>
            <p style="text-align:center;color:var(--muted);margin-bottom:3rem;font-size:1.2rem">
                {{ __('history.stats_subtitle') }}
            </p>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="number">29,470</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Students (TOP-2)' : 'Talabalar (TOP-2)' }}</div>
                </div>
                <div class="stat-box">
                    <div class="number">150+</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Professors' : 'Professor-o\'qituvchilar' }}</div>
                </div>
                <div class="stat-box">
                    <div class="number">12+</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Partners' : 'Xalqaro hamkorlar' }}</div>
                </div>
                <div class="stat-box">
                    <div class="number">95%</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Employment Rate' : 'Bandlik darajasi' }}</div>
                </div>
                <div class="stat-box">
                    <div class="number">100</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'GRANT Positions' : 'GRANT o\'rinlari' }}</div>
                </div>
                <div class="stat-box">
                    <div class="number">15,000</div>
                    <div class="label">{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Campus (m²)' : 'Kampus (m²)' }}</div>
                </div>
            </div>
        </section>

        <!-- Why ISFT -->
        <section>
            <h2 class="section-title">💼 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Why ISFT?' : 'Nima uchun ISFT?' }}</h2>
            
            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon">🌍</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Diploma' : 'Xalqaro diplom' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Double Degree - get diplomas from two countries at once! Partnership with Warwick, UCSI, UPM, AlmaU and other TOP universities.' : 'Double Degree - ikki mamlakatning diplomini bir vaqtda oling! Warwick, UCSI, UPM, AlmaU va boshqa TOP universitetlar bilan hamkorlik.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">👨‍🏫</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Experienced Teachers' : 'Tajribali o\'qituvchilar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '150+ professors, including specialists with international experience. Modern teaching methods and practical classes.' : '150+ professor-o\'qituvchi, jumladan xalqaro tajribaga ega mutaxassislar. Zamonaviy o\'qitish metodlari va amaliy mashg\'ulotlar.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">💻</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Modern Infrastructure' : 'Zamonaviy infratuzilma' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '15,000 m² campus, modern laboratories, electronic library, sports facilities and comfortable environment for students.' : '15,000 m² kampus, zamonaviy laboratoriyalar, elektron kutubxona, sport majmualari va talabalar uchun qulay muhit.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">🎯</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'High Employment - 95%' : 'Yuqori bandlik - 95%' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Graduates are employed in their fields. Employment through career center and partnerships with companies.' : 'Bitiruvchilar o\'z sohalarida ish bilan ta\'minlanadi. Karyera markazi va kompaniyalar bilan hamkorlik orqali ishga joylashtirish.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">📚</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Scientific Activity' : 'Ilmiy faoliyat' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'ISSN 3030-329X scientific journal. Opportunities for international conferences, research and publications.' : 'ISSN 3030-329X ilmiy jurnali. Xalqaro konferensiyalar, ilmiy tadqiqotlar va nashrlar uchun imkoniyatlar.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">🏆</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '100 GRANT Positions' : '100 GRANT o\'rinlari' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Presidential scholarships, state grants and internal scholarship programs available. Full grant for talented students!' : 'Prezident stipendiyalari, davlat granti va ichki stipendiya dasturlari mavjud. Iqtidorli talabalar uchun to\'liq grant!' }}</p>
                </div>
            </div>
        </section>

        <!-- Student Life -->
        <section>
            <h2 class="section-title">🎨 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Student Life' : 'Talabalar hayoti' }}</h2>
            
            <div class="achievements">
                <div class="achievement-item">
                    <h3>🎭 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Cultural Events' : 'Madaniy tadbirlar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Regular events such as March 8, Navruz holiday, national celebrations, international conferences and festivals.' : '8-Mart, Navro\'z bayrami, milliy bayramlar, xalqaro anjumanlar va festival kabi tadbirlar muntazam o\'tkaziladi.' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>⚽ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Sports Competitions' : 'Sport musobaqalari' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'ISFT football tournament, basketball, chess, world championship and sports meetings with 6+ companies.' : 'ISFT futbol turniri, basketbol, shaxmat, jahon chempionati va 6+ kompaniyalar bilan sport uchrashuvlari.' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>🏅 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Olympiads' : 'Olimpiadalar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Samarkand region governor\'s olympiad, knowledge contests, participation in state and international olympiads.' : 'Samarqand viloyati hokimlik olimpiadasi, zakovat tanlovlari, davlat va xalqaro olimpiadalarda ishtirok.' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>🎓 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Scientific Conferences' : 'Ilmiy konferensiyalar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International scientific-practical conferences with experts from Italy, Canada, Russia, Turkey, Iran, Egypt and other countries.' : 'Xalqaro ilmiy-amaliy anjumanlar, Italiya, Kanada, Rossiya, Turkiya, Eron, Misr va boshqa mamlakatlardan ekspertlar ishtiroki.' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>🌏 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Foreign Travel' : 'Xorijiy safar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Educational trip to Indonesia! 3 students and teachers collaboration and networking with Indonesian universities.' : 'Indoneziyaga ilm safari! 3 nafar talaba va ustozlar Indoneziya universitetlari bilan hamkorlik va networking.' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>🤝 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Partnership Memorandums' : 'Hamkorlik memorandumlari' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'New agreements in 2024-2025 with UCSI, Warwick, UMS, ZIBS, Songwon, UPSI, Istanbul Aydin, AlmaU and others.' : '2024-2025 yilda UCSI, Warwick, UMS, ZIBS, Songwon, UPSI, Istanbul Aydin, AlmaU va boshqalar bilan yangi shartnomalar.' }}</p>
                </div>
            </div>
        </section>

        <!-- Journal -->
        <section style="background:linear-gradient(135deg,#fff,#fffaf0);border-radius:30px;padding:4rem 2rem;margin:4rem 0">
            <h2 class="section-title">📚 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'ISFT Scientific-Methodological Journal' : 'ISFT Ilmiy-Uslubiy Jurnali' }}</h2>
            <div style="text-align:center;margin-bottom:2rem">
                <span style="display:inline-block;background:linear-gradient(135deg,var(--primary),var(--dark));
                    color:#fff;padding:1rem 2rem;border-radius:50px;font-weight:700;font-size:1.2rem">
                    ISSN 3030-329X
                </span>
                <p style="margin-top:1rem;color:var(--muted)">
                    {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Certificate № 097320 from the Information Agency of the Administration of the President of Uzbekistan' : 'O\'zbekiston Prezidenti Administratsiyasi Axborot agentligi guvohnomasi № 097320' }}
                </p>
            </div>
            
            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon">📖</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Quarterly Journal' : 'Choraklik jurnal' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'New issue every 3 months. In Uzbek, Russian and English. With international standard ISSN.' : 'Har 3 oyda yangi son. O\'zbek, rus va ingliz tillarida. Xalqaro standart ISSN bilan.' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">✍️</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Article Requirements' : 'Maqola talablari' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '5-10 pages, 10-15 sources. Times New Roman, 11pt. Anti-plagiarism check mandatory!' : '5-10 bet hajmda, 10-15 manba. Times New Roman, 11 kegl. Antiplagiat tekshiruvi majburiy!' }}</p>
                </div>
                
                <div class="card">
                    <div class="card-icon">🌍</div>
                    <h3>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Conferences' : 'Xalqaro konferensiyalar' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '4+ scientific-practical conferences per year. Special issues published. Participants receive certificates!' : 'Yiliga 4+ ilmiy-amaliy anjuman. Maxsus sonlar nashr etiladi. Ishtirokchilar sertifikat oladi!' }}</p>
                </div>
            </div>
        </section>

        <!-- Faculties -->
        <section>
            <h2 class="section-title">🏛️ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Faculties' : 'Fakultetlar' }}</h2>
            
            <div class="cards-grid">
                <div class="card">
                    <h3 style="color:var(--primary);margin-bottom:1rem">💼 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Business Management' : 'Xalqaro biznes boshqaruvi' }}</h3>
                    <ul style="line-height:1.8;color:var(--muted);list-style:none;padding:0">
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Accounting and Finance' : 'Buxgalteriya hisobot va moliya' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Business and Management' : 'Biznes va menejment' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Financial Management' : 'Moliya sohasida boshqaruv' }}</li>
                    </ul>
                </div>
                
                <div class="card">
                    <h3 style="color:var(--primary);margin-bottom:1rem">👥 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Humanities' : 'Gumanitar' }}</h3>
                    <ul style="line-height:1.8;color:var(--muted);list-style:none;padding:0">
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'International Relations' : 'Xalqaro munosabatlar' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Pedagogy' : 'Pedagogika' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Primary Education' : 'Boshlang\'ich ta\'lim' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Preschool Education' : 'Maktabgacha ta\'lim' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Foreign Language and Literature' : 'Xorijiy til va adabiyoti' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Philology' : 'Filologiya' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Psychology' : 'Psixologiya' }}</li>
                    </ul>
                </div>
                
                <div class="card">
                    <h3 style="color:var(--primary);margin-bottom:1rem">💻 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Finance-Economics and IT' : 'Moliya-iqtisodiyot va IT' }}</h3>
                    <ul style="line-height:1.8;color:var(--muted);list-style:none;padding:0">
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Economics' : 'Iqtisodiyot' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Banking and Audit' : 'Bank ishi va audit' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Marketing' : 'Marketing' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Economic Security' : 'Iqtisodiy xafsizlik' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Digital Economics' : 'Raqamli iqtisodiyot' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Information Security' : 'Axborot xafsizligi' }}</li>
                        <li>✓ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Information Systems' : 'Axborot tizimlari' }}</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section>
            <h2 class="section-title">💬 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Graduate Reviews' : 'Bitiruvchilar fikrlari' }}</h2>
            
            <div class="achievements">
                <div class="achievement-item">
                    <h3>⭐⭐⭐⭐⭐ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Diyora - Top Student' : 'Diyora - Eng ilg\'or o\'quvchi' }}</h3>
                    <p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '"ISFT gave me not only knowledge, but also international experience and wide opportunities. Through the Double Degree program, I studied in Malaysia and now work at a TOP company!"' : '"ISFT menga nafaqat bilim, balki xalqaro tajriba va keng ko\'lamli imkoniyatlar berdi. Double Degree dasturi orqali Malayziyada o\'qidim va hozir TOP kompaniyada ishlayman!"' }}</p>
                </div>
                
                <div class="achievement-item">
                    <h3>⭐⭐⭐⭐⭐ {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'AktiyorAziz Rametov' : 'Aktiyor Aziz Rametov' }}</h3>
<p>{{ __('history.title') === 'ISFT Samarkand Branch History' ? '"Chairman of Samarkand Region Tax Committee - ISFT graduate. Our institute ensures high quality in personnel training and provides practical knowledge."' : '"Samarqand viloyati Soliq qo\'mitasi raisi - ISFT bitiruvchisi. Institutimiz kadrlar tayyorlashda yuqori sifatni ta\'minlaydi va amaliy bilimlar beradi."' }}</p>
</div>
</div>
</section><!-- CTA -->
    <section class="cta" id="aloqa">
        <h2>{{ __('history.cta_title') }}</h2>
        <p>{{ __('history.cta_subtitle') }}</p>
        <p style="font-size:1.1rem;margin:1.5rem 0;opacity:0.95;position:relative;z-index:1">
            {{ __('history.cta_description') }}
        </p>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;max-width:800px;margin:2rem auto;position:relative;z-index:1">
            <div style="background:rgba(255,255,255,.2);padding:1.5rem;border-radius:15px">
                <div style="font-size:2.5rem;font-weight:900;color:#ffd700;margin-bottom:.5rem">100%</div>
                <div>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'GRANT opportunity' : 'GRANT imkoniyati' }}</div>
            </div>
            <div style="background:rgba(255,255,255,.2);padding:1.5rem;border-radius:15px">
                <div style="font-size:2.5rem;font-weight:900;color:#ffd700;margin-bottom:.5rem">7</div>
                <div>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Faculties' : 'Fakultetlar' }}</div>
            </div>
            <div style="background:rgba(255,255,255,.2);padding:1.5rem;border-radius:15px">
                <div style="font-size:2.5rem;font-weight:900;color:#ffd700;margin-bottom:.5rem">15+</div>
                <div>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Educational Programs' : 'Ta\'lim dasturlari' }}</div>
            </div>
            <div style="background:rgba(255,255,255,.2);padding:1.5rem;border-radius:15px">
                <div style="font-size:2.5rem;font-weight:900;color:#ffd700;margin-bottom:.5rem">95%</div>
                <div>{{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Employment Rate' : 'Bandlik darajasi' }}</div>
            </div>
        </div>
        
        <div class="cta-buttons">
            <a href="tel:{{ str_replace(' ', '', __('history.cta_phone')) }}" class="btn">
                📞 {{ __('history.cta_phone') }}
            </a>
            <a href="tel:+998555123737" class="btn">
                📞 +998 55 512-37-37
            </a>
            <a href="https://admission.isft.uz" class="btn btn-white">
                🌐 admission.isft.uz
            </a>
            <a href="https://isft.uz" class="btn btn-white">
                🌐 ISFT.UZ
            </a>
        </div>
        
        <div style="margin-top:2rem;position:relative;z-index:1;font-size:1.1rem">
            <div style="margin-bottom:1rem">
                <strong>📍 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Samarkand Branch:' : 'Samarqand filiali:' }}</strong> {{ __('history.cta_address') }}
            </div>
            <div>
                <strong>📍 {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Main Office:' : 'Bosh ofis:' }}</strong> {{ __('history.title') === 'ISFT Samarkand Branch History' ? 'Tashkent region, Kibray district, Bobur MFY, Universitet street, 7' : 'Toshkent viloyati, Qibray tumani, Bobur MFY, Universitet ko\'chasi, 7-uy' }}
            </div>
        </div>
    </section>

</div>

@include('footer')

<script>
    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.timeline-item').forEach(item => observer.observe(item));
    document.querySelectorAll('.card').forEach(card => observer.observe(card));

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (navbar && window.pageYOffset > 100) {
            navbar.style.boxShadow = '0 8px 40px rgba(0,0,0,.15)';
        } else if (navbar) {
            navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,.1)';
        }
    });

    // Console message
    console.log('%c🎓 ISFT Samarqand - O\'zbekistondagi TOP-2 institut', 
        'color: #b91c2e; font-size: 20px; font-weight: bold;');
    console.log('%c📞 {{ __("history.cta_phone") }} | 🌐 admission.isft.uz', 
        'color: #ffd700; font-size: 14px;');
</script>