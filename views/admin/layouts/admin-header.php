<?php
// LAYOUT ADMIN HEADER //
$currentTitle = $titre ?? 'MotoFix Admin';
$adminUser = $_SESSION['user'] ?? [];
$adminName = $adminUser['prenom'] ?? ($adminUser['nom'] ?? 'Admin');
$currentAdminUrl = trim($_GET['url'] ?? 'admin/dashboard');
$currentSearch = trim($_GET['recherche'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($currentTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css?v=final-deep-admin-clean-1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<main class="admin-page">
  <div class="container">
    <div class="admin-mobile-topbar">
      <button type="button" class="admin-burger" id="adminBurger" aria-label="Ouvrir le menu gestion">
        <i class="bi bi-list"></i>
      </button>
      <span class="admin-mobile-title">Gestion MotoFix</span>
    </div>

    <div class="admin-overlay" id="adminOverlay"></div>

    <div class="admin-shell">
      <?php require_once ROOT . '/views/admin/layouts/admin-sidebar.php'; ?>

      <div class="admin-main-area">
        <div class="admin-topbar">
          <form class="admin-search" method="get" action="/">
            <input type="hidden" name="url" value="<?= htmlspecialchars($currentAdminUrl) ?>">
            <i class="bi bi-search"></i>
            <input type="search" name="recherche" value="<?= htmlspecialchars($currentSearch) ?>" placeholder="Recherche rapide gestion">
            <button type="submit" class="admin-search-btn" aria-label="Rechercher">
              <i class="bi bi-arrow-right"></i>
            </button>
          </form>

          <div class="admin-top-actions">
            <details class="admin-user-menu">
              <summary class="admin-user">
                <span class="admin-user-avatar">
                  <i class="bi bi-person"></i>
                </span>
                <span class="admin-user-meta">
                  <strong><?= htmlspecialchars($adminName) ?></strong>
                  <span>Gestion</span>
                </span>
                <i class="bi bi-chevron-down admin-user-arrow"></i>
              </summary>

              <div class="admin-user-dropdown">
                <a href="<?= url('deconnexion') ?>">
                  <i class="bi bi-box-arrow-right"></i>
                  Déconnexion
                </a>
              </div>
            </details>
          </div>
        </div>
