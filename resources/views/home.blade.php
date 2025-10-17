<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home - ISFT Samarqand Filiali</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Preload Hero Image -->
    <link rel="preload" as="image" href="{{ asset('assets/images/university/about1.jpg') }}">
</head>
<style>
/* ============================================
   ISFT ULTRA CLEAR EDITION
   Pure Media + Transparent Overlays
   Optimized User Experience
============================================ */

:root {
    --isft-red-primary: #b91c2e;
    --isft-red-dark: #8b0000;
    --isft-red-deep: #6b0000;
    --isft-gold: #ffd700;
    --isft-gold-light: #ffe55c;
    --isft-gold-dark: #d4af37;
    --isft-gold-glow: rgba(255, 215, 0, 0.4);
    --isft-cream: #fff8f0;
    --surface-light: #ffffff;
    --text-dark: #2c1810;
    --text-light: #ffffff;
    --shadow-red: 0 10px 40px rgba(185, 28, 46, 0.3);
    --shadow-red-lg: 0 20px 60px rgba(107, 0, 0, 0.5);
    --shadow-gold: 0 10px 40px rgba(255, 215, 0, 0.25);
    --shadow-gold-lg: 0 0 50px rgba(255, 215, 0, 0.6);
    --transition-base: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-smooth: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

/* === ULTRA CLEAR MEDIA === */
img, video {
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    backface-visibility: hidden;
    transform: translateZ(0);
    /* Maximum clarity - no color interference */
    filter: brightness(1.45) contrast(1.40) saturate(1.35);
    -webkit-filter: brightness(1.45) contrast(1.40) saturate(1.35);
    transition: filter 0.4s ease;
}

.media-ultra-clear {
    filter: brightness(1.48) contrast(1.42) saturate(1.38);
    -webkit-filter: brightness(1.48) contrast(1.42) saturate(1.38);
}

.media-container:hover img,
.media-container:hover video {
    filter: brightness(1.50) contrast(1.44) saturate(1.40);
    transform: scale(1.01) translateZ(0);
}

/* === ANIMATIONS === */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes shimmer {
    0% { background-position: -200% center; }
    100% { background-position: 200% center; }
}

@keyframes glowPulse {
    0%, 100% { box-shadow: 0 0 20px var(--isft-gold-glow); }
    50% { box-shadow: 0 0 40px rgba(255, 215, 0, 0.8); }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.home-fadeUp {
    animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}

.home-delay-1 { animation-delay: 0.15s; }
.home-delay-2 { animation-delay: 0.3s; }
.home-delay-3 { animation-delay: 0.45s; }

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, var(--isft-cream), var(--surface-light));
    color: var(--text-dark);
    scroll-behavior: smooth;
    overflow-x: hidden;
}

*:focus-visible {
    outline: 3px solid var(--isft-gold);
    outline-offset: 3px;
    box-shadow: 0 0 0 0.25rem var(--isft-gold-glow);
}

/* === HERO SECTION - MINIMAL OVERLAY === */
.isft-gallery-hero {
    position: relative;
    min-height: 100vh;
    width: 100%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #000;
}

.hero-background {
    position: absolute;
    inset: 0;
    z-index: 0;
}

.hero-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    /* Pure image - maximum clarity */
    filter: brightness(1.48) contrast(1.42) saturate(1.38);
    -webkit-filter: brightness(1.48) contrast(1.42) saturate(1.38);
}

/* MINIMAL OVERLAY - Only 10-20% opacity */
.isft-overlay {
    position: absolute;
    inset: 0;
    /* Very subtle gradient - let the image shine */
    background: linear-gradient(180deg, 
        rgba(0, 0, 0, 0.08) 0%,
        rgba(0, 0, 0, 0.12) 35%,
        rgba(0, 0, 0, 0.15) 65%,
        rgba(107, 0, 0, 0.20) 100%
    );
    z-index: 1;
}

/* Optional subtle glow at top */
.isft-overlay::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 35%;
    background: radial-gradient(ellipse at 50% 0%, 
        rgba(255, 215, 0, 0.06) 0%, 
        transparent 70%
    );
}

.hero-content-wrapper {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* TRANSPARENT GLASSMORPHISM TEXT BOX */
.hero-text-box {
    text-align: center;
    max-width: 850px;
    margin: 0 auto;
    padding: 4rem 3.5rem;
    /* Ultra transparent glass */
    background: linear-gradient(135deg, 
        rgba(107, 0, 0, 0.65),
        rgba(139, 0, 0, 0.60)
    );
    border-radius: 2.5rem;
    border: 4px solid rgba(255, 215, 0, 0.85);
    backdrop-filter: blur(30px) saturate(160%);
    -webkit-backdrop-filter: blur(30px) saturate(160%);
    box-shadow: 
        0 20px 70px rgba(0, 0, 0, 0.4),
        0 0 80px rgba(255, 215, 0, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.08);
    position: relative;
    overflow: hidden;
}

.hero-text-box::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, 
        rgba(255, 215, 0, 0.08) 0%, 
        transparent 65%
    );
    animation: float 12s ease-in-out infinite;
}

.hero-text-box h1 {
    font-size: clamp(2.8rem, 7.5vw, 5.5rem);
    line-height: 1.15;
    color: var(--text-light);
    text-shadow: 
        0 6px 50px rgba(0, 0, 0, 0.95), 
        0 0 45px rgba(255, 215, 0, 0.5),
        0 2px 10px rgba(0, 0, 0, 1);
    margin-bottom: 2.5rem;
    font-weight: 900;
    letter-spacing: 3.5px;
    position: relative;
    z-index: 1;
}

.hero-text-box h1 span {
    color: var(--isft-gold);
    text-shadow: 
        0 0 60px var(--isft-gold-glow), 
        0 6px 45px rgba(0, 0, 0, 0.95),
        0 2px 10px rgba(0, 0, 0, 1);
    display: block;
    margin-top: 1.2rem;
    font-size: 0.68em;
    font-weight: 900;
    animation: glowPulse 3s infinite;
}

.hero-text-box p {
    font-size: clamp(1.15rem, 2.5vw, 1.5rem);
    color: var(--isft-gold-light);
    text-shadow: 
        0 4px 28px rgba(0, 0, 0, 0.9),
        0 2px 8px rgba(0, 0, 0, 1);
    margin-bottom: 3rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    position: relative;
    z-index: 1;
}

.hero-btn {
    display: inline-block;
    padding: 1.3rem 3.5rem;
    color: var(--isft-red-dark);
    font-weight: 900;
    border-radius: 50px;
    background: linear-gradient(135deg, var(--isft-gold), var(--isft-gold-light));
    box-shadow: 
        var(--shadow-gold), 
        0 12px 35px rgba(185, 28, 46, 0.35),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    border: 3px solid var(--isft-gold);
    transition: var(--transition-base);
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    font-size: 1.05rem;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.hero-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.4), transparent);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
}

.hero-btn:hover::before {
    width: 400%;
    height: 400%;
}

.hero-btn:hover {
    background: transparent;
    color: var(--isft-gold);
    box-shadow: 0 0 0 0.5rem var(--isft-gold-glow), var(--shadow-gold-lg);
    transform: translateY(-5px) scale(1.05);
}

/* === VIDEO SLIDER - NO COLOR INTERFERENCE === */
.isft-hero {
    display: flex;
    background: linear-gradient(135deg, #faf8f5, #ffffff);
    min-height: 100vh;
    overflow: hidden;
    position: relative;
}

.isft-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 70% 30%, rgba(185, 28, 46, 0.03), transparent 80%);
    z-index: 0;
}

.isft-hero-left {
    width: 340px;
    background: linear-gradient(180deg, var(--isft-red-deep), var(--isft-red-dark));
    padding: 4.5rem 3.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: 12px 0 65px rgba(107, 0, 0, 0.7);
    z-index: 10;
    border-right: 5px solid var(--isft-gold);
    position: relative;
}

