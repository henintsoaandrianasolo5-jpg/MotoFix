<?php
// MODEL AVIS //

require_once ROOT . '/database/data-base.php';
require_once ROOT . '/app/models/user.php';

function avisTableExists(): bool
{
    return tableExists('avis');
}

function getAvisValides(): array
{
    if (!avisTableExists()) {
        return [];
    }

    $query = "
        SELECT a.*, u.nom, u.prenom
        FROM avis a
        INNER JOIN users u ON u.id = a.user_id
        WHERE a.statut = 'valide'
        ORDER BY a.id DESC
        LIMIT 6
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function getAvisByUser(int $userId): array
{
    if (!avisTableExists()) {
        return [];
    }

    $query = "
        SELECT *
        FROM avis
        WHERE user_id = :user_id
        ORDER BY id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'user_id' => $userId
    ]);

    return $request->fetchAll() ?: [];
}

function createAvis(int $userId, int $note, string $message): bool
{
    if (!avisTableExists()) {
        return false;
    }

    $query = "
        INSERT INTO avis (
            user_id,
            note,
            message,
            statut
        ) VALUES (
            :user_id,
            :note,
            :message,
            :statut
        )
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'user_id' => $userId,
        'note' => $note,
        'message' => $message,
        'statut' => 'en_attente'
    ]);
}

function adminGetAllAvis(): array
{
    if (!avisTableExists()) {
        return [];
    }

    $query = "
        SELECT a.*, u.nom, u.prenom, u.email
        FROM avis a
        INNER JOIN users u ON u.id = a.user_id
        ORDER BY a.id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function adminUpdateAvisStatut(int $id, string $statut): bool
{
    if (!avisTableExists()) {
        return false;
    }

    $query = "UPDATE avis SET statut = :statut WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'statut' => $statut
    ]);
}

function adminDeleteAvis(int $id): bool
{
    if (!avisTableExists()) {
        return false;
    }

    $query = "DELETE FROM avis WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id
    ]);
}
