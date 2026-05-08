<?php
// CONTROLLER CONNEXION //

require_once ROOT . '/app/models/user.php';

function connexionController()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $errors = [];
    $success = [];

    if (!empty($_SESSION['auth_success'])) {
        $success['ok'] = $_SESSION['auth_success'];
        unset($_SESSION['auth_success']);
    }

    if (isset($_GET['success']) && $_GET['success'] === 'inscription') {
        $success['ok'] = "Inscription réussie, vous pouvez vous connecter.";
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email)) {
            $errors['login'] = "L'email est requis";
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['login'] = "L'email n'est pas valide";
        } elseif (empty($password)) {
            $errors['login'] = "Le mot de passe est requis";
        }

        if (empty($errors)) {
            $user = findUserByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors['login'] = "Email ou mot de passe incorrect";
            } else {
                $_SESSION['user'] = [
                    'id'     => $user['id'],
                    'nom'    => $user['nom'],
                    'prenom' => $user['prenom'],
                    'email'  => $user['email'],
                    'avatar' => $user['avatar'] ?? null,
                    'role'   => $user['role'] ?? 'user',
                ];

                if (($_SESSION['user']['role'] ?? 'user') === 'admin') {
                    unset($_SESSION['redirect_after_login']);
                    header('Location:/?url=admin/dashboard');
                    exit;
                }

                $redirectAfterLogin = $_SESSION['redirect_after_login'] ?? null;
                unset($_SESSION['redirect_after_login']);

                if ($redirectAfterLogin === 'commande' && !empty($_SESSION['panier'])) {
                    $_SESSION['checkout_success'] = 'Vous êtes connecté. Vous pouvez maintenant finaliser votre paiement.';
                    header('Location:/?url=commande');
                    exit;
                }

                header('Location:/?url=profil');
                exit;
            }
        }
    }

    view('home/auth/connexion', compact('errors', 'success'));
}