.isft-hero-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, 
        rgba(255, 215, 0, 0.08) 0%, 
        transparent 70%
    );
    animation: shimmer 15s linear infinite;
    background-size: 200% 200%;
}

.menu-title {
    color: var(--isft-gold);
    font-size: 1.7rem;
    margin-bottom: 4rem;
    letter-spacing: 6px;
    text-transform: uppercase;
    font-weight: 900;
    text-shadow: 0 5px 28px var(--isft-gold-glow);
    text-align: center;
    position: relative;
}

.menu-title::after {
    content: '';
    position: absolute;
    bottom: -1.5rem;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--isft-gold);
    box-shadow: 0 0 22px var(--isft-gold-glow);
}

.isft-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.isft-menu li {
    font-size: 1.12rem;
    color: var(--isft-gold-light);
    padding: 1.3rem 1.9rem;
    cursor: pointer;
    transition: var(--transition-base);
    border-left: 5px solid transparent;
    font-weight: 700;
    border-radius: 1rem;
    margin-bottom: 1.2rem;
    position: relative;
}

.isft-menu li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 100%;
    background: rgba(255, 215, 0, 0.12);
    transition: width 0.4s ease;
    border-radius: 1rem;
    z-index: -1;
}

.isft-menu li:hover::before,
.isft-menu li.active::before {
    width: 100%;
}

.isft-menu li:hover,
.isft-menu li.active {
    color: var(--isft-gold);
    transform: translateX(15px);
    border-left-color: var(--isft-gold);
    text-shadow: 0 0 22px var(--isft-gold-glow);
}

.isft-slider {
    flex: 1;
    display: flex;
    gap: 3.5rem;
    align-items: center;
    overflow-x: scroll;
    scroll-behavior: smooth;
    cursor: grab;
    padding: 4.5rem;
    user-select: none;
    position: relative;
    z-index: 1;
}

.isft-slider::-webkit-scrollbar { display: none; }

.isft-slide {
    position: relative;
    flex: 0 0 82%;
    height: 88vh;
    border-radius: 2.5rem;
    overflow: hidden;
    scroll-snap-align: center;
    transition: var(--transition-base);
    border: 5px solid var(--isft-gold);
    box-shadow: var(--shadow-red);
}

.isft-slide:hover {
    transform: scale(1.015);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
}

.video-layer {
    position: relative;
    width: 100%;
    height: 100%;
}

.video-layer video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    /* Pure video - maximum clarity */
    filter: brightness(1.48) contrast(1.42) saturate(1.38);
    -webkit-filter: brightness(1.48) contrast(1.42) saturate(1.38);
}

/* MINIMAL VIDEO OVERLAY - Only 8-12% opacity */
.video-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, 
        rgba(0, 0, 0, 0.08) 0%, 
        rgba(0, 0, 0, 0.12) 100%
    );
    z-index: 1;
}

/* TRANSPARENT SLIDE CONTENT - Smaller & Compact */
.slide-content {
    position: absolute;
    left: 3%;
    right: 3%;
    bottom: 3%;
    z-index: 2;
    /* Ultra transparent glass */
    background: linear-gradient(135deg, 
        rgba(255, 248, 240, 0.92), 
        rgba(245, 230, 179, 0.90)
    );
    backdrop-filter: blur(25px) saturate(150%);
    -webkit-backdrop-filter: blur(25px) saturate(150%);
    padding: 2.8rem;
    border-radius: 2rem;
    box-shadow: 
        var(--shadow-red),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    border: 4px solid var(--isft-gold);
    overflow: hidden;
}

.slide-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 50%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255, 215, 0, 0.15), 
        transparent
    );
    transition: left 0.8s ease;
}

.slide-content:hover::before {
    left: 150%;
}

.slide-title {
    font-size: clamp(1.9rem, 4vw, 3rem);
    font-weight: 900;
    color: var(--isft-red-dark);
    margin-bottom: 1.5rem;
    letter-spacing: 1.5px;
    text-shadow: 0 2px 15px rgba(185, 28, 46, 0.2);
    line-height: 1.2;
}

.slide-text {
    font-size: clamp(0.95rem, 1.8vw, 1.15rem);
    color: var(--text-dark);
    margin-bottom: 2rem;
    line-height: 1.85;
    font-weight: 500;
}

.btn-read {
    display: inline-block;
    color: var(--text-light);
    font-weight: 900;
    border: 3px solid var(--isft-red-primary);
    border-radius: 50px;
    padding: 1rem 2.8rem;
    transition: var(--transition-base);
    background: linear-gradient(135deg, var(--isft-red-primary), var(--isft-red-dark));
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.95rem;
    box-shadow: var(--shadow-red);
    position: relative;
    overflow: hidden;
}

.btn-read::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.35), transparent);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s ease, height 0.6s ease;
}

.btn-read:hover::before {
    width: 400%;
    height: 400%;
}

.btn-read:hover {
    background: var(--isft-gold);
    color: var(--isft-red-dark);
    border-color: var(--isft-gold);
    box-shadow: var(--shadow-gold-lg);
    transform: translateY(-4px) scale(1.05);
}

/* === RESPONSIVE SLIDE CONTENT === */
@media (max-width: 1399px) {
    .slide-content {
        padding: 2.5rem;
        left: 2.5%;
        right: 2.5%;
        bottom: 2.5%;
    }
}

@media (max-width: 1199px) {
    .isft-hero-left {
        display: none;
    }
    
    .slide-content {
        padding: 2.3rem;
    }
    
    .hero-text-box {
        padding: 3.5rem 3rem;
    }
}

@media (max-width: 991px) {
    .slide-content {
        padding: 2.2rem;
        left: 2%;
        right: 2%;
        bottom: 2%;
    }
}

@media (max-width: 767px) {
    .isft-gallery-hero {
        min-height: 90vh;
    }
    
    .slide-content {
        padding: 2rem 1.8rem;
        border: 3px solid var(--isft-gold);
    }
    
    .hero-text-box {
        padding: 3rem 2.5rem;
        border: 3px solid rgba(255, 215, 0, 0.85);
    }
    
    .btn-read {
        padding: 0.95rem 2.5rem;
        font-size: 0.9rem;
    }
}

@media (max-width: 575px) {
    .slide-content {
        padding: 1.8rem 1.6rem;
        border-radius: 1.8rem;
    }
    
    .slide-title {
        margin-bottom: 1.2rem;
    }
    
    .slide-text {
        margin-bottom: 1.8rem;
    }
    
    .hero-text-box {
        padding: 2.8rem 2.2rem;
        border-radius: 2.2rem;
    }
}

@media (max-width: 400px) {
    .slide-content {
        padding: 1.6rem 1.4rem;
    }
    
    .hero-text-box {
        padding: 2.5rem 2rem;
    }
}

/* === VIDEO MODAL === */
.modal-content {
    background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark));
    border-radius: 2.5rem;
    border: 5px solid var(--isft-gold);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
}

.video-responsive {
    width: 100%;
    height: 80vh;
    object-fit: contain;
    background: #000;
    border-radius: 2rem;
    filter: brightness(1.45) contrast(1.40) saturate(1.35);
    -webkit-filter: brightness(1.45) contrast(1.40) saturate(1.35);
}

/* === RECTOR & OTHER SECTIONS === */
.welcome-section {
    background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark));
    border-radius: 2.5rem;
    padding: 5rem 4.5rem;
    color: var(--text-light);
    box-shadow: var(--shadow-red-lg);
    transition: var(--transition-smooth);
    position: relative;
    overflow: hidden;
    border: 5px solid var(--isft-gold);
}

.welcome-section::before {
    content: "";
    position: absolute;
    top: -70%;
    right: -70%;
    width: 140%;
    height: 140%;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.12), transparent 70%);
    z-index: 0;
}

.welcome-section:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
}

