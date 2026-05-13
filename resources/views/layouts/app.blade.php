<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ascension Accounting</title>
  <link rel="icon" type="image/png" href="{{ asset('logo/logo.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
      :root {
          --bg-primary: #add8e6;
          --bg-secondary: #f8fafc;
          --bg-card: #ffffff;
          --border: rgba(0, 0, 0, 0.06);
          --text-primary: #0f172a;
          --text-secondary: #64748b;
          --accent: #0B6790;
          --accent-dark: #094f70;
          --accent-light: #3b90b2;
          --accent-glow: rgba(11, 103, 144, 0.2);
      }

      * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
      }

      html {
          scroll-behavior: smooth;
      }

      body {
          font-family: 'Plus Jakarta Sans', sans-serif;
          background: var(--bg-primary);
          color: var(--text-primary);
          overflow-x: hidden;
      }

      /* Background Effects */
      .hero-bg {
          position: absolute;
          inset: 0;
          background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
          overflow: hidden;
      }

      .gradient-orb {
          position: absolute;
          border-radius: 50%;
          filter: blur(100px);
          opacity: 0.6;
          animation: orbFloat 25s ease-in-out infinite;
      }

      .orb-1 {
          width: 600px;
          height: 600px;
          background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
          top: -200px;
          right: -100px;
      }

      .orb-2 {
          width: 500px;
          height: 500px;
          background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 70%);
          bottom: -150px;
          left: -100px;
          animation-delay: -12s;
      }

      .orb-3 {
          width: 300px;
          height: 300px;
          background: radial-gradient(circle, rgba(236, 72, 153, 0.1) 0%, transparent 70%);
          top: 40%;
          left: 30%;
          animation-delay: -6s;
      }

      @keyframes orbFloat {
          0%, 100% { transform: translate(0, 0) scale(1); }
          33% { transform: translate(40px, -40px) scale(1.1); }
          66% { transform: translate(-30px, 30px) scale(0.9); }
      }

      /* Grid Pattern */
      .grid-pattern {
          position: absolute;
          inset: 0;
          background-image: 
              linear-gradient(rgba(0,0,0,0.02) 1px, transparent 1px),
              linear-gradient(90deg, rgba(0,0,0,0.02) 1px, transparent 1px);
          background-size: 80px 80px;
          mask-image: radial-gradient(ellipse 80% 70% at 50% 30%, black 30%, transparent 70%);
      }

      .topbar {
          position: fixed;
          top: 0;
          left: 0;
          right: 0;
          z-index: 110;
          background: #052c3f;
          color: rgba(255, 255, 255, 0.88);
          border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      .topbar-inner {
          min-height: 48px;
      }

      .topbar-info {
          display: flex;
          align-items: center;
          gap: 20px;
          flex-wrap: wrap;
      }

      .topbar-social {
          display: flex;
          align-items: center;
          gap: 12px;
      }

      /* Mobile hide topbar */
@media (max-width: 1023px) {
    .topbar {
        display: none;
    }
}

      /* Navbar */
      .navbar {
          position: fixed;
          top: 48px;
          left: 0;
          right: 0;
          z-index: 100;
          padding: 20px 0;
          transition: all 0.3s ease;
      }

      .navbar.scrolled {
          background: rgba(255, 255, 255, 0.002);
          backdrop-filter: blur(8px);
          padding: 16px 0;
          border-bottom: 1px solid var(--border);
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
      }

      .nav-glass {
          background: rgba(255, 255, 255, 0.9);
          border: 1px solid rgba(0, 0, 0, 0.06);
          backdrop-filter: blur(12px);
          border-radius: 50px;
          padding: 8px;
          box-shadow: 0 4px 30px rgba(0, 0, 0, 0.04);
      }

      .nav-link {
          position: relative;
          color: var(--text-secondary);
          font-size: 14px;
          font-weight: 500;
          padding: 8px 16px;
          border-radius: 25px;
          transition: all 0.3s ease;
      }

      .nav-link:hover {
          color: var(--text-primary);
          background: rgba(0, 0, 0, 0.04);
      }

      .nav-link-active {
          color: var(--accent-dark);
          background: rgba(11, 103, 144, 0.12);
          box-shadow: inset 0 0 0 1px rgba(11, 103, 144, 0.14);
      }

      .mobile-home-link {
          display: none;
      }

      .nav-item {
          position: relative;
      }

      .nav-link-dropdown {
          display: inline-flex;
          align-items: center;
          gap: 8px;
      }

      .nav-dropdown {
          position: absolute;
          top: calc(100% + 14px);
          left: 0;
          min-width: 280px;
          padding: 12px;
          border-radius: 20px;
          background: rgba(255, 255, 255, 0.96);
          border: 1px solid rgba(0, 0, 0, 0.06);
          box-shadow: 0 20px 60px rgba(15, 23, 42, 0.12);
          backdrop-filter: blur(20px);
          opacity: 0;
          visibility: hidden;
          transform: translateY(10px);
          transition: all 0.25s ease;
      }

      .nav-item:hover .nav-dropdown,
      .nav-item:focus-within .nav-dropdown {
          opacity: 1;
          visibility: visible;
          transform: translateY(0);
      }

      .dropdown-link {
          display: block;
          padding: 10px 14px;
          border-radius: 14px;
          color: var(--text-secondary);
          font-size: 14px;
          font-weight: 500;
          transition: all 0.2s ease;
      }

      .dropdown-link:hover {
          color: var(--text-primary);
          background: rgba(11, 103, 144, 0.08);
      }

      .dropdown-link-active {
          color: var(--accent-dark);
          background: rgba(11, 103, 144, 0.12);
      }

      .dropdown-caret {
          width: 14px;
          height: 14px;
          transition: transform 0.25s ease;
      }

      .nav-item:hover .dropdown-caret,
      .nav-item:focus-within .dropdown-caret {
          transform: rotate(180deg);
      }

      .btn-primary {
          background: var(--accent);
          color: white;
          font-weight: 600;
          padding: 10px 24px;
          border-radius: 30px;
          border: none;
          cursor: pointer;
          transition: all 0.3s ease;
          position: relative;
          overflow: hidden;
      }

      .btn-primary::before {
          content: '';
          position: absolute;
          inset: 0;
          background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
          transform: translateX(-100%);
          transition: transform 0.5s ease;
      }

      .btn-primary:hover {
          background: var(--accent-dark);
          transform: translateY(-2px);
          box-shadow: 0 10px 30px var(--accent-glow);
      }

      .btn-primary:hover::before {
          transform: translateX(100%);
      }

      .btn-secondary {
          background: transparent;
          color: var(--text-primary);
          font-weight: 500;
          padding: 10px 24px;
          border-radius: 30px;
          border: 1px solid var(--border);
          cursor: pointer;
          transition: all 0.3s ease;
      }

      .btn-secondary:hover {
          background: rgba(0, 0, 0, 0.03);
          border-color: rgba(0, 0, 0, 0.15);
      }

      /* Hero Section */
      .hero-section {
          position: relative;
          min-height: 100vh;
          display: flex;
          align-items: center;
          padding-top: 148px;
      }

      /* Dashboard Mockup */
      .dashboard-mockup {
          position: relative;
          border-radius: 24px;
          overflow: hidden;
          box-shadow: 
              0 0 0 1px rgba(0,0,0,0.05),
              0 25px 100px -12px rgba(0, 0, 0, 0.12),
              0 0 80px -20px var(--accent-glow);
          animation: floatMockup 6s ease-in-out infinite;
      }

      @keyframes floatMockup {
          0%, 100% { transform: translateY(0) rotate(0deg); }
          50% { transform: translateY(-20px) rotate(1deg); }
      }

      .mockup-inner {
          background: #ffffff;
          border-radius: 24px;
          border: 1px solid rgba(0,0,0,0.05);
      }

      /* Floating Cards */
      .floating-card {
          position: absolute;
          background: rgba(255, 255, 255, 0.95);
          backdrop-filter: blur(20px);
          border: 1px solid rgba(0, 0, 0, 0.06);
          border-radius: 18px;
          padding: 18px;
          box-shadow: 0 20px 50px rgba(0,0,0,0.08);
          animation: floatCard 4s ease-in-out infinite;
      }

      .floating-card-1 {
          top: 10%;
          left: -60px;
          animation-delay: -1s;
      }

      .floating-card-2 {
          bottom: 20%;
          right: -40px;
          animation-delay: -2s;
      }

      .floating-card-3 {
          bottom: 10%;
          left: 10%;
          animation-delay: -3s;
      }

      @keyframes floatCard {
          0%, 100% { transform: translateY(0); }
          50% { transform: translateY(-15px); }
      }

      .floating-image-soft {
          animation: floatImageSoft 6.5s ease-in-out infinite;
          will-change: transform;
      }

      @keyframes floatImageSoft {
          0%, 100% { transform: translateY(0); }
          50% { transform: translateY(-14px); }
      }

      /* Badge */
      .badge-new {
          display: inline-flex;
          align-items: center;
          gap: 8px;
          background: rgba(11, 103, 144, 0.1);
          border: 1px solid rgba(11, 103, 144, 0.2);
          color: var(--accent-dark);
          padding: 6px 16px;
          border-radius: 50px;
          font-size: 13px;
          font-weight: 600;
      }

      /* Text Gradient */
      .text-gradient {
          background: linear-gradient(135deg, #0f172a 0%, #475569 100%);
          -webkit-background-clip: text;
          background-clip: text;
          -webkit-text-fill-color: transparent;
      }

      .text-accent-gradient {
          background: linear-gradient(135deg, var(--accent-dark) 0%, var(--accent) 100%);
          -webkit-background-clip: text;
          background-clip: text;
          -webkit-text-fill-color: transparent;
      }

      /* Reveal Animation */
      .reveal {
          opacity: 0;
          transform: translateY(30px);
          transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      }

      .reveal.visible {
          opacity: 1;
          transform: translateY(0);
      }

      /* Mobile Menu */
      .mobile-menu {
          position: fixed;
          inset: 0;
          background: rgba(255, 255, 255, 0.98);
          backdrop-filter: blur(20px);
          z-index: 99;
          display: flex;
          flex-direction: column;
          justify-content: center;
          align-items: center;
          gap: 24px;
          opacity: 0;
          pointer-events: none;
          transition: opacity 0.3s ease;
      }

      @media (max-width: 1023px) {
          .topbar {
              position: relative;
          }

          .navbar {
              position: sticky;
              top: 0;
              z-index: 100;
          }

          .hero-section {
              padding-top: 72px;
          }
      }

      @media (max-width: 767px) {
          .topbar-inner {
              min-height: 36px;
              padding-top: 6px;
              padding-bottom: 6px;
          }

          .topbar-info {
              gap: 10px;
              justify-content: center;
              font-size: 11px;
              line-height: 1.2;
          }

          .topbar-info span:first-child,
          .topbar-social span {
              display: none;
          }

          .topbar-social a:nth-child(4) {
              display: none;
          }

          .navbar {
              top: 2px;
              padding: 12px 0;
          }

          .nav-glass {
              border-radius: 22px;
              padding: 6px 8px;
          }

          .navbar .max-w-7xl {
              padding-left: 12px;
              padding-right: 12px;
          }

          .brand-link {
              gap: 10px;
              padding-left: 8px;
              min-width: 0;
          }

          .brand-name {
              font-size: 14px;
              line-height: 1.2;
          }

          .hamburger {
              margin-right: 8px;
              flex-shrink: 0;
          }

          .mobile-home-link {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              padding: 8px 14px;
              border-radius: 999px;
              background: rgba(11, 103, 144, 0.12);
              color: var(--accent-dark);
              font-size: 13px;
              font-weight: 700;
              line-height: 1;
              white-space: nowrap;
              box-shadow: inset 0 0 0 1px rgba(11, 103, 144, 0.14);
          }

          .hero-section {
              padding-top: 56px;
          }
      }

      @media (max-width: 420px) {
          .brand-name {
              display: none;
          }
      }

      .mobile-menu.active {
          opacity: 1;
          pointer-events: all;
      }

      .mobile-menu a {
          color: var(--text-primary);
      }

      .mobile-menu-panel {
          width: min(98vw, 420px);
          max-height: 78vh;
          overflow-y: auto;
          background: white;
          border: 1px solid rgba(0, 0, 0, 0.06);
          border-radius: 0px;
          padding: 12px 14px;
          box-shadow: 0 24px 80px rgba(15, 23, 42, 0.12);
      }

      .mobile-menu-group {
          border-top: 1px solid rgba(0, 0, 0, 0.06);
          padding-top: 10px;
          margin-top: 10px;
      }

      .mobile-menu-group:first-child {
          border-top: none;
          padding-top: 0;
          margin-top: 0;
      }

      .mobile-menu-heading {
          font-size: 12px;
          font-weight: 700;
          letter-spacing: 0.12em;
          text-transform: uppercase;
          color: var(--accent-dark);
          margin-bottom: 12px;
      }

      .mobile-menu-list {
        width: 100%;

          display: flex;
          flex-direction: column;
          gap: 6px;
}
      

      .mobile-menu-list a {

          font-size: 1.1rem;
          font-weight: 600;
          padding: 8px 0;
      }

      .mobile-menu-list a.active {
          color: var(--accent-dark);
      }

      .hamburger {
          width: 28px;
          height: 20px;
          position: relative;
          cursor: pointer;
          z-index: 101;
      }

      .hamburger span {
          position: absolute;
          left: 0;
          width: 100%;
          height: 2px;
          background: var(--text-primary);
          border-radius: 2px;
          transition: all 0.3s ease;
      }

      .hamburger span:nth-child(1) { top: 0; }
      .hamburger span:nth-child(2) { top: 50%; transform: translateY(-50%); }
      .hamburger span:nth-child(3) { bottom: 0; }

      .hamburger.active span:nth-child(1) {
          top: 50%;
          transform: translateY(-50%) rotate(45deg);
      }

      .hamburger.active span:nth-child(2) {
          opacity: 0;
      }

      .hamburger.active span:nth-child(3) {
          bottom: 50%;
          transform: translateY(50%) rotate(-45deg);
      }

      /* Avatar Stack */
      .avatar-stack {
          display: flex;
          align-items: center;
      }

      .avatar {
          width: 38px;
          height: 38px;
          border-radius: 50%;
          border: 3px solid white;
          margin-left: -12px;
          overflow: hidden;
          box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      }

      .avatar:first-child {
          margin-left: 0;
      }

      /* Focus States */
      button:focus-visible,
      a:focus-visible {
          outline: 2px solid var(--accent);
          outline-offset: 2px;
      }

      /* Reduced Motion */
      @media (prefers-reduced-motion: reduce) {
          *, *::before, *::after {
              animation-duration: 0.01ms !important;
              animation-iteration-count: 1 !important;
              transition-duration: 0.01ms !important;
          }
      }

      /* Chart bars */
      .chart-bar {
          background: linear-gradient(180deg, var(--accent) 0%, var(--accent-light) 100%);
          border-radius: 3px 3px 0 0;
      }

      .sticky-contact {
          position: fixed;
          right: 22px;
          bottom: 22px;
          z-index: 115;
          display: flex;
          flex-direction: column;
          align-items: flex-end;
          gap: 12px;
      }

      .sticky-social-list {
          display: flex;
          flex-direction: column;
          gap: 10px;
          align-items: flex-end;
      }

      .sticky-social-link {
          position: relative;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 48px;
          height: 48px;
          border-radius: 999px;
          color: #fff;
          text-decoration: none;
          box-shadow: 0 14px 28px rgba(15, 23, 42, 0.14);
          transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .sticky-social-link > i,
      .sticky-contact-button > i {
          position: relative;
          z-index: 2;
      }

      .sticky-social-link:hover {
          transform: translateY(-2px) scale(1.04);
          box-shadow: 0 18px 34px rgba(15, 23, 42, 0.2);
      }

      .sticky-social-facebook {
          background: linear-gradient(135deg, #1877f2 0%, #145dd8 100%);
      }

      .sticky-social-twitter {
          background: linear-gradient(135deg, #1d9bf0 0%, #0c7abf 100%);
      }

      .sticky-social-youtube {
          background: linear-gradient(135deg, #ff2d2d 0%, #d91515 100%);
      }

      .sticky-social-ring,
      .sticky-social-ring::before,
      .sticky-social-ring::after {
          position: absolute;
          inset: -6px;
          border-radius: 999px;
      }

      .sticky-social-ring {
          pointer-events: none;
          display: none;
      }

      .sticky-social-ring::before,
      .sticky-social-ring::after {
          content: '';
          border: 2px solid rgba(255, 255, 255, 0.45);
          animation: stickyRipple 2.2s ease-out infinite;
      }

      .sticky-social-ring::after {
          animation-delay: 1.3s;
      }

      .sticky-contact-cta {
          display: inline-flex;
          align-items: center;
          gap: 12px;
          text-decoration: none;
      }

      .sticky-contact-button {
          position: relative;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 64px;
          height: 64px;
          border-radius: 999px;
          background: linear-gradient(135deg, #10b981 0%, #059669 100%);
          color: #fff;
          box-shadow: 0 18px 35px rgba(5, 150, 105, 0.28);
          transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .sticky-contact-button:hover {
          transform: translateY(-3px) scale(1.03);
          box-shadow: 0 24px 44px rgba(5, 150, 105, 0.34);
      }

      .sticky-contact-ring,
      .sticky-contact-ring::before,
      .sticky-contact-ring::after {
          position: absolute;
          inset: -8px;
          border-radius: 999px;
      }

      .sticky-contact-ring {
          pointer-events: none;
      }

      .sticky-contact-ring::before,
      .sticky-contact-ring::after {
          content: '';
          border: 2px solid rgba(16, 185, 129, 0.42);
          animation: stickyRipple 2.2s ease-out infinite;
      }

      .sticky-contact-ring::after {
          animation-delay: 1.3s;
      }

      .sticky-contact-label {
          display: inline-flex;
          align-items: center;
          padding: 10px 16px;
          border-radius: 999px;
          background: rgba(15, 23, 42, 0.92);
          color: #fff;
          font-size: 13px;
          font-weight: 700;
          letter-spacing: 0.02em;
          box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
          backdrop-filter: blur(10px);
      }

      @keyframes stickyRipple {
          0% {
              transform: scale(0.85);
              opacity: 0.95;
          }

          100% {
              transform: scale(1.55);
              opacity: 0;
          }
      }

      @media (max-width: 767px) {
          .sticky-contact {
              right: 16px;
              bottom: 88px;
          }

          .sticky-social-link {
              width: 44px;
              height: 44px;
          }

          .sticky-contact-button {
              width: 58px;
              height: 58px;
          }

          .sticky-contact-label {
              display: none;
          }
      }
  </style>
</head>
<body class="bg-slate-50 font-sans antialiased">
@php
    $configer = App\Models\Configer::latest()->first();
    $logo = $configer->logo ?? null;
    $stickyPhone = preg_replace('/\D+/', '', $configer->contact_num ?? '0497823363');
    $stickyPhoneHref = $stickyPhone ?: '0497823363';
    $contactEmail = $configer->contact_email ?? '';
    $address = $configer->address ?? '';
    $resolveLink = function ($value) {
        $value = is_string($value) ? trim($value) : '';
        if ($value === '' || $value === '#') {
            return '#';
        }
        if (preg_match('#^(https?://|mailto:|tel:)#i', $value)) {
            return $value;
        }
        try {
            return route($value);
        } catch (\Throwable $e) {
            return preg_match('#^[\w.-]+\.[a-z]{2,}(/.*)?$#i', $value) ? 'https://' . $value : $value;
        }
    };
    $stickyFacebook = $resolveLink($configer->facebook ?? null);
    $stickyTwitter = $resolveLink($configer->twitter ?? null);
    $stickyLinkedin = $resolveLink($configer->linkedin ?? null);
    $stickyInstagram = $resolveLink($configer->instagram ?? null);
    $stickyWhatsapp = $resolveLink($configer->whatsapp ?? null);
    $stickyYoutube = $resolveLink($configer->youtube ?? null);
@endphp
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


@section('app-content')
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            confirmButtonColor: '#4f46e5'
        });
    });
</script>
@endif
  <!-- Top Bar -->
  <div class="topbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="topbar-inner flex flex-col gap-2 text-sm lg:flex-row lg:items-center lg:justify-between lg:gap-6">
        <div class="topbar-info text-center sm:text-left">
          <span>Opening Hour 9:00am - 5:00pm</span>
          <a href="mailto:{{ $contactEmail }}" class="transition hover:text-white">{{ $contactEmail }}</a>
          <a href="tel:{{ $stickyPhoneHref }}" class="transition hover:text-white">Hot Line: {{ $stickyPhone }}</a>
        </div>

        <div class="topbar-social justify-center sm:justify-start lg:justify-end">
          <span class="text-white/75">Follow Us On:</span>
          <a href="{{ $stickyFacebook }}" aria-label="Facebook" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-white/10">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.88 3.77-3.88 1.09 0 2.23.2 2.23.2v2.46h-1.25c-1.24 0-1.62.77-1.62 1.55v1.86h2.76l-.44 2.9h-2.32V22c4.78-.75 8.43-4.91 8.43-9.93z"/></svg>
          </a>
          <a href="{{  $stickyInstagram }}" aria-label="Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white transition hover:bg-white/10">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5zm8.95 1.35a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM12 6.86A5.14 5.14 0 1 1 6.86 12 5.14 5.14 0 0 1 12 6.86zm0 1.8A3.34 3.34 0 1 0 15.34 12 3.34 3.34 0 0 0 12 8.66z"/></svg>
          </a>
          <a href="{{ $stickyTwitter }}" target="_blank" aria-label="Twitter"
   class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-sky-400/40 hover:bg-sky-400/10 hover:text-white">
    
    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M23.954 4.569c-.885.392-1.83.656-2.825.775 1.014-.611 1.794-1.574 2.163-2.723-.951.555-2.005.959-3.127 1.184-.897-.957-2.178-1.555-3.594-1.555-2.72 0-4.924 2.204-4.924 4.924 0 .39.045.765.127 1.124-4.09-.205-7.719-2.165-10.148-5.144-.423.724-.666 1.562-.666 2.457 0 1.695.863 3.188 2.175 4.065-.803-.026-1.56-.246-2.228-.616v.062c0 2.37 1.684 4.347 3.918 4.796-.41.112-.844.172-1.291.172-.316 0-.623-.03-.924-.086.624 1.951 2.437 3.376 4.584 3.415-1.68 1.318-3.808 2.104-6.115 2.104-.398 0-.79-.023-1.175-.069 2.179 1.397 4.768 2.212 7.548 2.212 9.057 0 14.01-7.502 14.01-14.01 0-.213-.005-.426-.014-.637.962-.695 1.797-1.562 2.457-2.549z"/>
    </svg>

</a>
        </div>
      </div>
    </div>
  </div>

   <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="max-w-7xl mx-auto px-6">
            <div class="nav-glass flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="brand-link flex items-center gap-3 px-4">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white p-2 shadow-md">
                        <img src="{{ asset('logo/logo.png') }}" alt="Ascension Accounting logo" class="h-8 w-8 object-contain">
                    </span>
                    @php
                        $nameParts = preg_split('/\s+/', trim($configer->name ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                        $firstNamePart = $nameParts[0] ?? '';
                        $remainingNamePart = implode(' ', array_slice($nameParts, 1));
                    @endphp
                    <span class="brand-name font-bold text-lg text-[var(--text-primary)]">
                        <span class="text-[var(--accent-dark)]">{{ $firstNamePart }}</span>{{ $remainingNamePart ? ' ' . $remainingNamePart : '' }}
                    </span>
                </a>


                <!-- Nav Links -->
                <div class="hidden lg:flex items-center">
                    @php
                        $currentRouteName = request()->route()?->getName();
                        $currentDetailId = request()->route('id');
                        $currentDetailServiceId = null;

                        if ($currentDetailId) {
                            $currentDetailServiceId = \App\Models\ServiceDetail::where('id', $currentDetailId)->value('service_id');
                        }
                    @endphp
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Home</a>

                    @php
                        $topServicesQuery = \App\Models\Service::where('status', 'enable');
                        if (\Illuminate\Support\Facades\Schema::hasColumn('services', 'sort_order')) {
                            $topServicesQuery->orderBy('sort_order');
                        }
                        $topServices = $topServicesQuery->latest()->get();
                    @endphp
                    @foreach($topServices as $topService)
                        @php
                            $serviceKey = strtolower(trim($topService->service_name));
                            if ($serviceKey === 'tax') {
                                $serviceRoute = 'tax.service';
                            } elseif ($serviceKey === 'bookkeeping') {
                                $serviceRoute = 'bookkeeping.service';
                            } elseif ($serviceKey === 'accounting') {
                                $serviceRoute = 'accounting.service';
                            } else {
                                $serviceRoute = 'service.details';
                            }
                            $isServiceActive = in_array($currentRouteName, ['tax.service','bookkeeping.service','accounting.service','service.details']) && $currentDetailServiceId == $topService->id;
                        @endphp
                        <div class="nav-item">
                            <a href="#" class="nav-link nav-link-dropdown {{ $isServiceActive ? 'nav-link-active' : '' }}">
                                {{ $topService->service_name }}
                                <svg class="dropdown-caret" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                            <div class="nav-dropdown">
                                @php
                                    $serviceDetails = \App\Models\ServiceDetail::where('service_id', $topService->id)->where('status', 'enable')->latest()->get();
                                @endphp
                                @foreach($serviceDetails as $detail)
                                    <a href="{{ route($serviceRoute, $detail->id) }}" class="dropdown-link {{ request()->routeIs($serviceRoute) && request()->route('id') == $detail->id ? 'dropdown-link-active' : '' }}">{{ $detail->page_title }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    
                    <a href="{{ route('consultation.services') }}" class="nav-link {{ request()->routeIs('consultation.services') ? 'nav-link-active' : '' }}">Consulting Services</a>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'nav-link-active' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">Contact Us</a>
                </div>

                <!-- Right Buttons -->
                <div class="hidden md:flex items-center gap-3 px-2">
                    <button type="button" class="btn-primary text-sm py-2 px-5" data-open-consultancy>Book For Consultancy</button>
                </div>

                <!-- Mobile Hamburger -->
                <div class="hamburger lg:hidden mr-4" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-panel">
            <div class="mobile-menu-group">
                <div class="mobile-menu-list">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                </div>
            </div>

            @php
                $mobileServicesQuery = \App\Models\Service::where('status', 'enable');
                if (\Illuminate\Support\Facades\Schema::hasColumn('services', 'sort_order')) {
                    $mobileServicesQuery->orderBy('sort_order');
                }
                $mobileServices = $mobileServicesQuery->latest()->get();
            @endphp
            @foreach($mobileServices as $mobileService)
                @php
                    $serviceKey = strtolower(trim($mobileService->service_name));
                    if ($serviceKey === 'tax') {
                        $serviceRoute = 'tax.service';
                    } elseif ($serviceKey === 'bookkeeping') {
                        $serviceRoute = 'bookkeeping.service';
                    } elseif ($serviceKey === 'accounting') {
                        $serviceRoute = 'accounting.service';
                    } else {
                        $serviceRoute = 'service.details';
                    }
                    $activeGroup = in_array(request()->route()->getName(), ['tax.service','bookkeeping.service','accounting.service','service.details']) && request()->route('id');
                @endphp
                <div class="mobile-menu-group">
                    <div class="mobile-menu-heading">{{ $mobileService->service_name }}</div>
                    <div class="mobile-menu-list">
                        @php
                            $mobileDetails = \App\Models\ServiceDetail::where('service_id', $mobileService->id)->where('status', 'enable')->get();
                        @endphp
                        @foreach($mobileDetails as $detail)
                            <a href="{{ route($serviceRoute, $detail->id) }}" class="{{ request()->routeIs($serviceRoute) && request()->route('id') == $detail->id ? 'active' : '' }}">{{ $detail->page_title }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="mobile-menu-group">
                <div class="mobile-menu-list">
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
                </div>
            </div>

            <div class="flex flex-col gap-4 mt-8">
                <button type="button" class="btn-primary text-center" data-open-consultancy>Book For Consultancy</button>
            </div>
        </div>
    </div>


       <div class="" style="min-height: 90vh">
            <!-- App Content -->
            @yield('app-content')
            <!-- App Content end-->
        </div>

    <div id="consultancyModal" class="fixed overflow-y-auto inset-0 z-[120] hidden">
        <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" data-close-consultancy></div>
        
        <div class="relative flex min-h-full items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-2xl rounded-[2rem] border border-white/60 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Book For Consultancy</p>
                        <h3 class="mt-2 text-2xl font-extrabold text-slate-950 sm:text-3xl">Submit your information for consultancy</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-600">Fill in your details and choose a subject for your consultancy request.</p>
                    </div>
                    <button type="button" class="flex h-11 w-11 items-center justify-center  text-slate-500 transition hover:border-slate-300 hover:bg-slate-100 hover:text-slate-700" data-close-consultancy aria-label="Close consultancy form">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form action="{{ route('contact.store') }}" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="consultancy_name" class="mb-2 block text-sm font-semibold text-slate-800">Name</label>
                            <input id="consultancy_name" name="name" type="text" value="{{ old('name') }}" placeholder="Your full name" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="consultancy_phone" class="mb-2 block text-sm font-semibold text-slate-800">Phone</label>
                            <input id="consultancy_phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="+61 400 000 000" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="consultancy_email" class="mb-2 block text-sm font-semibold text-slate-800">Email</label>
                            <input id="consultancy_email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label for="consultancy_subject" class="mb-2 block text-sm font-semibold text-slate-800">Subject</label>
                            <select id="consultancy_subject" name="service" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
                                <option value="">Choose a subject</option>
                                <option value="Accounting Services" {{ old('service') == 'Accounting Services' ? 'selected' : '' }}>Accounting Services</option>
                                <option value="Tax Services" {{ old('service') == 'Tax Services' ? 'selected' : '' }}>Tax Services</option>
                                <option value="Bookkeeping Services" {{ old('service') == 'Bookkeeping Services' ? 'selected' : '' }}>Bookkeeping Services</option>
                                <option value="Company Registration" {{ old('service') == 'Company Registration' ? 'selected' : '' }}>Company Registration</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="consultancy_message" class="mb-2 block text-sm font-semibold text-slate-800">Message</label>
                        <textarea id="consultancy_message" name="message" rows="5" placeholder="Tell us what kind of consultancy support you need..." class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-[var(--accent)] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-[var(--accent-dark)]">Submit</button>
                </form>
            </div>
        </div>
    </div>

  <!-- Footer Section -->
  <footer class="relative overflow-hidden bg-slate-950 text-white pt-20 pb-8">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.18),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(12,74,110,0.35),_transparent_35%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid gap-8 lg:grid-cols-[1fr_0.72fr] items-start mb-12">
        <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-8 sm:p-10">
          <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white p-2 shadow-md">
              <img src="{{ asset('logo/logo.png') }}" alt="Ascension Accounting logo" class="h-8 w-8 object-contain">
            </span>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-sky-300">Ascension Accounting</p>
          </div>
          <p class="mt-4 max-w-2xl text-slate-300 leading-relaxed">
            Creating the best accounting solution with reliable support for tax, bookkeeping, and accounting services across Australia.
          </p>

          <div class="mt-8 space-y-5">
            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300">Address</p>
              <p class="mt-3 text-sm leading-7 text-slate-200">18 Hillcrest Street Wiley Park NSW 2195<br>Australia.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300">Contact</p>
                <a href="mailto:info@ascension-accounting.com.au" class="mt-3 block text-sm leading-7 text-slate-200 hover:text-white transition-colors">info@ascension-accounting.com.au</a>
                <a href="tel:0497823363" class="block text-sm leading-7 text-slate-200 hover:text-white transition-colors">0497823363</a>
              </div>

              <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-300">Follow Us On</p>
                <div class="mt-4 flex flex-wrap gap-3">
                 <a href="{{ $stickyFacebook }}" target="_blank" aria-label="Facebook"
   class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-sky-400/40 hover:bg-sky-400/10 hover:text-white">
    
    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5.02 3.66 9.18 8.44 9.93v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.88 3.77-3.88 1.09 0 2.23.2 2.23.2v2.46h-1.25c-1.24 0-1.62.77-1.62 1.55v1.86h2.76l-.44 2.9h-2.32V22c4.78-.75 8.43-4.91 8.43-9.93z"/>
    </svg>

</a>

<a href="{{ $stickyInstagram }}" target="_blank" aria-label="Instagram"
   class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-sky-400/40 hover:bg-sky-400/10 hover:text-white">
    
    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5zm8.95 1.35a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM12 6.86A5.14 5.14 0 1 1 6.86 12 5.14 5.14 0 0 1 12 6.86zm0 1.8A3.34 3.34 0 1 0 15.34 12 3.34 3.34 0 0 0 12 8.66z"/>
    </svg>

</a>
 
<a href="{{ $stickyTwitter }}" target="_blank" aria-label="Twitter"
   class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-sky-400/40 hover:bg-sky-400/10 hover:text-white">
    
    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M23.954 4.569c-.885.392-1.83.656-2.825.775 1.014-.611 1.794-1.574 2.163-2.723-.951.555-2.005.959-3.127 1.184-.897-.957-2.178-1.555-3.594-1.555-2.72 0-4.924 2.204-4.924 4.924 0 .39.045.765.127 1.124-4.09-.205-7.719-2.165-10.148-5.144-.423.724-.666 1.562-.666 2.457 0 1.695.863 3.188 2.175 4.065-.803-.026-1.56-.246-2.228-.616v.062c0 2.37 1.684 4.347 3.918 4.796-.41.112-.844.172-1.291.172-.316 0-.623-.03-.924-.086.624 1.951 2.437 3.376 4.584 3.415-1.68 1.318-3.808 2.104-6.115 2.104-.398 0-.79-.023-1.175-.069 2.179 1.397 4.768 2.212 7.548 2.212 9.057 0 14.01-7.502 14.01-14.01 0-.213-.005-.426-.014-.637.962-.695 1.797-1.562 2.457-2.549z"/>
    </svg>

</a>          </div>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-[2rem] border border-white/10 bg-white/95 text-slate-900 p-7 sm:p-8 shadow-2xl shadow-slate-950/30">
          <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--accent-dark)]">Contact Us</p>
            <h3 class="mt-2 text-2xl font-extrabold text-slate-950">Quick message</h3>
          </div>

          <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
            <select name="service" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
              <option value="">Select Service</option>
              <option value="Accounting Services" {{ old('service') == 'Accounting Services' ? 'selected' : '' }}>Accounting Services</option>
              <option value="Tax Services" {{ old('service') == 'Tax Services' ? 'selected' : '' }}>Tax Services</option>
              <option value="Bookkeeping Services" {{ old('service') == 'Bookkeeping Services' ? 'selected' : '' }}>Bookkeeping Services</option>
              <option value="Company Registration" {{ old('service') == 'Company Registration' ? 'selected' : '' }}>Company Registration</option>
            </select>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/20">
            <button type="submit" class="w-full rounded-2xl bg-[var(--accent)] px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-[var(--accent-dark)]">Send</button>
          </form>
        </div>
      </div>

      <div class="grid gap-10 border-t border-white/10 pt-10 pb-6 md:grid-cols-3">
        <div>
          <h3 class="text-lg font-bold text-white">Services</h3>
          <ul class="mt-5 space-y-3 text-sm text-slate-300">
            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Accounting Services</a></li>
            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Tax Services</a></li>
            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Bookkeeping Services</a></li>
            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Company Registration</a></li>
          </ul>
        </div>

        <div>
          <h3 class="text-lg font-bold text-white">Useful link</h3>
          <ul class="mt-5 space-y-3 text-sm text-slate-300">
            <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
            <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About</a></li>
            <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Services</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
          </ul>
        </div>

        <div>
          <h3 class="text-lg font-bold text-white">Contact Us</h3>
          <div class="mt-5 space-y-3 text-sm text-slate-300">
            <p>{{ $address ?? '18 Hillcrest Street Wiley Park NSW 2195, Australia' }}</p>
            <p><a href="mailto:info@ascension-accounting.com.au" class="hover:text-white transition-colors">{{ $contactEmail ?? 'info@ascension-accounting.com.au' }}</a></p>
            <p><a href="tel:0497823363" class="hover:text-white transition-colors">{{ $stickyPhoneHref ?? '0497823363' }}</a></p>
          </div>
        </div>
      </div>

      <div class="border-t border-white/10 pt-6 text-center text-sm text-slate-400">
        <p>&copy; 2024 Ascension Accounting | All Rights Reserved</p>
      </div>
    </div>
  </footer>
  <div class="sticky-contact" aria-label="Sticky social links">
    <div class="sticky-social-list">
      <a href="{{ $stickyFacebook }}" target="_blank" rel="noopener noreferrer"
   class="sticky-social-link sticky-social-facebook" aria-label="Visit Facebook">
    <span class="sticky-social-ring"></span>
    <i class="fa-brands fa-facebook-f text-lg"></i>
</a>

<a href="{{ $stickyTwitter }}" target="_blank" rel="noopener noreferrer"
   class="sticky-social-link sticky-social-twitter" aria-label="Visit Twitter">
    <span class="sticky-social-ring"></span>
    <i class="fa-brands fa-twitter text-lg"></i>
</a>

<a href="{{ $stickyYoutube }}" target="_blank" rel="noopener noreferrer"
   class="sticky-social-link sticky-social-youtube" aria-label="Visit YouTube">
    <span class="sticky-social-ring"></span>
    <i class="fa-brands fa-youtube text-lg"></i>
</a>
    </div>

    <a href="https://wa.me/{{ $stickyPhoneHref ?? '0497823363' }}" target="_blank" rel="noopener noreferrer" class="sticky-contact-cta" aria-label="Chat with us on WhatsApp">
      <span class="sticky-contact-label">Chat With Us</span>
      <span class="sticky-contact-button">
        <span class="sticky-contact-ring"></span>
        <i class="fa-brands fa-whatsapp text-[1.9rem]"></i>
      </span>
    </a>
  </div>
  <script>
      // Initialize elements
      const navbar = document.getElementById('navbar');
      const hamburger = document.getElementById('hamburger');
      const mobileMenu = document.getElementById('mobileMenu');
      const consultancyModal = document.getElementById('consultancyModal');
      const consultancyTriggers = document.querySelectorAll('[data-open-consultancy]');
      const consultancyClosers = document.querySelectorAll('[data-close-consultancy]');
      const reveals = document.querySelectorAll('.reveal');

      const syncBodyOverflow = () => {
          const menuOpen = mobileMenu.classList.contains('active');
          const modalOpen = !consultancyModal.classList.contains('hidden');
          document.body.style.overflow = menuOpen || modalOpen ? 'hidden' : '';
      };

      const openConsultancyModal = () => {
          consultancyModal.classList.remove('hidden');
          syncBodyOverflow();
      };

      const closeConsultancyModal = () => {
          consultancyModal.classList.add('hidden');
          syncBodyOverflow();
      };

      // Navbar scroll effect
      window.addEventListener('scroll', () => {
          if (window.pageYOffset > 50) {
              navbar.classList.add('scrolled');
          } else {
              navbar.classList.remove('scrolled');
          }
      });

      // Mobile menu toggle
      hamburger.addEventListener('click', () => {
          hamburger.classList.toggle('active');
          mobileMenu.classList.toggle('active');
          syncBodyOverflow();
      });

      // Close mobile menu on link click
      mobileMenu.querySelectorAll('a').forEach(link => {
          link.addEventListener('click', () => {
              hamburger.classList.remove('active');
              mobileMenu.classList.remove('active');
              syncBodyOverflow();
          });
      });

      consultancyTriggers.forEach(trigger => {
          trigger.addEventListener('click', () => {
              hamburger.classList.remove('active');
              mobileMenu.classList.remove('active');
              openConsultancyModal();
          });
      });

      consultancyClosers.forEach(trigger => {
          trigger.addEventListener('click', closeConsultancyModal);
      });

      document.addEventListener('keydown', (event) => {
          if (event.key === 'Escape' && !consultancyModal.classList.contains('hidden')) {
              closeConsultancyModal();
          }
      });

      // Intersection Observer for reveals
      const revealObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
              if (entry.isIntersecting) {
                  const delay = parseInt(entry.target.dataset.delay) || 0;
                  setTimeout(() => {
                      entry.target.classList.add('visible');
                  }, delay);
              }
          });
      }, {
          threshold: 0.1,
          rootMargin: '0px 0px -50px 0px'
      });

      reveals.forEach(el => revealObserver.observe(el));

      // Parallax effect on mouse move
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      
      if (!prefersReducedMotion) {
          const orbs = document.querySelectorAll('.gradient-orb');
          
          document.addEventListener('mousemove', (e) => {
              const x = (e.clientX / window.innerWidth - 0.5) * 2;
              const y = (e.clientY / window.innerHeight - 0.5) * 2;
              
              orbs.forEach((orb, index) => {
                  const speed = (index + 1) * 20;
                  orb.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
              });
          });
      }
  </script>
</body>
</html>
