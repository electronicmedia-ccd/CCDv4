<?php
require_once 'includes/cms_helper.php';

$global    = loadGlobalSiteData();
$settings  = $global['settings'];
$nav_items = $global['nav_items'];

$portrait_slides = oraFetchAll("SELECT * FROM portrait_slides WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
$hero_slides     = oraFetchAll("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
$activities      = oraFetchAll("SELECT * FROM activities WHERE is_active = 1 ORDER BY display_order ASC, id DESC");
$isHome = true;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title><?= htmlspecialchars($settings['org_name'] ?? 'NLC India Limited') ?></title>
  <link rel="icon" type="image/png" href="images/logo2.png">
</head>

<body>

  <?php include 'includes/header.php'; ?>

  <!-- =============================================
       HERO
  ============================================== -->
  <section id="home" class="hero">
    <section class="nlc-section">

      <!-- LEFT: Dynamic Portrait Slider -->
      <div class="profile-area">
        <div id="portrait-slider" class="portrait-slider">
          <?php foreach ($portrait_slides as $index => $pslide): ?>
            <div class="p-slide <?= $index === 0 ? 'active' : '' ?>">
              <img src="<?= htmlspecialchars($pslide['image_path']) ?>" alt="<?= htmlspecialchars($pslide['title']) ?>" loading="lazy">
            </div>
          <?php endforeach; ?>

          <div class="portrait-dots">
            <?php foreach ($portrait_slides as $index => $pslide): ?>
              <span class="p-dot <?= $index === 0 ? 'active' : '' ?>" onclick="currentPortrait(<?= $index ?>)"></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- CENTER: Dynamic 16:9 Card Slider -->
      <div class="slider-container">
        <div class="slider">
          <?php foreach ($hero_slides as $index => $hslide): ?>
            <div class="slide <?= $index === 0 ? 'active' : '' ?>">
              <img src="<?= htmlspecialchars($hslide['image_path']) ?>" alt="<?= htmlspecialchars($hslide['title'] ?: 'NLC Event') ?>" loading="lazy">
              <div class="slide-content">
                <?php if (!empty($hslide['caption'])): ?>
                  <h2><?= htmlspecialchars($hslide['caption']) ?></h2>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="dots">
          <?php foreach ($hero_slides as $index => $hslide): ?>
            <span class="dot <?= $index === 0 ? 'active' : '' ?>" onclick="currentSlide(<?= $index ?>)"></span>
          <?php endforeach; ?>
        </div>
      </div>

    </section>
  </section>

  <!-- =============================================
       ABOUT
  ============================================== -->
  <section class="about">
    <h2 id="about"><?= htmlspecialchars($settings['about_heading'] ?? 'About Corporate Communications') ?></h2>
    <div class="about-content">
      <img class="action-figure" src="<?= safeUrl($settings['about_mascot'] ?? 'images/Lion_Mascot.png') ?>" alt="Mascot" loading="lazy">
      <p class="about-text">
        <?= nl2br(htmlspecialchars($settings['about_text'] ?? '')) ?>
      </p>
    </div>
  </section>

  <!-- =============================================
       SERVICES / ACTIVITIES
  ============================================== -->
  <section class="services">
    <h2 id="services">Activities</h2>
    <div class="service-container">
      <div class="carousel-engine" id="carouselEngine">
        <div class="carousel-track" id="carouselTrack">
          <?php foreach ($activities as $index => $act): ?>
            <div class="card <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>">
              <div class="card-glow"></div>
              <div class="card-content">
                <h3><?= htmlspecialchars($act['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars($act['description'])) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="ux-controls">
          <button class="nav-arrow prev" id="prevBtn" aria-label="Previous Activity">
            <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
          </button>

          <div class="indicators" id="indicators"></div>

          <button class="nav-arrow next" id="nextBtn" aria-label="Next Activity">
            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
          </button>
        </div>
      </div>

      <div class="media-frame">
        <div class="glow-orb"></div>
        <img class="action-figure2" src="images/qr.png" alt="Action Figure Model" loading="lazy">
        <div class="qr-popup">
          <img class="qr-code-img" src="images/Social media QR.png" alt="QR Code">
        </div>
      </div>
    </div>
  </section>

  <!-- =============================================
       CONTACT US
  ============================================== -->
  <section id="contact" class="contact">
    <h2 id="contact-container">Contact Us</h2>
    <div class="contact-container">
      <div class="contact-item">
        <div class="contact-sub-group">
          <i class="fas fa-phone-alt"></i>
          <div>
            <h4>Phone</h4>
            <p>
              <strong>BSNL Number:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['contact_bsnl'] ?? '')) ?>" style="text-decoration: none;"><?= htmlspecialchars($settings['contact_bsnl'] ?? '') ?></a><br>
              <strong>NLCIL Intercom:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $settings['contact_intercom'] ?? '')) ?>" style="text-decoration: none;"><?= htmlspecialchars($settings['contact_intercom'] ?? '') ?></a>
            </p>
          </div>
        </div>

        <hr class="contact-divider">

        <div class="contact-sub-group">
          <i class="fas fa-envelope"></i>
          <div>
            <h4>Email</h4>
            <p><a href="mailto:<?= htmlspecialchars($settings['contact_email'] ?? '') ?>"><?= htmlspecialchars($settings['contact_email'] ?? '') ?> <span style="color: #f59e0b;">- click to mail</span></a></p>
          </div>
        </div>
      </div>

      <div class="contact-item">
        <div class="contact-sub-group">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <h4>Address</h4>
            <p><a href="<?= safeUrl($settings['contact_map_url'] ?? '#') ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($settings['contact_address'] ?? '') ?> <span style="color: #f59e0b;">- click to view on map</span></a></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <script src="script.js"></script>
</body>
</html>
