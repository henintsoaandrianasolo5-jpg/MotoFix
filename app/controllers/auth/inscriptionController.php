<?php
// CONTROLLER INSCRIPTION //

require_once ROOT . '/app/models/user.php';

function inscriptionController()
{
    $errors = [];
    $success = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom    = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if (empty($nom)) {
            $errors['nom'] = "Le nom est requis";
        } elseif (strlen($nom) > 15) {
            $errors['nom'] = "Le nom ne doit pas dépasser 15 caractères";
        } elseif (strlen($nom) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères";
        }

        if (empty($prenom)) {
            $errors['prenom'] = "Le prénom est requis";
        } elseif (strlen($prenom) > 20) {
            $errors['prenom'] = "Le prénom ne doit pas dépasser 20 caractères";
        } elseif (strlen($prenom) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères";
        }

        if (empty($email)) {
            $errors["email"] = "L'email est requis";
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors["email"] = "Adresse email invalide ou domaine non autorisé.";
        } else {
            $emailMin = strtolower($email);
            $domainesAutorises = ["gmail.com", "yahoo.com", "hotmail.com", "outlook.com", "icloud.com"];

            $partieDomaine = strrchr($emailMin, "@");

            if ($partieDomaine === false) {
                $errors["email"] = "Adresse email invalide ou domaine non autorisé.";
            } else {
                $domaine = substr($partieDomaine, 1);

                if (!in_array($domaine, $domainesAutorises, true)) {
                    $errors["email"] = "Adresse email invalide ou domaine non autorisé.";
                } elseif (findUserByEmail($email)) {
                    $errors["email"] = "Cet email existe déjà";
                }
            }
        }

        if (empty($password)) {
            $errors['password'] = "Le mot de passe est requis";
        } elseif (strlen($password) < 6) {
            $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères";
        } elseif ($password !== $password_confirm) {
            $errors['password'] = "La confirmation du mot de passe ne correspond pas";
        }

        if (empty($errors)) {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            createUser($nom, $prenom, $email, $passwordHash);

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['auth_success'] = 'Inscription réussie, vous pouvez vous connecter.';

            header('Location:/?url=connexion');
            exit;
        }
    }

    view('home/auth/inscription', compact('errors', 'success'));
}
