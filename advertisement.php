<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('advertisement');
$settings  = $cms['settings'];
$nav_items = $cms['nav_items'];
$page      = $cms['page'];
$sm        = $cms['sections_meta'];
$items     = $cms['sections'];
$contact   = $cms['contact'];
$heroBg    = safeCssUrl($page['hero_bg_image'] ?? '');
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
       DEFENSIVE VISIBILITY FIX
       Prevents global style.css or script.js from hiding header/main on hosted site
       ========================================================================== */
    header,
    main.corp-wrapper,
    main.corp-wrapper section {
      display: block !important;
      position: relative !important;
      opacity: 1 !important;
      visibility: visible !important;
      height: auto !important;
    }

    main.corp-wrapper section.corp-hero {
      display: flex !important;
    }

    /* ==========================================================================
       SCOPED CSS FOR MAIN CONTENT ONLY
       All custom styles are scoped under .corp-wrapper to avoid clashing with style.css
       ========================================================================== */
    
    .corp-wrapper {
      --corp-navy: #002b49;
      --corp-blue: #1e3a8a;
      --corp-accent: #0284c7;
      --corp-gold: #f59e0b;
      --corp-bg: #f8fafc;
      --corp-text: #0f172a;
      --corp-muted: #64748b;
      --corp-border: #e2e8f0;
      
      --corp-shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
      --corp-shadow-md: 0 10px 30px -5px rgba(0, 43, 73, 0.08);
      --corp-shadow-lg: 0 20px 40px -10px rgba(0, 43, 73, 0.12);
      
      --corp-transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      
      font-family: 'Poppins', sans-serif;
      color: var(--corp-text);
      background-color: var(--corp-bg);
      line-height: 1.6;
    }

    .corp-wrapper .corp-container {
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Typography scoped */
    .corp-wrapper h1, 
    .corp-wrapper h2, 
    .corp-wrapper h3, 
    .corp-wrapper h4 {
      color: var(--corp-navy);
      font-weight: 700;
      line-height: 1.2;
      margin-top: 0;
    }
    
    .corp-wrapper .corp-section-header {
      text-align: center;
      margin-bottom: 60px;
    }
    
    .corp-wrapper .corp-section-header h2 {
      font-size: 2.5rem;
      letter-spacing: -0.02em;
      margin-bottom: 16px;
      position: relative;
      display: inline-block;
    }
    
    .corp-wrapper .corp-section-header h2::after {
      content: '';
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background: var(--corp-gold);
      border-radius: 4px;
    }
    
    .corp-wrapper .corp-section-header p {
      color: var(--corp-muted);
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
      margin-top: 24px;
    }

    /* Hero Section */
    .corp-wrapper .corp-hero {
      position: relative;
      background: linear-gradient(135deg, var(--corp-navy) 0%, var(--corp-blue) 100%);
      padding: 110px 0;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .corp-wrapper .corp-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url('images/AdvertisementsSponsorships_bg.jpg') center/cover;
      opacity: 0.15;
      mix-blend-mode: overlay;
    }

    .corp-wrapper .corp-hero-content {
      position: relative;
      z-index: 2;
    }

    .corp-wrapper .corp-hero-tag {
      display: inline-block;
      padding: 6px 18px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 30px;
      color: var(--corp-gold);
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }

    .corp-wrapper .corp-hero h1 {
      font-size: 3.5rem;
      color: #ffffff;
      margin-bottom: 24px;
      letter-spacing: -0.03em;
    }

    .corp-wrapper .corp-hero p {
      font-size: 1.15rem;
      color: #cbd5e1;
      font-weight: 300;
      margin-bottom: 0;
      line-height: 1.7;
    }

    /* About Section */
    .corp-wrapper .corp-about-section {
      padding: 100px 0;
      background: #ffffff;
    }

    .corp-wrapper .corp-about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }

    .corp-wrapper .corp-about-content h3 {
      font-size: 2rem;
      margin-bottom: 24px;
    }

    .corp-wrapper .corp-about-content p {
      color: var(--corp-muted);
      font-size: 1.05rem;
      margin-bottom: 20px;
      line-height: 1.8;
    }
    
    .corp-wrapper .corp-about-features {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .corp-wrapper .corp-feature-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }
    
    .corp-wrapper .corp-feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: var(--corp-bg);
      color: var(--corp-accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      flex-shrink: 0;
      box-shadow: var(--corp-shadow-sm);
    }
    
    .corp-wrapper .corp-feature-text h4 {
      font-size: 1.1rem;
      margin-bottom: 6px;
    }
    
    .corp-wrapper .corp-feature-text p {
      font-size: 0.95rem;
      margin-bottom: 0;
    }

    .corp-wrapper .corp-about-image {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--corp-shadow-lg);
    }
    
    .corp-wrapper .corp-about-image img {
      width: 100%;
      height: auto;
      display: block;
      transform: scale(1.02);
      transition: var(--corp-transition);
    }
    
    .corp-wrapper .corp-about-image:hover img {
      transform: scale(1.05);
    }

    /* Gallery / Portfolio Section */
    .corp-wrapper .corp-gallery-section {
      padding: 100px 0;
      background: var(--corp-bg);
    }

    .corp-wrapper .corp-portfolio-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
    }

    .corp-wrapper .corp-portfolio-card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: var(--corp-shadow-md);
      cursor: pointer;
    }

    .corp-wrapper .corp-portfolio-img {
      position: relative;
      width: 100%;
      height: 350px;
      overflow: hidden;
    }

    .corp-wrapper .corp-portfolio-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .corp-wrapper .corp-portfolio-card:hover .corp-portfolio-img img {
      transform: scale(1.08);
    }
    
    .corp-wrapper .corp-portfolio-category {
      position: absolute;
      top: 20px;
      left: 20px;
      background: rgba(255, 255, 255, 0.95);
      color: var(--corp-navy);
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      z-index: 10;
      box-shadow: var(--corp-shadow-sm);
    }

    .corp-wrapper .corp-portfolio-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 43, 73, 0.95) 0%, rgba(0, 43, 73, 0.4) 50%, transparent 100%);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 35px 30px;
      opacity: 0;
      transition: var(--corp-transition);
      z-index: 5;
    }

    .corp-wrapper .corp-portfolio-card:hover .corp-portfolio-overlay {
      opacity: 1;
    }

    .corp-wrapper .corp-portfolio-overlay h4 {
      color: #ffffff;
      font-size: 1.5rem;
      margin-bottom: 10px;
      transform: translateY(20px);
      transition: var(--corp-transition);
      transition-delay: 0.1s;
    }

    .corp-wrapper .corp-portfolio-overlay p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 0.95rem;
      line-height: 1.5;
      transform: translateY(20px);
      transition: var(--corp-transition);
      transition-delay: 0.15s;
      margin-bottom: 0;
    }

    .corp-wrapper .corp-portfolio-card:hover .corp-portfolio-overlay h4,
    .corp-wrapper .corp-portfolio-card:hover .corp-portfolio-overlay p {
      transform: translateY(0);
    }

    /* Contact Section (Glassmorphism Cards) */
    .corp-wrapper .corp-contact-section {
      padding: 100px 0;
      background: #ffffff;
      position: relative;
    }

    .corp-wrapper .corp-contact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .corp-wrapper .corp-contact-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      border: 1px solid var(--corp-border);
      border-radius: 20px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: var(--corp-shadow-md);
      transition: var(--corp-transition);
    }

    .corp-wrapper .corp-contact-card:hover {
      transform: translateY(-10px);
      box-shadow: var(--corp-shadow-lg);
      border-color: rgba(2, 132, 199, 0.2);
    }

    .corp-wrapper .corp-contact-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--corp-bg) 0%, #e2e8f0 100%);
      color: var(--corp-blue);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      margin: 0 auto 24px;
      box-shadow: inset 0 2px 4px rgba(255,255,255,0.8), var(--corp-shadow-sm);
      transition: var(--corp-transition);
    }
    
    .corp-wrapper .corp-contact-card:hover .corp-contact-icon {
      background: var(--corp-blue);
      color: #ffffff;
    }

    .corp-wrapper .corp-contact-card h4 {
      font-size: 1.25rem;
      margin-bottom: 12px;
    }

    .corp-wrapper .corp-contact-card p, 
    .corp-wrapper .corp-contact-card a {
      color: var(--corp-muted);
      font-size: 1rem;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.2s;
      margin-bottom: 0;
    }
    
    .corp-wrapper .corp-contact-card a:hover {
      color: var(--corp-accent);
    }

    /* Responsive adjustments for corp-wrapper */
    @media (max-width: 1024px) {
      .corp-wrapper .corp-hero h1 { font-size: 2.8rem; }
      .corp-wrapper .corp-about-grid { gap: 40px; }
      .corp-wrapper .corp-contact-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 850px) {
      .corp-wrapper .corp-about-grid { grid-template-columns: 1fr; }
      .corp-wrapper .corp-about-image { order: -1; }
      .corp-wrapper .corp-portfolio-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .corp-wrapper .corp-hero { padding: 80px 0; }
      .corp-wrapper .corp-hero h1 { font-size: 2.2rem; }
      .corp-wrapper .corp-contact-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 576px) {
      .corp-wrapper .corp-section-header h2 { font-size: 2rem; }
      .corp-wrapper .corp-hero p { font-size: 1rem; }
    }
  </style>

  <?php if ($heroBg !== ''): ?><style>.corp-wrapper .corp-hero::before { background: url('<?= $heroBg ?>') center/cover !important; }</style><?php endif; ?>
