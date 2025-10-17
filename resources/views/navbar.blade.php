<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ISFT - International School of Finance Technology</title>

  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --isft-red-primary: #b91c2e;
      --isft-red-dark: #8b0000;
      --isft-red-deep: #6b0000;
      --isft-red-light: #d4374b;
      --isft-red-bright: #ff4757;
      --isft-gold: #ffd700;
      --isft-cream: #fff8f0;
      --isft-beige: #f5e6d3;
      --text-dark: #2c1810;
      --text-light: #ffffff;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--isft-cream), var(--isft-beige));
      color: var(--text-dark);
      overflow-x: hidden;
      min-height: 100vh;
    }

    /* === BACKGROUND ANIMATION === */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
      background:
        radial-gradient(circle at 25% 40%, rgba(185, 28, 46, 0.08), transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(212, 55, 75, 0.06), transparent 50%);
      animation: bgMove 25s ease-in-out infinite;
    }

    @keyframes bgMove {
      0%, 100% { transform: translate(0, 0); }
      50% { transform: translate(-30px, 30px); }
    }

    /* === NAVBAR === */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 1050;
      background: linear-gradient(
        135deg,
        rgba(107, 0, 0, 0.98),
        rgba(139, 0, 0, 0.96),
        rgba(185, 28, 46, 0.94)
      ) !important;
      backdrop-filter: blur(20px) saturate(200%);
      -webkit-backdrop-filter: blur(20px) saturate(200%);
      border-bottom: 3px solid rgba(255, 215, 0, 0.4);
      box-shadow: 0 8px 35px rgba(107, 0, 0, 0.6);
      padding: 0.7rem 0;
      transition: all 0.4s ease;
    }

    .navbar.scrolled {
      background: linear-gradient(
        135deg,
        rgba(107, 0, 0, 1),
        rgba(139, 0, 0, 0.98),
        rgba(185, 28, 46, 0.96)
      ) !important;
      box-shadow: 0 12px 45px rgba(107, 0, 0, 0.8);
      padding: 0.5rem 0;
      border-bottom-color: rgba(255, 215, 0, 0.6);
    }

    /* === LOGO & BRAND === */
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 1rem;
      text-decoration: none;
      transition: transform 0.3s ease;
      max-width: 65%;
    }

    .navbar-brand:hover {
      transform: scale(1.03);
    }

    .navbar-logo {
      width: 75px;
      height: 75px;
      min-width: 75px;
      border-radius: 50%;
      border: 3px solid var(--isft-gold);
      box-shadow: 0 0 30px rgba(255, 215, 0, 0.6);
      filter: brightness(1.15) contrast(1.1);
      transition: all 0.4s ease;
      object-fit: cover;
      flex-shrink: 0;
    }

    .navbar-logo:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 0 45px rgba(255, 215, 0, 0.9);
      border-color: var(--isft-red-bright);
    }

    .brand-text {
      display: flex;
      flex-direction: column;
      gap: 3px;
      overflow: hidden;
      max-width: calc(100% - 90px);
    }

    .brand-title {
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--isft-gold);
      text-transform: uppercase;
      letter-spacing: 0.8px;
      line-height: 1.3;
      text-shadow: 0 2px 12px rgba(255, 215, 0, 0.5);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .brand-subtitle {
      font-size: 1.35rem;
      font-weight: 900;
      background: linear-gradient(90deg, var(--isft-gold), #fff, var(--isft-gold));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: 3px;
      text-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
    }

    /* === NAV LINKS === */
    .navbar-nav {
      gap: 0.3rem;
    }

    .nav-link {
      color: var(--isft-gold) !important;
      font-size: 0.5rem !important;
      font-weight: 700;
      padding: 0.5rem 1.0rem !important;
      border-radius: 12px;
      position: relative;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      font-size: 0.95rem !important;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 10px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 3px;
      background: var(--isft-gold);
      transition: width 0.3s ease;
      border-radius: 3px;
      box-shadow: 0 0 10px var(--isft-gold);
    }

    .nav-link:hover {
      background: rgba(255, 215, 0, 0.2);
      color: #fff !important;
      transform: translateY(-2px);
    }

    .nav-link:hover::after {
      width: 70%;
    }

    .nav-link.active {
      background: rgba(255, 215, 0, 0.25);
      color: #fff !important;
    }

    .nav-link.active::after {
      width: 70%;
    }

    /* === DROPDOWN MENU === */
    .dropdown-menu {
      background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark), var(--isft-red-primary)) !important;
      border: 3px solid rgba(255, 215, 0, 0.4);
      border-radius: 18px;
      padding: 0.8rem;
      box-shadow: 0 12px 40px rgba(107, 0, 0, 0.7);
      margin-top: 0.6rem;
      min-width: 260px;
      backdrop-filter: blur(15px);
      animation: dropdownSlide 0.3s ease-out;
    }

    @keyframes dropdownSlide {
      from { transform: translateY(-10px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .dropdown-item {
      color: var(--isft-gold);
      padding: 0.8rem 1.2rem;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.25s ease;
      border: 1px solid transparent;
    }

    .dropdown-item:hover {
      background: rgba(255, 215, 0, 0.25);
      color: #fff;
      transform: translateX(8px);
      border-color: rgba(255, 215, 0, 0.5);
    }

    /* === SUBMENU === */
    .dropdown-submenu {
      position: relative;
    }

    .dropdown-submenu .dropdown-menu {
      top: 0;
      left: 100%;
      margin-left: 0.6rem;
      margin-top: 0;
    }

    .dropdown-submenu:hover > .dropdown-menu {
      display: block;
    }

    .dropdown-submenu .dropdown-toggle::after {
      content: '\f285';
      font-family: 'bootstrap-icons';
      border: none;
      margin-left: auto;
      float: right;
      transition: transform 0.3s ease;
      color: var(--isft-gold);
    }

    .dropdown-submenu:hover .dropdown-toggle::after {
      transform: translateX(4px);
    }

    /* === SEARCH FORM === */
    .search-form {
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }

    .search-input {
      width: 200px;
      padding: 0.7rem 1.2rem;
      background: rgba(255, 215, 0, 0.15);
      border: 2px solid rgba(255, 215, 0, 0.5);
      border-radius: 30px;
      color: var(--text-light);
      font-size: 0.95rem;
      transition: all 0.3s ease;
      outline: none;
      font-weight: 500;
    }

    .search-input:focus {
      width: 240px;
      border-color: var(--isft-gold);
      background: rgba(255, 215, 0, 0.25);
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.4);
    }

    .search-input::placeholder {
      color: rgba(255, 215, 0, 0.8);
      font-weight: 500;
    }

    .search-btn {
      background: rgba(255, 215, 0, 0.2);
      border: 2px solid var(--isft-gold);
      color: var(--isft-gold);
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      cursor: pointer;
      font-size: 1.1rem;
    }

    .search-btn:hover {
      background: var(--isft-gold);
      color: var(--isft-red-dark);
      transform: scale(1.15) rotate(90deg);
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
    }

    /* === LANGUAGE SWITCHER === */
    .language-switcher {
      display: flex;
      gap: 12px;
      background: rgba(255, 215, 0, 0.15);
      border-radius: 30px;
      padding: 6px 12px;
      border: 2px solid rgba(255, 215, 0, 0.4);
    }

    .language-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      width: 75px;
      height: 40px;
      border-radius: 25px;
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--isft-gold);
      background: transparent;
      border: 2px solid transparent;
      text-decoration: none;
      transition: all 0.3s ease;
      text-transform: uppercase;
    }

    .language-btn:hover {
      background: rgba(255, 215, 0, 0.25);
      transform: translateY(-2px);
      border-color: rgba(255, 215, 0, 0.5);
    }

    .language-btn.active {
      background: var(--isft-gold);
      color: var(--isft-red-dark);
      font-weight: 900;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.5);
      border-color: var(--isft-gold);
    }

    .language-btn i {
      font-size: 1.1rem;
    }

    /* === TOGGLER === */
    .navbar-toggler {
      border: 3px solid var(--isft-gold);
      border-radius: 12px;
      padding: 0.6rem;
      transition: all 0.3s ease;
      background: rgba(255, 215, 0, 0.1);
    }

    .navbar-toggler:hover {
      background: rgba(255, 215, 0, 0.25);
      transform: scale(1.08);
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
    }

    .navbar-toggler:focus {
      box-shadow: 0 0 0 0.3rem rgba(255, 215, 0, 0.4);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,215,0,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='3' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
      width: 28px;
      height: 28px;
    }

    /* === OFFCANVAS === */
    .offcanvas.offcanvas-end.text-bg-dark {
      background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark), var(--isft-red-primary)) !important;
      border-top-left-radius: 25px;
      border-bottom-left-radius: 25px;
      border-left: 3px solid var(--isft-gold);
      backdrop-filter: blur(20px);
      box-shadow: -12px 0 40px rgba(107, 0, 0, 0.8);
    }

    .offcanvas-header {
      background: rgba(255, 215, 0, 0.12);
      border-bottom: 2px solid rgba(255, 215, 0, 0.3);
      border-top-left-radius: 25px;
      padding: 1.5rem;
    }

    .offcanvas-title {
      font-weight: 900;
      font-size: 1.6rem;
      color: var(--isft-gold);
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 2px 10px rgba(255, 215, 0, 0.5);
    }

    .btn-close {
      filter: invert(1) brightness(2);
      opacity: 1;
      transition: all 0.3s ease;
      width: 35px;
      height: 35px;
      background: rgba(255, 215, 0, 0.2);
      border-radius: 50%;
    }

    .btn-close:hover {
      transform: rotate(90deg) scale(1.2);
      background: rgba(255, 215, 0, 0.4);
    }

    .offcanvas-body {
      padding: 1.5rem;
    }

    /* Offcanvas Links */
    .offcanvas .nav-link {
      color: var(--isft-gold) !important;
      font-size: 0.9rem !important;
      padding: 0.5rem 0.5rem !important;
      border-radius: 12px;
      margin-bottom: 0.5rem;
      font-weight: 700;
      border: 2px solid transparent;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .offcanvas .nav-link:hover {
      background: rgba(255, 215, 0, 0.25);
      transform: translateX(8px);
      border-color: rgba(255, 215, 0, 0.5);
      color: #fff !important;
    }

    .offcanvas .dropdown-menu {
      background: rgba(107, 0, 0, 0.8);
      border: 2px solid rgba(255, 215, 0, 0.3);
      margin-top: 0.5rem;
      margin-left: 1rem;
    }

    .offcanvas .dropdown-item {
      color: var(--isft-gold);
      font-size: 1rem;
      padding: 0.8rem 1rem;
      font-weight: 600;
    }

    .offcanvas .dropdown-item:hover {
      background: rgba(255, 215, 0, 0.2);
      color: #fff;
    }

    /* === RESPONSIVE DESIGN === */

    /* Extra Large Screens (1920px+) */
    @media (min-width: 1920px) {
      .container-fluid { max-width: 1800px; margin: 0 auto; }
      .navbar-logo { width: 95px; height: 95px; min-width: 95px; }
      .brand-title { font-size: 0.95rem; }
      .brand-subtitle { font-size: 1.6rem; letter-spacing: 3.5px; }
      .nav-link { font-size: 1.1rem !important; padding: 0.8rem 1.3rem !important; }
      .search-input { width: 220px; }
      .search-input:focus { width: 260px; }
    }

    /* Large Desktop (1600px - 1919px) */
    @media (min-width: 1600px) and (max-width: 1919px) {
      .navbar-logo { width: 88px; height: 88px; min-width: 88px; }
      .brand-title { font-size: 0.88rem; }
      .brand-subtitle { font-size: 1.45rem; }
      .nav-link { font-size: 1.05rem !important; }
    }

    /* Desktop (1400px - 1599px) */
    @media (min-width: 1400px) and (max-width: 1599px) {
      .navbar-logo { width: 82px; height: 82px; min-width: 82px; }
      .brand-title { font-size: 0.82rem; }
      .brand-subtitle { font-size: 1.35rem; }
      .nav-link { font-size: 1rem !important; padding: 0.65rem 1.1rem !important; }
    }

    /* Medium Desktop (1200px - 1399px) */
    @media (min-width: 1200px) and (max-width: 1399px) {
      .navbar { padding: 0.6rem 0; }
      .navbar-brand { max-width: 60%; gap: 0.8rem; }
      .navbar-logo { width: 78px; height: 78px; min-width: 78px; }
      .brand-title { font-size: 0.78rem; }
      .brand-subtitle { font-size: 1.28rem; letter-spacing: 2.8px; }
      .nav-link { font-size: 0.95rem !important; padding: 0.6rem 1rem !important; }
      .search-input { width: 170px; }
      .search-input:focus { width: 210px; }
    }

    /* Tablet Landscape & Small Desktop (992px - 1199px) */
    @media (min-width: 992px) and (max-width: 1199px) {
      .navbar { padding: 0.6rem 0; }
      .navbar-brand { max-width: 58%; gap: 0.75rem; }
      .navbar-logo { width: 72px; height: 72px; min-width: 72px; }
      .brand-title { font-size: 0.72rem; }
      .brand-subtitle { font-size: 1.2rem; letter-spacing: 2.5px; }
      .brand-text { gap: 2px; }
      .nav-link { font-size: 0.9rem !important; padding: 0.55rem 0.9rem !important; }
      .search-input { width: 150px; }
      .search-input:focus { width: 190px; }
      .language-btn { width: 70px; height: 38px; font-size: 0.85rem; }
    }

    /* Tablet Portrait & Mobile Menu Breakpoint (768px - 991px) */
    @media (max-width: 991px) {
      .navbar { padding: 0.6rem 0; }
      .navbar-brand { max-width: 70%; gap: 0.7rem; }
      .navbar-logo { width: 68px; height: 68px; min-width: 68px; }
      .brand-title { font-size: 0.7rem; }
      .brand-subtitle { font-size: 1.15rem; letter-spacing: 2.2px; }
    }

    /* Mobile Landscape (576px - 767px) */
    @media (max-width: 767px) {
      .navbar { padding: 0.5rem 0; }
      .container-fluid { padding-left: 1rem; padding-right: 1rem; }
      .navbar-brand { max-width: 72%; gap: 0.65rem; }
      .navbar-logo { width: 64px; height: 64px; min-width: 64px; }
      .brand-title { font-size: 0.68rem; }
      .brand-subtitle { font-size: 1.1rem; letter-spacing: 2px; }
    }

    /* Mobile Portrait (480px - 575px) */
    @media (max-width: 575px) {
      .navbar { padding: 0.5rem 0; }
      .container-fluid { padding-left: 0.9rem; padding-right: 0.9rem; }
      .navbar-brand { max-width: 73%; gap: 0.6rem; }
      .navbar-logo { width: 58px; height: 58px; min-width: 58px; }
      .brand-title { font-size: 0.63rem; }
      .brand-subtitle { font-size: 1.05rem; letter-spacing: 1.8px; }
      
      .navbar-toggler { padding: 0.5rem; }
    }

    /* Small Mobile (400px - 479px) */
    @media (max-width: 479px) {
      .navbar { padding: 0.45rem 0; }
      .container-fluid { padding-left: 0.8rem; padding-right: 0.8rem; }
      .navbar-brand { max-width: 73%; gap: 0.5rem; }
      .navbar-logo { width: 54px; height: 54px; min-width: 54px; }
      .brand-title { font-size: 0.6rem; }
      .brand-subtitle { font-size: 1rem; letter-spacing: 1.5px; }
      
      .navbar-toggler { padding: 0.45rem; border-width: 2.5px; }
    }

    /* Extra Small Mobile (320px - 399px) */
    @media (max-width: 399px) {
      .navbar { padding: 0.4rem 0; }
      .container-fluid { padding-left: 0.7rem; padding-right: 0.7rem; }
      .navbar-brand { max-width: 70%; gap: 0.45rem; }
      .navbar-logo { width: 50px; height: 50px; min-width: 50px; border-width: 2.5px; }
      .brand-title { font-size: 0.57rem; }
      .brand-subtitle { font-size: 0.95rem; letter-spacing: 1.2px; }
      
      .navbar-toggler { 
        padding: 0.4rem; 
        border-width: 2.5px;
        width: 38px;
        height: 38px;
      }
      .navbar-toggler-icon {
        width: 20px;
        height: 20px;
      }
    }

    /* Micro Mobile (below 320px) */
    @media (max-width: 319px) {
      .navbar { padding: 0.35rem 0; }
      .container-fluid { padding-left: 0.6rem; padding-right: 0.6rem; }
      .navbar-brand { max-width: 68%; gap: 0.4rem; }
      .navbar-logo { width: 46px; height: 46px; min-width: 46px; }
      .brand-title { font-size: 0.54rem; }
      .brand-subtitle { font-size: 0.9rem; letter-spacing: 1px; }
    }

    /* === OFFCANVAS RESPONSIVE === */
    @media (max-width: 1199px) {
      .navbar-nav { width: 100%; }
      .nav-link { 
        font-size: 1.05rem !important; 
        padding: 0.9rem 1.2rem !important;
        margin-bottom: 0.4rem;
      }
      
      .search-form { 
        width: 100%; 
        margin-top: 1.5rem;
        gap: 0.8rem;
      }
      .search-input { 
        width: 100%; 
        padding: 0.8rem 1.2rem;
        font-size: 1rem;
      }
      .search-input:focus { width: 100%; }
      .search-btn { 
        width: 50px; 
        height: 50px;
        flex-shrink: 0;
      }
      
      .language-switcher { 
        width: 100%; 
        justify-content: center; 
        margin-top: 1.5rem;
        padding: 8px;
      }
      .language-btn { 
        width: 48%; 
        height: 45px;
        font-size: 1rem;
      }
      
      .dropdown-submenu .dropdown-menu {
        position: static;
        margin-left: 1.2rem;
        margin-top: 0.6rem;
        display: none;
        border-left: 4px solid var(--isft-gold);
      }
      .dropdown-submenu.show > .dropdown-menu {
        display: block;
      }
    }

    @media (max-width: 767px) {
      .offcanvas { width: 85% !important; }
      .offcanvas-title { font-size: 1.4rem; }
      .nav-link { font-size: 1rem !important; padding: 0.85rem 1.1rem !important; }
      .dropdown-item { font-size: 0.95rem; padding: 0.7rem 1rem; }
      .language-btn { font-size: 0.95rem; height: 42px; }
    }

    @media (max-width: 575px) {
      .offcanvas { width: 90% !important; }
      .offcanvas-title { font-size: 1.3rem; }
      .nav-link { font-size: 0.95rem !important; padding: 0.8rem 1rem !important; }
      .dropdown-item { font-size: 0.9rem; padding: 0.65rem 0.9rem; }
      .language-btn { font-size: 0.9rem; height: 40px; }
    }

    @media (max-width: 399px) {
      .offcanvas { width: 95% !important; }
      .offcanvas-title { font-size: 1.2rem; }
      .offcanvas-header { padding: 1.2rem; }
      .offcanvas-body { padding: 1.2rem; }
      .nav-link { font-size: 0.9rem !important; padding: 0.75rem 0.9rem !important; }
      .dropdown-item { font-size: 0.85rem; padding: 0.6rem 0.8rem; }
      .language-btn { font-size: 0.85rem; height: 38px; }
    }
  </style>
</head>

<body>
  <!-- Background Animation -->
  <div class="bg-animation"></div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-xl navbar-dark">
    <div class="container-fluid px-3 px-lg-5">
      <!-- Logo & Brand -->
      <a class="navbar-brand" href="{{ route('home') }}">
        <img src="{{ asset($logo ?? 'assets/images/extras/logo.png') }}" alt="ISFT Logo" class="navbar-logo">
        <div class="brand-text d-none d-sm-flex">
          <div class="brand-title">International School of <br> Finance Technology</div>
          <div class="brand-subtitle">ISFT</div>
        </div>
      </a>

      <!-- Mobile Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Offcanvas Menu -->
      <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title">{{ __('navbar.navigation') ?? 'Navigation' }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
          <!-- Navigation Links -->
          <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <!-- Home -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}">{{ __('navbar.home') ?? 'Home' }}</a>
            </li>

            <!-- About -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ __('navbar.about') ?? 'About' }}</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('history') }}">{{ __('navbar.history') ?? 'History' }}</a></li>
                <li><a class="dropdown-item" href="{{ route('home') }}#kuet-at-a-glance">{{ __('navbar.overview') ?? 'Overview' }}</a></li>
                <li><a class="dropdown-item" href="{{ route('gallery') }}">{{ __('navbar.gallery') ?? 'Gallery' }}</a></li>
              </ul>
            </li>

            <!-- Administration -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ __('navbar.administration') ?? 'Administration' }}</a>
              <ul class="dropdown-menu">
                <li class="dropdown-submenu">
                  <a href="#" class="dropdown-item dropdown-toggle">{{ __('navbar.deans') ?? 'Deans' }}</a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('faculties') }}">{{ __('navbar.faculty_it') ?? 'IT Faculty' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('faculties') }}">{{ __('navbar.faculty_finance') ?? 'Finance Faculty' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('faculties') }}">{{ __('navbar.faculty_social') ?? 'Social Faculty' }}</a></li>
                  </ul>
                </li>
                <li class="dropdown-submenu">
                  <a href="#" class="dropdown-item dropdown-toggle">{{ __('navbar.vice_rectors') ?? 'Vice Rectors' }}</a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('fuzlul-hall') }}">{{ __('navbar.rector_house1') ?? 'Vice Rector 1' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('lalon-hall') }}">{{ __('navbar.rector_house2') ?? 'Vice Rector 2' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('kaja-hall') }}">{{ __('navbar.rector_house3') ?? 'Vice Rector 3' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('rashid-hall') }}">{{ __('navbar.rector_house4') ?? 'Vice Rector 4' }}</a></li>
                  </ul>
                </li>
              </ul>
            </li>

            <!-- Academic -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ __('navbar.academic') ?? 'Academic' }}</a>
              <ul class="dropdown-menu">
                <li class="dropdown-submenu">
                  <a href="#" class="dropdown-item dropdown-toggle">{{ __('navbar.it_economy_faculty') ?? 'IT & Economy' }}</a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('ce') }}">{{ __('navbar.department_it') ?? 'IT Department' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('cse') }}">{{ __('navbar.department_economy') ?? 'Economy Department' }}</a></li>
                  </ul>
                </li>
                <li class="dropdown-submenu">
                  <a href="#" class="dropdown-item dropdown-toggle">{{ __('navbar.international_finance') ?? 'International Finance' }}</a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('cse') }}">{{ __('navbar.department_accounting') ?? 'Accounting' }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('cse') }}">{{ __('navbar.department_business') ?? 'Business' }}</a></li>
                  </ul>
                </li>
              </ul>
            </li>

            <!-- Admission -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ __('navbar.admission') ?? 'Admission' }}</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{route('bachelor')}}" target="_blank">{{ __('navbar.bachelor') ?? 'Bachelor' }}</a></li>
                <li><a class="dropdown-item" href="{{route('master')}}" target="_blank">{{ __('navbar.master') ?? 'Master' }}</a></li>
              </ul>
            </li>

            <!-- Facilities -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ __('navbar.facilities') ?? 'Facilities' }}</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('library') }}">{{ __('navbar.library') ?? 'Library' }}</a></li>
                <li><a class="dropdown-item" href="{{ route('medical-center') }}">{{ __('navbar.medical') ?? 'Medical Center' }}</a></li>
                <li><a class="dropdown-item" href="{{ route('guest-house') }}">{{ __('navbar.guest') ?? 'Guest House' }}</a></li>
                <li><a class="dropdown-item" href="{{ route('student-welfare') }}">{{ __('navbar.canteen') ?? 'Canteen' }}</a></li>
              </ul>
            </li>

            <!-- Automation -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('loginPage') }}">{{ __('navbar.automation') ?? 'Automation' }}</a>
            </li>

            <!-- FAQ -->
            <li class="nav-item">
              <a class="nav-link" href="{{ route('faqs') }}">{{ __('navbar.faq') ?? 'FAQ' }}</a>
            </li>
          </ul>

          <!-- Search Form -->
          <form class="d-flex align-items-center ms-xl-3 mt-3 mt-xl-0 search-form" role="search">
            <input class="form-control search-input" type="search" placeholder="{{ __('navbar.search_placeholder') ?? 'Search...' }}">
            <button class="btn search-btn" type="submit">
              <i class="bi bi-search"></i>
            </button>
          </form>

          <!-- Language Switcher -->
          <div class="language-switcher ms-xl-3 mt-3 mt-xl-0">
            <a href="{{ route('lang.switch', 'uz') }}" class="language-btn {{ app()->getLocale() === 'uz' ? 'active' : '' }}">
              <i class="bi bi-translate"></i>
              <span>UZ</span>
            </a>
            <a href="{{ route('lang.switch', 'en') }}" class="language-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">
              <i class="bi bi-globe"></i>
              <span>EN</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </nav>
  
  <script>
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Mobile dropdown functionality
    document.querySelectorAll('.dropdown-submenu > a').forEach(item => {
      item.addEventListener('click', function(e) {
        if (window.innerWidth < 1200) {
          e.preventDefault();
          e.stopPropagation();
          
          const parent = this.parentElement;
          document.querySelectorAll('.dropdown-submenu').forEach(submenu => {
            if (submenu !== parent) {
              submenu.classList.remove('show');
              const menu = submenu.querySelector('.dropdown-menu');
              if (menu) menu.classList.remove('show');
            }
          });
          
          parent.classList.toggle('show');
          const submenu = parent.querySelector('.dropdown-menu');
          if (submenu) submenu.classList.toggle('show');
        }
      });
    });

    // Close offcanvas on link click
    document.querySelectorAll('.offcanvas-body .nav-link:not(.dropdown-toggle), .offcanvas-body .dropdown-item').forEach(link => {
      link.addEventListener('click', function(e) {
        if (!this.classList.contains('dropdown-toggle') && !this.getAttribute('href').startsWith('#')) {
          const offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasDarkNavbar'));
          if (offcanvas) {
            setTimeout(() => offcanvas.hide(), 200);
          }
        }
      });
    });

    // Active link detection
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link, .dropdown-item').forEach(link => {
      const href = link.getAttribute('href');
      if (href && href === currentPath) {
        link.classList.add('active');
      }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href && href !== '#') {
          const target = document.querySelector(href);
          if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            const offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasDarkNavbar'));
            if (offcanvas) offcanvas.hide();
          }
        }
      });
    });

    // Prevent body scroll when offcanvas is open
    const offcanvasElement = document.getElementById('offcanvasDarkNavbar');
    if (offcanvasElement) {
      offcanvasElement.addEventListener('show.bs.offcanvas', () => {
        document.body.style.overflow = 'hidden';
      });
      offcanvasElement.addEventListener('hide.bs.offcanvas', () => {
        document.body.style.overflow = 'auto';
      });
    }
  </script>
</body>
</html>