.welcome-message {
    color: var(--isft-gold);
    font-weight: 900;
    font-size: 3rem;
    margin-bottom: 3.5rem;
    text-transform: uppercase;
    position: relative;
    z-index: 1;
    letter-spacing: 2.5px;
    text-shadow: 0 0 30px var(--isft-gold-glow);
}

.welcome-message::after {
    content: "";
    position: absolute;
    bottom: -1.5rem;
    left: 0;
    width: 180px;
    height: 7px;
    background: linear-gradient(90deg, var(--isft-gold), var(--isft-gold-light));
    border-radius: 10px;
    box-shadow: 0 0 30px var(--isft-gold-glow);
}

.text-justify {
    color: var(--isft-gold-light);
    font-size: 1.18rem;
    line-height: 2.2;
    position: relative;
    z-index: 1;
    font-weight: 500;
}

.modern-photo-card {
    background: linear-gradient(135deg, 
        rgba(255, 215, 0, 0.15), 
        rgba(185, 28, 46, 0.08)
    );
    border-radius: 2.5rem;
    box-shadow: var(--shadow-gold);
    padding: 2rem;
    transition: var(--transition-smooth);
    border: 5px solid var(--isft-gold);
}

.modern-photo-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-gold-lg), var(--shadow-red);
}

.modern-photo {
    border-radius: 2rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    transition: var(--transition-base);
    width: 100%;
    height: auto;
    border: 5px solid var(--isft-gold);
    filter: brightness(1.38) contrast(1.34) saturate(1.30);
    -webkit-filter: brightness(1.38) contrast(1.34) saturate(1.30);
}

.modern-photo-card:hover .modern-photo {
    transform: scale(1.03);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.6);
}

blockquote {
    border-left: 7px solid var(--isft-gold);
    padding-left: 2.8rem;
    font-size: 1.12rem;
    color: var(--isft-red-dark);
    background: linear-gradient(90deg, 
        rgba(255, 215, 0, 0.15), 
        transparent
    );
    border-radius: 1.5rem;
    line-height: 2.1;
    margin-top: 2.8rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    padding: 2rem 2.8rem;
    font-weight: 500;
}

.c-btn-detailed {
    font-weight: 900;
    font-size: 1.12rem;
    color: var(--text-light) !important;
    background: linear-gradient(135deg, var(--isft-red-primary), var(--isft-red-dark));
    border: 4px solid var(--isft-gold);
    transition: var(--transition-base);
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    padding: 1.2rem 3.2rem;
    box-shadow: var(--shadow-red);
}

.c-btn-detailed:hover {
    background: var(--isft-gold);
    color: var(--isft-red-dark) !important;
    box-shadow: 0 0 0 0.4rem var(--isft-gold-glow), var(--shadow-gold-lg);
    transform: translateY(-5px);
}

/* === ANNOUNCEMENTS, FACULTIES, STATS === */
.announcements-section,
.faculties-section {
    background: linear-gradient(180deg, var(--surface-light), #fafafa);
    padding: 6.5rem 1.5rem;
    position: relative;
}

.announcements-section::before,
.faculties-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, rgba(185, 28, 46, 0.025), transparent 80%);
    z-index: 0;
}

.c-section-title,
.section-title {
    color: var(--isft-red-dark);
    font-weight: 900;
    text-transform: uppercase;
    margin-bottom: 5rem;
    letter-spacing: 4px;
    position: relative;
    font-size: clamp(2.8rem, 6vw, 4.5rem);
    z-index: 1;
    text-shadow: 0 2px 20px rgba(185, 28, 46, 0.2);
}

.c-section-title::after,
.section-title::after {
    content: "";
    position: absolute;
    bottom: -2rem;
    left: 50%;transform: translateX(-50%);
    width: 180px;
    height: 7px;
    background: linear-gradient(90deg, var(--isft-red-primary), var(--isft-gold));
    border-radius: 10px;
    box-shadow: 0 0 30px rgba(185, 28, 46, 0.4);
}

.section-subtitle {
    color: var(--text-dark);
    font-weight: 600;
    max-width: 850px;
    margin: 0 auto;
    font-size: 1.25rem;
    position: relative;
    z-index: 1;
}

.card {
    border-radius: 2.5rem;
    background: var(--surface-light);
    box-shadow: var(--shadow-red);
    transition: var(--transition-base);
    border: 5px solid var(--isft-gold);
    position: relative;
    z-index: 1;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
}

.card-header {
    background: linear-gradient(135deg, 
        var(--isft-red-deep), 
        var(--isft-red-dark)
    ) !important;
    color: var(--isft-gold) !important;
    border-bottom: 5px solid var(--isft-gold) !important;
    font-weight: 900;
    border-radius: 2.5rem 2.5rem 0 0 !important;
    padding: 2.8rem;
    letter-spacing: 2.5px;
    font-size: 1.45rem;
    text-shadow: 0 0 20px var(--isft-gold-glow);
}

.notice-scroll {
    max-height: 520px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--isft-gold) var(--isft-gold-light);
}

.notice-scroll::-webkit-scrollbar {
    width: 14px;
}

.notice-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--isft-gold), var(--isft-gold-dark));
    border-radius: 10px;
}

.notice-scroll::-webkit-scrollbar-track {
    background: var(--isft-gold-light);
    border-radius: 10px;
}

.notice-item {
    transition: var(--transition-base);
    padding: 1.3rem;
    border-radius: 1.5rem;
}

.notice-item:hover {
    transform: translateX(12px);
    background: linear-gradient(90deg, 
        rgba(255, 215, 0, 0.12), 
        transparent
    );
}

.notice-link {
    transition: var(--transition-base);
    text-decoration: none;
    color: var(--text-dark);
    font-weight: 700;
}

.notice-link:hover {
    color: var(--isft-red-primary) !important;
}

.accent-link {
    color: var(--isft-red-primary) !important;
    transition: var(--transition-base);
    font-weight: 800;
}

.accent-link:hover {
    color: var(--isft-red-dark) !important;
    text-decoration: underline;
    text-underline-offset: 3px;
}

.pdf-badge {
    font-size: 0.95rem;
    transition: var(--transition-base);
    background: var(--isft-gold) !important;
    color: var(--isft-red-dark) !important;
    font-weight: 900;
    padding: 0.65rem 1.3rem;
}

.notice-link:hover .pdf-badge {
    background: var(--isft-red-primary) !important;
    color: var(--text-light) !important;
    transform: scale(1.15);
}

.date-box {
    min-width: 95px;
    background: linear-gradient(135deg, var(--isft-gold-light), var(--isft-gold));
    border: 4px solid var(--isft-gold-dark);
    border-radius: 1.5rem;
    padding: 1.1rem;
    box-shadow: 0 5px 20px var(--isft-gold-glow);
}

.faculty-card {
    background: var(--surface-light);
    border-radius: 2.5rem;
    padding: 4rem 3.5rem;
    box-shadow: var(--shadow-red);
    transition: var(--transition-smooth);
    cursor: pointer;
    border: 5px solid var(--isft-gold);
    text-align: center;
    height: 100%;
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.faculty-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, 
        rgba(255, 215, 0, 0.08) 0%, 
        transparent 60%
    );
    opacity: 0;
    transition: opacity 0.6s ease;
}

.faculty-card:hover::before {
    opacity: 1;
    animation: float 6s ease-in-out infinite;
}

.faculty-card:hover {
    transform: translateY(-15px) scale(1.05);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold-lg);
}

.faculty-icon {
    font-size: 5.5rem;
    color: var(--isft-red-primary);
    margin-bottom: 2.8rem;
    transition: var(--transition-base);
    filter: drop-shadow(0 5px 20px rgba(185, 28, 46, 0.3));
}

.faculty-card:hover .faculty-icon {
    transform: rotate(15deg) scale(1.7);
    color: var(--isft-gold);
    filter: drop-shadow(0 10px 40px var(--isft-gold-glow));
}

