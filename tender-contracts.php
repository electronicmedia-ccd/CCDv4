<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('tender-contracts');
$settings  = $cms['settings'];
$nav_items = $cms['nav_items'];
$page      = $cms['page'];
$sm        = $cms['sections_meta'];
$items     = $cms['sections'];
$contact   = $cms['contact'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page['page_title'] ?? 'NLC India Limited') ?></title>

  <!-- Global Stylesheet for Header, Navigation & Footer -->
  <link rel="stylesheet" href="style.css">
  <!-- Google Fonts: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- FontAwesome 6.5.0 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="images/logo2.png">

  <style>
    /* ==========================================================================
       SCOPED STYLES FOR TENDERS & CONTRACTS (.tc-wrapper)
       Strictly isolated from global style.css (<header>, <nav>, <footer>)
       ========================================================================== */
    .tc-wrapper {
      --nlc-navy: #002b49;
      --nlc-blue: #1e3a8a;
      --nlc-accent: #0284c7;
      --nlc-gold: #f59e0b;
      --nlc-bg: #f8fafc;
      --nlc-text: #0f172a;
      --nlc-muted: #64748b;
      --tc-surface: rgba(255, 255, 255, 0.9);
      --tc-border: #e2e8f0;
      --tc-shadow-sm: 0 4px 12px rgba(0, 43, 73, 0.05);
      --tc-shadow-md: 0 12px 28px -6px rgba(0, 43, 73, 0.08);
      --tc-shadow-lg: 0 20px 38px -10px rgba(0, 43, 73, 0.14);
      --tc-transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);

      font-family: 'Poppins', sans-serif;
      color: var(--nlc-text);
      background-color: var(--nlc-bg);
      line-height: 1.65;
      overflow-x: hidden;
    }

    .tc-wrapper,
    .tc-wrapper *,
    .tc-wrapper *::before,
    .tc-wrapper *::after {
      box-sizing: border-box;
    }

    .tc-wrapper .tc-container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .tc-wrapper .tc-section {
      padding: 76px 0;
    }

    .tc-wrapper .tc-section-white {
      background-color: #ffffff;
      border-top: 1px solid var(--tc-border);
      border-bottom: 1px solid var(--tc-border);
    }

    /* Section Headings */
    .tc-wrapper .tc-section-header {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 48px;
    }

    .tc-wrapper .tc-section-header h2 {
      font-size: 2rem;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 0 0 12px;
      line-height: 1.25;
    }

    .tc-wrapper .tc-divider {
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg, var(--nlc-gold), var(--nlc-accent));
      border-radius: 4px;
      margin: 0 auto 16px;
    }

    .tc-wrapper .tc-section-header p {
      font-size: 0.98rem;
      color: var(--nlc-muted);
      margin: 0;
    }

    /* ==========================================================================
       1. HERO BANNER
       ========================================================================== */
    .tc-wrapper .tc-hero {
      position: relative;
      background: linear-gradient(135deg, #002b49 0%, #1e3a8a 65%, #0284c7 100%);
      color: #ffffff;
      padding: 78px 0;
      text-align: center;
      overflow: hidden;
    }

    .tc-wrapper .tc-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-size: 24px 24px;
      pointer-events: none;
    }

    .tc-wrapper .tc-hero-inner {
      position: relative;
      z-index: 2;
      max-width: 800px;
      margin: 0 auto;
    }

    .tc-wrapper .tc-hero-badge {
      display: inline-block;
      padding: 6px 16px;
      border-radius: 999px;
      background: rgba(245, 158, 11, 0.16);
      border: 1px solid rgba(245, 158, 11, 0.45);
      color: #fde68a;
      font-size: 0.76rem;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 18px;
    }

    .tc-wrapper .tc-hero h1 {
      font-size: 2.85rem;
      font-weight: 700;
      color: #ffffff;
      margin: 0 0 14px;
      line-height: 1.2;
    }

    .tc-wrapper .tc-hero h1 span {
      color: var(--nlc-gold);
    }

    .tc-wrapper .tc-hero p {
      font-size: 1.05rem;
      color: #e2e8f0;
      margin: 0 auto 28px;
      max-width: 680px;
      font-weight: 400;
    }

    .tc-wrapper .tc-hero-actions {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 14px;
    }

    .tc-wrapper .tc-btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 24px;
      border-radius: 10px;
      background: var(--nlc-gold);
      color: var(--nlc-navy);
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      transition: var(--tc-transition);
      box-shadow: 0 8px 20px rgba(245, 158, 11, 0.25);
    }

    .tc-wrapper .tc-btn-primary:hover {
      background: #fbbf24;
      transform: translateY(-2px);
    }

    .tc-wrapper .tc-btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 24px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.35);
      color: #ffffff;
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration: none;
      backdrop-filter: blur(8px);
      transition: var(--tc-transition);
    }

    .tc-wrapper .tc-btn-outline:hover {
      background: rgba(255, 255, 255, 0.22);
      transform: translateY(-2px);
    }

    /* ==========================================================================
       2. ABOUT TENDERS & CONTRACTS (2-COLUMN LAYOUT)
       ========================================================================== */
    .tc-wrapper .tc-about-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 44px;
      align-items: center;
    }

    .tc-wrapper .tc-about-copy h2 {
      font-size: 1.9rem;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 0 0 12px;
      line-height: 1.25;
    }

    .tc-wrapper .tc-about-copy .tc-divider {
      margin: 0 0 20px;
    }

    .tc-wrapper .tc-about-copy p {
      font-size: 0.96rem;
      color: var(--nlc-muted);
      margin: 0 0 14px;
    }

    .tc-wrapper .tc-about-copy p:last-child {
      margin-bottom: 0;
    }

    .tc-wrapper .tc-compliance-card {
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(241, 245, 249, 0.9));
      backdrop-filter: blur(12px);
      border: 1px solid var(--tc-border);
      border-radius: 20px;
      padding: 28px;
      box-shadow: var(--tc-shadow-md);
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .tc-wrapper .tc-pillar-row {
      display: flex;
      align-items: flex-start;
      gap: 16px;
    }

    .tc-wrapper .tc-pillar-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--nlc-navy), var(--nlc-blue));
      color: var(--nlc-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      flex-shrink: 0;
    }

    .tc-wrapper .tc-pillar-row h3 {
      font-size: 0.98rem;
      font-weight: 600;
      color: var(--nlc-navy);
      margin: 0 0 4px;
    }

    .tc-wrapper .tc-pillar-row p {
      font-size: 0.85rem;
      color: var(--nlc-muted);
      margin: 0;
      line-height: 1.5;
    }

    /* ==========================================================================
       3. CORE PROCUREMENT PORTFOLIO (3x2 GRID)
       ========================================================================== */
    .tc-wrapper .tc-portfolio-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .tc-wrapper .tc-portfolio-card {
      background: var(--tc-surface);
      backdrop-filter: blur(12px);
      border: 1px solid var(--tc-border);
      border-radius: 18px;
      padding: 28px 24px;
      box-shadow: var(--tc-shadow-sm);
      transition: var(--tc-transition);
      display: flex;
      flex-direction: column;
    }

    .tc-wrapper .tc-portfolio-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--tc-shadow-lg);
      border-color: #93c5fd;
    }

    .tc-wrapper .tc-card-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: linear-gradient(135deg, #eff6ff, #dbeafe);
      color: var(--nlc-blue);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      margin-bottom: 18px;
      transition: var(--tc-transition);
    }

    .tc-wrapper .tc-portfolio-card:hover .tc-card-icon {
      background: linear-gradient(135deg, var(--nlc-navy), var(--nlc-accent));
      color: #ffffff;
    }

    .tc-wrapper .tc-portfolio-card h3 {
      font-size: 1.08rem;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 0 0 10px;
    }

    .tc-wrapper .tc-portfolio-card p {
      font-size: 0.89rem;
      color: var(--nlc-muted);
      margin: 0;
      line-height: 1.6;
    }

    /* ==========================================================================
       4. OFFICIAL TENDER PORTALS (DEDICATED 3-COLUMN SECTION)
       ========================================================================== */
    .tc-wrapper .tc-portals-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .tc-wrapper .tc-portal-card {
      background: var(--tc-surface);
      backdrop-filter: blur(12px);
      border: 1px solid var(--tc-border);
      border-radius: 18px;
      padding: 32px 24px;
      box-shadow: var(--tc-shadow-md);
      transition: var(--tc-transition);
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .tc-wrapper .tc-portal-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--tc-shadow-lg);
      border-color: #93c5fd;
    }

    .tc-wrapper .tc-portal-icon {
      width: 54px;
      height: 54px;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--nlc-navy), var(--nlc-blue));
      color: var(--nlc-gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.35rem;
      margin-bottom: 20px;
    }

    .tc-wrapper .tc-portal-card h3 {
      font-size: 1.12rem;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 0 0 10px;
    }

    .tc-wrapper .tc-portal-card p {
      font-size: 0.89rem;
      color: var(--nlc-muted);
      margin: 0 0 22px;
      line-height: 1.6;
      flex: 1;
    }

    .tc-wrapper .tc-portal-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 10px;
      background: #f1f5f9;
      border: 1px solid var(--tc-border);
      color: var(--nlc-blue);
      font-size: 0.86rem;
      font-weight: 600;
      text-decoration: none;
      transition: var(--tc-transition);
    }

    .tc-wrapper .tc-portal-btn:hover {
      background: var(--nlc-navy);
      color: #ffffff;
      border-color: var(--nlc-navy);
    }

    /* ==========================================================================
       5. CONTACT US (DEDICATED 3-CARD SECTION, FORM-FREE)
       ========================================================================== */
    .tc-wrapper .tc-contact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .tc-wrapper .tc-contact-card {
      background: var(--tc-surface);
      backdrop-filter: blur(12px);
      border: 1px solid var(--tc-border);
      border-radius: 18px;
      padding: 32px 24px;
      text-align: center;
      box-shadow: var(--tc-shadow-md);
      transition: var(--tc-transition);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .tc-wrapper .tc-contact-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--tc-shadow-lg);
      border-color: #93c5fd;
    }

    .tc-wrapper .tc-contact-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #f1f5f9;
      color: var(--nlc-blue);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 18px;
      transition: var(--tc-transition);
    }

    .tc-wrapper .tc-contact-card:hover .tc-contact-icon {
      background: linear-gradient(135deg, var(--nlc-navy), var(--nlc-accent));
      color: #ffffff;
    }

    .tc-wrapper .tc-contact-card h3 {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 0 0 12px;
    }

    .tc-wrapper .tc-contact-card p {
      font-size: 0.9rem;
      color: var(--nlc-muted);
      margin: 0;
      line-height: 1.7;
    }

    .tc-wrapper .tc-contact-card a {
      color: var(--nlc-accent);
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .tc-wrapper .tc-contact-card a:hover {
      color: var(--nlc-navy);
      text-decoration: underline;
    }

    /* ==========================================================================
       RESPONSIVE BREAKPOINTS
       ========================================================================== */
    @media (max-width: 992px) {
      .tc-wrapper .tc-about-grid {
        grid-template-columns: 1fr;
        gap: 32px;
      }
      .tc-wrapper .tc-portfolio-grid,
      .tc-wrapper .tc-portals-grid,
      .tc-wrapper .tc-contact-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 680px) {
      .tc-wrapper .tc-section {
        padding: 56px 0;
      }
      .tc-wrapper .tc-hero {
        padding: 58px 0;
      }
      .tc-wrapper .tc-hero h1 {
        font-size: 2.1rem;
      }
      .tc-wrapper .tc-section-header h2,
      .tc-wrapper .tc-about-copy h2 {
        font-size: 1.65rem;
      }
      .tc-wrapper .tc-portfolio-grid,
      .tc-wrapper .tc-portals-grid,
      .tc-wrapper .tc-contact-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <?php $headerAboutHref = 'index.php#about'; $headerLogoFallback = 'images/logo.png'; include 'includes/header.php'; ?>

  <!-- MAIN CONTENT SCOPED INSIDE .tc-wrapper -->
  <main class="tc-wrapper">

    <!-- HERO SECTION -->
    <section class="tc-hero">
      <div class="tc-container">
        <div class="tc-hero-inner">
          <h1><?= e($page['hero_title'] ?? 'Tenders & Contracts') ?></h1>
          <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
          <?php if (isSectionVisible($sm, 'hero_buttons')): ?>
          <div class="tc-hero-actions">
            <?php foreach ($items['hero_button'] ?? [] as $hb): ?>
            <a href="<?= safeUrl($hb['link_url']) ?>" target="<?= ($hb['link_target'] ?? '_self') === '_blank' ? '_blank' : '_self' ?>"<?= ($hb['link_target'] ?? '') === '_blank' ? ' rel="noopener noreferrer"' : '' ?> class="tc-btn-outline">
              <i class="<?= safeIcon($hb['link_icon'], 'fa-solid fa-arrow-up-right-from-square') ?>"></i> <?= e($hb['title']) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if (isSectionVisible($sm, 'about')): ?>
    <!-- SECTION 1: ABOUT TENDERS & CONTRACTS -->
    <section id="about" class="tc-section tc-section-white">
      <div class="tc-container">
        <div class="tc-about-grid">
          <div class="tc-about-copy">
            <h2><?= e($page['about_heading'] ?: ($sm['about']['heading'] ?? 'About Tenders & Contracts')) ?></h2>
            <div class="tc-divider"></div>
            <?= renderParagraphs($page['about_content'] ?? '') ?>
          </div>

          <div class="tc-compliance-card">
            <?php foreach ($items['feature'] ?? [] as $pl): ?>
            <div class="tc-pillar-row">
              <div class="tc-pillar-icon"><i class="<?= safeIcon($pl['icon_class'], 'fa-solid fa-globe') ?>"></i></div>
              <div>
                <h3><?= e($pl['title']) ?></h3>
                <p><?= renderRichText($pl['description']) ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'portfolio', false)): ?>
    <!-- SECTION 2: CORE PROCUREMENT PORTFOLIO (Toggleable in CMS) -->
    <section id="portfolio" class="tc-section">
      <div class="tc-container">
        <div class="tc-section-header">
          <h2><?= e($sm['portfolio']['heading'] ?? 'Core Procurement Portfolio') ?></h2>
          <div class="tc-divider"></div>
          <p><?= renderRichText($sm['portfolio']['subheading'] ?? '') ?></p>
        </div>

        <div class="tc-portfolio-grid">
          <?php foreach ($items['portfolio'] ?? [] as $pf): ?>
          <article class="tc-portfolio-card">
            <div class="tc-card-icon"><i class="<?= safeIcon($pf['icon_class'], 'fa-solid fa-book-open') ?>"></i></div>
            <h3><?= e($pf['title']) ?></h3>
            <p><?= renderRichText($pf['description']) ?></p>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'portals')): ?>
    <!-- SECTION 3: OFFICIAL TENDER PORTALS -->
    <section id="portals" class="tc-section tc-section-white">
      <div class="tc-container">
        <div class="tc-section-header">
          <h2><?= e($sm['portals']['heading'] ?? 'Official Tender Portals') ?></h2>
          <div class="tc-divider"></div>
          <p><?= renderRichText($sm['portals']['subheading'] ?? '') ?></p>
        </div>

        <div class="tc-portals-grid">
          <?php foreach ($items['portal'] ?? [] as $pt): ?>
          <article class="tc-portal-card">
            <div class="tc-portal-icon"><i class="<?= safeIcon($pt['icon_class'], 'fa-solid fa-building') ?>"></i></div>
            <h3><?= e($pt['title']) ?></h3>
            <p><?= renderRichText($pt['description']) ?></p>
            <?php if (!empty($pt['link_url'])): ?>
            <a href="<?= safeUrl($pt['link_url']) ?>" target="<?= ($pt['link_target'] ?? '_blank') === '_self' ? '_self' : '_blank' ?>" rel="noopener noreferrer" class="tc-portal-btn">
              <?= e($pt['link_label'] ?: 'Visit Portal') ?> <i class="<?= safeIcon($pt['link_icon'], 'fa-solid fa-arrow-up-right-from-square') ?>"></i>
            </a>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'contact')): ?>
    <!-- SECTION 4: CONTACT US -->
    <section id="contact-container" class="tc-section">
      <div class="tc-container">
        <div class="tc-section-header">
          <h2><?= e($sm['contact']['heading'] ?? 'Contact Us') ?></h2>
          <div class="tc-divider"></div>
          <p><?= renderRichText($sm['contact']['subheading'] ?? '') ?></p>
        </div>

        <div class="tc-contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="tc-contact-card">
            <div class="tc-contact-icon"><i class="fa-solid fa-location-dot"></i></div>
            <h3><?= e($contact['location_heading'] ?? 'Location') ?></h3>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="tc-contact-card">
            <div class="tc-contact-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
            <h3><?= e($contact['email_heading'] ?? 'Email') ?></h3>
            <p><a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><?= e($contact['primary_email'] ?? '') ?></a></p>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?></p>
            <p><a href="mailto:<?= e($contact['cc_email']) ?>"><?= e($contact['cc_email']) ?></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 1) === 1): ?>
          <div class="tc-contact-card">
            <div class="tc-contact-icon"><i class="fa-solid fa-phone-volume"></i></div>
            <h3><?= e($contact['phone_heading'] ?? 'Landline') ?></h3>
            <?php if (!empty($contact['bsnl_phone'])): ?>
            <p><?= e($contact['bsnl_label'] ?? '') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['bsnl_phone'])) ?>"><?= e($contact['bsnl_phone']) ?></a></p>
            <?php endif; ?>
            <?php if (!empty($contact['intercom_phone'])): ?>
            <p><?= e($contact['intercom_label'] ?? '') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['intercom_phone'])) ?>"><?= e($contact['intercom_phone']) ?></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

  </main>

<?php include 'includes/footer.php'; ?>


  <!-- Global Mobile Navigation Script -->
  <script src="script.js"></script>
</body>
</html>
