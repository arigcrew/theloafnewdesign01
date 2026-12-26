<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="theme-color" content="#F3ECDE" />
  <title><?= htmlspecialchars($SITE['long_name']) ?></title>
  <meta name="description" content="<?= htmlspecialchars($SITE['description']) ?>" />

  <link rel="icon" type="image/png" href="<?= asset('img/logo-wreath.png') ?>" />
  <link rel="apple-touch-icon" href="<?= asset('img/logo-wreath.png') ?>" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT,WONK@0,9..144,300..600,0..100,0..1;1,9..144,300..600,0..100,0..1&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet" />

  <?php $cssPath = __DIR__ . '/../assets/css/style.css'; $cssVer = file_exists($cssPath) ? filemtime($cssPath) : time(); ?>
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= $cssVer ?>" />

  <meta property="og:title" content="<?= htmlspecialchars($SITE['long_name']) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($SITE['description']) ?>" />
  <meta property="og:type" content="restaurant.restaurant" />
  <meta property="og:image" content="<?= asset('img/logo-wreath.png') ?>" />

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Restaurant",
    "name": "<?= addslashes($SITE['long_name']) ?>",
    "image": "<?= asset('img/logo-wreath.png') ?>",
    "telephone": "<?= $SITE['phone'] ?>",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "<?= $SITE['address']['street'] ?>",
      "addressLocality": "<?= $SITE['address']['city'] ?>",
      "addressRegion": "<?= $SITE['address']['region'] ?>",
      "postalCode": "<?= $SITE['address']['postal'] ?>",
      "addressCountry": "CA"
    },
    "servesCuisine": ["Italian", "Brunch", "Pizza"],
    "url": "https://theloaf.ca",
    "menu": "https://theloaf.ca/#menu",
    "acceptsReservations": "True"
  }
  </script>
</head>
<body>

<header class="site-header" role="banner">
  <div class="shell site-header__inner">
    <a class="site-header__brand" href="#top" aria-label="<?= htmlspecialchars($SITE['long_name']) ?>">
      <img src="<?= asset('img/logo-wreath.png') ?>" alt="<?= htmlspecialchars($SITE['long_name']) ?>" />
    </a>
    <nav class="site-nav" aria-label="Primary">
      <a href="#story">Story</a>
      <a href="#brunch-section">Brunch</a>
      <a href="#menu">Menu</a>
      <a href="#visit">Visit</a>
    </nav>
    <div class="site-header__cta">
      <button class="nav-toggle" id="nav-toggle" aria-label="Open menu" aria-controls="mobile-nav" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <a class="btn btn--ink" href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener">
        Order <span class="arrow">→</span>
      </a>
    </div>
  </div>

  <div class="mobile-nav-backdrop" data-mobile-nav-close hidden></div>
  <nav class="mobile-nav" id="mobile-nav" aria-label="Mobile menu" aria-hidden="true">
    <a class="mobile-nav__brand" href="#top" data-mobile-nav-close aria-label="<?= htmlspecialchars($SITE['long_name']) ?>">
      <img src="<?= asset('img/logo-wreath.png') ?>" alt="" />
    </a>
    <ul>
      <li><a href="#story" data-mobile-nav-close>Story</a></li>
      <li><a href="#brunch-section" data-mobile-nav-close>Brunch</a></li>
      <li><a href="#menu" data-mobile-nav-close>Menu</a></li>
      <li><a href="#visit" data-mobile-nav-close>Visit</a></li>
    </ul>
    <a class="btn btn--ink mobile-nav__cta" href="<?= $SITE['order_url'] ?>" target="_blank" rel="noopener" data-mobile-nav-close>
      Order online <span class="arrow">→</span>
    </a>
  </nav>
</header>

<main id="top">
