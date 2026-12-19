<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('events-exhibitions');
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
       SCOPED CSS FOR MAIN CONTENT ONLY
       All custom styles are scoped under .events-wrapper to avoid clashing with style.css
       ========================================================================== */
    
    .events-wrapper {
      --ev-navy: #002b49;
      --ev-blue: #1e3a8a;
      --ev-accent: #0284c7;
      --ev-gold: #f59e0b;
      --ev-bg: #f8fafc;
      --ev-text: #0f172a;
      --ev-muted: #64748b;
      --ev-border: #e2e8f0;
      
      --ev-shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
      --ev-shadow-md: 0 10px 30px -5px rgba(0, 43, 73, 0.08);
      --ev-shadow-lg: 0 20px 40px -10px rgba(0, 43, 73, 0.12);
      
      --ev-transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
      
      font-family: 'Poppins', sans-serif;
      color: var(--ev-text);
      background-color: var(--ev-bg);
      line-height: 1.6;
    }

    .events-wrapper .ev-container {
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* Typography scoped */
    .events-wrapper h1, 
    .events-wrapper h2, 
    .events-wrapper h3, 
    .events-wrapper h4 {
      color: var(--ev-navy);
      font-weight: 700;
      line-height: 1.2;
      margin-top: 0;
    }
    
    .events-wrapper .ev-section-header {
      text-align: center;
      margin-bottom: 60px;
    }
    
    .events-wrapper .ev-section-header h2 {
      font-size: 2.5rem;
      letter-spacing: -0.02em;
      margin-bottom: 16px;
      position: relative;
      display: inline-block;
    }
    
    .events-wrapper .ev-section-header h2::after {
      content: '';
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 4px;
      background: var(--ev-gold);
      border-radius: 4px;
    }
    
    .events-wrapper .ev-section-header p {
      color: var(--ev-muted);
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
      margin-top: 24px;
    }

    /* Hero Section */
    .events-wrapper .ev-hero {
      position: relative;
      background: linear-gradient(135deg, var(--ev-navy) 0%, var(--ev-blue) 100%);
      padding: 110px 0;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .events-wrapper .ev-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80') center/cover;
      opacity: 0.15;
      mix-blend-mode: overlay;
    }

    .events-wrapper .ev-hero-content {
      position: relative;
      z-index: 2;
    }

    .events-wrapper .ev-hero-tag {
      display: inline-block;
      padding: 6px 18px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 30px;
      color: var(--ev-gold);
      font-size: 0.85rem;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }

    .events-wrapper .ev-hero h1 {
      font-size: 3.5rem;
      color: #ffffff;
      margin-bottom: 24px;
      letter-spacing: -0.03em;
    }

    .events-wrapper .ev-hero p {
      font-size: 1.15rem;
      color: #cbd5e1;
      font-weight: 300;
      margin-bottom: 0;
      line-height: 1.7;
    }

    /* About Section */
    .events-wrapper .ev-about-section {
      padding: 100px 0;
      background: #ffffff;
    }

    .events-wrapper .ev-about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
    }

    .events-wrapper .ev-about-content h3 {
      font-size: 2rem;
      margin-bottom: 24px;
    }

    .events-wrapper .ev-about-content p {
      color: var(--ev-muted);
      font-size: 1.05rem;
      margin-bottom: 20px;
      line-height: 1.8;
    }
    
    .events-wrapper .ev-about-features {
      margin-top: 30px;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .events-wrapper .ev-feature-item {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }
    
    .events-wrapper .ev-feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: var(--ev-bg);
      color: var(--ev-accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      flex-shrink: 0;
      box-shadow: var(--ev-shadow-sm);
    }
    
    .events-wrapper .ev-feature-text h4 {
      font-size: 1.1rem;
      margin-bottom: 6px;
    }
    
    .events-wrapper .ev-feature-text p {
      font-size: 0.95rem;
      margin-bottom: 0;
    }

    .events-wrapper .ev-about-image {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--ev-shadow-lg);
    }
    
    .events-wrapper .ev-about-image img {
      width: 100%;
      height: auto;
      display: block;
      transform: scale(1.02);
      transition: var(--ev-transition);
    }
    
    .events-wrapper .ev-about-image:hover img {
      transform: scale(1.05);
    }

    /* Gallery / Portfolio Section */
    .events-wrapper .ev-gallery-section {
      padding: 100px 0;
      background: var(--ev-bg);
    }

    .events-wrapper .ev-portfolio-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 30px;
    }

    .events-wrapper .ev-portfolio-card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: var(--ev-shadow-md);
      cursor: pointer;
    }

    .events-wrapper .ev-portfolio-img {
      position: relative;
      width: 100%;
      height: 320px;
      overflow: hidden;
    }

    .events-wrapper .ev-portfolio-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .events-wrapper .ev-portfolio-card:hover .ev-portfolio-img img {
      transform: scale(1.08);
    }
    
    .events-wrapper .ev-portfolio-category {
      position: absolute;
      top: 20px;
      left: 20px;
      background: rgba(255, 255, 255, 0.95);
      color: var(--ev-navy);
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      z-index: 10;
      box-shadow: var(--ev-shadow-sm);
    }

    .events-wrapper .ev-portfolio-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 43, 73, 0.95) 0%, rgba(0, 43, 73, 0.4) 50%, transparent 100%);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 35px 30px;
      opacity: 0;
      transition: var(--ev-transition);
      z-index: 5;
    }

    .events-wrapper .ev-portfolio-card:hover .ev-portfolio-overlay {
      opacity: 1;
    }

    .events-wrapper .ev-portfolio-overlay h4 {
      color: #ffffff;
      font-size: 1.5rem;
      margin-bottom: 10px;
      transform: translateY(20px);
      transition: var(--ev-transition);
      transition-delay: 0.1s;
    }

    .events-wrapper .ev-portfolio-overlay p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 0.95rem;
      line-height: 1.5;
      transform: translateY(20px);
      transition: var(--ev-transition);
      transition-delay: 0.15s;
      margin-bottom: 0;
    }

    .events-wrapper .ev-portfolio-card:hover .ev-portfolio-overlay h4,
    .events-wrapper .ev-portfolio-card:hover .ev-portfolio-overlay p {
      transform: translateY(0);
    }

    /* Contact Section (Glassmorphism Cards) */
    .events-wrapper .ev-contact-section {
      padding: 100px 0;
      background: #ffffff;
      position: relative;
    }

    .events-wrapper .ev-contact-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
      margin-top: 40px;
    }

    .events-wrapper .ev-contact-card {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      border: 1px solid var(--ev-border);
      border-radius: 20px;
      padding: 40px 30px;
      text-align: center;
      box-shadow: var(--ev-shadow-md);
      transition: var(--ev-transition);
    }

    .events-wrapper .ev-contact-card:hover {
      transform: translateY(-10px);
      box-shadow: var(--ev-shadow-lg);
      border-color: rgba(2, 132, 199, 0.2);
    }

    .events-wrapper .ev-contact-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--ev-bg) 0%, #e2e8f0 100%);
      color: var(--ev-blue);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      margin: 0 auto 24px;
      box-shadow: inset 0 2px 4px rgba(255,255,255,0.8), var(--ev-shadow-sm);
      transition: var(--ev-transition);
    }
    
    .events-wrapper .ev-contact-card:hover .ev-contact-icon {
      background: var(--ev-blue);
      color: #ffffff;
    }

    .events-wrapper .ev-contact-card h4 {
      font-size: 1.25rem;
      margin-bottom: 12px;
    }

    .events-wrapper .ev-contact-card p, 
    .events-wrapper .ev-contact-card a {
      color: var(--ev-muted);
      font-size: 1rem;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.2s;
      margin-bottom: 0;
    }
    
    .events-wrapper .ev-contact-card a:hover {
      color: var(--ev-accent);
    }

    /* Responsive adjustments for events-wrapper */
    @media (max-width: 1024px) {
      .events-wrapper .ev-hero h1 { font-size: 2.8rem; }
      .events-wrapper .ev-about-grid { gap: 40px; }
      .events-wrapper .ev-contact-grid { grid-template-columns: repeat(2, 1fr); }
      .events-wrapper .ev-portfolio-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 850px) {
      .events-wrapper .ev-about-grid { grid-template-columns: 1fr; }
      .events-wrapper .ev-about-image { order: -1; }
    }

    @media (max-width: 768px) {
      .events-wrapper .ev-hero { padding: 80px 0; }
      .events-wrapper .ev-hero h1 { font-size: 2.2rem; }
      .events-wrapper .ev-contact-grid { grid-template-columns: 1fr; }
      .events-wrapper .ev-portfolio-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 576px) {
      .events-wrapper .ev-section-header h2 { font-size: 2rem; }
      .events-wrapper .ev-hero p { font-size: 1rem; }
    }
  </style>

  <?php if ($heroBg !== ''): ?><style>.events-wrapper .ev-hero::before { background: url('<?= $heroBg ?>') center/cover !important; }</style><?php endif; ?>
