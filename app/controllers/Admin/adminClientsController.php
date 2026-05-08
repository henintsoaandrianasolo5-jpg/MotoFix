<?php
// CONTROLLER ADMIN CLIENTS //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/user.php';

function adminClientsController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }

    $clients = adminGetUsersWithOrderStats();
    $recherche = trim($_GET['recherche'] ?? '');

    if ($recherche !== '') {
        $clients = array_filter($clients, function ($client) use ($recherche) {
            $texte = strtolower(
                ($client['id'] ?? '') . ' ' .
                ($client['nom'] ?? '') . ' ' .
                ($client['prenom'] ?? '') . ' ' .
                ($client['email'] ?? '') . ' ' .
                ($client['total_commandes'] ?? '') . ' ' .
                ($client['total_depense'] ?? '') . ' ' .
                ($client['derniere_commande'] ?? '')
            );

            return strpos($texte, strtolower($recherche)) !== false;
        });
    }

    $stats = [
        'total_users' => adminCountUsers(),
        'clients_commandes' => adminCountClientsWithOrders(),
    ];

    adminView('clients/liste', [
        'titre' => 'Clients',
        'clients' => $clients,
        'stats' => $stats,
        'recherche' => $recherche,
    ]);
}