.faculty-title {
    color: var(--isft-red-dark);
    font-weight: 900;
    margin-bottom: 2rem;
    letter-spacing: 1.5px;
    font-size: 1.6rem;
}

.faculty-text {
    color: var(--text-dark);
    line-height: 2;
    font-size: 1.15rem;
    font-weight: 500;
}

.stats-section {
    background: linear-gradient(135deg, 
        var(--isft-red-deep) 0%, 
        var(--isft-red-dark) 100%
    );
    color: var(--text-light);
    padding: 6.5rem 1.5rem;
    position: relative;
    overflow: hidden;
}

.stats-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, rgba(255, 215, 0, 0.15), transparent 70%);
    animation: shimmer 20s linear infinite;
    background-size: 200% 200%;
}

.stat-card {
    background: linear-gradient(135deg, 
        rgba(255, 215, 0, 0.15), 
        rgba(255, 215, 0, 0.08)
    );
    border-radius: 2.5rem;
    padding: 4rem 3rem;
    box-shadow: var(--shadow-red);
    transition: var(--transition-smooth);
    border: 5px solid var(--isft-gold);
    text-align: center;
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.2), transparent);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.8s ease, height 0.8s ease;
}

.stat-card:hover::before {
    width: 400%;
    height: 400%;
}

.stat-card:hover {
    transform: translateY(-15px) scale(1.1);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold-lg);
    background: linear-gradient(135deg, 
        rgba(255, 215, 0, 0.25), 
        rgba(255, 215, 0, 0.15)
    );
}

.stat-value {
    color: var(--isft-gold);
    font-size: clamp(3.5rem, 7vw, 5.5rem);
    font-weight: 900;
    margin-bottom: 2.2rem;
    text-shadow: 0 0 50px var(--isft-gold-glow);
    animation: glowPulse 3s infinite;
}

.stat-title {
    color: var(--isft-gold-light);
    font-weight: 900;
    font-size: 1.25rem;
    text-transform: uppercase;
    letter-spacing: 2.5px;
}

/* === SCROLL TO TOP === */
.scroll-to-top {
    position: fixed;
    bottom: 2.5rem;
    right: 2.5rem;
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--isft-gold), var(--isft-gold-light));
    color: var(--isft-red-dark);
    border: 4px solid var(--isft-gold);
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1.7rem;
    z-index: 1000;
    transition: var(--transition-base);
    box-shadow: var(--shadow-gold);
}

.scroll-to-top:hover {
    transform: translateY(-8px) scale(1.2);
    box-shadow: var(--shadow-gold-lg);
    animation: glowPulse 2s infinite;
    background: linear-gradient(135deg, var(--isft-red-primary), var(--isft-red-dark));
    color: var(--isft-gold);
}

/* === RESPONSIVE DESIGN === */
@media (max-width: 1199px) {
    .hero-text-box {
        padding: 3.5rem 3rem;
        max-width: 750px;
    }
    
    .welcome-section {
        padding: 4rem 3.5rem;
    }
    
    .welcome-message {
        font-size: 2.5rem;
    }
    
    .modern-photo-card {
        max-width: 400px;
        margin: 2.8rem auto 0;
    }
}

@media (max-width: 767px) {
    .isft-gallery-hero {
        min-height: 85vh;
    }
    
    .hero-text-box {
        padding: 3rem 2.5rem;
    }
    
    .welcome-section {
        padding: 3.5rem 2.8rem;
        border: 4px solid var(--isft-gold);
    }
    
    .welcome-message {
        font-size: 2.2rem;
        margin-bottom: 2.8rem;
    }
    
    .text-justify {
        font-size: 1.1rem;
        line-height: 2;
    }
    
    .modern-photo-card {
        max-width: 360px;
        padding: 1.8rem;
        border: 4px solid var(--isft-gold);
    }
    
    .modern-photo {
        border: 4px solid var(--isft-gold);
    }
    
    blockquote {
        font-size: 1.08rem;
        padding: 1.8rem 2.2rem;
        border-left: 6px solid var(--isft-gold);
    }
    
    .c-btn-detailed {
        font-size: 1.05rem;
        padding: 1rem 2.5rem;
    }
    
    .announcements-section,
    .faculties-section {
        padding: 5.5rem 1.5rem;
    }
    
    .c-section-title,
    .section-title {
        font-size: 2.5rem;
        margin-bottom: 4rem;
    }
    
    .card {
        border: 4px solid var(--isft-gold);
    }
    
    .card-header {
        padding: 2.2rem;
        font-size: 1.25rem;
        border-bottom: 4px solid var(--isft-gold) !important;
    }
    
    .notice-scroll {
        max-height: 480px;
    }
    
    .date-box {
        min-width: 85px;
        padding: 0.95rem;
        border: 3px solid var(--isft-gold-dark);
    }
    
    .faculty-card {
        padding: 3.5rem 2.8rem;
        border: 4px solid var(--isft-gold);
    }
    
    .faculty-icon {
        font-size: 5rem;
    }
    
    .faculty-title {
        font-size: 1.45rem;
    }
    
    .stat-card {
        padding: 3.5rem 2.5rem;
        border: 4px solid var(--isft-gold);
    }
    
    .stat-value {
        font-size: 4rem;
    }
    
    .stat-title {
        font-size: 1.1rem;
    }
}

@media (max-width: 575px) {
    .isft-gallery-hero {
        min-height: 80vh;
    }
    
    .hero-text-box {
        padding: 2.8rem 2.2rem;
        border: 3px solid rgba(255, 215, 0, 0.85);
        border-radius: 2.2rem;
    }
    
    .hero-text-box h1 {
        margin-bottom: 2rem;
        letter-spacing: 2px;
    }
    
    .hero-text-box h1 span {
        margin-top: 1rem;
    }
    
    .hero-text-box p {
        margin-bottom: 2.5rem;
        letter-spacing: 1px;
    }
    
    .hero-btn {
        padding: 1.2rem 3rem;
        font-size: 1rem;
        letter-spacing: 2px;
    }
    
    .isft-slider {
        padding: 2.5rem 1rem;
        gap: 2.8rem;
    }
    
    .isft-slide {
        flex: 0 0 92%;
        height: 75vh;
        border-radius: 2rem;
        border: 3px solid var(--isft-gold);
    }
    
    .welcome-section {
        padding: 3rem 2.2rem;
        border-radius: 2rem;
        border: 3px solid var(--isft-gold);
    }
    
    .welcome-message {
        font-size: 1.9rem;
        margin-bottom: 2.2rem;
        letter-spacing: 1.5px;
    }
    
    .welcome-message::after {
        width: 130px;
        height: 6px;
    }
    
    .text-justify {
        font-size: 1.05rem;
        line-height: 1.95;
    }
    
    .modern-photo-card {
        max-width: 100%;
        padding: 1.5rem;
        border: 3px solid var(--isft-gold);
        border-radius: 2rem;
    }
    
    .modern-photo {
        border: 3px solid var(--isft-gold);
    }
    
    blockquote {
        font-size: 1.05rem;
        padding: 1.5rem 1.8rem;
        border-left: 5px solid var(--isft-gold);
    }
    
    .c-btn-detailed {
        font-size: 1rem;
        padding: 1rem 2.5rem;
    }
    
    .announcements-section,
    .faculties-section {
        padding: 4.5rem 1.2rem;
    }
    
    .c-section-title,
    .section-title {
        font-size: 2.2rem;
        margin-bottom: 3.5rem;
        letter-spacing: 2.5px;
    }
    
    .c-section-title::after,
    .section-title::after {
        width: 130px;
        height: 6px;
        bottom: -1.8rem;
    }
    
    .card {
        border-radius: 2rem;
        border: 3px solid var(--isft-gold);
    }
    
    .card-header {
        padding: 1.8rem;
        border-radius: 2rem 2rem 0 0 !important;
        border-bottom: 3px solid var(--isft-gold) !important;
    }
    
    .card-header h3 {
        font-size: 1.15rem;
        margin: 0;
    }
    
    .notice-scroll {
        max-height: 450px;
        padding: 1rem;
    }
    
    .notice-item {
        padding: 1.1rem;
    }
    
    .date-box {
        min-width: 78px;
        padding: 0.8rem;
        border: 3px solid var(--isft-gold-dark);
    }
    
    .date-box h4 {
        font-size: 1.6rem;
    }
    
    .date-box p {
        font-size: 0.95rem;
    }
    
    .notice-link {
        font-size: 1rem;
    }
    
    .pdf-badge {
        font-size: 0.9rem;
        padding: 0.55rem 1.1rem;
    }
    
    .section-subtitle {
        font-size: 1.1rem;
    }
    
    .faculty-card {
        padding: 3rem 2.2rem;
        border-radius: 2rem;
        border: 3px solid var(--isft-gold);
    }
    
    .faculty-icon {
        font-size: 4.5rem;
        margin-bottom: 2.2rem;
    }
    
    .faculty-title {
        font-size: 1.35rem;
        margin-bottom: 1.8rem;
    }
    
    .faculty-text {
        font-size: 1.08rem;
    }
    
    .stat-card {
        padding: 3rem 2rem;
        border-radius: 2rem;
        border: 3px solid var(--isft-gold);
    }
    
    .stat-value {
        font-size: 3.2rem;
        margin-bottom: 1.8rem;
    }
    
    .stat-title {
        font-size: 1.05rem;
    }
    
    .scroll-to-top {
        width: 58px;
        height: 58px;
        font-size: 1.5rem;
        bottom: 2rem;
        right: 2rem;
        border: 3px solid var(--isft-gold);
    }
}

