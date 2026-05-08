<?php
// MODEL COMMANDE //

require_once ROOT . '/database/data-base.php';

function generateFakePaymentReference($modePaiement)
{
    $prefixes = [
        'mvola' => 'MVOLA',
        'orange_money' => 'OM',
        'airtel_money' => 'AM'
    ];

    $prefix = $prefixes[$modePaiement] ?? 'PAY';
    return $prefix . '-' . date('YmdHis') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
}

function diminuerStockProduit($id, $quantite): bool
{
    $query = "
        UPDATE produits
        SET stock = stock - :quantite
        WHERE id = :id AND stock >= :quantite
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id,
        'quantite' => $quantite
    ]);

    return $request->rowCount() > 0;
}

function createCommande($data, $items)
{
    $pdo = Db();
    $pdo->beginTransaction();

    try {
        $query = "
            INSERT INTO commandes (
                user_id,
                nom_client,
                email_client,
                telephone_client,
                adresse_client,
                statut,
                mode_paiement,
                statut_paiement,
                reference_paiement,
                type_livraison,
                statut_livraison,
                total
            ) VALUES (
                :user_id,
                :nom_client,
                :email_client,
                :telephone_client,
                :adresse_client,
                :statut,
                :mode_paiement,
                :statut_paiement,
                :reference_paiement,
                :type_livraison,
                :statut_livraison,
                :total
            )
        ";

        $request = $pdo->prepare($query);
        $request->execute([
            'user_id' => $data['user_id'],
            'nom_client' => $data['nom_client'],
            'email_client' => $data['email_client'],
            'telephone_client' => $data['telephone_client'],
            'adresse_client' => $data['adresse_client'],
            'statut' => $data['statut'],
            'mode_paiement' => $data['mode_paiement'],
            'statut_paiement' => $data['statut_paiement'],
            'reference_paiement' => $data['reference_paiement'],
            'type_livraison' => $data['type_livraison'] ?? 'domicile',
            'statut_livraison' => $data['statut_livraison'] ?? 'en_preparation',
            'total' => $data['total']
        ]);

        $commandeId = (int) $pdo->lastInsertId();

        $itemQuery = "
            INSERT INTO commande_items (
                commande_id,
                produit_id,
                nom_produit,
                prix_unitaire,
                quantite,
                sous_total
            ) VALUES (
                :commande_id,
                :produit_id,
                :nom_produit,
                :prix_unitaire,
                :quantite,
                :sous_total
            )
        ";

        $itemStmt = $pdo->prepare($itemQuery);

        foreach ($items as $item) {
            $stockOk = diminuerStockProduit($item['produit_id'], $item['quantite']);

            if (!$stockOk) {
                throw new Exception('Stock insuffisant');
            }

            $itemStmt->execute([
                'commande_id' => $commandeId,
                'produit_id' => $item['produit_id'],
                'nom_produit' => $item['nom_produit'],
                'prix_unitaire' => $item['prix_unitaire'],
                'quantite' => $item['quantite'],
                'sous_total' => $item['sous_total']
            ]);
        }

        $pdo->commit();
        return $commandeId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function getAllCommandes()
{
    $query = "SELECT * FROM commandes ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();
    return $request->fetchAll();
}

function getCommandeById($id)
{
    $query = "SELECT * FROM commandes WHERE id = :id LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);
    return $request->fetch();
}

function getCommandeItems($commandeId)
{
    $query = "
        SELECT *
        FROM commande_items
        WHERE commande_id = :commande_id
        ORDER BY id ASC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'commande_id' => $commandeId
    ]);
    return $request->fetchAll();
}

function updateCommandeStatut($id, $statut)
{
    $query = "UPDATE commandes SET statut = :statut WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'statut' => $statut
    ]);
}

function getCommandesByUserId($userId)
{
    $query = "
        SELECT *
        FROM commandes
        WHERE user_id = :user_id
        ORDER BY id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'user_id' => $userId
    ]);

    return $request->fetchAll();
}

function getCommandeByIdAndUserId($id, $userId)
{
    $query = "
        SELECT *
        FROM commandes
        WHERE id = :id AND user_id = :user_id
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id,
        'user_id' => $userId
    ]);

    return $request->fetch();
}

function maskPaymentPhone(?string $telephone): string
{
    $digits = preg_replace('/\D/', '', $telephone ?? '');

    if (strlen($digits) < 4) {
        return 'Non défini';
    }

    return substr($digits, 0, 3) . ' ** *** ' . substr($digits, -2);
}

function getPaymentModeLabel(?string $modePaiement): string
{
    $modePaiement = $modePaiement ?? '';

    $labels = [
        'mvola' => 'MVola',
        'orange_money' => 'Orange Money',
        'airtel_money' => 'Airtel Money',
    ];

    return $labels[$modePaiement] ?? 'Non défini';
}

function getCommandeStatutLabel(?string $statut): string
{
    $statut = $statut ?? '';

    $labels = [
        'en_attente' => 'En attente',
        'confirmee' => 'Confirmée',
        'expediee' => 'Expédiée',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
    ];

    return $labels[$statut] ?? 'Inconnu';
}

function getPaiementStatutLabel(?string $statutPaiement): string
{
    $statutPaiement = $statutPaiement ?? '';

    $labels = [
        'en_attente' => 'En attente',
        'paye' => 'Payé',
        'echoue' => 'Échoué',
        'rembourse' => 'Remboursé',
    ];

    return $labels[$statutPaiement] ?? 'Inconnu';
}

function updateCommandePaiementLivraison($id, $statutPaiement, $typeLivraison, $statutLivraison)
{
    $query = "
        UPDATE commandes
        SET statut_paiement = :statut_paiement,
            type_livraison = :type_livraison,
            statut_livraison = :statut_livraison
        WHERE id = :id
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'statut_paiement' => $statutPaiement,
        'type_livraison' => $typeLivraison,
        'statut_livraison' => $statutLivraison
    ]);
}

function getLivraisonTypeLabel(?string $type): string
{
    $type = $type ?? '';

    $labels = [
        'domicile' => 'Livraison à domicile',
        'atelier' => 'Récupération atelier',
    ];

    return $labels[$type] ?? 'Non défini';
}

function getLivraisonStatutLabel(?string $statut): string
{
    $statut = $statut ?? '';

    $labels = [
        'en_preparation' => 'En préparation',
        'expediee' => 'Expédiée',
        'en_livraison' => 'En livraison',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
    ];

    return $labels[$statut] ?? 'Non défini';
}
