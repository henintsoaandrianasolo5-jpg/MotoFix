<?php
// MODEL CHAT //

require_once ROOT . '/database/data-base.php';
require_once ROOT . '/app/models/user.php';

function chatTableExists(): bool
{
    return tableExists('chat_messages');
}

function getChatMessagesByUser(int $userId): array
{
    if (!chatTableExists()) {
        return [];
    }

    $query = "
        SELECT *
        FROM chat_messages
        WHERE user_id = :user_id
        ORDER BY id ASC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'user_id' => $userId
    ]);

    return $request->fetchAll() ?: [];
}

function addChatMessage(int $userId, string $senderRole, string $message, string $sujet = 'Assistance'): bool
{
    if (!chatTableExists()) {
        return false;
    }

    $query = "
        INSERT INTO chat_messages (
            user_id,
            sender_role,
            sujet,
            message,
            is_read
        ) VALUES (
            :user_id,
            :sender_role,
            :sujet,
            :message,
            :is_read
        )
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'user_id' => $userId,
        'sender_role' => $senderRole,
        'sujet' => $sujet,
        'message' => $message,
        'is_read' => 0
    ]);
}

function getAdminConversations(): array
{
    if (!chatTableExists()) {
        return [];
    }

    $query = "
        SELECT
            m.user_id,
            COALESCE(u.nom, 'Client') AS nom,
            COALESCE(u.prenom, '') AS prenom,
            COALESCE(u.email, '') AS email,
            MAX(m.created_at) AS last_message_date,
            COUNT(m.id) AS total_messages,
            SUM(CASE WHEN m.sender_role = 'client' AND m.is_read = 0 THEN 1 ELSE 0 END) AS unread_count
        FROM chat_messages m
        LEFT JOIN users u ON u.id = m.user_id
        WHERE m.user_id > 0
        GROUP BY m.user_id, u.nom, u.prenom, u.email
        ORDER BY last_message_date DESC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function markClientMessagesRead(int $userId): void
{
    if (!chatTableExists()) {
        return;
    }

    $query = "
        UPDATE chat_messages
        SET is_read = 1
        WHERE user_id = :user_id AND sender_role = 'client'
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'user_id' => $userId
    ]);
}

function countUnreadChatMessages(): int
{
    if (!chatTableExists()) {
        return 0;
    }

    $query = "
        SELECT COUNT(*)
        FROM chat_messages
        WHERE sender_role = 'client' AND is_read = 0
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return (int) $request->fetchColumn();
}

function getChatUserById(int $userId)
{
    $query = "
        SELECT id, nom, prenom, email, role
        FROM users
        WHERE id = :id
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $userId
    ]);

    $user = $request->fetch();

    if ($user) {
        return $user;
    }

    return [
        'id' => $userId,
        'nom' => 'Client',
        'prenom' => '',
        'email' => '',
        'role' => 'user'
    ];
}
