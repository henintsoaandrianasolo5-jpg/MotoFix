<?php
// CONTROLLER MODIFIER //

require_once ROOT . '/app/models/user.php';

function modifierController()
{

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = $_SESSION['user'] ?? null;

    if (!$user) {
        header('Location:/?url=connexion');
        exit;
    }

    $errors = [];
    $success = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom    = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $avatar = trim($_POST['avatar'] ?? '');

        if (empty($nom)) {
            $errors['nom'] = "Le nom est requis";
        } elseif (strlen($nom) < 2) {
            $errors['nom'] = "Le nom doit contenir au moins 2 caractères";
        } elseif (strlen($nom) > 50) {
            $errors['nom'] = "Le nom est trop long";
        }

        if (empty($prenom)) {
            $errors['prenom'] = "Le prénom est requis";
        } elseif (strlen($prenom) < 2) {
            $errors['prenom'] = "Le prénom doit contenir au moins 2 caractères";
        } elseif (strlen($prenom) > 50) {
            $errors['prenom'] = "Le prénom est trop long";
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
                } else {
                    $userByEmail = findUserByEmail($email);

                    if ($userByEmail && (int)$userByEmail["id"] !== (int)$user["id"]) {
                        $errors["email"] = "Cet email est déjà utilisé";
                    }
                }
            }
        }

        $avatarsAutorises = ['avatar-1.png', 'avatar-2.png', 'avatar-3.png', 'avatar-4.png'];

        if (!empty($avatar) && !in_array($avatar, $avatarsAutorises, true)) {
            $errors['avatar'] = "Avatar invalide";
        }

        if (empty($avatar)) {
            $avatar = $user['avatar'] ?? null;
        }

        if (isset($_FILES['photo_profil']) && $_FILES['photo_profil']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['photo_profil']['error'] !== UPLOAD_ERR_OK) {
                $errors['photo_profil'] = "Erreur lors de l'upload de l'image.";
            } else {
                $tmpName  = $_FILES['photo_profil']['tmp_name'];
                $fileName = $_FILES['photo_profil']['name'];
                $fileSize = $_FILES['photo_profil']['size'];

                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png'];

                if (!in_array($extension, $allowedExtensions, true)) {
                    $errors['photo_profil'] = "Format invalide (jpg, jpeg, png uniquement).";
                }

                if (empty($errors['photo_profil']) && $fileSize > 26 * 1024 * 1024) {
                    $errors['photo_profil'] = "Image trop lourde (max 2 Mo).";
                }

                if (empty($errors['photo_profil'])) {
                    $mimeType = mime_content_type($tmpName);
                    $allowedMimeTypes = ['image/jpeg', 'image/png'];

                    if (!in_array($mimeType, $allowedMimeTypes, true)) {
                        $errors['photo_profil'] = "Le fichier doit être une image JPG ou PNG.";
                    }
                }

                if (empty($errors['photo_profil'])) {
                    $uploadDir = ROOT . '/assets/img/uploads/avatars/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $newFileName = 'user-' . (int)$user['id'] . '-' . time() . '.' . $extension;
                    $destination = $uploadDir . $newFileName;

                    if (move_uploaded_file($tmpName, $destination)) {

                        $avatar = $newFileName;
                    } else {
                        $errors['photo_profil'] = "Impossible d'enregistrer l'image.";
                    }
                }
            }
        }

        if (empty($errors)) {
            updateUserProfile(
                (int)$user['id'],
                $nom,
                $prenom,
                $email,
                $avatar
            );

            $_SESSION['user']['nom'] = $nom;
            $_SESSION['user']['prenom'] = $prenom;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['avatar'] = $avatar;

            header('Location:/?url=profil&success=profil_updated');
            exit;
        }

        $user = $_SESSION['user'];
    }

    require_once ROOT . '/views/home/profil/modifier.php';
}
