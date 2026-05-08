<?php
// LAYOUT ADMIN SIDEBAR //
$activeProduits  = isActiveIn(['admin-produits', 'admin/produits', 'admin/produits/new', 'admin/produits/edit']);
$activeCommandes = isActiveIn(['admin-commandes', 'admin/commandes', 'admin/commandes/detail', 'admin/commandes/update-statut']);
$activeRdv       = isActiveIn(['admin-rdv', 'admin/rdv']);
$activeClients   = isActiveIn(['admin-clients', 'admin/clients']);
$activeChat      = isActiveIn(['admin/chat', 'admin/chat/detail']);
$activeAvis      = isActiveIn(['admin/avis']);
$activeBlog      = isActiveIn(['admin/blog', 'admin/blog/new', 'admin/blog/edit']);
$activeCategories = isActiveIn(['admin/categories']);
$activeSettings  = isActiveIn(['admin/settings']);
?>

<aside class="admin-sidebar" id="adminSidebar">
  <button type="button" class="admin-close" id="adminClose" aria-label="Fermer le menu gestion">
    <i class="bi bi-x-lg"></i>
  </button>
  <div class="admin-brand">
    <div class="admin-logo">
      <span class="brand-moto">MOTO</span><span class="brand-fix">FIX</span>
    </div>
  </div>

  <nav class="admin-nav">
    <a class="<?= (isActive('dashboard-admin') || isActive('admin/dashboard')) ? 'active' : '' ?>" href="<?= url('admin/dashboard') ?>">
      <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>

    <a class="<?= $activeProduits ? 'active' : '' ?>" href="<?= url('admin/produits') ?>">
      <i class="bi bi-box-seam"></i><span>Produits</span>
    </a>

    <a class="<?= $activeCommandes ? 'active' : '' ?>" href="<?= url('admin/commandes') ?>">
      <i class="bi bi-receipt"></i><span>Commandes</span>
    </a>

    <a class="<?= $activeRdv ? 'active' : '' ?>" href="<?= url('admin/rdv') ?>">
      <i class="bi bi-calendar-check"></i><span>Rendez-vous</span>
    </a>

    <a class="<?= $activeClients ? 'active' : '' ?>" href="<?= url('admin/clients') ?>">
      <i class="bi bi-people"></i><span>Clients</span>
    </a>

    <a class="<?= $activeChat ? 'active' : '' ?>" href="<?= url('admin/chat') ?>">
      <i class="bi bi-chat-dots"></i><span>Messages</span>
    </a>

    <a class="<?= $activeAvis ? 'active' : '' ?>" href="<?= url('admin/avis') ?>">
      <i class="bi bi-star"></i><span>Avis</span>
    </a>

    <a class="<?= $activeBlog ? 'active' : '' ?>" href="<?= url('admin/blog') ?>">
      <i class="bi bi-journal-text"></i><span>Blog</span>
    </a>

    <a class="<?= $activeCategories ? 'active' : '' ?>" href="<?= url('admin/categories') ?>">
      <i class="bi bi-tags"></i><span>Catégories</span>
    </a>

    <a class="<?= $activeSettings ? 'active' : '' ?>" href="<?= url('admin/settings') ?>">
      <i class="bi bi-gear"></i><span>Paramètres</span>
    </a>
  </nav>

  <div class="admin-side-actions">
    <a class="btn btn-dark" href="<?= url('profil') ?>">
      <i class="bi bi-arrow-left"></i> Retour site
    </a>

    <a class="btn btn-orange" href="<?= url('deconnexion') ?>">
      <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
  </div>
</aside>
