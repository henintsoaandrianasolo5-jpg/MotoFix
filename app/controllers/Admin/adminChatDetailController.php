<?php
// CONTROLLER ADMIN CHAT DETAIL //

require_once ROOT . '/config/template.php';
require_once ROOT . '/app/models/chat.php';

function adminChatDetailController()
{
    startSessionIfNeeded();

    $user = $_SESSION['user'] ?? null;
    if (!$user || ($user['role'] ?? 'user') !== 'admin') {
        redirectTo('/?url=connexion');
    }

    $userId = (int) ($_GET['user_id'] ?? 0);

    if ($userId <= 0) {
        redirectTo('/?url=admin/chat');
    }

    $client = getChatUserById($userId);

    if (!$client) {
        $client = [
            'id' => $userId,
            'nom' => 'Client',
            'prenom' => '',
            'email' => ''
        ];
    }

    markClientMessagesRead($userId);
    $messages = getChatMessagesByUser($userId);

    adminView('chat/detail', [
        'titre' => 'Conversation',
        'client' => $client,
        'messages' => $messages
    ]);
}
