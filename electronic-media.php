<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('electronic-media');
$settings  = $cms['settings'];
$nav_items = $cms['nav_items'];
$page      = $cms['page'];
$sm        = $cms['sections_meta'];
$items     = $cms['sections'];
$contact   = $cms['contact'];
$heroBg    = safeCssUrl($page['hero_bg_image'] ?? '');
$qrParts   = explode('|', ($sm['qr_widget']['extra_text'] ?? '') . '|||');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- CRITICAL: External Stylesheet for global styles, Header, and Footer -->
  <link rel="stylesheet" href="style.css">
  
  <!-- Fonts and Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <title><?= e($page['page_title'] ?? 'NLC India Limited') ?></title>

  <style>
    /* ==========================================================================
       SCOPED CSS FOR MAIN CONTENT ONLY
       All custom styles are scoped under .em-wrapper to avoid clashing with style.css
       ========================================================================== */
    
    .em-wrapper {
      --em-navy: #002b49;
      --em-blue: #1e3a8a;
      --em-accent: #0284c7;
      --em-gold: #f59e0b;
      --em-bg: #f8fafc;
      --em-text: #0f172a;
      --em-muted: #64748b;
      --em-border: #e2e8f0;
      
      --em-shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
      --em-shadow-md: 0 10px 30px -5px rgba(0, 43, 73, 0.08);
      --em-shadow-lg: 0 20px 40px -10px rgba(0, 43, 73, 0.12);
      
      --em-transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      
      font-family: 'Poppins', sans-serif;
      color: var(--em-text);
      background-color: var(--em-bg);
      line-height: 1.6;
    }

    .em-wrapper .em-container {
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Typography scoped */
    .em-wrapper h1, 
    .em-wrapper h2, 
    .em-wrapper h3, 
    .em-wrapper h4 {
      color: var(--em-navy);
      font-weight: 700;
      line-height: 1.2;
      margin-top: 0;
    }
    
    .em-wrapper .em-section-header {
      text-align: center;
      margin-bottom: 60px;
    }
    
    .em-wrapper .em-section-header h2 {
      font-size: 2.5rem;
      letter-spacing: -0.02em;
      margin-bottom: 16px;
      position: relative;
      display: inline-block;
    }
    
    .em-wrapper .em-section-header h2::after {
      content: '';
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background: var(--em-gold);
      border-radius: 4px;
    }
    
    .em-wrapper .em-section-header p {
      color: var(--em-muted);
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
      margin-top: 24px;
    }

    /* Hero Section */
    .em-wrapper .em-hero {
      position: relative;
      background: linear-gradient(135deg, var(--em-navy) 0%, var(--em-blue) 100%);
      padding: 120px 0 160px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .em-wrapper .em-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url('images/electronicmedia_bg.jpeg') center/cover;
      opacity: 0.15;
      mix-blend-mode: overlay;
    }

    .em-wrapper .em-hero-content {
      position: relative;
      z-index: 2;
    }

    .em-wrapper .em-hero-tag {
      display: inline-block;
      padding: 6px 18px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 30px;
      color: var(--em-gold);
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }

    .em-wrapper .em-hero h1 {
      font-size: 3.5rem;
      color: #ffffff;
      margin-bottom: 24px;
      letter-spacing: -0.03em;
    }

    .em-wrapper .em-hero p {
      font-size: 1.15rem;
      color: #cbd5e1;
      font-weight: 300;
      margin-bottom: 0;
      line-height: 1.7;
    }

    /* Floating Stats Bar */
    .em-wrapper .em-stats-container {
      position: relative;
      z-index: 10;
      margin-top: -80px;
      margin-bottom: 60px;
    }

    .em-wrapper .em-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(20px);
      border: 1px solid #ffffff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--em-shadow-lg);
    }

    .em-wrapper .em-stat-item {
      text-align: center;
      border-right: 1px solid var(--em-border);
    }
    
    .em-wrapper .em-stat-item:last-child {
      border-right: none;
    }

    .em-wrapper .em-stat-num {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--em-blue);
      margin-bottom: 5px;
      line-height: 1;
    }
    
    .em-wrapper .em-stat-num span {
      color: var(--em-gold);
    }

    .em-wrapper .em-stat-label {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--em-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* About Pillars Section */
    .em-wrapper .em-pillars-section {
      padding: 60px 0 100px;
      background: #ffffff;
    }

    .em-wrapper .em-pillars-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }

    .em-wrapper .em-pillar-card {
      background: var(--em-bg);
      border: 1px solid var(--em-border);
      border-radius: 16px;
      padding: 30px 24px;
      transition: var(--em-transition);
      position: relative;
      overflow: hidden;
    }

    .em-wrapper .em-pillar-card:hover {
      background: #ffffff;
      box-shadow: var(--em-shadow-md);
      border-color: var(--em-accent);
      transform: translateY(-5px);
    }

    .em-wrapper .em-pillar-number {
      width: 45px;
      height: 45px;
      background: #e0f2fe;
      color: var(--em-accent);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 20px;
      transition: var(--em-transition);
    }

    .em-wrapper .em-pillar-card:hover .em-pillar-number {
      background: var(--em-accent);
      color: #ffffff;
    }

    .em-wrapper .em-pillar-card h4 {
      font-size: 1.1rem;
      margin-bottom: 12px;
      color: var(--em-navy);
    }

    .em-wrapper .em-pillar-card p {
      font-size: 0.9rem;
      color: var(--em-muted);
      margin-bottom: 0;
      line-height: 1.6;
    }

    /* ==========================================================================
       ISOLATED ACTIVITIES CAROUSEL (IMMUNE TO style.css / script.js CONFLICTS)
       ========================================================================== */
    .em-carousel-engine {
      width: 100%;
      max-width: 640px;
      position: relative;
      margin: 0 auto;
    }

    .em-carousel-viewport {
      width: 100%;
      overflow: hidden;
      border-radius: 20px;
      padding: 8px 0;
    }

    .em-carousel-track {
      display: flex;
      width: 100%;
      transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: transform;
    }

    .em-slide-card {
      flex: 0 0 100%;
      min-width: 100%;
      box-sizing: border-box;
      padding: 0 6px;
    }

    .em-slide-inner {
      position: relative;
      background: #ffffff;
      border: 1px solid var(--em-border);
      border-top: 4px solid var(--em-gold);
      border-radius: 20px;
      padding: 40px 36px;
      min-height: 240px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      box-shadow: var(--em-shadow-md);
      overflow: hidden;
      opacity: 0.45;
      transform: scale(0.95);
      transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.45s ease;
    }

    .em-slide-card.active .em-slide-inner {
      opacity: 1;
      transform: scale(1);
      box-shadow: var(--em-shadow-lg);
    }

    .em-slide-glow {
      position: absolute;
      top: -60px;
      right: -60px;
      width: 180px;
      height: 180px;
      pointer-events: none;
    }

    .em-slide-content {
      position: relative;
      z-index: 2;
    }

    .em-slide-content h3 {
      font-size: 1.55rem;
      color: var(--em-navy);
      margin: 0 0 14px 0;
    }

    .em-slide-content p {
      font-size: 1rem;
      color: var(--em-muted);
      line-height: 1.7;
      margin: 0;
    }

    .em-ux-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 18px;
      margin-top: 22px;
    }

    .em-nav-arrow {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: 1px solid var(--em-border);
      background: #ffffff;
      color: var(--em-navy);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: var(--em-shadow-sm);
      transition: all 0.25s ease;
      padding: 0;
    }

    .em-nav-arrow svg {
      width: 22px;
      height: 22px;
      fill: currentColor;
    }

    .em-nav-arrow:hover {
      background: var(--em-blue);
      color: #ffffff;
      border-color: var(--em-blue);
      transform: translateY(-2px);
    }

    .em-indicators {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .em-indicator-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      border: none;
      background: #cbd5e1;
      cursor: pointer;
      padding: 0;
      transition: width 0.3s ease, background 0.3s ease;
    }

    .em-indicator-dot.active {
      width: 28px;
      background: var(--em-blue);
    }

    /* Gallery / Portfolio Section */
    .em-wrapper .em-portfolio-section {
      padding: 100px 0;
      background: var(--em-bg);
    }

    .em-wrapper .em-portfolio-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
    }

    .em-wrapper .em-portfolio-card {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: var(--em-shadow-md);
      cursor: pointer;
    }

    .em-wrapper .em-portfolio-img {
      position: relative;
      width: 100%;
      height: 380px;
      overflow: hidden;
    }

    .em-wrapper .em-portfolio-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .em-wrapper .em-portfolio-card:hover .em-portfolio-img img {
      transform: scale(1.08);
    }
    
    .em-wrapper .em-portfolio-category {
      position: absolute;
      top: 20px;
      left: 20px;
      background: rgba(255, 255, 255, 0.95);
      color: var(--em-navy);
      padding: 8px 16px;
      border-radius: 10px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      z-index: 10;
      box-shadow: var(--em-shadow-sm);
    }

    .em-wrapper .em-portfolio-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 43, 73, 0.95) 0%, rgba(0, 43, 73, 0.4) 50%, transparent 100%);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 40px 30px;
      opacity: 0;
      transition: var(--em-transition);
      z-index: 5;
    }

    .em-wrapper .em-portfolio-card:hover .em-portfolio-overlay,
    .em-wrapper .em-portfolio-card:focus-within .em-portfolio-overlay {
      opacity: 1;
    }

    .em-wrapper .em-portfolio-overlay h4 {
      color: #ffffff;
      font-size: 1.6rem;
      margin-bottom: 12px;
      transform: translateY(20px);
      transition: var(--em-transition);
      transition-delay: 0.1s;
    }

    .em-wrapper .em-portfolio-overlay p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 1rem;
      line-height: 1.5;
      transform: translateY(20px);
      transition: var(--em-transition);
      transition-delay: 0.15s;
      margin-bottom: 0;
    }

    .em-wrapper .em-portfolio-card:hover .em-portfolio-overlay h4,
    .em-wrapper .em-portfolio-card:hover .em-portfolio-overlay p,
    .em-wrapper .em-portfolio-card:focus-within .em-portfolio-overlay h4,
    .em-wrapper .em-portfolio-card:focus-within .em-portfolio-overlay p {
      transform: translateY(0);
    }

    .em-wrapper .em-portfolio-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      align-self: flex-start;
      margin-top: 18px;
      padding: 11px 22px;
      background: var(--em-gold);
      color: var(--em-navy);
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      border-radius: 10px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
      transform: translateY(20px);
      transition: var(--em-transition), background-color 0.25s ease, color 0.25s ease;
      transition-delay: 0.2s;
    }

    .em-wrapper .em-portfolio-card:hover .em-portfolio-btn,
    .em-wrapper .em-portfolio-card:focus-within .em-portfolio-btn {
      transform: translateY(0);
    }

    .em-wrapper .em-portfolio-btn:hover {
      background: #ffffff;
      color: var(--em-navy);
      transform: translateY(-2px);
      transition-delay: 0s;
    }

    /* Awards Section */
    .em-wrapper .em-awards-section {
      padding: 100px 0;
      background: linear-gradient(135deg, var(--em-navy) 0%, var(--em-blue) 100%);
      color: #ffffff;
    }
    
    .em-wrapper .em-awards-section .em-section-header h2 {
      color: #ffffff;
    }
    
    .em-wrapper .em-awards-section .em-section-header p {
      color: #cbd5e1;
    }

    .em-wrapper .em-awards-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
    }

    .em-wrapper .em-award-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      padding: 40px;
      display: flex;
      flex-direction: column;
      transition: var(--em-transition);
    }
    
    .em-wrapper .em-award-card:hover {
      background: rgba(255, 255, 255, 0.12);
      transform: translateY(-5px);
    }

    .em-wrapper .em-award-header {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }

    .em-wrapper .em-award-icon {
      width: 60px;
      height: 60px;
      background: var(--em-gold);
      color: var(--em-navy);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
    }

    .em-wrapper .em-award-title {
      flex: 1;
    }

    .em-wrapper .em-award-title h4 {
      color: var(--em-gold);
      font-size: 1.4rem;
      margin-bottom: 4px;
    }

    .em-wrapper .em-award-title span {
      color: #cbd5e1;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .em-wrapper .em-award-card p {
      color: #f1f5f9;
      font-size: 1rem;
      margin-bottom: 24px;
    }

    .em-wrapper .em-award-tags {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: auto;
    }

    .em-wrapper .em-award-tag {
      padding: 6px 14px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 600;
      color: #ffffff;
    }

    /* Contact Section (Glassmorphism Cards) */
    .em-wrapper .em-contact-section {
      padding: 100px 0;
      background: #ffffff;
      position: relative;
    }

    .em-wrapper .em-contact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
    }

    .em-wrapper .em-contact-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      border: 1px solid var(--em-border);
      border-radius: 20px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: var(--em-shadow-md);
      transition: var(--em-transition);
    }

    .em-wrapper .em-contact-card:hover {
      transform: translateY(-10px);
      box-shadow: var(--em-shadow-lg);
      border-color: rgba(2, 132, 199, 0.2);
    }

    .em-wrapper .em-contact-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--em-bg) 0%, #e2e8f0 100%);
      color: var(--em-blue);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      margin: 0 auto 24px;
      box-shadow: inset 0 2px 4px rgba(255,255,255,0.8), var(--em-shadow-sm);
      transition: var(--em-transition);
    }
    
    .em-wrapper .em-contact-card:hover .em-contact-icon {
      background: var(--em-blue);
      color: #ffffff;
    }

    .em-wrapper .em-contact-card h4 {
      font-size: 1.25rem;
      margin-bottom: 12px;
    }

    .em-wrapper .em-contact-card p, 
    .em-wrapper .em-contact-card a {
      color: var(--em-muted);
      font-size: 1rem;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.2s;
      margin-bottom: 0;
    }
    
    .em-wrapper .em-contact-card a:hover {
      color: var(--em-accent);
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
      .em-wrapper .em-hero h1 { font-size: 2.8rem; }
      .em-wrapper .em-stats-grid { grid-template-columns: repeat(2, 1fr); padding: 24px; }
      .em-wrapper .em-stat-item:nth-child(2) { border-right: none; }
      .em-wrapper .em-stat-item:nth-child(3), .em-wrapper .em-stat-item:nth-child(4) { margin-top: 20px; }
      .em-wrapper .em-pillars-grid { grid-template-columns: repeat(2, 1fr); }
      .em-wrapper .em-contact-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 850px) {
      .em-wrapper .em-portfolio-grid { grid-template-columns: 1fr; }
      .em-wrapper .em-awards-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .em-wrapper .em-hero { padding: 100px 0 140px; }
      .em-wrapper .em-hero h1 { font-size: 2.2rem; }
      .em-wrapper .em-pillars-grid { grid-template-columns: 1fr; }
      .em-wrapper .em-contact-grid { grid-template-columns: 1fr; }
      .em-slide-inner { padding: 28px 22px; min-height: 200px; }
    }

    @media (max-width: 576px) {
      .em-wrapper .em-stats-grid { grid-template-columns: 1fr; }
      .em-wrapper .em-stat-item { border-right: none !important; margin-top: 20px; border-bottom: 1px solid var(--em-border); padding-bottom: 20px; }
      .em-wrapper .em-stat-item:first-child { margin-top: 0; }
      .em-wrapper .em-stat-item:last-child { border-bottom: none; padding-bottom: 0; }
      .em-wrapper .em-section-header h2 { font-size: 2rem; }
    }
  </style>

  <?php if ($heroBg !== ''): ?><style>.em-wrapper .em-hero::before { background: url('<?= $heroBg ?>') center/cover !important; }</style><?php endif; ?>
