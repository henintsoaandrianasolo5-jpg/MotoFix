<?php
// CONTROLLER ADMIN CLIENTS UPDATE //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/user.php';

if (!function_exists('adminClientsCheck')) {
function adminClientsCheck()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user) {
        redirectTo('/?url=connexion');
    }

    if (($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=profil');
    }
}
}

function adminClientsUpdateController()
{
    adminClientsCheck();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/clients');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));

    $client = adminGetClientById($id);
    if (!$client) {
        redirectTo('/?url=admin/clients');
    }

    $errors = [];

    if ($nom === '') {
        $errors['nom'] = 'Nom obligatoire.';
    }

    if ($prenom === '') {
        $errors['prenom'] = 'Prénom obligatoire.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email invalide.';
    }

    if (!empty($errors)) {
        adminView('clients/edit', [
            'titre' => 'Modifier client',
            'client' => [
                'id' => $id,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email
            ],
            'errors' => $errors
        ]);
        return;
    }

    adminUpdateClient($id, $nom, $prenom, $email);

    redirectTo('/?url=admin/clients/detail&id=' . $id);
}
