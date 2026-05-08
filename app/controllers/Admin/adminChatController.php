<?php
// CONTROLLER ADMIN CHAT //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/chat.php';

function adminChatController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user || ($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=connexion');
    }

    $conversations = getAdminConversations();
    $tableMissing = !chatTableExists();

    adminView('chat/liste', [
        'titre' => 'Messages',
        'conversations' => $conversations,
        'tableMissing' => $tableMissing
    ]);
}