</head>
<body>

  <?php $headerAboutHref = 'index.php#about'; $headerLogoFallback = 'images/logo1.png'; include 'includes/header.php'; ?>

  <!-- CUSTOM MAIN CONTENT SCOPED TO .em-wrapper -->
  <main class="em-wrapper">

    <!-- Hero Section -->
    <section class="em-hero">
      <div class="em-container">
        <div class="em-hero-content">
          <h1><?= e($page['hero_title'] ?? 'Electronic Media') ?></h1>
          <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
        </div>
      </div>
    </section>

    <?php if (isSectionVisible($sm, 'activities') || isSectionVisible($sm, 'qr_widget')): ?>
    <!-- SERVICES / ACTIVITIES -->
    <section class="services">
      <h2 id="services"><?= e($sm['activities']['heading'] ?? 'Activities') ?></h2>
      <div class="service-container">

        <?php if (isSectionVisible($sm, 'activities')): ?>
        <!-- Isolated Modern Carousel Engine -->
        <div class="em-carousel-engine" id="emCarouselEngine">
          <div class="em-carousel-viewport">
            <div class="em-carousel-track" id="emCarouselTrack">
              <?php foreach ($items['activity'] ?? [] as $idx => $act): ?>
              <div class="em-slide-card<?= $idx === 0 ? ' active' : '' ?>" data-index="<?= $idx ?>">
                <div class="em-slide-inner">
                  <div class="em-slide-glow"></div>
                  <div class="em-slide-content">
                    <h3><?= e($act['title']) ?></h3>
                    <p><?= renderRichText($act['description']) ?></p>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- UX Controls -->
          <div class="em-ux-controls">
            <button type="button" class="em-nav-arrow prev" id="emPrevBtn" aria-label="Previous Activity">
              <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
            </button>

            <div class="em-indicators" id="emIndicators"></div>

            <button type="button" class="em-nav-arrow next" id="emNextBtn" aria-label="Next Activity">
              <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
            </button>
          </div>
        </div>
        <?php endif; ?>

        <?php if (isSectionVisible($sm, 'qr_widget')): ?>
        <div class="media-frame">
          <div class="glow-orb"></div>
          <img class="action-figure2" src="<?= safeUrl($qrParts[0] ?: 'images/qr.png') ?>" alt="<?= e($qrParts[2] ?: 'Action Figure Model') ?>" loading="lazy">
          <div class="qr-popup">
            <img class="qr-code-img" src="<?= safeUrl($qrParts[1] ?: 'images/Social media QR.png') ?>" alt="<?= e($qrParts[3] ?: 'QR Code') ?>">
          </div>
        </div>
        <?php endif; ?>

      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'portfolio')): ?>
    <!-- Gallery / Portfolio Section -->
    <section id="portfolio" class="em-portfolio-section">
      <div class="em-container">
        <div class="em-section-header">
          <h2><?= e($sm['portfolio']['heading'] ?? 'Our Portfolio') ?></h2>
          <p><?= renderRichText($sm['portfolio']['subheading'] ?? '') ?></p>
        </div>

        <div class="em-portfolio-grid">
          <?php foreach ($items['portfolio'] ?? [] as $p): ?>
          <article class="em-portfolio-card">
            <?php if (!empty($p['category_tag'])): ?>
            <div class="em-portfolio-category"><?= e($p['category_tag']) ?></div>
            <?php endif; ?>
            <div class="em-portfolio-img">
              <img src="<?= safeUrl($p['image_url']) ?>" alt="<?= e($p['image_alt'] ?: $p['title']) ?>">
            </div>
            <div class="em-portfolio-overlay">
              <h4><?= e($p['title']) ?></h4>
              <p><?= renderRichText($p['description']) ?></p>
              <?php if (!empty($p['link_url'])): ?>
              <a href="<?= safeUrl($p['link_url']) ?>" target="<?= ($p['link_target'] ?? '_self') === '_blank' ? '_blank' : '_self' ?>"<?= ($p['link_target'] ?? '') === '_blank' ? ' rel="noopener noreferrer"' : '' ?> class="em-portfolio-btn">
                <i class="<?= safeIcon($p['link_icon'], 'fa-solid fa-images') ?>"></i> <?= e($p['link_label'] ?: 'View') ?>
              </a>
              <?php endif; ?>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'awards')): ?>
    <!-- Awards Section -->
    <section id="awards" class="em-awards-section">
      <div class="em-container">
        <div class="em-section-header">
          <h2><?= e($sm['awards']['heading'] ?? 'Awards & Achievements') ?></h2>
          <p><?= renderRichText($sm['awards']['subheading'] ?? '') ?></p>
        </div>

        <div class="em-awards-grid">
          <?php foreach ($items['award'] ?? [] as $aw): ?>
          <div class="em-award-card">
            <div class="em-award-header">
              <div class="em-award-icon">
                <i class="<?= safeIcon($aw['icon_class'], 'fa-solid fa-trophy') ?>"></i>
              </div>
              <div class="em-award-title">
                <h4><?= e($aw['title']) ?></h4>
                <span><?= e($aw['subtitle'] ?? '') ?></span>
              </div>
            </div>
            <p><?= renderRichText($aw['description']) ?></p>
            <div class="em-award-tags">
              <?php foreach (parseTagBadges($aw['tags_json'] ?? '', $aw['category_tag'] ?? '') as $tg): ?>
              <span class="em-award-tag" style="background: <?= e($tg['bg'] ?? 'rgba(255, 255, 255, 0.1)') ?>; color: <?= e($tg['color'] ?? '#ffffff') ?>;"><?= e($tg['text'] ?? '') ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'contact')): ?>
    <!-- Contact Section -->
    <section id="contact-container" class="em-contact-section">
      <div class="em-container">
        <div class="em-section-header">
          <h2><?= e($sm['contact']['heading'] ?? 'Contact Us') ?></h2>
          <p><?= renderRichText($sm['contact']['subheading'] ?? '') ?></p>
        </div>

        <div class="em-contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="em-contact-card">
            <div class="em-contact-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <h4><?= e($contact['location_heading'] ?? 'Location') ?></h4>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="em-contact-card">
            <div class="em-contact-icon">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <h4><?= e($contact['email_heading'] ?? 'Email') ?></h4>
            <a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><strong><?= e($contact['primary_email'] ?? '') ?></strong></a><br>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?></p>
            <a href="mailto:<?= e($contact['cc_email']) ?>"><strong><?= e($contact['cc_email']) ?></strong></a>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 1) === 1): ?>
          <div class="em-contact-card">
            <div class="em-contact-icon">
              <i class="fa-solid fa-phone"></i>
            </div>
            <h4><?= e($contact['phone_heading'] ?? 'Phone') ?></h4>
            <?php if (!empty($contact['bsnl_phone'])): ?>
            <p><?= e($contact['bsnl_label'] ?? 'BSNL Number:') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['bsnl_phone'])) ?>"><strong><?= e($contact['bsnl_phone']) ?></strong></a></p>
            <?php endif; ?>
            <?php if (!empty($contact['intercom_phone'])): ?>
            <p><?= e($contact['intercom_label'] ?? 'NLCIL Intercom:') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['intercom_phone'])) ?>"><strong><?= e($contact['intercom_phone']) ?></strong></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

  </main>