</head>
<body>

  <?php $headerAboutHref = '#about'; $headerLogoFallback = 'images/logo1.png'; include 'includes/header.php'; ?>

  <!-- CUSTOM MAIN CONTENT SCOPED TO .corp-wrapper -->
  <main class="corp-wrapper">

    <!-- Hero Section -->
    <section class="corp-hero">
      <div class="corp-container">
        <div class="corp-hero-content">
          <h1><?= e($page['hero_title'] ?? 'Advertisements & Sponsorships') ?></h1>
          <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
        </div>
      </div>
    </section>

    <?php if (isSectionVisible($sm, 'about')): ?>
    <!-- About Section -->
    <section id="about" class="corp-about-section">
      <div class="corp-container">
        <div class="corp-about-grid">
          <div class="corp-about-content">
            <h3><?= e($page['about_heading'] ?? 'Strategic Brand Outreach') ?></h3>
            <?= renderParagraphs($page['about_content'] ?? '') ?>
            <div class="corp-about-features">
              <?php foreach ($items['feature'] ?? [] as $f): ?>
              <div class="corp-feature-item">
                <div class="corp-feature-icon"><i class="<?= safeIcon($f['icon_class'], 'fa-solid fa-bullhorn') ?>"></i></div>
                <div class="corp-feature-text">
                  <h4><?= e($f['title']) ?></h4>
                  <p><?= renderRichText($f['description']) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($page['about_image'])): ?>
          <div class="corp-about-image">
            <img src="<?= safeUrl($page['about_image']) ?>" alt="<?= e($page['about_image_alt'] ?: ($page['about_heading'] ?? 'Corporate Brand Strategy')) ?>">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'portfolio')): ?>
    <!-- Gallery / Portfolio Section -->
    <section id="gallery" class="corp-gallery-section">
      <div class="corp-container">
        <div class="corp-section-header">
          <h2><?= e($sm['portfolio']['heading'] ?? 'Our Portfolio') ?></h2>
          <p><?= renderRichText($sm['portfolio']['subheading'] ?? '') ?></p>
        </div>

        <div class="corp-portfolio-grid">
          <?php foreach ($items['portfolio'] ?? [] as $card): ?>
          <article class="corp-portfolio-card">
            <?php if (!empty($card['category_tag'])): ?>
            <div class="corp-portfolio-category"><?= e($card['category_tag']) ?></div>
            <?php endif; ?>
            <div class="corp-portfolio-img">
              <img src="<?= safeUrl($card['image_url']) ?>" alt="<?= e($card['image_alt'] ?: $card['title']) ?>">
            </div>
            <div class="corp-portfolio-overlay">
              <h4><?= e($card['title']) ?></h4>
              <p><?= renderRichText($card['description']) ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'contact')): ?>
    <!-- Contact Section -->
    <section id="contact-container" class="corp-contact-section">
      <div class="corp-container">
        <div class="corp-section-header">
          <h2><?= e($sm['contact']['heading'] ?? 'Contact Us') ?></h2>
          <p><?= renderRichText($sm['contact']['subheading'] ?? '') ?></p>
        </div>

        <div class="corp-contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="corp-contact-card">
            <div class="corp-contact-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <h4><?= e($contact['location_heading'] ?? 'Location') ?></h4>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="corp-contact-card">
            <div class="corp-contact-icon">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <h4><?= e($contact['email_heading'] ?? 'Email') ?></h4>
            <p><a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><strong><?= e($contact['primary_email'] ?? '') ?></strong></a></p>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?> <a href="mailto:<?= e($contact['cc_email']) ?>"><strong><?= e($contact['cc_email']) ?></strong></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 1) === 1): ?>
          <div class="corp-contact-card">
            <div class="corp-contact-icon">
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
</body>
</html>
