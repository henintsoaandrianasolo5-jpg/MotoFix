<?php
// CONTROLLER CHAT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/chat.php';

function chatController()
{
    startSessionIfNeeded();

    if (empty($_SESSION['user'])) {
        $_SESSION['auth_message'] = 'Connectez-vous pour discuter avec nous.';
        redirectTo('/?url=connexion');
    }

    $userId = (int) ($_SESSION['user']['id'] ?? 0);
    $messages = getChatMessagesByUser($userId);
    $tableMissing = !chatTableExists();

    view('chat/chat', [
        'messages' => $messages,
        'tableMissing' => $tableMissing
    ]);
}
