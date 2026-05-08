<?php
// CONTROLLER CHAT SEND //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/chat.php';

function chatSendController()
{
    startSessionIfNeeded();

    if (empty($_SESSION['user'])) {
        $_SESSION['auth_message'] = 'Connectez-vous pour discuter avec nous.';
        redirectTo('/?url=connexion');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=chat');
    }

    $userId = (int) ($_SESSION['user']['id'] ?? 0);
    $message = trim($_POST['message'] ?? '');
    $sujet = trim($_POST['sujet'] ?? 'Assistance');

    if ($message !== '') {
        addChatMessage($userId, 'client', $message, $sujet);
        $_SESSION['chat_success'] = 'Message envoyé.';
    }

    redirectTo('/?url=chat');
}
