<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('print-media');
$settings  = $cms['settings'];
$nav_items = $cms['nav_items'];
$page      = $cms['page'];
$sm        = $cms['sections_meta'];
$items     = $cms['sections'];
$contact   = $cms['contact'];
$bcLabels  = explode('|', ($sm['breadcrumb']['extra_text'] ?? 'Home|Divisions') . '|');
$wfCols    = explode('|', ($sm['workflow']['extra_text'] ?? 'Stage|Workflow Phase|Key Operational Activities & Controls') . '||');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- CRITICAL: External Stylesheet for global styles, Header, and Footer -->
  <link rel="stylesheet" href="style.css">

  <!-- Google Fonts: Poppins & Font Awesome 6.5.0 -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <title><?= e($page['page_title'] ?? 'NLC India Limited') ?></title>
  <link rel="icon" type="image/png" href="images/logo2.png">

  <style>
    /* Smooth scrolling for internal section links */
    html {
      scroll-behavior: smooth;
    }

    /* ==========================================================================
       SCOPED GOVERNMENT / NAVRATNA PSU DESIGN SYSTEM (.pm-wrapper)
       Strictly isolated from global style.css (<header>, <nav>, <footer>)
       ========================================================================== */
    .pm-wrapper,
    .pm-wrapper *,
    .pm-wrapper *::before,
    .pm-wrapper *::after {
      box-sizing: border-box;
    }

    .pm-wrapper {
      --pm-navy: #002b49;
      --pm-blue: #1e3a8a;
      --pm-gold: #d97706;
      --pm-amber: #f59e0b;
      --pm-white: #ffffff;
      --pm-slate-50: #f8fafc;
      --pm-slate-100: #f1f5f9;
      --pm-border: #cbd5e1;
      --pm-border-light: #e2e8f0;
      --pm-text: #1e293b;
      --pm-muted: #475569;
      --pm-shadow: 0 2px 6px rgba(0, 43, 73, 0.06);
      --pm-shadow-hover: 0 6px 14px rgba(0, 43, 73, 0.1);

      font-family: 'Poppins', sans-serif;
      color: var(--pm-text);
      background-color: var(--pm-slate-50);
      line-height: 1.65;
      overflow-x: hidden;
    }

    .pm-wrapper .pm-container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Section Spacing & Alternating Backgrounds */
    .pm-wrapper .pm-section {
      padding: 56px 0;
      border-bottom: 1px solid var(--pm-border-light);
    }

    .pm-wrapper .pm-bg-white {
      background-color: var(--pm-white);
    }

    .pm-wrapper .pm-bg-slate {
      background-color: var(--pm-slate-50);
    }

    /* Left-Aligned Official Section Headings */
    .pm-wrapper .pm-section-head {
      margin-bottom: 32px;
      text-align: left;
    }

    .pm-wrapper .pm-kicker {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: var(--pm-gold);
      margin-bottom: 6px;
    }

    .pm-wrapper .pm-section-head h2 {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--pm-navy);
      margin: 0 0 10px;
      line-height: 1.25;
    }

    .pm-wrapper .pm-title-rule {
      width: 64px;
      height: 3px;
      background-color: var(--pm-gold);
      position: relative;
      margin-bottom: 12px;
    }

    .pm-wrapper .pm-title-rule::after {
      content: "";
      position: absolute;
      left: 64px;
      top: 0;
      width: 36px;
      height: 3px;
      background-color: var(--pm-navy);
    }

    .pm-wrapper .pm-section-head p {
      font-size: 0.94rem;
      color: var(--pm-muted);
      margin: 0;
      max-width: 780px;
    }

    /* ==========================================================================
       1. OFFICIAL BREADCRUMB BAR
       ========================================================================== */
    .pm-wrapper .pm-breadcrumb-bar {
      background-color: var(--pm-slate-100);
      border-bottom: 1px solid var(--pm-border);
      padding: 10px 0;
      font-size: 0.82rem;
    }

    .pm-wrapper .pm-breadcrumb-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .pm-wrapper .pm-breadcrumb-list {
      display: flex;
      align-items: center;
      gap: 8px;
      list-style: none;
      margin: 0;
      padding: 0;
      color: var(--pm-muted);
    }

    .pm-wrapper .pm-breadcrumb-list a {
      color: var(--pm-navy);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .pm-wrapper .pm-breadcrumb-list a:hover {
      color: var(--pm-gold);
      text-decoration: underline;
    }

    .pm-wrapper .pm-breadcrumb-sep {
      color: #94a3b8;
      font-size: 0.72rem;
    }

    .pm-wrapper .pm-breadcrumb-current {
      color: var(--pm-muted);
      font-weight: 600;
    }

    .pm-wrapper .pm-dept-tag {
      font-size: 0.78rem;
      font-weight: 600;
      color: var(--pm-navy);
      background-color: var(--pm-white);
      border: 1px solid var(--pm-border);
      padding: 3px 10px;
      border-radius: 4px;
    }

    /* ==========================================================================
       2. FORMAL INSTITUTIONAL BANNER (HERO)
       ========================================================================== */
    .pm-wrapper .pm-hero {
      position: relative;
      background: linear-gradient(135deg, #002b49 0%, #1e3a8a 100%);
      color: var(--pm-white);
      padding: 48px 0;
      border-bottom: 4px solid var(--pm-gold);
      overflow: hidden;
    }

    .pm-wrapper .pm-hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
      background-size: 28px 28px;
      pointer-events: none;
    }

    .pm-wrapper .pm-hero-inner {
      position: relative;
      z-index: 2;
      max-width: 820px;
      text-align: left;
    }

    .pm-wrapper .pm-hero-badge {
      display: inline-block;
      font-size: 0.74rem;
      font-weight: 600;
      letter-spacing: 0.9px;
      text-transform: uppercase;
      color: #fde68a;
      background-color: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(245, 158, 11, 0.5);
      padding: 5px 12px;
      border-radius: 4px;
      margin-bottom: 14px;
    }

    .pm-wrapper .pm-hero h1 {
      font-size: 2.35rem;
      font-weight: 700;
      color: var(--pm-white);
      margin: 0 0 12px;
      line-height: 1.2;
    }

    .pm-wrapper .pm-hero p {
      font-size: 0.98rem;
      color: #e2e8f0;
      margin: 0 0 24px;
      line-height: 1.7;
    }

    .pm-wrapper .pm-hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .pm-wrapper .pm-btn-gold {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: var(--pm-gold);
      color: var(--pm-white);
      border: 1px solid var(--pm-gold);
      padding: 10px 20px;
      font-size: 0.88rem;
      font-weight: 600;
      text-decoration: none;
      border-radius: 4px;
      transition: background-color 0.2s ease, border-color 0.2s ease;
    }

    .pm-wrapper .pm-btn-gold:hover {
      background-color: #b45309;
      border-color: #b45309;
    }

    .pm-wrapper .pm-btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background-color: transparent;
      color: var(--pm-white);
      border: 1px solid rgba(255, 255, 255, 0.75);
      padding: 10px 20px;
      font-size: 0.88rem;
      font-weight: 600;
      text-decoration: none;
      border-radius: 4px;
      transition: background-color 0.2s ease, color 0.2s ease;
    }

    .pm-wrapper .pm-btn-outline:hover {
      background-color: var(--pm-white);
      color: var(--pm-navy);
    }

    /* ==========================================================================
       3. INSTITUTIONAL SNAPSHOT STRIP (4-COLUMN BORDERED WHITE STRIP)
       ========================================================================== */
    .pm-wrapper .pm-snapshot-strip {
      background-color: var(--pm-white);
      border-bottom: 1px solid var(--pm-border);
    }

    .pm-wrapper .pm-snapshot-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
    }

    .pm-wrapper .pm-snapshot-item {
      padding: 20px 18px;
      border-right: 1px solid var(--pm-border-light);
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .pm-wrapper .pm-snapshot-item:last-child {
      border-right: none;
    }

    .pm-wrapper .pm-snapshot-icon {
      width: 40px;
      height: 40px;
      border-radius: 4px;
      background-color: var(--pm-slate-100);
      border: 1px solid var(--pm-border);
      color: var(--pm-navy);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .pm-wrapper .pm-snapshot-val {
      font-size: 1.05rem;
      font-weight: 700;
      color: var(--pm-navy);
      line-height: 1.2;
    }

    .pm-wrapper .pm-snapshot-lbl {
      font-size: 0.78rem;
      color: var(--pm-muted);
      margin-top: 2px;
    }

    /* ==========================================================================
       4. ABOUT THE PRINT MEDIA SECTION (60% / 40% LAYOUT)
       ========================================================================== */
    .pm-wrapper .pm-about-grid {
      display: grid;
      grid-template-columns: 1.5fr 1fr;
      gap: 36px;
      align-items: start;
    }

    .pm-wrapper .pm-about-text p {
      font-size: 0.95rem;
      color: var(--pm-text);
      margin: 0 0 16px;
      text-align: justify;
    }

    .pm-wrapper .pm-about-text p:last-child {
      margin-bottom: 0;
    }

    .pm-wrapper .pm-mandate-box {
      background-color: var(--pm-slate-50);
      border: 1px solid var(--pm-border);
      border-left: 4px solid var(--pm-navy);
      border-radius: 4px;
      padding: 24px 22px;
      box-shadow: var(--pm-shadow);
    }

    .pm-wrapper .pm-mandate-box h3 {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--pm-navy);
      margin: 0 0 14px;
      padding-bottom: 10px;
      border-bottom: 1px solid var(--pm-border-light);
    }

    .pm-wrapper .pm-mandate-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 11px;
    }

    .pm-wrapper .pm-mandate-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 0.88rem;
      color: var(--pm-text);
      font-weight: 500;
      line-height: 1.45;
    }

    .pm-wrapper .pm-mandate-list li i {
      color: var(--pm-gold);
      margin-top: 3px;
      flex-shrink: 0;
    }

    /* ==========================================================================
       5. FUNCTIONAL CELLS & OPERATIONAL STRUCTURE (3-COLUMN GRID)
       ========================================================================== */
    .pm-wrapper .pm-cells-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .pm-wrapper .pm-cell-card {
      background-color: var(--pm-white);
      border: 1px solid var(--pm-border);
      border-top: 3px solid var(--pm-navy);
      border-radius: 6px;
      padding: 24px;
      box-shadow: var(--pm-shadow);
      transition: box-shadow 0.2s ease, border-top-color 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .pm-wrapper .pm-cell-card:hover {
      box-shadow: var(--pm-shadow-hover);
      border-top-color: var(--pm-gold);
    }

    .pm-wrapper .pm-cell-icon {
      width: 44px;
      height: 44px;
      border-radius: 4px;
      background-color: var(--pm-navy);
      color: var(--pm-amber);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      margin-bottom: 16px;
    }

    .pm-wrapper .pm-cell-card h3 {
      font-size: 1.08rem;
      font-weight: 700;
      color: var(--pm-navy);
      margin: 0 0 8px;
    }

    .pm-wrapper .pm-cell-desc {
      font-size: 0.87rem;
      color: var(--pm-muted);
      margin: 0 0 16px;
      line-height: 1.55;
    }

    .pm-wrapper .pm-cell-list {
      list-style: none;
      margin: auto 0 0;
      padding: 14px 0 0;
      border-top: 1px solid var(--pm-border-light);
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .pm-wrapper .pm-cell-list li {
      font-size: 0.84rem;
      color: var(--pm-text);
      display: flex;
      align-items: flex-start;
      gap: 8px;
      line-height: 1.45;
    }

    .pm-wrapper .pm-cell-list li::before {
      content: "▪";
      color: var(--pm-gold);
      font-weight: 700;
      flex-shrink: 0;
    }

    /* ==========================================================================
       6. FLAGSHIP PUBLICATIONS & PRINT PORTFOLIO (2x2 GRID)
       ========================================================================== */
    .pm-wrapper .pm-pub-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .pm-wrapper .pm-pub-card {
      background-color: var(--pm-white);
      border: 1px solid var(--pm-border);
      border-radius: 6px;
      overflow: hidden;
      box-shadow: var(--pm-shadow);
      transition: box-shadow 0.2s ease;
      display: flex;
      flex-direction: column;
    }

    .pm-wrapper .pm-pub-card:hover {
      box-shadow: var(--pm-shadow-hover);
    }

    .pm-wrapper .pm-pub-media {
      position: relative;
      width: 100%;
      height: 200px;
      background-color: var(--pm-navy);
      overflow: hidden;
    }

    .pm-wrapper .pm-pub-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .pm-wrapper .pm-pub-media::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(0, 43, 73, 0.65) 0%, rgba(0, 43, 73, 0.1) 60%);
      pointer-events: none;
    }

    .pm-wrapper .pm-pub-cat {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 2;
      background-color: var(--pm-navy);
      color: var(--pm-white);
      border-left: 3px solid var(--pm-amber);
      padding: 4px 10px;
      font-size: 0.72rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-radius: 2px;
    }

    .pm-wrapper .pm-pub-body {
      padding: 20px 22px;
      flex: 1;
    }

    .pm-wrapper .pm-pub-body h3 {
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--pm-navy);
      margin: 0 0 8px;
    }

    .pm-wrapper .pm-pub-body p {
      font-size: 0.88rem;
      color: var(--pm-muted);
      margin: 0;
      line-height: 1.6;
    }

    .pm-wrapper .pm-pub-meta {
      background-color: var(--pm-slate-100);
      border-top: 1px solid var(--pm-border-light);
      padding: 10px 22px;
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--pm-navy);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .pm-wrapper .pm-pub-meta i {
      color: var(--pm-gold);
    }

    /* ==========================================================================
       7. STANDARD PUBLICATION & PRINT WORKFLOW (OFFICIAL GOVERNMENT TABLE)
       ========================================================================== */
    .pm-wrapper .pm-table-wrap {
      width: 100%;
      overflow-x: auto;
      background-color: var(--pm-white);
      border: 1px solid var(--pm-border);
      border-radius: 6px;
      box-shadow: var(--pm-shadow);
    }

    .pm-wrapper .pm-sop-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 680px;
      font-size: 0.88rem;
      text-align: left;
    }

    .pm-wrapper .pm-sop-table thead th {
      background-color: var(--pm-navy);
      color: var(--pm-white);
      font-weight: 600;
      padding: 14px 16px;
      border-bottom: 3px solid var(--pm-gold);
      white-space: nowrap;
    }

    .pm-wrapper .pm-sop-table tbody td {
      padding: 14px 16px;
      border-bottom: 1px solid var(--pm-border-light);
      color: var(--pm-text);
      vertical-align: top;
    }

    .pm-wrapper .pm-sop-table tbody tr:nth-child(even) {
      background-color: var(--pm-slate-50);
    }

    .pm-wrapper .pm-sop-table tbody tr:last-child td {
      border-bottom: none;
    }

    .pm-wrapper .pm-stage-badge {
      display: inline-block;
      background-color: var(--pm-slate-100);
      border: 1px solid var(--pm-border);
      color: var(--pm-navy);
      font-weight: 700;
      font-size: 0.78rem;
      padding: 3px 9px;
      border-radius: 4px;
      white-space: nowrap;
    }

    /* ==========================================================================
       8. CONTACT US SECTION (3 CRISP BORDERED CARDS, FORM-FREE)
       ========================================================================== */
    .pm-wrapper .pm-contact-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .pm-wrapper .pm-contact-card {
      background-color: var(--pm-white);
      border: 1px solid var(--pm-border);
      border-left: 4px solid var(--pm-navy);
      border-radius: 6px;
      padding: 24px;
      box-shadow: var(--pm-shadow);
      display: flex;
      flex-direction: column;
    }

    .pm-wrapper .pm-contact-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 14px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--pm-border-light);
    }

    .pm-wrapper .pm-contact-icon {
      width: 38px;
      height: 38px;
      border-radius: 4px;
      background-color: var(--pm-slate-100);
      border: 1px solid var(--pm-border);
      color: var(--pm-navy);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .pm-wrapper .pm-contact-head h3 {
      font-size: 1.02rem;
      font-weight: 700;
      color: var(--pm-navy);
      margin: 0;
    }

    .pm-wrapper .pm-contact-card p {
      font-size: 0.88rem;
      color: var(--pm-muted);
      margin: 0;
      line-height: 1.7;
    }

    .pm-wrapper .pm-contact-card strong {
      color: var(--pm-text);
    }

    .pm-wrapper .pm-contact-card a {
      color: var(--pm-blue);
      font-weight: 600;
      text-decoration: none;
    }

    .pm-wrapper .pm-contact-card a:hover {
      color: var(--pm-gold);
      text-decoration: underline;
    }

    /* ==========================================================================
       RESPONSIVE BREAKPOINTS
       ========================================================================== */
    @media (max-width: 992px) {
      .pm-wrapper .pm-snapshot-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .pm-wrapper .pm-snapshot-item:nth-child(2) {
        border-right: none;
      }
      .pm-wrapper .pm-snapshot-item:nth-child(1),
      .pm-wrapper .pm-snapshot-item:nth-child(2) {
        border-bottom: 1px solid var(--pm-border-light);
      }
      .pm-wrapper .pm-about-grid {
        grid-template-columns: 1fr;
      }
      .pm-wrapper .pm-cells-grid,
      .pm-wrapper .pm-contact-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 720px) {
      .pm-wrapper .pm-section {
        padding: 40px 0;
      }
      .pm-wrapper .pm-hero {
        padding: 36px 0;
      }
      .pm-wrapper .pm-hero h1 {
        font-size: 1.85rem;
      }
      .pm-wrapper .pm-section-head h2 {
        font-size: 1.45rem;
      }
      .pm-wrapper .pm-snapshot-grid,
      .pm-wrapper .pm-cells-grid,
      .pm-wrapper .pm-pub-grid,
      .pm-wrapper .pm-contact-grid {
        grid-template-columns: 1fr;
      }
      .pm-wrapper .pm-snapshot-item {
        border-right: none;
        border-bottom: 1px solid var(--pm-border-light);
      }
      .pm-wrapper .pm-snapshot-item:last-child {
        border-bottom: none;
      }
    }
  </style>
</head>
<body>
  <?php $headerAboutHref = 'index.php#about'; $headerLogoFallback = 'images/logo1.png'; include 'includes/header.php'; ?>

  <!-- MAIN CONTENT SCOPED INSIDE .pm-wrapper -->
  <main class="pm-wrapper">

    <?php if (isSectionVisible($sm, 'breadcrumb')): ?>
    <!-- 1. OFFICIAL BREADCRUMB BAR -->
    <div class="pm-breadcrumb-bar" aria-label="Breadcrumb">
      <div class="pm-container pm-breadcrumb-inner">
        <ol class="pm-breadcrumb-list">
          <li><a href="index.php"><i class="fa-solid fa-house"></i> <?= e($bcLabels[0] ?: 'Home') ?></a></li>
          <li class="pm-breadcrumb-sep"><i class="fa-solid fa-chevron-right"></i></li>
          <li><a href="index.php#services"><?= e($bcLabels[1] ?: 'Divisions') ?></a></li>
          <li class="pm-breadcrumb-sep"><i class="fa-solid fa-chevron-right"></i></li>
          <li class="pm-breadcrumb-current" aria-current="page"><?= e($sm['breadcrumb']['heading'] ?? 'Print Media') ?></li>
        </ol>
      </div>
    </div>
    <?php endif; ?>

    <!-- 2. FORMAL INSTITUTIONAL BANNER (HERO) -->
    <section class="pm-hero">
      <div class="pm-container">
        <div class="pm-hero-inner">
          <h1><?= e($page['hero_title'] ?? 'Print Media') ?></h1>
          <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
          <?php if (isSectionVisible($sm, 'hero_buttons')): ?>
          <div class="pm-hero-actions">
            <?php foreach ($items['hero_button'] ?? [] as $hb): ?>
            <a href="<?= safeUrl($hb['link_url']) ?>" target="<?= ($hb['link_target'] ?? '_self') === '_blank' ? '_blank' : '_self' ?>"<?= ($hb['link_target'] ?? '') === '_blank' ? ' rel="noopener noreferrer"' : '' ?> class="pm-btn-gold">
              <i class="<?= safeIcon($hb['link_icon'], 'fa-solid fa-book-open') ?>"></i> <?= e($hb['title']) ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <?php if (isSectionVisible($sm, 'snapshots')): ?>
    <!-- 3. INSTITUTIONAL SNAPSHOT STRIP -->
    <section class="pm-snapshot-strip" aria-label="<?= e($sm['snapshots']['heading'] ?? 'Print Media Snapshot') ?>">
      <div class="pm-container">
        <div class="pm-snapshot-grid">
          <?php foreach ($items['snapshot'] ?? [] as $sn): ?>
          <div class="pm-snapshot-item">
            <div class="pm-snapshot-icon"><i class="<?= safeIcon($sn['icon_class'], 'fa-solid fa-book') ?>"></i></div>
            <div>
              <div class="pm-snapshot-val"><?= e($sn['title']) ?></div>
              <div class="pm-snapshot-lbl"><?= e($sn['subtitle'] ?? '') ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'about')): ?>
    <!-- 4. ABOUT THE PRINT MEDIA SECTION -->
    <section id="about-print" class="pm-section pm-bg-white">
      <div class="pm-container">
        <div class="pm-section-head">
          <?php if (!empty($sm['about']['kicker'])): ?><span class="pm-kicker"><?= e($sm['about']['kicker']) ?></span><?php endif; ?>
          <h2><?= e($page['about_heading'] ?: ($sm['about']['heading'] ?? 'About the Print Media Section')) ?></h2>
          <div class="pm-title-rule"></div>
        </div>

        <div class="pm-about-grid">
          <div class="pm-about-text">
            <?= renderParagraphs($page['about_content'] ?? '') ?>
          </div>

          <aside class="pm-mandate-box">
            <h3><?= e($sm['about']['extra_text'] ?? 'Core Institutional Mandate') ?></h3>
            <ul class="pm-mandate-list">
              <?php foreach ($items['mandate'] ?? [] as $m): ?>
              <li><i class="<?= safeIcon($m['icon_class'], 'fa-solid fa-circle-check') ?>"></i><span><?= e($m['title']) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </aside>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'cells')): ?>
    <!-- 5. FUNCTIONAL CELLS & OPERATIONAL STRUCTURE -->
    <section id="cells" class="pm-section pm-bg-slate">
      <div class="pm-container">
        <div class="pm-section-head">
          <?php if (!empty($sm['cells']['kicker'])): ?><span class="pm-kicker"><?= e($sm['cells']['kicker']) ?></span><?php endif; ?>
          <h2><?= e($sm['cells']['heading'] ?? 'Functional Cells & Operational Structure') ?></h2>
          <div class="pm-title-rule"></div>
          <p><?= renderRichText($sm['cells']['subheading'] ?? '') ?></p>
        </div>

        <div class="pm-cells-grid">
          <?php foreach ($items['cell'] ?? [] as $c): ?>
          <article class="pm-cell-card">
            <div class="pm-cell-icon"><i class="<?= safeIcon($c['icon_class'], 'fa-solid fa-pen-nib') ?>"></i></div>
            <h3><?= e($c['title']) ?></h3>
            <p class="pm-cell-desc"><?= renderRichText($c['description']) ?></p>
            <?php $bullets = renderBulletList($c['bullet_items'] ?? ''); if ($bullets): ?>
            <ul class="pm-cell-list">
              <?php foreach ($bullets as $b): ?><li><?= e($b) ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'publications')): ?>
    <!-- 6. FLAGSHIP PUBLICATIONS & PRINT PORTFOLIO -->
    <section id="publications" class="pm-section pm-bg-white">
      <div class="pm-container">
        <div class="pm-section-head">
          <?php if (!empty($sm['publications']['kicker'])): ?><span class="pm-kicker"><?= e($sm['publications']['kicker']) ?></span><?php endif; ?>
          <h2><?= e($sm['publications']['heading'] ?? 'Flagship Publications & Print Portfolio') ?></h2>
          <div class="pm-title-rule"></div>
          <p><?= renderRichText($sm['publications']['subheading'] ?? '') ?></p>
        </div>

        <div class="pm-pub-grid">
          <?php foreach ($items['publication'] ?? [] as $pub): ?>
          <article class="pm-pub-card">
            <div class="pm-pub-media">
              <?php if (!empty($pub['category_tag'])): ?><span class="pm-pub-cat"><?= e($pub['category_tag']) ?></span><?php endif; ?>
              <img src="<?= safeUrl($pub['image_url']) ?>" alt="<?= e($pub['image_alt'] ?: $pub['title']) ?>" loading="lazy">
            </div>
            <div class="pm-pub-body">
              <h3><?= e($pub['title']) ?></h3>
              <p><?= renderRichText($pub['description']) ?></p>
            </div>
            <?php if (!empty($pub['subtitle'])): ?>
            <div class="pm-pub-meta">
              <i class="<?= safeIcon($pub['icon_class'], 'fa-solid fa-calendar-check') ?>"></i> <?= e($pub['subtitle']) ?>
            </div>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'workflow')): ?>
    <!-- 7. STANDARD PUBLICATION & PRINT WORKFLOW -->
    <section id="workflow" class="pm-section pm-bg-slate">
      <div class="pm-container">
        <div class="pm-section-head">
          <?php if (!empty($sm['workflow']['kicker'])): ?><span class="pm-kicker"><?= e($sm['workflow']['kicker']) ?></span><?php endif; ?>
          <h2><?= e($sm['workflow']['heading'] ?? 'Standard Publication & Print Workflow') ?></h2>
          <div class="pm-title-rule"></div>
          <p><?= renderRichText($sm['workflow']['subheading'] ?? '') ?></p>
        </div>

        <div class="pm-table-wrap">
          <table class="pm-sop-table">
            <thead>
              <tr>
                <th style="width: 14%;"><?= e($wfCols[0] ?: 'Stage') ?></th>
                <th style="width: 28%;"><?= e($wfCols[1] ?: 'Workflow Phase') ?></th>
                <th style="width: 58%;"><?= e($wfCols[2] ?: 'Key Operational Activities & Controls') ?></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items['workflow'] ?? [] as $wf): ?>
              <tr>
                <td><span class="pm-stage-badge"><?= e($wf['category_tag'] ?: 'Stage') ?></span></td>
                <td><strong><?= e($wf['title']) ?></strong></td>
                <td><?= renderRichText($wf['description']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'contact')): ?>
    <!-- 8. CONTACT US SECTION -->
    <section id="contact-container" class="pm-section pm-bg-white">
      <div class="pm-container">
        <div class="pm-section-head">
          <?php if (!empty($sm['contact']['kicker'])): ?><span class="pm-kicker"><?= e($sm['contact']['kicker']) ?></span><?php endif; ?>
          <h2><?= e($sm['contact']['heading'] ?? 'Contact Us — Print Media Section') ?></h2>
          <div class="pm-title-rule"></div>
          <p><?= renderRichText($sm['contact']['subheading'] ?? '') ?></p>
        </div>

        <div class="pm-contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="pm-contact-card">
            <div class="pm-contact-head">
              <div class="pm-contact-icon"><i class="fa-solid fa-location-dot"></i></div>
              <h3><?= e($contact['location_heading'] ?? 'Location') ?></h3>
            </div>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="pm-contact-card">
            <div class="pm-contact-head">
              <div class="pm-contact-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
              <h3><?= e($contact['email_heading'] ?? 'Email') ?></h3>
            </div>
            <p><a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><?= e($contact['primary_email'] ?? '') ?></a></p>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?></p>
            <p><a href="mailto:<?= e($contact['cc_email']) ?>"><?= e($contact['cc_email']) ?></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 1) === 1): ?>
          <div class="pm-contact-card">
            <div class="pm-contact-head">
              <div class="pm-contact-icon"><i class="fa-solid fa-phone-volume"></i></div>
              <h3><?= e($contact['phone_heading'] ?? 'Phone') ?></h3>
            </div>
            <?php if (!empty($contact['bsnl_phone'])): ?>
            <p><?= e($contact['bsnl_label'] ?? 'BSNL Number:') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['bsnl_phone'])) ?>"><?= e($contact['bsnl_phone']) ?></a></p>
            <?php endif; ?>
            <?php if (!empty($contact['intercom_phone'])): ?>
            <p><?= e($contact['intercom_label'] ?? 'NLCIL Intercom:') ?> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $contact['intercom_phone'])) ?>"><?= e($contact['intercom_phone']) ?></a></p>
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