@media (max-width: 400px) {
    .isft-gallery-hero {
        min-height: 75vh;
    }
    
    .hero-text-box {
        padding: 2.5rem 2rem;
    }
    
    .hero-btn {
        padding: 1.1rem 2.5rem;
        font-size: 0.95rem;
    }
    
    .isft-slide {
        height: 70vh;
    }
    
    .welcome-section {
        padding: 2.5rem 1.8rem;
    }
    
    .welcome-message {
        font-size: 1.7rem;
    }
    
    .text-justify {
        font-size: 1rem;
    }
    
    .c-section-title,
    .section-title {
        font-size: 1.9rem;
    }
    
    .card-header h3 {
        font-size: 1.05rem;
    }
    
    .faculty-icon {
        font-size: 4rem;
    }
    
    .faculty-title {
        font-size: 1.2rem;
    }
    
    .stat-value {
        font-size: 2.8rem;
    }
    
    .stat-title {
        font-size: 0.95rem;
    }
}

/* === UTILITY CLASSES === */
.text-red { color: var(--isft-red-primary) !important; }
.text-gold { color: var(--isft-gold) !important; }
.bg-red { background-color: var(--isft-red-primary) !important; }
.bg-gold { background-color: var(--isft-gold) !important; }
.border-red { border-color: var(--isft-red-primary) !important; }
.border-gold { border-color: var(--isft-gold) !important; }

/* === PRINT STYLES === */
@media print {
    .isft-hero-left,
    .scroll-to-top,
    .btn,
    .hero-btn,
    .btn-read,
    .c-btn-detailed {
        display: none !important;
    }
    
    .isft-gallery-hero,
    .isft-slide {
        page-break-inside: avoid;
    }
    
    * {
        box-shadow: none !important;
        text-shadow: none !important;
    }
}

/* === ACCESSIBILITY === */
@media (prefers-contrast: high) {
    :root {
        --isft-red-primary: #cc0000;
        --isft-gold: #ffdd00;
    }
    
    .isft-overlay,
    .video-overlay {
        opacity: 0.5;
    }
}

@media (prefers-contrast: more) {
    body {
        font-weight: 600;
    }
    
    .hero-text-box,
    .slide-content,
    .welcome-section {
        border-width: 5px;
    }
}

/* === 4K & RETINA OPTIMIZATION === */
@media 
    only screen and (-webkit-min-device-pixel-ratio: 2),
    only screen and (min-resolution: 192dpi),
    only screen and (min-resolution: 2dppx) {
    
    img, video {
        filter: brightness(1.45) contrast(1.40) saturate(1.35);
        -webkit-filter: brightness(1.45) contrast(1.40) saturate(1.35);
    }
}

@media (min-width: 3840px) {
    img, video {
        filter: brightness(1.42) contrast(1.38) saturate(1.32);
        -webkit-filter: brightness(1.42) contrast(1.38) saturate(1.32);
    }
}

@media (dynamic-range: high) {
    img, video {
        filter: brightness(1.40) contrast(1.36) saturate(1.30);
        -webkit-filter: brightness(1.40) contrast(1.36) saturate(1.30);
    }
}


/* ==== NO TINT: media rangini o'zgartirmang ==== */
/* Global/klass darajasida berilgan har qanday filterlarni bekor qiladi */
img, video,
.media-ultra-clear,
.video-layer video,
.hero-background img,
.video-responsive {
  filter: none !important;
  -webkit-filter: none !important;
  mix-blend-mode: normal !important;
}

/* ==== OVERLAY: faqat neytral qoramtir gradient (matn ko'rinishi uchun) ==== */
/* Qizil komponentlarni olib tashladik */
.isft-overlay,
.video-overlay {
  background: linear-gradient(
    180deg,
    rgba(0,0,0,0.08) 0%,
    rgba(0,0,0,0.12) 35%,
    rgba(0,0,0,0.15) 65%,
    rgba(0,0,0,0.20) 100%
  ) !important;
}

/* (ixtiyoriy) Agar ozgina tiniqlik xohlasangiz, rangni buzmaydi: */
.media-clarity {
  filter: contrast(1.06) brightness(1.02) saturate(1.00) !important;
  -webkit-filter: contrast(1.06) brightness(1.02) saturate(1.00) !important;
}

/* === HERO TEXT BOX: ISFT RED GLASS (shaffof) === */
:root{
  --isft-red: #b91c2e;   /* ISFT brend qizili */
  --isft-red-deep: #8b0000;
}

/* Matn qutisi – qizil shaffof shisha effekti */
.hero-text-box{
  /* juda yengil qizil tint, rasm tiniqligini saqlaydi */
  background: linear-gradient(135deg,
              rgba(185, 28, 46, 0.16),   /* #b91c2e @16% */
              rgba(139, 0, 0, 0.14))     /* #8b0000 @14% */
              !important;
  border: 1px solid rgba(185, 28, 46, 0.25) !important; /* nazokatli kontur */
  border-radius: 24px !important;

  /* sokin shisha */
  backdrop-filter: blur(10px) saturate(120%) !important;
  -webkit-backdrop-filter: blur(10px) saturate(120%) !important;

  /* engil soya – o‘qishni yengillashtiradi */
  box-shadow: 0 14px 40px rgba(0,0,0,0.22) !important;
}

/* Matn – toza oq, HECH QANDAY oltin glowlarsiz */
.hero-text-box h1,
.hero-text-box p{
  color: #fff !important;
  text-shadow: 0 2px 8px rgba(0,0,0,0.7) !important;
}
.hero-text-box h1 span{
  color: #fff !important;
  text-shadow: 0 2px 8px rgba(0,0,0,0.75) !important;
  animation: none !important;
}

/* Tugma – ISFT qizil gradent, minimal */
.hero-btn{
  background: linear-gradient(135deg, var(--isft-red), var(--isft-red-deep)) !important;
  color: #fff !important;
  border: 1px solid rgba(185, 28, 46, 0.35) !important;
}
.hero-btn:hover{
  background: rgba(185, 28, 46, 0.22) !important; /* shaffof hover */
  color: #fff !important;
  border-color: rgba(185, 28, 46, 0.5) !important;
  box-shadow: 0 0 0 6px rgba(185, 28, 46, 0.12) !important;
}

