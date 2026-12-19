<?php
// includes/header.php - Exact header DOM shared across Home & all 6 Division pages
$isHome            = $isHome ?? false;
$showMediaDropdown = $showMediaDropdown ?? false;
$homeHref          = $isHome ? '#portrait-slider' : 'index.php';
$aboutHref         = $headerAboutHref ?? ($isHome ? '#about' : 'index.php#about');
$divHref           = $isHome ? '#services' : 'index.php#services';
$logoSrc           = $settings['logo_img'] ?? ($headerLogoFallback ?? 'images/logo1.png');
?>
  <header>
    <div class="topbar">
      <div class="container topbar-inner">
        <div class="brand">
          <img src="<?= safeUrl($logoSrc) ?>" loading="lazy" decoding="async" alt="NLC Logo" class="logoimg">
          <div class="brand-text">
            <h1 class="p1">
              <?= e($settings['org_name'] ?? 'NLC India Limited') ?>
              <span class="p2"><?= e($settings['org_subtitle'] ?? "('Navratna' - Government of India Enterprise)") ?></span>
            </h1>
            <p class="p3"><?= e($settings['org_dept'] ?? 'CORPORATE COMMUNICATIONS DEPARTMENT') ?></p>
          </div>
        </div>
      </div>
    </div>

    <nav class="navbar">
      <div class="container navbar-inner">
        <ul class="nav-links">
          <li><a href="<?= e($homeHref) ?>">HOME</a></li>
          <li><a href="<?= e($aboutHref) ?>">ABOUT</a></li>

          <li class="dropdown">
            <a href="<?= e($divHref) ?>" class="dropdown-toggle">DIVISIONS<span class="arrow"></span></a>
            <ul class="submenu">
              <?php foreach ($nav_items['divisions'] ?? [] as $item): ?>
                <?php $tgt = ($item['target'] ?? '_self') === '_blank' ? '_blank' : '_self'; ?>
                <li><a href="<?= safeUrl($item['url']) ?>" target="<?= $tgt ?>"<?= $tgt === '_blank' ? ' rel="noopener noreferrer"' : '' ?>><?= e($item['title']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <?php if ($showMediaDropdown && !empty($nav_items['media'])): ?>
          <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle">MEDIA<span class="arrow"></span></a>
            <ul class="submenu">
              <?php foreach ($nav_items['media'] as $item): ?>
                <?php $tgt = ($item['target'] ?? '_self') === '_blank' ? '_blank' : '_self'; ?>
                <li><a href="<?= safeUrl($item['url']) ?>" target="<?= $tgt ?>"<?= $tgt === '_blank' ? ' rel="noopener noreferrer"' : '' ?>><?= e($item['title']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
          <?php endif; ?>

          <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle">QUICK LINKS &amp; DOWNLOADS<span class="arrow"></span></a>
            <ul class="submenu">
              <?php foreach ($nav_items['quick_links'] ?? [] as $item): ?>
                <?php $tgt = ($item['target'] ?? '_blank') === '_self' ? '_self' : '_blank'; ?>
                <li><a href="<?= safeUrl($item['url']) ?>" target="<?= $tgt ?>"<?= $tgt === '_blank' ? ' rel="noopener noreferrer"' : '' ?>><?= e($item['title']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <li class="dropdown">
            <a href="javascript:void(0)" class="dropdown-toggle">OTHER LINKS<span class="arrow"></span></a>
            <ul class="submenu">
              <?php foreach ($nav_items['other_links'] ?? [] as $item): ?>
                <?php $tgt = ($item['target'] ?? '_blank') === '_self' ? '_self' : '_blank'; ?>
                <li><a class="dropdown-item" href="<?= safeUrl($item['url']) ?>" target="<?= $tgt ?>"<?= $tgt === '_blank' ? ' rel="noopener noreferrer"' : '' ?>><?= e($item['title']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <li><a href="#contact-container">CONTACT US</a></li>
          <li><a href="<?= safeUrl($settings['teledir_link'] ?? 'https://docs.google.com/document/d/1b1aPCvhGs6FUdbkSNvD3pyn2vra5cnSY/preview') ?>" target="_blank" rel="noopener noreferrer">TELEPHONE DIRECTORY</a></li>
          <li><a class="dropdown-hidden" href="admin/login.php" title="Admin CMS"><i class="fas fa-lock"></i></a></li>
        </ul>

        <div class="menu-toggle" aria-label="Toggle menu" onclick="if(typeof toggleMobileNav==='function')toggleMobileNav();">☰</div>
      </div>
    </nav>
  </header>
