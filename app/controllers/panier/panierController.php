<?php
// CONTROLLER PANIER //

require_once ROOT . '/app/models/produit.php';

function panierController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    $action = $_GET['action'] ?? '';

    if ($action === 'add' || $action === 'ajouter') {
        $id = (int) ($_GET['id'] ?? 0);
        $quantite = (int) ($_GET['quantite'] ?? 1);

        if ($quantite < 1) {
            $quantite = 1;
        }

        if ($id > 0) {
            $produit = getProduitById($id);

            if ($produit) {
                $stock = (int) ($produit['stock'] ?? 0);
                $quantiteActuelle = (int) ($_SESSION['panier'][$id]['quantite'] ?? 0);
                $nouvelleQuantite = $quantiteActuelle + $quantite;

                if ($stock <= 0) {
                    $_SESSION['panier_error'] = 'Ce produit est en rupture de stock.';
                } elseif ($nouvelleQuantite > $stock) {
                    $_SESSION['panier_error'] = 'Stock insuffisant. Il reste seulement ' . $stock . ' produit(s).';
                } else {
                    $_SESSION['panier_success'] = 'Produit ajouté au panier.';

                    if (isset($_SESSION['panier'][$id])) {
                        $_SESSION['panier'][$id]['quantite'] = $nouvelleQuantite;
                        $_SESSION['panier'][$id]['stock'] = $stock;
                    } else {
                        $_SESSION['panier'][$id] = [
                            'id' => $produit['id'],
                            'nom' => $produit['nom'],
                            'prix' => (float) $produit['prix'],
                            'image' => $produit['image'] ?? 'default.jpg',
                            'categorie' => $produit['categorie'] ?? 'Pièce moto',
                            'stock' => $stock,
                            'quantite' => $quantite
                        ];
                    }
                }
            }
        }

        $redirect = $_GET['redirect'] ?? '';

        if ($redirect === 'detail') {
            header('Location:/?url=produit&id=' . $id);
            return;
        }

        if ($redirect === 'produits') {
            header('Location:/?url=produits');
            return;
        }

        header('Location:/?url=panier');
        return;
    }

    if ($action === 'retirer') {
        $id = (int) ($_GET['id'] ?? 0);

        if (isset($_SESSION['panier'][$id])) {
            unset($_SESSION['panier'][$id]);
        }

        header('Location:/?url=panier');
        exit;
    }

    if ($action === 'vider') {
        $_SESSION['panier'] = [];

        header('Location:/?url=panier');
        exit;
    }

    if ($action === 'quantite' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_GET['id'] ?? 0);
        $quantite = (int) ($_POST['quantite'] ?? 1);

        if (isset($_SESSION['panier'][$id])) {
            if ($quantite <= 0) {
                unset($_SESSION['panier'][$id]);
            } else {
                $stock = getStockProduit($id);

                if ($quantite > $stock) {
                    $_SESSION['panier_error'] = 'Stock insuffisant. Il reste seulement ' . $stock . ' produit(s).';
                    $_SESSION['panier'][$id]['quantite'] = $stock;
                    $_SESSION['panier'][$id]['stock'] = $stock;
                } else {
                    $_SESSION['panier'][$id]['quantite'] = $quantite;
                    $_SESSION['panier'][$id]['stock'] = $stock;
                }
            }
        }

        header('Location:/?url=panier');
        exit;
    }

    foreach ($_SESSION['panier'] as $id => $item) {
        $stock = getStockProduit((int) $id);
        $_SESSION['panier'][$id]['stock'] = $stock;

        if ((int) $_SESSION['panier'][$id]['quantite'] > $stock) {
            $_SESSION['panier'][$id]['quantite'] = $stock;
            $_SESSION['panier_error'] = 'Une quantité a été ajustée selon le stock disponible.';
        }

        if ($stock <= 0) {
            unset($_SESSION['panier'][$id]);
            $_SESSION['panier_error'] = 'Un produit en rupture a été retiré du panier.';
        }
    }

    $panier = $_SESSION['panier'];
    $panierError = $_SESSION['panier_error'] ?? null;
    $panierSuccess = $_SESSION['panier_success'] ?? null;

    unset($_SESSION['panier_error'], $_SESSION['panier_success']);

    require_once ROOT . '/views/panier/panier.php';
}