/* Mobilga yanada yengilroq tint – rasm ko‘proq ko‘rinsin */
@media (max-width: 575px){
  .hero-text-box{
    background: linear-gradient(135deg,
                rgba(185, 28, 46, 0.12),
                rgba(139, 0, 0, 0.10)) !important;
    border-color: rgba(185, 28, 46, 0.2) !important;
    backdrop-filter: blur(8px) saturate(115%) !important;
    -webkit-backdrop-filter: blur(8px) saturate(115%) !important;
  }
}

/* ================================
   PASTDAGI BO'LIMLARNI YUMSHATISH
   (qisqacha ma'lumotdan keyin)
================================ */

/* 1) Pastdagi bo'limlarda media filtrlari O'CHIRILADI */
.welcome-section img,
.announcements-section img, .announcements-section video,
.faculties-section img, .faculties-section video,
.stats-section img, .stats-section video {
  filter: none !important;
  -webkit-filter: none !important;
}

/* 2) Fonlarni “soft” qilish (kamroq kontrast/yorqinlik) */
.announcements-section,
.faculties-section {
  background: #f7f7f7 !important;             /* och kulrang */
}
.stats-section{
  background: linear-gradient(135deg, #5a0f17 0%, #6e121c 100%) !important; /* qizilni biroz to'qroq */
}



.card-header {
  text-shadow: none !important;
  border-bottom: 2px solid rgba(212,175,55,0.35) !important;
  padding: 1.8rem !important; /* balandlikni ham biroz kamaytirish */
}


.pdf-badge{
  background: rgba(212,175,55,0.65) !important;
  /* color: #2c1810 !important; */
}
.notice-link:hover .pdf-badge{
  background: rgba(185,28,46,0.25) !important; qizil ham shaffof
  color: #fff !important;
  transform: none !important;
}



/* 7) Statistika blokidagi oltin “pulse/glow”ni o‘chirish */
.stat-value{
  text-shadow: none !important;
  animation: none !important;
}
.stat-card::before{ display: none !important; }

/* 8) Matn kontrastini ko'zga qulay qilish */
.section-subtitle, .faculty-text, .notice-link, .stat-title{
  /* color: #2a2a2a !important; */
}



/* === END OF STYLESHEET === */
</style>
<body>


  {{-- === NAVBAR === --}}
  @include('navbar')

  {{-- === HERO HEADER === --}}
  <section class="isft-gallery-hero position-relative">
    <div class="isft-overlay"></div>

    <div class="hero-background media-container">
      <img src="{{ asset('assets/images/university/about1.jpg') }}"
           alt="ISFT Campus"
           loading="eager"
           class="media-ultra-clear">
    </div>

    <div class="hero-content-wrapper">
      <div class="hero-text-box text-center home-fadeUp">
        <h1 class="fw-bold">ISFT <span>Samarkand</span></h1>
        <p>{{ __('home.hero.slides.s1.text') }}</p>
        <a href="#faculty" class="hero-btn">{{ __('home.common.learn_more') }}</a>
      </div>
    </div>
  </section>

  {{-- === VIDEO SLIDER === --}}
  <section class="isft-hero">
    <div class="isft-hero-left">
      <h3 class="menu-title">ISFT</h3>
      <ul class="isft-menu" id="slideMenu">
        <li class="active" data-index="0">{{ __('home.hero.slides.s1.title') }}</li>
        <li data-index="1">{{ __('home.hero.slides.s2.title') }}</li>
        <li data-index="2">{{ __('home.hero.slides.s3.title') }}</li>
        <li data-index="3">{{ __('home.hero.slides.s4.title') }}</li>
      </ul>
    </div>

    <div class="isft-slider" id="autoSlider">
      @php
        $slides = [
          ['video'=>asset('assets/video/isft_intro.mp4'),'title'=>__('home.hero.slides.s1.title'),'text'=>__('home.hero.slides.s1.text')],
          ['video'=>asset('assets/video/student_life.mp4'),'title'=>__('home.hero.slides.s2.title'),'text'=>__('home.hero.slides.s2.text')],
          ['video'=>asset('assets/video/isft_campus.mp4'),'title'=>__('home.hero.slides.s3.title'),'text'=>__('home.hero.slides.s3.text')],
          ['video'=>asset('assets/video/learning_process.mp4'),'title'=>__('home.hero.slides.s4.title'),'text'=>__('home.hero.slides.s4.text')],
        ];
      @endphp

      @foreach($slides as $index => $slide)
        <div class="isft-slide media-container" data-index="{{ $index }}">
          <div class="video-layer">
            <video autoplay muted loop playsinline preload="metadata" class="media-ultra-clear">
              <source src="{{ $slide['video'] }}" type="video/mp4">
            </video>
            <div class="video-overlay"></div>
          </div>

          <div class="slide-content">
            <h2 class="slide-title">{{ $slide['title'] }}</h2>
            <p class="slide-text">{{ $slide['text'] }}</p>
            <button class="btn-read"
                    data-bs-toggle="modal"
                    data-bs-target="#videoModal"
                    data-video="{{ $slide['video'] }}"
                    aria-label="{{ __('home.common.learn_more') }}">
              {{ __('home.common.learn_more') }}
            </button>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  {{-- === VIDEO MODAL === --}}
  <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark text-white">
        <div class="modal-header border-0">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('home.common.view') }}"></button>
        </div>
        <div class="modal-body p-0 d-flex justify-content-center align-items-center">
          <video id="isftVideo" class="video-responsive" controls playsinline></video>
        </div>
      </div>
    </div>
  </div>

  {{-- === RECTOR SECTION === --}}
  <section class="container my-5">
    <div class="row align-items-start g-4">
      <div class="col-md-8 mb-4 mb-md-0">
        <div class="welcome-section">
          <h2 class="welcome-message mb-4">
            {!! __('home.welcome.title', ['branch' => '<span class="fw-bold">ISFT Samarqand Filiali</span>']) !!}
          </h2>

          <p class="text-justify lh-lg">
            {!! __('home.welcome.p1') !!}<br><br>
            {!! __('home.welcome.p2') !!}<br><br>
            {!! __('home.welcome.p3') !!}<br><br>
            {!! __('home.welcome.p4') !!}<br><br>
            {!! __('home.welcome.p5') !!}<br><br>

            <span class="fw-bold" style="color: var(--isft-gold);">
              {{ __('home.welcome.closing') }}
            </span>
          </p>
        </div>
      </div>

      <div class="col-md-4 mt-4 mt-md-0 text-center">
        <div class="modern-photo-card mx-auto">
          <div class="photo-frame media-container">
            <img style="height: 400px; width: 300px; object-fit: cover; object-position: top;"
                 src="{{ asset('assets/images/rectors/rectors.jpg') }}"
                 alt="{{ __('home.rector.photo_alt') }}"
                 class="modern-photo"
                 loading="lazy"
                 decoding="async">
          </div>
        </div>

        <p class="fw-bold fs-5 mt-3 mb-0" style="color: var(--isft-gold);">
          {{ __('home.rector.name', ['name' => "Prof. Dr. Rektor to'liq ismi"]) }}
        </p>
        <p class="text-muted mb-3">{{ __('home.rector.position') }}</p>

        <blockquote class="rector-quote fst-italic text-start px-3 py-3 mt-4">
          "{{ __('home.rector.quote') }}"
          <br>
          <a href="{{ route('vc-message') }}"
             class="btn mt-3 px-4 py-2 rounded-pill shadow-sm c-btn-detailed">
            {{ __('home.welcome.read_more') }}
          </a>
        </blockquote>
      </div>
    </div>
  </section>

