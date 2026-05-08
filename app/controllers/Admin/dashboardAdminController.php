<?php
// CONTROLLER ADMIN DASHBOARD ADMIN //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/admin/produit.php';
require_once ROOT . '/app/models/commande.php';
require_once ROOT . '/app/models/user.php';
require_once ROOT . '/app/models/rdv.php';

function dashboardAdminController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;

    $produits = adminGetAllProduits();
    $commandes = tableExists('commandes') ? getAllCommandes() : [];
    $stats = [
        'ventes' => 0,
        'commandes' => count($commandes),
        'produits' => count($produits),
        'rdv' => countRdv(),
        'clients' => adminCountUsers(),
        'stock_faible' => 0,
    ];

    foreach ($produits as $produit) {
        if ((int) ($produit['stock'] ?? 0) <= 5) {
            $stats['stock_faible']++;
        }
    }

    foreach ($commandes as $commande) {
        $stats['ventes'] += (float) ($commande['total'] ?? 0);
    }

    $recentCommandes = array_slice($commandes, 0, 5);
    $lowStockProduits = array_values(array_filter($produits, function ($produit) {
        return (int) ($produit['stock'] ?? 0) <= 5;
    }));
    $lowStockProduits = array_slice($lowStockProduits, 0, 5);

    require_once ROOT . '/views/admin/layouts/admin-header.php';
    require_once ROOT . '/views/admin/dashboard.php';
    require_once ROOT . '/views/admin/layouts/admin-footer.php';
}
