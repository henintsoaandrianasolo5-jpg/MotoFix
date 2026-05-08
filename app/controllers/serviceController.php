<?php
// CONTROLLER SERVICE //

require_once ROOT . '/app/models/rdv.php';

function servicesController()
{
    require_once ROOT . '/views/service/liste.php';
}

function reservationController()
{
    startSessionIfNeeded();

    $errors = [];
    $successMessage = $_SESSION['reservation_success'] ?? null;
    unset($_SESSION['reservation_success']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $marque = trim($_POST['marque'] ?? '');
        $modele = trim($_POST['modele'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $urgence = trim($_POST['urgence'] ?? 'standard');
        $dateSouhaitee = trim($_POST['date_souhaitee'] ?? '');
        $heureSouhaitee = trim($_POST['heure_souhaitee'] ?? '');
        $probleme = trim($_POST['probleme'] ?? '');

        if ($nom === '') {
            $errors['nom'] = 'Le nom est requis.';
        }
        if ($prenom === '') {
            $errors['prenom'] = 'Le prénom est requis.';
        }
        $telephoneDigits = preg_replace('/\D/', '', $telephone);
        if ($telephone === '' || strlen($telephoneDigits) < 9) {
            $errors['telephone'] = 'Le téléphone est invalide.';
        }
        if ($marque === '') {
            $errors['marque'] = 'La marque est requise.';
        }
        if ($service === '') {
            $errors['service'] = 'Le service est requis.';
        }
        if ($dateSouhaitee === '') {
            $errors['date_souhaitee'] = 'La date souhaitée est requise.';
        } else {
            $dateObj = DateTime::createFromFormat('Y-m-d', $dateSouhaitee);
            $dateErrors = DateTime::getLastErrors();

            if (!$dateObj || $dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0) {
                $errors['date_souhaitee'] = 'Date invalide.';
            } else {
                $today = new DateTime('today');
                $maxDate = new DateTime('+6 months');

                if ($dateObj < $today) {
                    $errors['date_souhaitee'] = "La date ne peut pas être dans le passé.";
                } elseif ($dateObj > $maxDate) {
                    $errors['date_souhaitee'] = "La date ne peut pas dépasser 6 mois.";
                }
            }
        }

        if ($heureSouhaitee === '') {
            $errors['heure_souhaitee'] = "L'heure souhaitée est requise.";
        } elseif (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $heureSouhaitee)) {
            $errors['heure_souhaitee'] = "Heure invalide.";
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        }

        if (empty($errors)) {
            $rdvOk = createRdv([
                'user_id' => $_SESSION['user']['id'] ?? null,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'email' => $email,
                'marque' => $marque,
                'modele' => $modele,
                'service' => $service,
                'urgence' => $urgence,
                'date_souhaitee' => $dateSouhaitee,
                'heure_souhaitee' => $heureSouhaitee,
                'probleme' => $probleme,
                'statut' => 'en_attente',
            ]);

            if ($rdvOk) {
                $_SESSION['reservation_success'] = 'Votre demande a bien été envoyée. Nous allons vous contacter pour confirmer le créneau.';
                redirectTo('/?url=reservation');
            }

            $errors['general'] = "Impossible d'enregistrer le rendez-vous.";
        }
    }

    require_once ROOT . '/views/service/reservation.php';
}