</head>
<body>

  <?php $headerAboutHref = 'index.php#about'; $headerLogoFallback = 'images/logo1.png'; include 'includes/header.php'; ?>

  <!-- CUSTOM MAIN CONTENT SCOPED TO .events-wrapper -->
  <main class="events-wrapper">

    <!-- Hero Section -->
    <section class="ev-hero">
      <div class="ev-container">
        <div class="ev-hero-content">
          <h1><?= e($page['hero_title'] ?? 'Events & Exhibitions') ?></h1>
          <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
        </div>
      </div>
    </section>

    <?php if (isSectionVisible($sm, 'about')): ?>
    <!-- About Section -->
    <section id="about" class="ev-about-section">
      <div class="ev-container">
        <div class="ev-about-grid">
          <div class="ev-about-content">
            <h3><?= e($page['about_heading'] ?? 'Mastering the Art of Corporate Events') ?></h3>
            <?= renderParagraphs($page['about_content'] ?? '') ?>
            <div class="ev-about-features">
              <?php foreach ($items['feature'] ?? [] as $f): ?>
              <div class="ev-feature-item">
                <div class="ev-feature-icon"><i class="<?= safeIcon($f['icon_class'], 'fa-solid fa-clipboard-check') ?>"></i></div>
                <div class="ev-feature-text">
                  <h4><?= e($f['title']) ?></h4>
                  <p><?= renderRichText($f['description']) ?></p>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($page['about_image'])): ?>
          <div class="ev-about-image">
            <img src="<?= safeUrl($page['about_image']) ?>" alt="<?= e($page['about_image_alt'] ?: ($page['about_heading'] ?? 'Corporate Event Execution')) ?>">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'portfolio')): ?>
    <!-- Gallery / Portfolio Section -->
    <section id="gallery" class="ev-gallery-section">
      <div class="ev-container">
        <div class="ev-section-header">
          <h2><?= e($sm['portfolio']['heading'] ?? 'Signature Events & Exhibitions') ?></h2>
          <p><?= renderRichText($sm['portfolio']['subheading'] ?? '') ?></p>
        </div>

        <div class="ev-portfolio-grid">
          <?php foreach ($items['portfolio'] ?? [] as $card): ?>
          <article class="ev-portfolio-card">
            <?php if (!empty($card['category_tag'])): ?>
            <div class="ev-portfolio-category"><?= e($card['category_tag']) ?></div>
            <?php endif; ?>
            <div class="ev-portfolio-img">
              <img src="<?= safeUrl($card['image_url']) ?>" alt="<?= e($card['image_alt'] ?: $card['title']) ?>">
            </div>
            <div class="ev-portfolio-overlay">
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
    <section id="contact-container" class="ev-contact-section">
      <div class="ev-container">
        <div class="ev-section-header">
          <h2><?= e($sm['contact']['heading'] ?? 'Contact Us') ?></h2>
          <p><?= renderRichText($sm['contact']['subheading'] ?? '') ?></p>
        </div>

        <div class="ev-contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="ev-contact-card">
            <div class="ev-contact-icon">
              <i class="fa-solid fa-location-dot"></i>
            </div>
            <h4><?= e($contact['location_heading'] ?? 'Location') ?></h4>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="ev-contact-card">
            <div class="ev-contact-icon">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <h4><?= e($contact['email_heading'] ?? 'Email') ?></h4>
            <p><a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><strong><?= e($contact['primary_email'] ?? '') ?></strong></a></p>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?> <a href="mailto:<?= e($contact['cc_email']) ?>"><strong><?= e($contact['cc_email']) ?></strong></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 0) === 1): ?>
          <div class="ev-contact-card">
            <div class="ev-contact-icon">
              <i class="fa-solid fa-phone"></i>
            </div>
            <h4><?= e($contact['phone_heading'] ?? 'Landline') ?></h4>
            <?php if (!empty($contact['bsnl_phone'])): ?>
            <p><?= e($contact['bsnl_label'] ?? '') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['bsnl_phone'])) ?>"><strong><?= e($contact['bsnl_phone']) ?></strong></a></p>
            <?php endif; ?>
            <?php if (!empty($contact['intercom_phone'])): ?>
            <p><?= e($contact['intercom_label'] ?? '') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['intercom_phone'])) ?>"><strong><?= e($contact['intercom_phone']) ?></strong></a></p>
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