{{-- === ANNOUNCEMENTS (ADMIN PANELDAN - RASMIY E'LONLAR) === --}}
  @if($announcements && $announcements->count() > 0)
  <section class="announcements-admin-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">📢 {{ __('Rasmiy E\'lonlar') }}</h2>
        <p class="section-subtitle">{{ __('Admin paneldan yuklangan rasmiy e\'lonlar') }}</p>
      </div>

      <div class="row justify-content-center g-4">
        @foreach($announcements->take(3) as $announcement)
          <div class="col-12 col-md-6 col-lg-4">
            <div class="announcement-card h-100">
              {{-- Rasm --}}
              @if($announcement->image_path)
                <div class="announcement-image-wrapper">
                  <img src="{{ asset('storage/' . $announcement->image_path) }}" 
                       alt="{{ $announcement->title }}"
                       class="announcement-image"
                       loading="lazy"
                       decoding="async">
                </div>
              @else
                <div class="announcement-image-placeholder">
                  <i class="bi bi-megaphone-fill"></i>
                </div>
              @endif

              {{-- Kontent --}}
              <div class="announcement-content">
                <span class="announcement-badge">{{ __('Admin E\'lon') }}</span>
                <h3 class="announcement-title">{{ $announcement->title }}</h3>
                <p class="announcement-text">
                  {{ \Illuminate\Support\Str::limit($announcement->description ?? '', 100) }}
                </p>
              </div>

              {{-- Footer --}}
              <div class="announcement-footer">
                <small class="text-muted">
                  {{ $announcement->created_at->timezone('Asia/Tashkent')->format('d.m.Y') }}
                </small>
                <a href="#" class="btn btn-sm btn-outline-gold">{{ __('Batafsil') }}</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if($announcements->count() > 3)
        <div class="text-center mt-5">
          <a href="{{ route('admin.announcements.index') }}" class="btn btn-lg btn-outline-light">
            {{ __('Barcha E\'lonlar') }}
          </a>
        </div>
      @endif
    </div>
  </section>
  @endif

  {{-- === ADMIN EVENTS SECTION === --}}
  @if($admin_events && $admin_events->count() > 0)
  <section class="admin-events-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">🎉 {{ __('Institutning Tadbirlari') }}</h2>
        <p class="section-subtitle">{{ __('Admin paneldan yuklangan eng so\'nggi tadbirlar') }}</p>
      </div>

      <div class="row justify-content-center g-4">
        @foreach($admin_events->take(4) as $event)
          <div class="col-12 col-sm-6 col-lg-3">
            <div class="event-card h-100">
              {{-- Rasm --}}
              @if($event->image_path)
                <div class="event-image-wrapper">
                  <img src="{{ asset('storage/' . $event->image_path) }}" 
                       alt="{{ $event->title }}"
                       class="event-image"
                       loading="lazy"
                       decoding="async">
                  @php
                    $eventDate = \Carbon\Carbon::parse($event->date)->timezone('Asia/Tashkent');
                  @endphp
                  <div class="event-date-badge">
                    {{ $eventDate->format('d') }}
                    <span>{{ $eventDate->format('M') }}</span>
                  </div>
                </div>
              @else
                <div class="event-image-placeholder">
                  <i class="bi bi-calendar2-event"></i>
                </div>
              @endif

              {{-- Kontent --}}
              <div class="event-content">
                <h3 class="event-title">{{ $event->title }}</h3>
                <p class="event-location">
                  <i class="bi bi-geo-alt"></i> {{ $event->location ?? __('Joylashuvi ko\'rsatilmagan') }}
                </p>
                <p class="event-description">
                  {{ \Illuminate\Support\Str::limit($event->description ?? '', 80) }}
                </p>
              </div>

              {{-- Footer --}}
              <div class="event-footer">
                <a href="#" class="btn btn-sm btn-event">{{ __('Batafsil') }}</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      @if($admin_events->count() > 4)
        <div class="text-center mt-5">
          <a href="{{ route('admin.events.index') }}" class="btn btn-lg btn-outline-light">
            {{ __('Barcha Tadbirlar') }}
          </a>
        </div>
      @endif
    </div>
  </section>
  @endif
  
  {{-- === ANNOUNCEMENTS === --}}
  <section class="container mt-5 mb-5 announcements-section">
    <h2 class="text-center c-section-title">{{ __('home.announcements.title') }}</h2>
    <div class="row justify-content-center g-4">

      <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm h-100">
          <div class="card-header text-center py-3 rounded-top">
            <h3 class="m-0 h4">
              <i class="bi bi-newspaper me-2"></i>{{ __('home.announcements.latest_news') }}
            </h3>
          </div>
          <div class="card-body p-4">
            <ul class="list-unstyled m-0">
              @foreach($events as $event)
                <li class="mb-3 pb-3 border-bottom notice-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <strong style="color: var(--isft-red-primary);">{{ $event->date->format('d M') }}</strong>
                      <span class="text-muted small"> {{ __('home.announcements.event_year_sep') }} {{ $event->date->format('Y') }}</span>
                      <p class="mt-1 mb-0 fw-semibold" style="color: var(--text-dark);">{{ $event->title }}</p>
                    </div>
                    <a href="{{ route('event') }}" class="text-decoration-none fw-semibold small accent-link">
                      {{ __('home.announcements.read_more') }}
                    </a>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-lg-5">
        <div class="card shadow-sm h-100 rounded-4 overflow-hidden">
          <div class="card-header text-center py-3 rounded-top">
            <h3 class="m-0 h4 fw-semibold">
              <i class="bi bi-megaphone-fill me-2"></i>{{ __('home.announcements.official_notices') }}
            </h3>
          </div>
          <div class="card-body p-0">
            <div class="notice-scroll p-4">
              @forelse($notices as $notice)
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom notice-item">
                  <div class="date-box text-center me-3 border rounded-3 px-2 py-1 shadow-sm">
                    <p class="mb-0 fw-bold small" style="color: var(--isft-red-dark);">{{ $notice->created_at->format('M') }}</p>
                    <h4 class="mb-0 fw-bold" style="color: var(--isft-red-dark);">{{ $notice->created_at->format('d') }}</h4>
                  </div>

                  <a href="{{ asset('assets/pdf/notice/'.$notice->file_path) }}"
                     target="_blank"
                     class="d-flex justify-content-between align-items-center flex-grow-1 text-decoration-none fw-semibold notice-link"
                     aria-label="PDF: {{ $notice->title }}">
                    <span class="truncate-text">{{ $notice->title }}</span>
                    <span class="badge border-0 pdf-badge">
                      <i class="bi bi-file-earmark-pdf-fill me-1"></i> {{ __('home.announcements.pdf_badge') }}
                    </span>
                  </a>
                </div>
              @empty
                <p class="text-muted text-center">{{ __('home.announcements.no_notices') }}</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  {{-- === FACULTIES === --}}
  <section class="faculties-section py-5" id="faculty">
    <div class="container text-center">
      <h2 class="section-title">{{ __('home.faculties.title') }}</h2>
      <p class="section-subtitle">{!! __('home.faculties.subtitle') !!}</p>

      <div class="row justify-content-center mt-5 g-4">
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="faculty-card home-fadeUp home-delay-1"
               onclick="window.location.href='{{ route('faculties') }}'"
               role="button" tabindex="0"
               aria-label="{{ __('home.faculties.it.title') }}">
            <div class="faculty-icon"><i class="bi bi-laptop"></i></div>
            <h3 class="faculty-title h5">{{ __('home.faculties.it.title') }}</h3>
            <p class="faculty-text">{!! __('home.faculties.it.text') !!}</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
          <div class="faculty-card home-fadeUp home-delay-2"
               onclick="window.location.href='{{ route('faculties') }}'"
               role="button" tabindex="0"
               aria-label="{{ __('home.faculties.engineering.title') }}">
            <div class="faculty-icon"><i class="bi bi-gear-fill"></i></div>
            <h3 class="faculty-title h5">{{ __('home.faculties.engineering.title') }}</h3>
            <p class="faculty-text">{!! __('home.faculties.engineering.text') !!}</p>
          </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
          <div class="faculty-card home-fadeUp home-delay-3"
               onclick="window.location.href='{{ route('faculties') }}'"
               role="button" tabindex="0"
               aria-label="{{ __('home.faculties.pedagogy.title') }}">
            <div class="faculty-icon"><i class="bi bi-lightbulb"></i></div>
            <h3 class="faculty-title h5">{{ __('home.faculties.pedagogy.title') }}</h3>
            <p class="faculty-text">{!! __('home.faculties.pedagogy.text') !!}</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- === STATS === --}}
  <section class="stats-section py-5">
    <div class="container text-center">
      <h2 class="section-title" style="color: var(--isft-gold);">{{ __('home.stats.title') }}</h2>
      <div class="row mt-5 g-4 justify-content-center">
        @foreach(__('home.stats.items') as $label => $value)
          <div class="col-6 col-md-4 col-lg-3">
            <div class="stat-card home-fadeUp">
              <h3 class="stat-value">{{ $value }}</h3>
              <p class="stat-title">{{ $label }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- === FOOTER === --}}
  @include('footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
<script>
// ============================================
// ISFT ULTRA CLEAR EDITION - JavaScript
// Pure Media + Transparent UI + User-Friendly
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('autoSlider');
    const slides = slider ? slider.querySelectorAll('.isft-slide') : [];
    const menuItems = document.querySelectorAll('#slideMenu li');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    
    let isDown = false, startX, scrollLeft;

    // === REDUCED MOTION HANDLING ===
    if (prefersReducedMotion) {
        document.querySelectorAll('[style*="animation"]').forEach(el => {
            el.style.animation = 'none';
        });
        
        document.body.setAttribute('data-reduced-motion', 'true');
    }

    // === FADE-UP ANIMATION TRIGGER ===
    const fadeElements = document.querySelectorAll('.home-fadeUp');
    
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
                fadeObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    fadeElements.forEach(el => {
        if (!prefersReducedMotion) {
            el.style.animationPlayState = 'paused';
            fadeObserver.observe(el);
        }
    });

    // === SLIDER DRAG SCROLL ===
    if (slider) {
        slider.addEventListener('mousedown', e => {
            isDown = true;
            slider.classList.add('dragging');
            slider.style.cursor = 'grabbing';
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        
        slider.addEventListener('mouseleave', () => { 
            isDown = false; 
            slider.classList.remove('dragging');
            slider.style.cursor = 'grab';
        });
        
        slider.addEventListener('mouseup', () => { 
            isDown = false; 
            slider.classList.remove('dragging');
            slider.style.cursor = 'grab';
        });
        
        slider.addEventListener('mousemove', e => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });

        // === TOUCH SCROLL (MOBILE) ===
        let touchStartX = 0;
        slider.addEventListener('touchstart', e => {
            touchStartX = e.touches[0].pageX;
        }, { passive: true });
        
        slider.addEventListener('touchmove', e => {
            const moveX = e.touches[0].pageX;
            const diff = touchStartX - moveX;
            slider.scrollLeft += diff * 1.5;
            touchStartX = moveX;
        }, { passive: true });
    }

    // === MENU CLICK NAVIGATION ===
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            const idx = parseInt(item.dataset.index);
            const target = slides[idx];

            if (target && slider) {
                menuItems.forEach(m => m.classList.remove('active'));
                item.classList.add('active');
                
                const scrollTo = target.offsetLeft - slider.offsetLeft;
                slider.scrollTo({
                    left: scrollTo,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
            }
        });
    });

    // === VIDEO MODAL CONTROLS ===
    const modal = document.getElementById('videoModal');
    const video = document.getElementById('isftVideo');
    
    if (modal && video) {
        modal.addEventListener('show.bs.modal', e => {
            const src = e.relatedTarget.getAttribute('data-video');
            video.src = src;
            video.play().catch(err => console.log('Video autoplay blocked:', err));
        });
        
        modal.addEventListener('hidden.bs.modal', () => {
            video.pause();
            video.currentTime = 0;
            video.src = "";
        });
    }

    // === KEYBOARD ACCESSIBILITY ===
    document.querySelectorAll('.faculty-card').forEach(card => {
        card.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                card.click();
            }
        });
    });

    // === SMOOTH SCROLL FOR ANCHOR LINKS ===
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ 
                        behavior: prefersReducedMotion ? 'auto' : 'smooth', 
                        block: 'start' 
                    });
                }
            }
        });
    });

    // === SCROLL TO TOP BUTTON ===
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
    scrollBtn.className = 'scroll-to-top';
    scrollBtn.setAttribute('aria-label', 'Yuqoriga qaytish');
    
    document.body.appendChild(scrollBtn);
    
    let scrollTimeout;
    window.addEventListener('scroll', () => {
        if (scrollTimeout) {
            clearTimeout(scrollTimeout);
        }
        
        scrollTimeout = setTimeout(() => {
            if (window.pageYOffset > 500) {
                scrollBtn.style.display = 'flex';
            } else {
                scrollBtn.style.display = 'none';
            }
        }, 100);
    }, { passive: true });
    
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ 
            top: 0, 
            behavior: prefersReducedMotion ? 'auto' : 'smooth' 
        });
    });

    // === HOVER EFFECTS FOR CARDS ===
    document.querySelectorAll('.faculty-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.faculty-icon');
            if (icon) {
                icon.style.transform = 'rotate(15deg) scale(1.7)';
                icon.style.color = 'var(--isft-gold)';
                icon.style.filter = 'drop-shadow(0 10px 40px var(--isft-gold-glow))';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.faculty-icon');
            if (icon) {
                icon.style.transform = '';
                icon.style.color = 'var(--isft-red-primary)';
                icon.style.filter = 'drop-shadow(0 5px 20px rgba(185, 28, 46, 0.3))';
            }
        });
    });

    // === LAZY LOADING FOR IMAGES ===
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    imageObserver.unobserve(img);
                }
            });
        }, { rootMargin: '50px' });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // === PERFORMANCE OPTIMIZATION ===
    if (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4) {
        document.documentElement.style.setProperty('--transition-base', 'all 0.2s ease');
        document.documentElement.style.setProperty('--transition-smooth', 'all 0.3s ease');
    }

    // === PRELOAD CRITICAL RESOURCES ===
    function preloadResource(url, type) {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.href = url;
        link.as = type;
        document.head.appendChild(link);
    }

    // Preload first video
    if (slides.length > 0) {
        const firstVideo = slides[0].querySelector('video source');
        if (firstVideo) {
            preloadResource(firstVideo.src, 'video');
        }
    }

    // === ERROR HANDLING ===
    window.addEventListener('error', (e) => {
        console.error('Global error:', e.error);
    }, true);

    // === PERFORMANCE MONITORING ===
    if (window.performance && window.performance.timing) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                const perfData = window.performance.timing;
                const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
                const connectTime = perfData.responseEnd - perfData.requestStart;
                const renderTime = perfData.domComplete - perfData.domLoading;
                
                console.log('%c⚡ ISFT Performance Metrics', 'color: #ffd700; font-size: 16px; font-weight: bold;');
                console.log(`%cPage Load: ${pageLoadTime}ms`, 'color: #ffe55c');
                console.log(`%cConnect: ${connectTime}ms`, 'color: #ffe55c');
                console.log(`%cRender: ${renderTime}ms`, 'color: #ffe55c');
            }, 0);
        });
    }

    // === CONSOLE SIGNATURE ===
    console.log('%c🎓 ISFT ULTRA CLEAR EDITION', 'color: #ffd700; font-size: 28px; font-weight: 900; text-shadow: 0 0 20px rgba(255, 215, 0, 0.8);');
    console.log('%c📸 iPhone Quality | Transparent UI | User-Friendly', 'color: #ffe55c; font-size: 16px; font-weight: 700;');
    console.log('%c🏛️ Samarqand Filiali - Pure Media Experience', 'color: #d4af37; font-size: 14px;');
});
</script>
</body>
</html>