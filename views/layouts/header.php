<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoFix</title>
    <link rel="stylesheet" href="/assets/css/style.css?v=blog-form-clean-1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<?php
require_once ROOT . '/app/models/settings.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$siteSettings = getSiteSettings();
$currentUrl = $_GET['url'] ?? '';
$isHomeActive = ($currentUrl === '' || $currentUrl === 'accueil');
$isConnected = !empty($_SESSION['user']);
$compteLink = $isConnected ? 'profil' : 'connexion';

$cartCount = 0;
if (!empty($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $cartCount += (int) ($item['quantite'] ?? 0);
    }
}
?>
<?php // HEADER // ?>
<header class="site-header">
    <div class="container header-bar">

        <?php // LOGO // ?>
        <a href="/" class="brand-logo">
            <?php if (!empty($siteSettings['logo_image'])): ?>
                <img src="<?= htmlspecialchars($siteSettings['logo_image']) ?>" alt="MotoFix" class="site-logo-img">
            <?php else: ?>
                <span class="brand-moto"><?= htmlspecialchars($siteSettings['logo_text_moto']) ?></span><span class="brand-fix"><?= htmlspecialchars($siteSettings['logo_text_fix']) ?></span>
            <?php endif; ?>
        </a>

        <?php // BURGER MOBILE // ?>
        <button
            type="button"
            class="menu-btn mobile-menu-toggle"
            aria-expanded="false"
            aria-controls="main-nav"
            aria-label="Ouvrir le menu"
        >
            <i class="bi bi-list"></i>
        </button>

        <?php // NAV // ?>
        <nav class="main-nav" id="main-nav">
            <a href="/" class="<?= $isHomeActive ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_accueil']) ?></a>
            <a href="<?= url('produits') ?>" class="<?= isActiveIn(['produits', 'produit']) ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_boutique']) ?></a>
            <a href="<?= url('services') ?>" class="<?= isActive('services') ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_services']) ?></a>
            <a href="<?= url('reservation') ?>" class="<?= isActive('reservation') ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_reservation']) ?></a>
            <a href="<?= url('blog') ?>" class="<?= isActiveIn(['blog', 'blog-detail']) ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_blog']) ?></a>
            <a href="<?= url('contact') ?>" class="<?= isActive('contact') ? 'active' : '' ?>"><?= htmlspecialchars($siteSettings['nav_contact']) ?></a>
        </nav>

        <?php // ACTIONS COMPTE / DECONNEXION / PANIER // ?>
        <div class="header-actions">
            <a href="<?= url($compteLink) ?>" title="Compte"
               class="<?= isActiveIn(['connexion', 'inscription', 'profil', 'modifier']) ? 'active-icon' : '' ?>">
                <i class="bi bi-person"></i>
            </a>

            <?php if ($isConnected): ?>
                <a href="<?= url('deconnexion') ?>" title="Déconnexion" aria-label="Déconnexion" class="header-logout-link">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            <?php endif; ?>

            <a href="<?= url('panier') ?>" title="Panier"
               class="header-cart-link <?= isActive('panier') ? 'active-icon' : '' ?>">
                <i class="bi bi-cart3"></i>
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?= (int) $cartCount ?></span>
                <?php endif; ?>
            </a>
        </div>

    </div>
</header>

<?php // MESSAGE AUTH // ?>
<?php if (!empty($_SESSION['auth_message'])): ?>
    <div class="auth-alert-warning auth_message_toast">
        <?= htmlspecialchars($_SESSION['auth_message']) ?>
    </div>
    <?php unset($_SESSION['auth_message']); ?>
<?php endif; ?>

<?php // SCRIPT MENU MOBILE // ?>
<script>
(function () {
  const toggle = document.querySelector('.mobile-menu-toggle');
  const nav = document.getElementById('main-nav');
  if (!toggle || !nav) return;

  const closeMenu = () => {
    nav.classList.remove('is-open');
    document.body.classList.remove('menu-open');
    toggle.setAttribute('aria-expanded', 'false');
    const icon = toggle.querySelector('i');
    if (icon) {
      icon.classList.remove('bi-x-lg');
      icon.classList.add('bi-list');
    }
  };

  const openMenu = () => {
    nav.classList.add('is-open');
    document.body.classList.add('menu-open');
    toggle.setAttribute('aria-expanded', 'true');
    const icon = toggle.querySelector('i');
    if (icon) {
      icon.classList.remove('bi-list');
      icon.classList.add('bi-x-lg');
    }
  };

  toggle.addEventListener('click', function () {
    if (nav.classList.contains('is-open')) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  nav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeMenu);
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 992) {
      closeMenu();
    }
  });
})();
</script>
