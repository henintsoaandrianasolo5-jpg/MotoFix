<?php
// CONTROLLER ADMIN CHAT SEND //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/chat.php';

function adminChatSendController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user || ($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=connexion');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectTo('/?url=admin/chat');
    }

    $userId = (int) ($_POST['user_id'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($userId > 0 && $message !== '') {
        addChatMessage($userId, 'admin', $message, 'Réponse admin');
    }

    redirectTo('/?url=admin/chat/detail&user_id=' . $userId);
}
