<?php
require_once 'includes/cms_helper.php';
$cms       = loadCmsPage('photo-videography');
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
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title><?= e($page['page_title'] ?? 'NLC India Limited') ?></title>
  <link rel="icon" type="image/png" href="images/logo2.png">

  <!-- Document Generation Engines -->
  <script src="https://unpkg.com/docx@8.5.0/build/index.umd.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>

  <style>
    :root {
      --nlc-navy: #002b49;
      --nlc-blue: #1e3a8a;
      --nlc-accent: #0284c7;
      --nlc-accent-hover: #0369a1;
      --nlc-gold: #f59e0b;
      --nlc-bg: #f8fafc;
      --nlc-surface: #ffffff;
      --nlc-border: #e2e8f0;
      --nlc-border-hover: #94a3b8;
      --nlc-text: #0f172a;
      --nlc-muted: #64748b;
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 18px;
      --shadow-subtle: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.03);
      --shadow-card: 0 10px 25px -5px rgba(0, 43, 73, 0.07), 0 8px 10px -6px rgba(0, 43, 73, 0.04);
      --shadow-active: 0 14px 34px -4px rgba(2, 132, 199, 0.18);
      --transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background-color: var(--nlc-bg);
      color: var(--nlc-text);
      line-height: 1.6;
    }

    h1, h2, h3, h4, h5 {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
    }

    .main-content-wrapper {
      max-width: 1200px;
      margin: 0 auto;
      padding: 30px 20px 70px 20px;
    }

    /* LATEST EVENTS - PHOTO GALLERY CAROUSEL (SELF-CONTAINED, NO BOOTSTRAP CONFLICT) */
    .events-gallery-card {
      background: #ffffff;
      border: 1.5px solid #198754;
      border-radius: var(--radius-md);
      overflow: hidden;
      margin-bottom: 35px;
      box-shadow: var(--shadow-card);
    }

    .events-gallery-header {
      background-color: #198754;
      color: #ffffff;
      padding: 8px 18px;
      font-size: 15px;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .events-gallery-body {
      padding: 14px;
      background: #ffffff;
    }

    .events-carousel {
      position: relative;
      width: 100%;
      height: 500px;
      overflow: hidden;
      border-radius: 8px;
      background: #0f172a;
    }

    .events-carousel-inner {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .events-carousel-item {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.6s ease-in-out;
      z-index: 1;
    }

    .events-carousel-item.active {
      opacity: 1;
      visibility: visible;
      z-index: 2;
    }

    .events-carousel-item img.photo-thumbnail {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
      cursor: pointer;
    }

    .events-caption {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      box-sizing: border-box;
      background: rgba(0, 0, 0, 0.65);
      color: #ffffff;
      font-size: 0.88rem;
      text-align: center;
      padding: 10px 16px;
      word-wrap: break-word;
      white-space: normal;
      line-height: 1.4;
    }

    .events-control-prev,
    .events-control-next {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 42px;
      height: 42px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, 0.35);
      background: rgba(0, 0, 0, 0.5);
      color: #ffffff;
      font-size: 18px;
      cursor: pointer;
      z-index: 10;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .events-control-prev { left: 14px; }
    .events-control-next { right: 14px; }

    .events-control-prev:hover,
    .events-control-next:hover {
      background: rgba(25, 135, 84, 0.9);
      transform: translateY(-50%) scale(1.08);
    }

    .events-dots {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-top: 12px;
    }

    .events-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      border: none;
      background: #cbd5e1;
      cursor: pointer;
      padding: 0;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .events-dot.active {
      background: #198754;
      transform: scale(1.25);
    }

    /* ENLARGED PHOTO LIGHTBOX MODAL */
    .photo-lightbox-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.82);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 100000;
      padding: 20px;
    }

    .photo-lightbox-overlay.open {
      display: flex;
    }

    .photo-lightbox-dialog {
      background: #ffffff;
      border-radius: 12px;
      max-width: 900px;
      width: 100%;
      overflow: hidden;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
    }

    .photo-lightbox-header {
      background: #198754;
      color: #ffffff;
      padding: 12px 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    .photo-lightbox-title {
      margin: 0;
      font-size: 15px;
      font-weight: 600;
      line-height: 1.4;
      white-space: normal;
      word-wrap: break-word;
    }

    .photo-lightbox-close {
      background: transparent;
      border: none;
      color: #ffffff;
      font-size: 24px;
      line-height: 1;
      cursor: pointer;
      padding: 0 4px;
    }

    .photo-lightbox-body {
      position: relative;
      background: #000000;
      text-align: center;
      padding: 12px;
      min-height: 260px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .photo-lightbox-body img {
      max-width: 100%;
      max-height: 75vh;
      object-fit: contain;
      display: block;
    }

    @media (max-width: 768px) {
      .events-carousel {
        height: 250px;
      }
    }

    /* RESPONSIVE FIXED-RATIO HERO BANNER */
    .hero-banner {
      width: 100%;
      max-width: 1200px;
      aspect-ratio: 3.5 / 1;
      min-height: 240px;
      box-sizing: border-box;
      background: linear-gradient(135deg, rgba(0, 43, 73, 0.88) 0%, rgba(30, 58, 138, 0.88) 100%);
      background-image: url('images/photovideobanner.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: #ffffff;
      padding: 40px;
      border-radius: var(--radius-lg);
      margin-bottom: 45px;
      box-shadow: var(--shadow-card);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .hero-banner::after {
      content: "";
      position: absolute;
      right: -80px;
      bottom: -80px;
      width: 280px;
      height: 280px;
      border-radius: 50%;
      pointer-events: none;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 6px 16px;
      border-radius: 30px;
      font-size: 12.5px;
      font-weight: 600;
      letter-spacing: 0.5px;
      margin-bottom: 18px;
      color: #e0f2fe;
      backdrop-filter: blur(6px);
    }

    .hero-banner h2 {
      font-size: 32px;
      line-height: 1.2;
      margin-bottom: 10px;
      color: #ffffff;
      font-weight: 700;
    }

    .hero-banner p {
      font-size: 14px;
      color: #cbd5e1;
      max-width: 780px;
      line-height: 1.5;
      margin-bottom: 20px;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
    }

    .btn-hero-primary {
      background: var(--nlc-gold);
      color: #ffffff;
      font-weight: 700;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13.5px;
      transition: var(--transition);
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
    }

    .btn-hero-primary:hover {
      background: #eab308;
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
    }

    .btn-hero-outline {
      background: rgba(255, 255, 255, 0.08);
      border: 1.5px solid rgba(255, 255, 255, 0.35);
      color: #ffffff;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 13.5px;
      transition: var(--transition);
    }

    .btn-hero-outline:hover {
      background: rgba(255, 255, 255, 0.18);
      border-color: #ffffff;
    }

    /* SECTION CONTAINERS & HEADINGS */
    .section-block {
      margin-bottom: 50px;
    }

    .section-heading-wrap {
      text-align: center;
      max-width: 680px;
      margin: 0 auto 36px auto;
    }

    .section-tag {
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1.2px;
      color: var(--nlc-accent);
      text-transform: uppercase;
      margin-bottom: 6px;
      display: block;
    }

    .section-title {
      font-size: 28px;
      color: var(--nlc-navy);
      margin-bottom: 10px;
      font-weight: 700;
    }

    .section-desc {
      font-size: 14.5px;
      color: var(--nlc-muted);
      line-height: 1.6;
    }

    /* ABOUT SECTION */
    .about-card-container {
      background: var(--nlc-surface);
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-lg);
      padding: 40px;
      box-shadow: var(--shadow-subtle);
    }

    .about-lead {
      font-size: 15.5px;
      color: #334155;
      line-height: 1.8;
      margin-bottom: 32px;
      text-align: center;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 22px;
    }

    .feature-box {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: var(--radius-md);
      padding: 24px;
      transition: var(--transition);
    }

    .feature-box:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card);
      border-color: #cbd5e1;
      background: #ffffff;
    }

    .feature-icon-circle {
      width: 52px;
      height: 52px;
      border-radius: 12px;
      background: #e0f2fe;
      color: var(--nlc-accent);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 16px;
    }

    .feature-box h4 {
      font-size: 16px;
      color: var(--nlc-navy);
      margin-bottom: 8px;
      font-weight: 600;
    }

    .feature-box p {
      font-size: 13.5px;
      color: var(--nlc-muted);
      line-height: 1.55;
      margin: 0;
    }

    /* SERVICE SHOWCASE CARDS */
    .service-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 26px;
      margin-top: 32px;
    }

    .service-card {
      background: var(--nlc-surface);
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-md);
      overflow: hidden;
      box-shadow: var(--shadow-subtle);
      display: flex;
      flex-direction: column;
      transition: var(--transition);
    }

    .service-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-card);
    }

    .service-card-media {
      height: 185px;
      overflow: hidden;
      background: #002b49;
    }

    .service-card-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.35s ease;
    }

    .service-card:hover .service-card-media img {
      transform: scale(1.05);
    }

    .service-card-body {
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .service-card-body h3 {
      font-size: 18px;
      color: var(--nlc-navy);
      margin-bottom: 10px;
    }

    .service-card-desc {
      font-size: 13.5px;
      color: var(--nlc-muted);
      line-height: 1.6;
      margin-bottom: 20px;
      flex: 1;
    }

    .service-meta {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 9px;
      margin-bottom: 22px;
      font-size: 13px;
      color: #475569;
      padding-left: 0;
    }

    .service-meta li {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .service-meta i {
      color: var(--nlc-accent);
      width: 16px;
    }

    .btn-card {
      background: #f1f5f9;
      color: var(--nlc-navy);
      font-weight: 700;
      font-size: 13px;
      text-align: center;
      padding: 11px;
      border-radius: 8px;
      text-decoration: none;
      transition: var(--transition);
    }

    .service-card:hover .btn-card {
      background: var(--nlc-navy);
      color: #ffffff;
    }

    /* REQUISITION PORTAL CARD & HIGH-END UX */
    .portal-card {
      background: var(--nlc-surface);
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-lg);
      padding: 40px;
      box-shadow: var(--shadow-card);
    }

    .module-nav-wrapper {
      margin-bottom: 34px;
      background: #f1f5f9;
      padding: 6px;
      border-radius: 14px;
      display: block;
      width: 100%;
      box-sizing: border-box;
      border: 1px solid #e2e8f0;
    }

    .module-tabs {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 6px;
    }

    .tab-btn {
      background: transparent;
      border: none;
      padding: 13px 18px;
      font-family: inherit;
      font-size: 14px;
      font-weight: 700;
      color: var(--nlc-muted);
      cursor: pointer;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      white-space: nowrap;
      transition: var(--transition);
    }

    .tab-btn:hover {
      color: var(--nlc-navy);
      background: rgba(255, 255, 255, 0.7);
    }

    .tab-btn.active {
      color: var(--nlc-navy);
      background: #ffffff;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .portal-module {
      display: none;
    }

    .portal-module.active {
      display: block !important;
    }

    .sub-view {
      display: none;
    }

    .sub-view.active {
      display: block !important;
    }

    /* Form Step Header Blocks */
    .form-step-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      font-weight: 700;
      color: var(--nlc-navy);
      margin: 26px 0 16px 0;
      padding-bottom: 10px;
      border-bottom: 1.5px solid #f1f5f9;
      width: 100%;
    }

    .form-step-badge:first-of-type {
      margin-top: 0;
    }

    .step-circle {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #e0f2fe;
      color: var(--nlc-accent);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 800;
    }

    /* Interactive Coverage Cards Selector */
    .coverage-selector-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
      gap: 14px;
      margin-bottom: 24px;
    }

    .coverage-card {
      border: 2px solid var(--nlc-border);
      border-radius: var(--radius-md);
      padding: 16px 18px;
      cursor: pointer;
      background: #ffffff;
      display: flex;
      flex-direction: column;
      gap: 8px;
      transition: var(--transition);
      position: relative;
    }

    .coverage-card:hover {
      border-color: var(--nlc-accent);
      background: #f8fafc;
      transform: translateY(-2px);
    }

    .coverage-card.selected {
      border-color: var(--nlc-accent);
      background: #f0f9ff;
      box-shadow: var(--shadow-active);
    }

    .coverage-card i.card-icon {
      font-size: 22px;
      color: var(--nlc-navy);
      transition: color 0.2s;
    }

    .coverage-card.selected i.card-icon {
      color: var(--nlc-accent);
    }

    .coverage-card .card-label {
      font-size: 13.5px;
      font-weight: 700;
      color: var(--nlc-text);
    }

    .coverage-card .check-status {
      position: absolute;
      top: 14px;
      right: 14px;
      font-size: 16px;
      color: #cbd5e1;
      transition: color 0.2s;
    }

    .coverage-card.selected .check-status {
      color: var(--nlc-accent);
    }

    /* Authenticated User Status Bar */
    .user-verified-panel {
      background: #f8fafc;
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-md);
      padding: 16px 20px;
      margin-bottom: 24px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 14px;
    }

    .user-panel-item {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .user-panel-item .tag {
      font-size: 11px;
      font-weight: 700;
      color: var(--nlc-muted);
      text-transform: uppercase;
      letter-spacing: 0.6px;
    }

    .user-panel-item .data {
      font-size: 14px;
      font-weight: 700;
      color: var(--nlc-navy);
    }

    /* Drag & Drop File Zone */
    .dropzone-container {
      border: 2px dashed #cbd5e1;
      border-radius: var(--radius-md);
      padding: 28px 20px;
      text-align: center;
      background: #f8fafc;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
    }

    .dropzone-container:hover {
      border-color: var(--nlc-accent);
      background: #f0f9ff;
    }

    .dropzone-container input[type="file"] {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      width: 100%;
      height: 100%;
    }

    .dropzone-container i.upload-icon {
      font-size: 32px;
      color: var(--nlc-accent);
      margin-bottom: 8px;
    }

    .dropzone-container p {
      margin: 0;
      font-size: 13.5px;
      color: var(--nlc-muted);
    }

    .dropzone-container .file-tag {
      display: none;
      margin-top: 10px;
      background: #ffffff;
      border: 1.5px solid var(--nlc-border);
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 700;
      color: var(--nlc-navy);
      align-items: center;
      gap: 8px;
      width: fit-content;
      margin-left: auto;
      margin-right: auto;
      box-shadow: var(--shadow-subtle);
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-bottom: 24px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .form-group label {
      font-size: 13px;
      font-weight: 700;
      color: #334155;
    }

    .form-control {
      width: 100%;
      padding: 11px 15px;
      border-radius: 9px;
      border: 1.5px solid var(--nlc-border);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--nlc-text);
      background-color: #ffffff;
      box-sizing: border-box;
      outline: none;
      transition: var(--transition);
    }

    .form-control:focus {
      border-color: var(--nlc-accent);
      box-shadow: 0 0 0 3.5px rgba(2, 132, 199, 0.12);
    }

    .btn-submit {
      background: var(--nlc-navy);
      color: #ffffff;
      border: none;
      padding: 12px 26px;
      border-radius: 9px;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition);
    }

    .btn-submit:hover {
      background: var(--nlc-blue);
      box-shadow: 0 6px 18px rgba(0, 43, 73, 0.22);
    }

    .btn-secondary {
      background: #f1f5f9;
      color: #475569;
      border: 1px solid var(--nlc-border);
      padding: 10px 18px;
      border-radius: 9px;
      font-size: 13.5px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: var(--transition);
    }

    .btn-secondary:hover {
      background: #e2e8f0;
      color: var(--nlc-text);
    }

    /* BADGES & TABLES */
    .status-pill {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .status-pill.PENDING {
      background: #fef3c7;
      color: #b45309;
      border: 1px solid #fde68a;
    }

    .status-pill.APPROVED {
      background: #dcfce7;
      color: #15803d;
      border: 1px solid #bbf7d0;
    }

    .status-pill.REJECTED {
      background: #fee2e2;
      color: #b91c1c;
      border: 1px solid #fecaca;
    }

    .coverage-tag {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 11.5px;
      padding: 3px 8px;
      border-radius: 6px;
      font-weight: 700;
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
    }

    .contact-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      color: #0369a1;
      font-weight: 700;
      background: #f0f9ff;
      padding: 3px 8px;
      border-radius: 6px;
      border: 1px solid #bae6fd;
    }

    .table-container-responsive {
      width: 100%;
      overflow-x: auto;
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-md);
      background: #ffffff;
    }

    .portal-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      text-align: left;
    }

    .portal-table th {
      background: #f8fafc;
      color: #475569;
      font-weight: 700;
      padding: 13px 16px;
      border-bottom: 1px solid var(--nlc-border);
      white-space: nowrap;
    }

    .portal-table td {
      padding: 14px 16px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: top;
    }

    .portal-table tbody tr:hover {
      background-color: #f8fafc;
    }

    .btn-approve {
      background: #16a34a;
      color: #ffffff;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s ease;
      white-space: nowrap;
    }

    .btn-approve:hover { background: #15803d; }

    .btn-reject {
      background: #dc2626;
      color: #ffffff;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.2s ease;
      white-space: nowrap;
    }

    .btn-reject:hover { background: #b91c1c; }

    /* METRICS & REPORTING */
    .report-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: var(--radius-md);
      padding: 26px;
      margin-top: 32px;
    }

    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .metric-box {
      padding: 18px 20px;
      border-radius: var(--radius-md);
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .metric-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
    }

    .metric-data h4 {
      margin: 0;
      font-size: 24px;
      color: var(--nlc-text);
      font-weight: 800;
      line-height: 1.2;
    }

    .metric-data span {
      font-size: 12.5px;
      color: var(--nlc-muted);
      font-weight: 600;
    }

    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: flex-end;
      margin-bottom: 20px;
      background: #f8fafc;
      padding: 16px;
      border-radius: 10px;
      border: 1px solid var(--nlc-border);
    }

    .filter-item {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .filter-item label {
      font-size: 12px;
      font-weight: 700;
      color: var(--nlc-text);
    }

    .report-btn {
      padding: 9px 16px;
      border-radius: 7px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border: none;
      transition: background 0.2s ease;
    }

    .btn-csv { background: #059669; color: #ffffff; }
    .btn-csv:hover { background: #047857; }

    .btn-docx { background: #2563eb; color: #ffffff; }
    .btn-docx:hover { background: #1d4ed8; }

    /* CONTACT US SECTION */
    .contact-card-container {
      background: var(--nlc-surface);
      border: 1px solid var(--nlc-border);
      border-radius: var(--radius-lg);
      padding: 40px;
      box-shadow: var(--shadow-subtle);
    }

    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
    }

    .contact-item {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: var(--radius-md);
      padding: 24px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .contact-item-header {
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--nlc-navy);
      margin-bottom: 4px;
    }

    .contact-item-header i {
      font-size: 20px;
      color: var(--nlc-accent);
    }

    .contact-item-header h4 {
      font-size: 16px;
      margin: 0;
    }

    .contact-item p {
      margin: 0;
      font-size: 13.5px;
      color: #475569;
      line-height: 1.5;
    }

    /* TOAST NOTIFICATIONS & MODALS */
    #notificationContainer {
      position: fixed;
      top: 24px;
      right: 24px;
      z-index: 99999;
      display: flex;
      flex-direction: column;
      gap: 12px;
      max-width: 420px;
      width: calc(100% - 48px);
      pointer-events: none;
    }

    .nlc-toast {
      pointer-events: auto;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: var(--shadow-card);
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 16px 18px;
      border-left: 5px solid;
      opacity: 0;
      transform: translateX(50px);
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .nlc-toast.show { opacity: 1; transform: translateX(0); }
    .nlc-toast.hide { opacity: 0; transform: translateX(50px); }
    .nlc-toast.success { border-color: #10b981; }
    .nlc-toast.error   { border-color: #ef4444; }
    .nlc-toast.warning { border-color: #f59e0b; }
    .nlc-toast.info    { border-color: #0284c7; }

    .nlc-toast-icon { font-size: 18px; margin-top: 2px; }
    .nlc-toast.success .nlc-toast-icon { color: #10b981; }
    .nlc-toast.error .nlc-toast-icon   { color: #ef4444; }
    .nlc-toast.warning .nlc-toast-icon { color: #f59e0b; }
    .nlc-toast.info .nlc-toast-icon    { color: #0284c7; }

    .nlc-toast-body { flex: 1; }
    .nlc-toast-title { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
    .nlc-toast-msg { font-size: 13px; color: #475569; line-height: 1.45; white-space: pre-line; }

    .nlc-toast-close {
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 16px;
      padding: 2px 4px;
    }

    .nlc-modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.65);
      backdrop-filter: blur(5px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99998;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease;
      padding: 16px;
    }

    .nlc-modal-overlay.active { opacity: 1; pointer-events: auto; }

    .nlc-modal-card {
      background: #ffffff;
      width: 100%;
      max-width: 480px;
      border-radius: var(--radius-md);
      padding: 28px;
      box-shadow: 0 20px 30px rgba(0, 0, 0, 0.15);
      transform: scale(0.95);
      transition: transform 0.25s ease;
    }

    .nlc-modal-overlay.active .nlc-modal-card { transform: scale(1); }

    @media (max-width: 768px) {
      .module-tabs { grid-template-columns: 1fr; }
      .form-grid { grid-template-columns: 1fr; }
      .hero-banner h2 { font-size: 26px; }
      .portal-card { padding: 22px; }
      .about-card-container, .contact-card-container { padding: 22px; }
    }
  </style>
</head>
<body>

  <!-- Floating Toast Notification Container -->
  <div id="notificationContainer"></div>

  <!-- Custom Input Modal -->
  <div id="customPromptModal" class="nlc-modal-overlay">
    <div class="nlc-modal-card">
      <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
        <i id="promptModalIcon" class="fa-solid fa-camera-retro" style="font-size: 22px; color: var(--nlc-blue);"></i>
        <h4 id="promptModalTitle" style="margin: 0; font-size: 17px; color: var(--nlc-text);">Crew Assignment &amp; Instructions</h4>
      </div>
      <p id="promptModalDesc" style="font-size: 13.5px; color: var(--nlc-muted); margin-bottom: 16px;">Specify remarks for this requisition:</p>
      <input type="text" id="promptModalInput" class="form-control" placeholder="Type here...">
      <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
        <button type="button" class="btn-secondary" onclick="closePromptModal(null)">Cancel</button>
        <button type="button" id="promptModalConfirmBtn" class="btn-submit" style="padding: 9px 18px;">Confirm</button>
      </div>
    </div>
  </div>

  <?php $headerAboutHref = '#about'; $headerLogoFallback = 'images/logo1.png'; include 'includes/header.php'; ?>

  <!-- MAIN BODY -->
  <main class="main-content-wrapper">

    <!-- 1. HOME BANNER HERO -->
    <div id="home-banner" class="hero-banner"<?= $heroBg !== '' ? ' style="background-image: url(\'' . e($heroBg) . '\');"' : '' ?>>
      <h2><?= e($page['hero_title'] ?? 'Photography and Videography') ?></h2>
      <p><?= renderRichText($page['hero_subtitle'] ?? '') ?></p>
    </div>

    <?php if (isSectionVisible($sm, 'live_gallery')): ?>
    <!-- 0. LATEST EVENTS - PHOTO GALLERY -->
    <section class="events-gallery-card">
      <div class="events-gallery-header">
        <span><i class="fa-solid fa-images" style="margin-right: 8px;"></i><?= e($sm['live_gallery']['heading'] ?? 'Latest Events - Gallery') ?></span>
        <small style="opacity: 0.9; font-weight: 400;"><?= e($sm['live_gallery']['extra_text'] ?? 'Click photo to enlarge') ?></small>
      </div>
      <div class="events-gallery-body">
        <div id="photoCarousel" class="events-carousel">
          <div class="events-carousel-inner" id="photo-carousel-inner">
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#cbd5e1;font-size:14px;gap:10px;">
              <i class="fa-solid fa-spinner fa-spin"></i> Loading latest event photos from CMP...
            </div>
          </div>

          <button class="events-control-prev" type="button" id="carouselPrevBtn" aria-label="Previous slide">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button class="events-control-next" type="button" id="carouselNextBtn" aria-label="Next slide">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>

        <div class="events-dots" id="carouselDots"></div>
      </div>
    </section>

    <!-- Modal for Enlarged Photo -->
    <div class="photo-lightbox-overlay" id="photoModal" role="dialog" aria-modal="true" aria-labelledby="photoModalLabel">
      <div class="photo-lightbox-dialog">
        <div class="photo-lightbox-header">
          <h5 class="photo-lightbox-title" id="photoModalLabel">Photo Title</h5>
          <button type="button" class="photo-lightbox-close" id="photoModalClose" aria-label="Close">&times;</button>
        </div>
        <div class="photo-lightbox-body">
          <button class="events-control-prev" type="button" id="modal-prev" aria-label="Previous photo">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <img id="enlargedPhoto" src="" alt="Enlarged Photo">
          <button class="events-control-next" type="button" id="modal-next" aria-label="Next photo">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'about') || isSectionVisible($sm, 'services')): ?>
    <!-- 2. ABOUT PHOTOGRAPHY AND VIDEOGRAPHY SECTION -->
    <section id="about" class="section-block">
      <?php if (isSectionVisible($sm, 'about')): ?>
      <div class="section-heading-wrap">
        <h2 class="section-title"><?= e($page['about_heading'] ?: ($sm['about']['heading'] ?? 'About The Division')) ?></h2>
        <p class="section-desc"><?= renderRichText($page['about_subtitle'] ?: ($sm['about']['subheading'] ?? '')) ?></p>
      </div>

      <div class="about-card-container">
        <p class="about-lead"><?= renderRichText($page['about_content'] ?? '') ?></p>

        <div class="features-grid">
          <?php foreach ($items['feature'] ?? [] as $f): ?>
          <div class="feature-box">
            <h4><?= e($f['title']) ?></h4>
            <p><?= renderRichText($f['description']) ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if (isSectionVisible($sm, 'services')): ?>
      <!-- SERVICE SHOWCASE CARDS -->
      <div class="service-grid">
        <?php foreach ($items['service'] ?? [] as $svc): ?>
        <article class="service-card">
          <div class="service-card-media">
            <img src="<?= safeUrl($svc['image_url']) ?>" alt="<?= e($svc['image_alt'] ?: $svc['title']) ?>" onerror="this.onerror=null;">
          </div>
          <div class="service-card-body">
            <h3><?= e($svc['title']) ?></h3>
            <p class="service-card-desc"><?= renderRichText($svc['description']) ?></p>
            <ul class="service-meta"></ul>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if (isSectionVisible($sm, 'contact')): ?>
    <!-- 4. CONTACT US SECTION -->
    <section id="contact-container" class="section-block">
      <div class="section-heading-wrap">
        <h2 class="section-title"><?= e($sm['contact']['heading'] ?? 'Contact Us') ?></h2>
      </div>

      <div class="contact-card-container">
        <div class="contact-grid">
          <?php if ((int)($contact['show_location'] ?? 1) === 1): ?>
          <div class="contact-item">
            <div class="contact-item-header">
              <i class="fa-solid fa-location-dot"></i>
              <h4><?= e($contact['location_heading'] ?? 'Location') ?></h4>
            </div>
            <p><?= renderRichText($contact['location_text'] ?? '') ?></p>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_email'] ?? 1) === 1): ?>
          <div class="contact-item">
            <div class="contact-item-header">
              <i class="fa-solid fa-envelope"></i>
              <h4><?= e($contact['email_heading'] ?? 'Email') ?></h4>
            </div>
            <p><a href="mailto:<?= e($contact['primary_email_href'] ?: ($contact['primary_email'] ?? '')) ?>"><?= e($contact['primary_email'] ?? '') ?></a></p>
            <?php if (!empty($contact['cc_email'])): ?>
            <p><?= e($contact['cc_label'] ?? 'Copy to:') ?></p>
            <p><a href="mailto:<?= e($contact['cc_email']) ?>"><?= e($contact['cc_email']) ?></a></p>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <?php if ((int)($contact['show_phone'] ?? 1) === 1): ?>
          <div class="contact-item">
            <div class="contact-item-header">
              <i class="fa-solid fa-phone-volume"></i>
              <h4><?= e($contact['phone_heading'] ?? 'Phone') ?></h4>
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


  <!-- SCRIPT ENGINE -->
  <script>
    const API_BASE = "photo_api.php";
    const API_VERIFY        = `${API_BASE}?action=verify_employee`;
    const API_SUBMIT        = `${API_BASE}?action=submit_requisition`;
    const API_GET_BOOKINGS  = `${API_BASE}?action=get_requisitions`;
    const API_UPDATE_STATUS = `${API_BASE}?action=update_status`;
    const API_TRACK         = `${API_BASE}?action=track_requisitions`;

    let currentUser = null;
    let adminToken = "";
    let adminPollingInterval = null;
    let trackPollingInterval = null;
    let allMasterBookings = [];

    // ==========================================
    // LIVE CMP PHOTO GALLERY (OAUTH2 + AUTO-SYNC)
    // ==========================================
    async function getCmpAccessToken(forceRefresh = false) {
      if (!forceRefresh) {
        const cached = localStorage.getItem('_key');
        if (cached) {
          try {
            const parsed = JSON.parse(cached);
            if (parsed.access_token && new Date().getTime() < new Date(parsed.expiresOn).getTime()) {
              return parsed.access_token;
            }
          } catch (e) {
            localStorage.removeItem('_key');
          }
        }
      } else {
        localStorage.removeItem('_key');
      }

      const body = new URLSearchParams({
        grant_type: 'client_credentials',
        scope: 'read write'
      });

      const res = await fetch('https://api.nlcindia.com/nlcilapi/oauth2/token', {
        method: 'POST',
        headers: {
          'Authorization': 'Basic bmxjaWwtbW9iaWxlOkNvZGVAY29jcw==',
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: body.toString()
      });

      if (!res.ok) {
        throw new Error(`Token request failed (${res.status})`);
      }

      const data = await res.json();
      const tokenObj = {
        access_token: data.access_token,
        expires_in: data.expires_in,
        token_type: data.token_type,
        expiresOn: new Date(new Date().getTime() + ((data.expires_in - 20) * 1000))
      };
      localStorage.setItem('_key', JSON.stringify(tokenObj));
      return tokenObj.access_token;
    }

    function escapeGalleryText(str) {
      return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    async function loadLiveCmpGallery(isRetry = false) {
      const inner = document.getElementById('photo-carousel-inner');
      const prevBtn = document.getElementById('carouselPrevBtn');
      const nextBtn = document.getElementById('carouselNextBtn');
      if (!inner) return;

      if (prevBtn) prevBtn.style.display = 'none';
      if (nextBtn) nextBtn.style.display = 'none';

      try {
        const token = await getCmpAccessToken(isRetry);
        const headers = { 'Authorization': 'Bearer ' + token };

        const [photoRes, galleryRes] = await Promise.all([
          fetch('https://api.nlcindia.com/nlcilapi/api/v1/cmp/getLatestFileDtls?catId=39&count=1000', { headers }),
          fetch('https://api.nlcindia.com/nlcilapi/api/v1/publishedGallery', { headers })
        ]);

        // If cached token expired, clear cache and retry once
        if ((photoRes.status === 401 || galleryRes.status === 401) && !isRetry) {
          return loadLiveCmpGallery(true);
        }

        if (!photoRes.ok || !galleryRes.ok) {
          throw new Error(`API error (photos: ${photoRes.status}, gallery: ${galleryRes.status})`);
        }

        const [photoData, galleryData] = await Promise.all([
          photoRes.json(),
          galleryRes.json()
        ]);

        const selectedFileIds = new Set(
          Array.isArray(galleryData)
            ? galleryData.filter(item => item.isSelected === 1).map(item => item.fileId)
            : []
        );

        const publishedPhotos = Array.isArray(photoData)
          ? photoData.filter(item => item.fileUrl && selectedFileIds.has(item.fileId))
          : [];

        if (publishedPhotos.length === 0) {
          inner.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#cbd5e1;font-size:14px;">No recent events found.</div>';
          return;
        }

        inner.innerHTML = '';
        publishedPhotos.forEach((item, index) => {
          const docDate = item.docDate
            ? new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', year: 'numeric' }).format(new Date(item.docDate))
            : 'Unknown Date';

          const rawTitle = (item.title || 'Latest photo').trim();
          const truncatedTitle = rawTitle.length > 115 ? rawTitle.substring(0, 115) + '...' : rawTitle;
          const safeUrl = escapeGalleryText(item.fileUrl);
          const safeTitle = escapeGalleryText(truncatedTitle);
          const safeFullTitle = escapeGalleryText(`${docDate} - ${rawTitle}`);

          const slide = document.createElement('div');
          slide.className = 'events-carousel-item' + (index === 0 ? ' active' : '');
          slide.innerHTML = `
            <img src="${safeUrl}"
                 alt="${safeTitle}"
                 class="photo-thumbnail"
                 data-title="${safeFullTitle}"
                 loading="lazy">
            <div class="events-caption">
              <strong>${escapeGalleryText(docDate)}</strong> - ${safeTitle}
            </div>
          `;
          inner.appendChild(slide);
        });

        if (publishedPhotos.length > 1) {
          if (prevBtn) prevBtn.style.display = 'flex';
          if (nextBtn) nextBtn.style.display = 'flex';
        }

        initEventsGalleryControls();
      } catch (err) {
        console.error('Failed to load live CMP photo gallery:', err);
        inner.innerHTML = `<div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#cbd5e1;font-size:14px;text-align:center;padding:20px;">
          <span>Failed to load photos from CMP. Please try again later.</span>
          <small style="color:#94a3b8;margin-top:6px;">${escapeGalleryText(err.message)}</small>
        </div>`;
      }
    }

    function initEventsGalleryControls() {
      const carousel = document.getElementById('photoCarousel');
      const slides = Array.from(document.querySelectorAll('#photo-carousel-inner .events-carousel-item'));
      const thumbnails = Array.from(document.querySelectorAll('#photo-carousel-inner .photo-thumbnail'));
      const dotsContainer = document.getElementById('carouselDots');
      const prevBtn = document.getElementById('carouselPrevBtn');
      const nextBtn = document.getElementById('carouselNextBtn');

      const modal = document.getElementById('photoModal');
      const modalImg = document.getElementById('enlargedPhoto');
      const modalTitle = document.getElementById('photoModalLabel');
      const modalClose = document.getElementById('photoModalClose');
      const modalPrev = document.getElementById('modal-prev');
      const modalNext = document.getElementById('modal-next');

      if (!carousel || slides.length === 0) return;

      let currentIndex = 0;
      let autoPlayTimer = null;

      dotsContainer.innerHTML = '';
      const dots = slides.map((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'events-dot' + (idx === 0 ? ' active' : '');
        dot.setAttribute('aria-label', `Go to slide ${idx + 1}`);
        dot.addEventListener('click', () => {
          showSlide(idx);
          startAutoPlay();
        });
        dotsContainer.appendChild(dot);
        return dot;
      });

      function showSlide(index) {
        currentIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('active', i === currentIndex));
        dots.forEach((dot, i) => dot.classList.toggle('active', i === currentIndex));
      }

      function startAutoPlay() {
        stopAutoPlay();
        if (slides.length > 1) {
          autoPlayTimer = setInterval(() => showSlide(currentIndex + 1), 5000);
        }
      }

      function stopAutoPlay() {
        if (autoPlayTimer) {
          clearInterval(autoPlayTimer);
          autoPlayTimer = null;
        }
      }

      prevBtn.onclick = () => {
        showSlide(currentIndex - 1);
        startAutoPlay();
      };

      nextBtn.onclick = () => {
        showSlide(currentIndex + 1);
        startAutoPlay();
      };

      carousel.onmouseenter = stopAutoPlay;
      carousel.onmouseleave = startAutoPlay;

      // Lightbox Modal Controls
      let modalIndex = 0;

      if (modalPrev) modalPrev.style.display = thumbnails.length > 1 ? 'flex' : 'none';
      if (modalNext) modalNext.style.display = thumbnails.length > 1 ? 'flex' : 'none';

      function updateModal(index) {
        modalIndex = (index + thumbnails.length) % thumbnails.length;
        const img = thumbnails[modalIndex];
        modalImg.src = img.src;
        modalImg.alt = img.alt;
        const titleText = img.getAttribute('data-title') || img.alt || 'Event Photo';
        modalTitle.textContent = `${titleText} (${modalIndex + 1} / ${thumbnails.length})`;
      }

      function openModal(index) {
        stopAutoPlay();
        updateModal(index);
        modal.classList.add('open');
      }

      function closeModal() {
        modal.classList.remove('open');
        startAutoPlay();
      }

      thumbnails.forEach((img, idx) => {
        img.addEventListener('click', () => openModal(idx));
      });

      modalPrev.onclick = () => updateModal(modalIndex - 1);
      modalNext.onclick = () => updateModal(modalIndex + 1);
      modalClose.onclick = closeModal;

      modal.onclick = (e) => {
        if (e.target === modal) closeModal();
      };

      document.onkeydown = (e) => {
        if (!modal.classList.contains('open')) return;
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowLeft') updateModal(modalIndex - 1);
        if (e.key === 'ArrowRight') updateModal(modalIndex + 1);
      };

      startAutoPlay();
    }

    /* Interactive Coverage Card Switcher */
    function setCoverage(value, el) {
      document.getElementById('coverageType').value = value;
      document.querySelectorAll('.coverage-card').forEach(card => {
        card.classList.remove('selected');
        const icon = card.querySelector('.check-status');
        if (icon) {
          icon.classList.remove('fa-circle-check');
          icon.classList.add('fa-circle');
        }
      });
      el.classList.add('selected');
      const activeIcon = el.querySelector('.check-status');
      if (activeIcon) {
        activeIcon.classList.remove('fa-circle');
        activeIcon.classList.add('fa-circle-check');
      }
    }

    /* Shortcut booking button presets from Service Cards */
    function selectCoveragePreset(preset) {
      switchPortalTab('tab-requisition');
      const cards = document.querySelectorAll('.coverage-card');
      cards.forEach(c => {
        if (c.innerText.includes(preset)) {
          setCoverage(preset, c);
        }
      });
      const bookSec = document.getElementById('booking-section');
      if (bookSec) bookSec.scrollIntoView({ behavior: 'smooth' });
    }

    /* File Upload Input UI Feedback State */
    function handleFileChange(input) {
      const preview = document.getElementById('filePreviewBadge');
      const disp = document.getElementById('fileNameDisp');
      if (input.files && input.files[0]) {
        disp.textContent = input.files[0].name;
        preview.style.display = 'inline-flex';
      } else {
        preview.style.display = 'none';
      }
    }

    function toggleMobileNav() {
      const navLinks = document.querySelector('.nav-links');
      if (navLinks.style.display === 'flex') {
        navLinks.style.display = 'none';
      } else {
        navLinks.style.display = 'flex';
        navLinks.style.flexDirection = 'column';
        navLinks.style.position = 'absolute';
        navLinks.style.top = '60px';
        navLinks.style.left = '0';
        navLinks.style.width = '100%';
        navLinks.style.background = '#ffffff';
        navLinks.style.padding = '16px';
        navLinks.style.boxShadow = '0 10px 15px rgba(0,0,0,0.1)';
      }
    }

    function formatLocalDateTime(date) {
      const pad = (n) => String(n).padStart(2, '0');
      const year = date.getFullYear();
      const month = pad(date.getMonth() + 1);
      const day = pad(date.getDate());
      const hours = pad(date.getHours());
      const minutes = pad(date.getMinutes());
      return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    function initDateTimeRestrictions() {
      const checkInInput = document.getElementById('checkInDt');
      const checkOutInput = document.getElementById('checkOutDt');

      if (!checkInInput || !checkOutInput) return;

      const now = new Date();
      const currentFormatted = formatLocalDateTime(now);

      checkInInput.min = currentFormatted;
      checkOutInput.min = currentFormatted;

      checkInInput.addEventListener('change', () => {
        const selectedCheckIn = checkInInput.value;
        if (!selectedCheckIn) return;

        checkOutInput.min = selectedCheckIn;

        if (checkOutInput.value && checkOutInput.value <= selectedCheckIn) {
          checkOutInput.value = '';
          showNotification("Event End time reset. Choose time after event start.", "info");
        }
      });

      checkOutInput.addEventListener('change', () => {
        const selectedCheckIn = checkInInput.value;
        const selectedCheckOut = checkOutInput.value;

        if (selectedCheckIn && selectedCheckOut && selectedCheckOut <= selectedCheckIn) {
          showNotification("End Time must be strictly later than Start Time.", "warning");
          checkOutInput.value = '';
        }
      });
    }

    document.addEventListener("DOMContentLoaded", () => {
      initDateTimeRestrictions();
      loadLiveCmpGallery(); // Fetch & Launch Live CMP Photo Gallery
    });

    function showNotification(message, type = 'info', duration = 4500) {
      const container = document.getElementById('notificationContainer');
      const toast = document.createElement('div');
      toast.className = `nlc-toast ${type}`;

      const iconMap = {
        success: 'fa-circle-check',
        error:   'fa-circle-exclamation',
        warning: 'fa-triangle-exclamation',
        info:    'fa-circle-info'
      };

      const titleMap = {
        success: 'Success',
        error:   'Action Failed',
        warning: 'Attention Needed',
        info:    'Notification'
      };

      toast.innerHTML = `
        <div class="nlc-toast-icon">
          <i class="fa-solid ${iconMap[type] || 'fa-bell'}"></i>
        </div>
        <div class="nlc-toast-body">
          <div class="nlc-toast-title">${titleMap[type] || 'Notice'}</div>
          <div class="nlc-toast-msg">${message}</div>
        </div>
        <button class="nlc-toast-close" onclick="this.parentElement.remove()">&times;</button>
      `;

      container.appendChild(toast);

      requestAnimationFrame(() => {
        toast.classList.add('show');
      });

      const timer = setTimeout(() => {
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
      }, duration);

      toast.querySelector('.nlc-toast-close').addEventListener('click', () => {
        clearTimeout(timer);
        toast.remove();
      });
    }

    let promptResolveFn = null;
    function showPromptModal(title, description, defaultValue = '', placeholder = 'Enter details...') {
      return new Promise((resolve) => {
        promptResolveFn = resolve;
        const modal = document.getElementById('customPromptModal');
        const titleEl = document.getElementById('promptModalTitle');
        const descEl = document.getElementById('promptModalDesc');
        const inputEl = document.getElementById('promptModalInput');
        const confirmBtn = document.getElementById('promptModalConfirmBtn');

        titleEl.textContent = title;
        descEl.textContent = description;
        inputEl.value = defaultValue;
        inputEl.placeholder = placeholder;

        modal.classList.add('active');
        inputEl.focus();

        const handleConfirm = () => {
          const val = inputEl.value.trim();
          closePromptModal(val);
        };

        confirmBtn.onclick = handleConfirm;
        inputEl.onkeydown = (e) => {
          if (e.key === 'Enter') handleConfirm();
          if (e.key === 'Escape') closePromptModal(null);
        };
      });
    }

    function closePromptModal(result) {
      const modal = document.getElementById('customPromptModal');
      modal.classList.remove('active');
      if (promptResolveFn) {
        promptResolveFn(result);
        promptResolveFn = null;
      }
    }

    function switchPortalTab(tabId) {
      if (tabId !== 'tab-tracking' && trackPollingInterval) {
        clearInterval(trackPollingInterval);
        trackPollingInterval = null;
      }

      document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.portal-module').forEach(mod => {
        mod.classList.remove('active');
        mod.style.cssText = "display: none !important;";
      });

      const target = document.getElementById(tabId);
      if (target) {
        target.classList.add('active');
        target.style.cssText = "display: block !important;";
      }

      const activeBtn = Array.from(document.querySelectorAll('.tab-btn'))
        .find(b => b.getAttribute('onclick')?.includes(tabId));
      if (activeBtn) activeBtn.classList.add('active');
    }

    async function directVerifyLogin() {
      const cpf = document.getElementById("authCpf").value.trim();
      const pwd = document.getElementById("authPassword").value.trim();
      const btn = document.getElementById("authSubmitBtn");

      if (!cpf || !pwd) {
        showNotification("Please enter your CPF Number and Intranet Password.", "warning");
        return;
      }

      btn.disabled = true;
      btn.innerHTML = `<span>Verifying...</span> <i class="fa-solid fa-spinner fa-spin"></i>`;

      try {
        const res = await fetch(API_VERIFY, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ cpf: cpf, password: pwd })
        });
        const data = await res.json();

        if (data.success) {
          currentUser = {
            cpf: data.cpf,
            name: data.fullName,
            unit: data.unit,
            designation: data.designation,
            email: data.email
          };

          // Sync summary display chips
          document.getElementById("dispEmpName").innerText = currentUser.name;
          document.getElementById("dispEmpCpf").innerText = currentUser.cpf;
          document.getElementById("dispEmpUnit").innerText = currentUser.unit;
          document.getElementById("dispEmpDesig").innerText = currentUser.designation;
          document.getElementById("dispEmpEmail").innerText = currentUser.email;

          // Keep hidden form fields synced
          document.getElementById("empName").value = currentUser.name;
          document.getElementById("empCpf").value = currentUser.cpf;
          document.getElementById("empUnit").value = currentUser.unit;
          document.getElementById("empDesig").value = currentUser.designation;
          document.getElementById("empEmail").value = currentUser.email;

          document.getElementById("authView").style.cssText = "display: none !important;";
          document.getElementById("bookingFormView").style.cssText = "display: block !important;";
          document.getElementById("bookingFormView").scrollIntoView({ behavior: "smooth" });

          initDateTimeRestrictions();
          showNotification(`Welcome, ${currentUser.name}! You are verified.`, "success");
        } else {
          showNotification(data.message || "Invalid CPF Number or Password.", "error");
        }
      } catch (err) {
        showNotification("Unable to connect to backend server.", "error");
      } finally {
        btn.disabled = false;
        btn.innerHTML = `<span>Authenticate &amp; Proceed</span> <i class="fa-solid fa-arrow-right"></i>`;
      }
    }

    function directLogoutEmployee() {
      currentUser = null;
      document.getElementById("activeBookingForm").reset();
      document.getElementById("filePreviewBadge").style.display = 'none';
      document.getElementById("bookingFormView").style.cssText = "display: none !important;";
      document.getElementById("authView").style.cssText = "display: block !important;";
      showNotification("Employee session ended.", "info");
    }

    async function directSubmitBooking() {
      if (!currentUser) {
        showNotification("Session expired. Please log in again.", "warning");
        directLogoutEmployee();
        return;
      }

      const eventName = document.getElementById('eventName').value.trim();
      const coverageType = document.getElementById('coverageType').value;
      const venue = document.getElementById('eventVenue').value.trim();
      const checkIn = document.getElementById('checkInDt').value;
      const checkOut = document.getElementById('checkOutDt').value;
      const purpose = document.getElementById('visitPurpose').value.trim();
      const authority = document.getElementById('approvingAuth').value.trim();
      const fileInput = document.getElementById('tourApprovalPdf');
      const file = fileInput ? fileInput.files[0] : null;
      const submitBtn = document.getElementById('bookingSubmitBtn');

      if (!eventName) {
        showNotification("Please enter the Name of the Event.", "warning");
        return;
      }
      if (!venue) {
        showNotification("Please specify Where the Event is Happening.", "warning");
        return;
      }
      if (!checkIn || !checkOut) {
        showNotification("Please specify When the Event is Happening (Start & End).", "warning");
        return;
      }

      const now = new Date();
      const checkInDate = new Date(checkIn);
      const checkOutDate = new Date(checkOut);

      if (checkInDate < new Date(now.getTime() - 2 * 60000)) {
        showNotification("Event date cannot be in the past.", "warning");
        return;
      }

      if (checkOutDate <= checkInDate) {
        showNotification("End Date & Time must be later than Start Date & Time.", "warning");
        return;
      }

      if (!authority) {
        showNotification("Please enter the Approving Authority.", "warning");
        return;
      }

      if (!file || file.type !== "application/pdf") {
        showNotification("Please attach the approved requisition note (PDF).", "warning");
        return;
      }

      if (file.size > 5 * 1024 * 1024) {
        showNotification("PDF file size exceeds 5 MB limit.", "error");
        return;
      }

      const bookingId = "NLCIL-PV-" + now.getFullYear() +
        String(now.getMonth() + 1).padStart(2, '0') +
        String(now.getDate()).padStart(2, '0') + "-" +
        String(now.getHours()).padStart(2, '0') +
        String(now.getMinutes()).padStart(2, '0') +
        String(now.getSeconds()).padStart(2, '0');

      submitBtn.disabled = true;
      submitBtn.innerHTML = `<span>Submitting Request...</span> <i class="fa-solid fa-spinner fa-spin"></i>`;

      const formData = new FormData();
      formData.append("bookingId", bookingId);
      formData.append("cpf", currentUser.cpf);
      formData.append("name", currentUser.name);
      formData.append("unit", currentUser.unit);
      formData.append("designation", currentUser.designation);
      formData.append("email", currentUser.email);
      formData.append("eventName", eventName);
      formData.append("coverageType", coverageType);
      formData.append("venue", venue);
      formData.append("checkIn", checkIn.replace('T', ' '));
      formData.append("checkOut", checkOut.replace('T', ' '));
      formData.append("purpose", purpose);
      formData.append("authority", authority);
      formData.append("tourPdf", file);

      try {
        const res = await fetch(API_SUBMIT, { method: "POST", body: formData });
        const data = await res.json();

        if (data.success) {
          showNotification(`Requisition registered!\nID: ${bookingId}\nMedia desk will assign the photographer/videographer.`, "success", 7000);
          directLogoutEmployee();
        } else {
          showNotification("Submission error: " + data.message, "error");
        }
      } catch (err) {
        showNotification("Failed to transmit request to server.", "error");
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `<span>Submit Requisition</span> <i class="fa-solid fa-arrow-right"></i>`;
      }
    }

    async function directAdminLogin() {
      const key = document.getElementById("adminKey").value.trim();
      if (!key) {
        showNotification("Please enter media desk admin passkey.", "warning");
        return;
      }

      adminToken = key;
      const success = await directLoadAdminBookings(true);
      if (success) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        document.getElementById("reportMonthYear").value = `${yyyy}-${mm}`;

        document.getElementById("adminAuthView").style.cssText = "display: none !important;";
        document.getElementById("adminDashboardView").style.cssText = "display: block !important;";

        showNotification("Media Desk Console Unlocked.", "success");

        if (adminPollingInterval) clearInterval(adminPollingInterval);
        adminPollingInterval = setInterval(() => {
          directLoadAdminBookings(false);
        }, 12000);
      }
    }

    async function directLoadAdminBookings(showSpinner = true) {
      const tbody = document.getElementById("adminTableBody");
      if (showSpinner) {
        tbody.innerHTML = `<tr><td colspan="10" style="text-align:center; padding: 20px;">Fetching coverage requests...</td></tr>`;
      }

      try {
        const res = await fetch(`${API_GET_BOOKINGS}&token=${encodeURIComponent(adminToken)}`);
        const data = await res.json();

        if (!data.success) {
          if (showSpinner) showNotification(data.message || "Invalid passkey.", "error");
          return false;
        }

        allMasterBookings = data.bookings || [];
        renderFilteredReport();
        return true;
      } catch (err) {
        if (showSpinner) showNotification("Failed to fetch records from backend.", "error");
        return false;
      }
    }

    function renderFilteredReport() {
      const tbody = document.getElementById("adminTableBody");
      const monthFilter = document.getElementById("reportMonthYear").value;
      const serviceFilter = document.getElementById("reportServiceFilter").value;
      const statusFilter = document.getElementById("reportStatusFilter").value;

      const filtered = allMasterBookings.filter(b => {
        if (monthFilter) {
          const shootDate = b.checkIn || b.appliedOn;
          if (!shootDate.startsWith(monthFilter)) return false;
        }
        if (serviceFilter !== "ALL" && b.coverageType !== serviceFilter) return false;
        if (statusFilter !== "ALL" && b.status.toLowerCase() !== statusFilter.toLowerCase()) return false;
        return true;
      });

      let totalApproved = 0;
      let totalPending = 0;

      filtered.forEach(b => {
        const st = (b.status || '').toLowerCase();
        if (st === 'approved') totalApproved++;
        if (st === 'pending') totalPending++;
      });

      document.getElementById("statTotalBookings").innerText = filtered.length;
      document.getElementById("statApproved").innerText = totalApproved;
      document.getElementById("statPending").innerText = totalPending;

      if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="10" style="text-align:center; padding: 25px; color: #64748b;">No requisitions found matching current filters.</td></tr>`;
        return;
      }

      tbody.innerHTML = "";
      filtered.forEach((b, index) => {
        const isPending = b.status.toLowerCase() === "pending";
        const statusClass = b.status.toUpperCase();

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>
            <strong>${b.bookingId}</strong><br>
            <small style="color:var(--nlc-muted);"><i class="fa-regular fa-calendar"></i> ${b.appliedOn}</small>
          </td>
          <td>
            <strong style="color: #0f172a;">${b.eventName}</strong><br>
            <small><i class="fa-solid fa-location-dot" style="color: #dc2626;"></i> ${b.venue}</small><br>
            <small style="color:var(--nlc-muted);"><strong>Start:</strong> ${b.checkIn}</small><br>
            <small style="color:var(--nlc-muted);"><strong>End:</strong> ${b.checkOut}</small>
          </td>
          <td>
            <strong>${b.name}</strong> (${b.cpf})<br>
            <small style="color:var(--nlc-muted);">${b.designation}</small><br>
            <small style="color:var(--nlc-muted);">${b.unit}</small><br>
            <small style="color:var(--nlc-accent); font-size:11.5px;">${b.email}</small>
          </td>
          <td>
            <span class="coverage-tag"><i class="fa-solid fa-camera"></i> ${b.coverageType}</span>
            <div style="font-size:11.5px; color:#64748b; margin-top:4px;"><strong>Sanction:</strong> ${b.authority || 'N/A'}</div>
          </td>
          <td>
            <a href="${b.pdfPath}" target="_blank" style="color:var(--nlc-accent); font-weight:700; display:inline-flex; align-items:center; gap:4px;">
              <i class="fa-solid fa-file-pdf"></i> View Note
            </a>
          </td>
          <td>
            ${isPending ? `<input type="text" id="adminCrew_${index}" placeholder="Crew / Cameraman" class="form-control" style="font-size:12px; padding:6px 8px;">` : `<strong>${b.assignedCrew || 'N/A'}</strong>`}
          </td>
          <td>
            ${isPending ? `<input type="text" id="adminStudio_${index}" placeholder="Studio Name" class="form-control" style="font-size:12px; padding:6px 8px;">` : `<span>${b.studioName || 'N/A'}</span>`}
          </td>
          <td>
            ${isPending ? `<input type="tel" id="adminPhone_${index}" placeholder="Phone" class="form-control" style="font-size:12px; padding:6px 8px;">` : `<span class="contact-badge"><i class="fa-solid fa-phone"></i> ${b.crewPhone || 'N/A'}</span>`}
          </td>
          <td>
            <span class="status-pill ${statusClass}">${b.status}</span>
            <div style="font-size:11px;color:#64748b;margin-top:4px;">${b.remarks || ''}</div>
          </td>
          <td>
            <div style="display:flex; flex-direction:column; gap:6px;">
              ${isPending ? `
                <button type="button" class="btn-approve" onclick="inlineApproveRequisition('${b.bookingId}',${index})">Assign</button>
                <button type="button" class="btn-reject" onclick="adminRejectRequisition('${b.bookingId}')">Reject</button>
              ` : `<small style="color:#64748b;font-weight:700;">Assigned</small>`}
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    function resetReportFilters() {
      document.getElementById("reportMonthYear").value = "";
      document.getElementById("reportServiceFilter").value = "ALL";
      document.getElementById("reportStatusFilter").value = "ALL";
      renderFilteredReport();
      showNotification("Filters reset.", "info");
    }

    async function inlineApproveRequisition(bookingId, index) {
      const crewInput = document.getElementById(`adminCrew_${index}`);
      const studioInput = document.getElementById(`adminStudio_${index}`);
      const phoneInput = document.getElementById(`adminPhone_${index}`);

      const crewName = crewInput ? crewInput.value.trim() : "";
      const studioName = studioInput ? studioInput.value.trim() : "";
      const crewPhone = phoneInput ? phoneInput.value.trim() : "";

      if (!crewName) {
        showNotification("Please enter Photographer / Videographer Name.", "warning");
        if (crewInput) crewInput.focus();
        return;
      }

      if (!studioName) {
        showNotification("Please enter Studio Name (or In-house).", "warning");
        if (studioInput) studioInput.focus();
        return;
      }

      if (!crewPhone || crewPhone.length < 5) {
        showNotification("Please enter a valid Phone Number or Intercom.", "warning");
        if (phoneInput) phoneInput.focus();
        return;
      }

      const remarks = await showPromptModal(
        "Confirm Crew Assignment",
        `Assigning ${crewName} (${studioName}, Ph: ${crewPhone}) to ${bookingId}. Optional notes:`,
        `Assigned: ${crewName} / ${studioName}`,
        "e.g. Report 15 minutes early..."
      );

      if (remarks === null) return;

      try {
        const res = await fetch(API_UPDATE_STATUS, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            token: adminToken,
            bookingId: bookingId,
            status: "Approved",
            assignedCrew: crewName,
            studioName: studioName,
            crewPhone: crewPhone,
            remarks: remarks || `Assigned: ${crewName} (${studioName})`
          })
        });
        const data = await res.json();

        if (data.success) {
          showNotification(`Requisition ${bookingId} APPROVED and assigned to ${crewName}!`, "success");
          directLoadAdminBookings(true);
        } else {
          showNotification("Update failed: " + data.message, "error");
        }
      } catch (err) {
        showNotification("Server error saving assignment.", "error");
      }
    }

    async function adminRejectRequisition(bookingId) {
      const reason = await showPromptModal(
        "Decline Coverage Request",
        `Enter official justification for declining ${bookingId}:`,
        "All studio crew members already engaged in corporate events.",
        "Type reason..."
      );

      if (reason === null) return;

      try {
        const res = await fetch(API_UPDATE_STATUS, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            token: adminToken,
            bookingId: bookingId,
            status: "Rejected",
            assignedCrew: "None",
            studioName: "None",
            crewPhone: "None",
            remarks: reason
          })
        });
        const data = await res.json();
        if (data.success) {
          showNotification(`Requisition ${bookingId} has been REJECTED.`, "info");
          directLoadAdminBookings(true);
        }
      } catch (err) {
        showNotification("Server error rejecting requisition.", "error");
      }
    }

    function directAdminLogout() {
      adminToken = "";
      allMasterBookings = [];
      if (adminPollingInterval) {
        clearInterval(adminPollingInterval);
        adminPollingInterval = null;
      }
      document.getElementById("adminDashboardView").style.cssText = "display: none !important;";
      document.getElementById("adminAuthView").style.cssText = "display: block !important;";
      showNotification("Media desk console locked.", "info");
    }

    async function directTrackBookings(silent = false) {
      const cpf = document.getElementById("trackCpf").value.trim();
      const pwd = document.getElementById("trackPassword").value.trim();
      const resultsContainer = document.getElementById("trackingResults");

      if (!cpf || !pwd) {
        if (!silent) showNotification("Please enter both CPF and Password to track status.", "warning");
        return;
      }

      if (!silent) {
        resultsContainer.innerHTML = `<div style="text-align:center;padding:15px;"><i class="fa-solid fa-spinner fa-spin"></i> Checking requisition records...</div>`;
      }

      try {
        const res = await fetch(API_TRACK, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ cpf: cpf, password: pwd })
        });
        const data = await res.json();

        if (!data.success || data.bookings.length === 0) {
          resultsContainer.innerHTML = `<div style="text-align:center;padding:24px;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0;"><p style="color:#64748b;margin:0;">No media requests found under CPF: <strong>${cpf}</strong></p></div>`;
          return;
        }

        let html = `<div style="display:flex;flex-direction:column;gap:16px;">`;
        data.bookings.forEach(b => {
          const statusClass = b.status.toUpperCase();
          const isApproved = b.status === "Approved";

          html += `
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;padding:20px;box-shadow:var(--shadow-subtle);">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                <div>
                  <span style="font-weight:800;color:var(--nlc-navy);font-size:16px;">${b.eventName}</span>
                  <div style="font-size:12px;color:var(--nlc-muted);">Ref: ${b.bookingId} | Submitted: ${b.appliedOn}</div>
                </div>
                <span class="status-pill ${statusClass}">${b.status}</span>
              </div>
              <div style="font-size:13.5px;line-height:1.7;color:#334155;">
                <div><strong>Coverage Type:</strong> <span class="coverage-tag">${b.coverageType}</span></div>
                <div><strong>Where:</strong> <span>${b.venue}</span></div>
                <div><strong>When:</strong> ${b.checkIn} &rarr; ${b.checkOut}</div>
                
                <div style="margin-top: 10px; padding: 12px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                  <div style="color: var(--nlc-navy); font-weight: 700; margin-bottom: 4px;"><i class="fa-solid fa-user-check"></i> Assigned Crew Details:</div>
                  <div><strong>Photographer / Videographer:</strong> <span style="color:${isApproved ? '#15803d' : '#b45309'}; font-weight:700;">${b.assignedCrew || 'Awaiting Allocation'}</span></div>
                  <div><strong>Studio / Agency:</strong> <span>${b.studioName || 'Pending'}</span></div>
                  <div><strong>Contact Phone:</strong> <span class="contact-badge"><i class="fa-solid fa-phone"></i> ${b.crewPhone || 'Pending'}</span></div>
                </div>

                <div style="margin-top: 8px;"><strong>Approving Authority:</strong> ${b.authority || 'N/A'}</div>
                <div><strong>Media Desk Remarks:</strong> ${b.remarks || 'None'}</div>
              </div>
              <div style="margin-top:12px;">
                <a href="${b.pdfPath}" target="_blank" style="font-size:13px;color:var(--nlc-accent);font-weight:700;"><i class="fa-solid fa-file-pdf"></i> View Submitted Requisition Note</a>
              </div>
            </div>
          `;
        });
        html += `</div>`;
        resultsContainer.innerHTML = html;

        if (!trackPollingInterval) {
          trackPollingInterval = setInterval(() => {
            directTrackBookings(true);
          }, 15000);
        }
      } catch (err) {
        if (!silent) showNotification("Failed to fetch tracking records from backend.", "error");
      }
    }

    async function exportMonthlyReportDOCX() {
      const monthFilter = document.getElementById("reportMonthYear").value || "ALL_MONTHS";
      const serviceFilter = document.getElementById("reportServiceFilter").value;
      const statusFilter = document.getElementById("reportStatusFilter").value;

      const filtered = allMasterBookings.filter(b => {
        if (monthFilter !== "ALL_MONTHS") {
          const shootDate = b.checkIn || b.appliedOn;
          if (!shootDate.startsWith(monthFilter)) return false;
        }
        if (serviceFilter !== "ALL" && b.coverageType !== serviceFilter) return false;
        if (statusFilter !== "ALL" && b.status.toLowerCase() !== statusFilter.toLowerCase()) return false;
        return true;
      });

      if (filtered.length === 0) {
        showNotification("No records available to export for selected month.", "warning");
        return;
      }

      let totalApproved = 0;
      let totalPending = 0;
      let totalRejected = 0;

      filtered.forEach(b => {
        const st = (b.status || '').toLowerCase();
        if (st === 'approved') totalApproved++;
        else if (st === 'pending') totalPending++;
        else if (st === 'rejected') totalRejected++;
      });

      const { Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell, WidthType, AlignmentType, PageOrientation, ShadingType } = window.docx;

      const titlePara = new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { after: 80 },
        children: [new TextRun({ text: "NLC INDIA LIMITED", bold: true, size: 32, color: "002B49", font: "Arial" })]
      });

      const subTitlePara = new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { after: 200 },
        children: [new TextRun({ text: "CORPORATE COMMUNICATIONS - PHOTOGRAPHY & VIDEOGRAPHY DUTY REGISTER", bold: true, size: 20, color: "1E3A8A", font: "Arial" })]
      });

      function createSummaryCell(text, isBold) {
        return new TableCell({
          shading: { type: ShadingType.CLEAR, fill: "F1F5F9" },
          margins: { top: 100, bottom: 100, left: 140, right: 140 },
          children: [new Paragraph({ children: [new TextRun({ text: text, bold: isBold, size: 17, color: "0F172A", font: "Arial" })] })]
        });
      }

      const summaryTable = new Table({
        width: { size: 100, type: WidthType.PERCENTAGE },
        rows: [
          new TableRow({
            children: [
              createSummaryCell(`Report Period: ${monthFilter}`, true),
              createSummaryCell(`Coverage Filter: ${serviceFilter}`, false),
              createSummaryCell(`Status Filter: ${statusFilter}`, false),
              createSummaryCell(`Exported: ${new Date().toLocaleDateString()}`, false)
            ]
          }),
          new TableRow({
            children: [
              createSummaryCell(`Total Requisitions: ${filtered.length}`, true),
              createSummaryCell(`Assigned & Approved: ${totalApproved}`, true),
              createSummaryCell(`Pending: ${totalPending}`, false),
              createSummaryCell(`Rejected: ${totalRejected}`, false)
            ]
          })
        ]
      });

      function createHeaderCell(text, widthPct) {
        return new TableCell({
          width: { size: widthPct, type: WidthType.PERCENTAGE },
          shading: { type: ShadingType.CLEAR, fill: "002B49" },
          margins: { top: 120, bottom: 120, left: 100, right: 100 },
          children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: text, bold: true, size: 15, color: "FFFFFF", font: "Arial" })] })]
        });
      }

      const tableHeaderRow = new TableRow({
        tableHeader: true,
        children: [
          createHeaderCell("Ref ID", 10),
          createHeaderCell("Event Name & Venue", 18),
          createHeaderCell("Officer & Unit", 14),
          createHeaderCell("Type", 10),
          createHeaderCell("Schedule", 14),
          createHeaderCell("Assigned Crew & Studio", 18),
          createHeaderCell("Crew Phone", 10),
          createHeaderCell("Status", 6)
        ]
      });

      function createDataCell(content, widthPct, isBold = false, align = AlignmentType.LEFT, textColor = "0F172A") {
        const lines = content.split('\n');
        const paras = lines.map(line => new Paragraph({
          alignment: align,
          spacing: { line: 240, after: 40 },
          children: [new TextRun({ text: line, bold: isBold, size: 14, color: textColor, font: "Arial" })]
        }));

        return new TableCell({
          width: { size: widthPct, type: WidthType.PERCENTAGE },
          margins: { top: 80, bottom: 80, left: 90, right: 90 },
          children: paras
        });
      }

      const tableDataRows = filtered.map(b => {
        const isApproved = (b.status || '').toLowerCase() === 'approved';
        const isPending  = (b.status || '').toLowerCase() === 'pending';
        const statusColor = isApproved ? "15803D" : (isPending ? "B45309" : "B91C1C");

        return new TableRow({
          children: [
            createDataCell(`${b.bookingId}\n${b.appliedOn || ''}`, 10, false),
            createDataCell(`${b.eventName}\nVenue: ${b.venue}`, 18, true),
            createDataCell(`${b.name} (${b.cpf})\n${b.unit}`, 14, false),
            createDataCell(`${b.coverageType}`, 10, false),
            createDataCell(`Start: ${b.checkIn}\nEnd: ${b.checkOut}`, 14, false),
            createDataCell(`Crew: ${b.assignedCrew || 'None'}\nStudio: ${b.studioName || 'None'}`, 18, false),
            createDataCell(`${b.crewPhone || 'None'}`, 10, false),
            createDataCell(b.status || 'Pending', 6, true, AlignmentType.CENTER, statusColor)
          ]
        });
      });

      const reportTable = new Table({
        width: { size: 100, type: WidthType.PERCENTAGE },
        rows: [tableHeaderRow, ...tableDataRows]
      });

      const doc = new Document({
        sections: [{
          properties: {
            page: {
              size: { orientation: PageOrientation.LANDSCAPE },
              margin: { top: 720, right: 720, bottom: 720, left: 720 }
            }
          },
          children: [
            titlePara,
            subTitlePara,
            summaryTable,
            new Paragraph({ spacing: { after: 180 }, children: [] }),
            reportTable
          ]
        }]
      });

      const blob = await Packer.toBlob(doc);
      saveAs(blob, `NLCIL_Media_Coverage_Report_${monthFilter}.docx`);
      showNotification("DOCX Duty Register downloaded successfully!", "success");
    }

    function exportMonthlyReportCSV() {
      const monthFilter = document.getElementById("reportMonthYear").value || "ALL_MONTHS";
      const serviceFilter = document.getElementById("reportServiceFilter").value;
      const statusFilter = document.getElementById("reportStatusFilter").value;

      const filtered = allMasterBookings.filter(b => {
        if (monthFilter !== "ALL_MONTHS") {
          const shootDate = b.checkIn || b.appliedOn;
          if (!shootDate.startsWith(monthFilter)) return false;
        }
        if (serviceFilter !== "ALL" && b.coverageType !== serviceFilter) return false;
        if (statusFilter !== "ALL" && b.status.toLowerCase() !== statusFilter.toLowerCase()) return false;
        return true;
      });

      if (filtered.length === 0) {
        showNotification("No records available to export for selected month.", "warning");
        return;
      }

      const headers = [
        "Requisition ID",
        "Applied On",
        "Event Name",
        "Coverage Type",
        "Where (Venue)",
        "When (Start Time)",
        "When (End Time)",
        "Officer CPF",
        "Officer Name",
        "Department / Unit",
        "Approving Authority",
        "Assigned Crew Name",
        "Studio / Agency",
        "Crew Phone",
        "Status",
        "Remarks"
      ];

      const csvRows = [headers.join(",")];

      filtered.forEach(b => {
        const row = [
          `"${b.bookingId || ''}"`,
          `"${b.appliedOn || ''}"`,
          `"${(b.eventName || '').replace(/"/g, '""')}"`,
          `"${b.coverageType || ''}"`,
          `"${(b.venue || '').replace(/"/g, '""')}"`,
          `"${b.checkIn || ''}"`,
          `"${b.checkOut || ''}"`,
          `"${b.cpf || ''}"`,
          `"${(b.name || '').replace(/"/g, '""')}"`,
          `"${(b.unit || '').replace(/"/g, '""')}"`,
          `"${(b.authority || '').replace(/"/g, '""')}"`,
          `"${(b.assignedCrew || '').replace(/"/g, '""')}"`,
          `"${(b.studioName || '').replace(/"/g, '""')}"`,
          `"${(b.crewPhone || '').replace(/"/g, '""')}"`,
          `"${b.status || ''}"`,
          `"${(b.remarks || '').replace(/"/g, '""')}"`
        ];
        csvRows.push(row.join(","));
      });

      const csvContent = "data:text/csv;charset=utf-8," + encodeURIComponent(csvRows.join("\n"));
      const downloadAnchor = document.createElement("a");
      downloadAnchor.setAttribute("href", csvContent);
      downloadAnchor.setAttribute("download", `NLCIL_Media_Coverage_Report_${monthFilter}.csv`);
      document.body.appendChild(downloadAnchor);
      downloadAnchor.click();
      downloadAnchor.remove();

      showNotification("CSV Duty Register downloaded successfully!", "success");
    }
  </script>
  <script src="script.js"></script>
</body>
</html>