<?php include 'includes/footer.php'; ?>


  <!-- CRITICAL: External script file for mobile menu behavior -->
  <script src="script.js"></script>

  <!-- Isolated Carousel Script -->
  <script>
    (function () {
      function initEmCarousel() {
        const engine = document.getElementById('emCarouselEngine');
        const track = document.getElementById('emCarouselTrack');
        const prevBtn = document.getElementById('emPrevBtn');
        const nextBtn = document.getElementById('emNextBtn');
        const indicatorsEl = document.getElementById('emIndicators');

        if (!engine || !track || !prevBtn || !nextBtn || !indicatorsEl) return;

        const cards = Array.from(track.querySelectorAll('.em-slide-card'));
        if (cards.length === 0) return;

        let current = 0;
        let autoTimer = null;
        let touchStartX = 0;

        // Build indicator dots
        indicatorsEl.innerHTML = '';
        const dots = cards.map((_, i) => {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'em-indicator-dot' + (i === 0 ? ' active' : '');
          dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
          dot.addEventListener('click', () => {
            goTo(i);
            resetAuto();
          });
          indicatorsEl.appendChild(dot);
          return dot;
        });

        function goTo(index) {
          current = (index + cards.length) % cards.length;
          track.style.transform = 'translateX(-' + (current * 100) + '%)';

          cards.forEach((card, i) => {
            card.classList.toggle('active', i === current);
          });

          dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === current);
          });
        }

        prevBtn.addEventListener('click', () => {
          goTo(current - 1);
          resetAuto();
        });

        nextBtn.addEventListener('click', () => {
          goTo(current + 1);
          resetAuto();
        });

        // Touch swipe support
        track.addEventListener('touchstart', (e) => {
          touchStartX = e.changedTouches[0].clientX;
          stopAuto();
        }, { passive: true });

        track.addEventListener('touchend', (e) => {
          const deltaX = e.changedTouches[0].clientX - touchStartX;
          if (Math.abs(deltaX) > 40) {
            goTo(deltaX < 0 ? current + 1 : current - 1);
          }
          startAuto();
        }, { passive: true });

        function startAuto() {
          stopAuto();
          autoTimer = setInterval(() => goTo(current + 1), 4500);
        }

        function stopAuto() {
          if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
          }
        }

        function resetAuto() {
          stopAuto();
          startAuto();
        }

        engine.addEventListener('mouseenter', stopAuto);
        engine.addEventListener('mouseleave', startAuto);

        goTo(0);
        startAuto();
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEmCarousel);
      } else {
        initEmCarousel();
      }
    })();
  </script>
</body>
</html>
