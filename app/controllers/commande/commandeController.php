<?php
// CONTROLLER COMMANDE //

require_once ROOT . '/app/models/commande.php';
require_once ROOT . '/app/models/produit.php';

function commandeController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
        header('Location:' . url('panier'));
        exit;
    }

    if (empty($_SESSION['user'])) {
        $_SESSION['auth_message'] = 'Connectez-vous pour finaliser votre commande.';
        $_SESSION['redirect_after_login'] = 'commande';
        header('Location:' . url('connexion'));
        exit;
    }

    $panier = $_SESSION['panier'];
    $errors = [];
    $checkoutSuccess = $_SESSION['checkout_success'] ?? null;
    unset($_SESSION['checkout_success']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $modePaiement = trim($_POST['mode_paiement'] ?? '');
        $typeLivraison = trim($_POST['type_livraison'] ?? 'domicile');

        if ($nom === '') {
            $errors['nom'] = 'Le nom est requis.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        }

        $telephoneDigits = preg_replace('/\D/', '', $telephone);
        if ($telephone === '' || strlen($telephoneDigits) < 9) {
            $errors['telephone'] = 'Numéro de téléphone invalide.';
        }

        if ($adresse === '') {
            $errors['adresse'] = "L'adresse est requise.";
        }

        $allowedModes = ['mvola', 'orange_money', 'airtel_money'];
        if (!in_array($modePaiement, $allowedModes, true)) {
            $errors['mode_paiement'] = 'Veuillez choisir un mode de paiement.';
        }

        $allowedLivraisons = ['domicile', 'atelier'];
        if (!in_array($typeLivraison, $allowedLivraisons, true)) {
            $errors['type_livraison'] = 'Veuillez choisir un type de livraison.';
        }

        $items = [];
        $total = 0;

        foreach ($panier as $item) {
            $stock = getStockProduit((int) $item['id']);
            $quantite = (int) $item['quantite'];

            if ($quantite > $stock) {
                $errors['stock'] = 'Stock insuffisant pour ' . $item['nom'] . '. Il reste seulement ' . $stock . ' produit(s).';
            }

            if ($stock <= 0) {
                $errors['stock'] = $item['nom'] . ' est en rupture de stock.';
            }

            $sousTotal = (float) $item['prix'] * $quantite;
            $total += $sousTotal;

            $items[] = [
                'produit_id' => $item['id'],
                'nom_produit' => $item['nom'],
                'prix_unitaire' => (float) $item['prix'],
                'quantite' => $quantite,
                'sous_total' => $sousTotal
            ];
        }

        if (empty($errors)) {
            $referencePaiement = generateFakePaymentReference($modePaiement);

            $commandeId = createCommande([
                'user_id' => $_SESSION['user']['id'] ?? null,
                'nom_client' => $nom,
                'email_client' => $email,
                'telephone_client' => $telephone,
                'adresse_client' => $adresse,
                'statut' => 'en_attente',
                'mode_paiement' => $modePaiement,
                'statut_paiement' => 'en_attente',
                'reference_paiement' => $referencePaiement,
                'type_livraison' => $typeLivraison,
                'statut_livraison' => 'en_preparation',
                'total' => $total
            ], $items);

            if ($commandeId) {
                $_SESSION['panier'] = [];
                header('Location:' . url('commande/success') . '&id=' . $commandeId);
                exit;
            }

            $errors['general'] = "Impossible d'enregistrer la commande.";
        }
    }

    view('commande/checkout', [
        'titre' => 'Finaliser la commande',
        'panier' => $panier,
        'errors' => $errors,
        'checkoutSuccess' => $checkoutSuccess
    ]);
}
