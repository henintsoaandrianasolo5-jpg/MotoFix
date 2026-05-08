<?php
// MODEL RDV //

require_once ROOT . '/database/data-base.php';
require_once ROOT . '/app/models/user.php';

function createRdvTableIfNotExists(): bool
{
    $query = "
        CREATE TABLE IF NOT EXISTS rendez_vous (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            nom VARCHAR(100) NOT NULL,
            prenom VARCHAR(100) NOT NULL,
            telephone VARCHAR(50) NOT NULL,
            email VARCHAR(150) NULL,
            marque VARCHAR(100) NOT NULL,
            modele VARCHAR(100) NULL,
            service VARCHAR(150) NOT NULL,
            urgence VARCHAR(50) DEFAULT 'standard',
            date_souhaitee DATE NOT NULL,
            heure_souhaitee TIME NOT NULL,
            probleme TEXT NULL,
            statut VARCHAR(50) DEFAULT 'en_attente',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ";

    try {
        return Db()->exec($query) !== false;
    } catch (Throwable $e) {
        return false;
    }
}

function rdvUserExists($userId): bool
{
    if (empty($userId)) {
        return false;
    }

    try {
        $query = "SELECT id FROM users WHERE id = :id LIMIT 1";
        $request = Db()->prepare($query);
        $request->execute([
            'id' => $userId
        ]);

        return (bool) $request->fetch();
    } catch (Throwable $e) {
        return false;
    }
}

function createRdv(array $data)
{
    if (!tableExists('rendez_vous')) {
        createRdvTableIfNotExists();
    }

    if (!tableExists('rendez_vous')) {
        return false;
    }

    $userId = $data['user_id'] ?? null;

    if (!rdvUserExists($userId)) {
        $userId = null;
    }

    $query = "
        INSERT INTO rendez_vous (
            user_id,
            nom,
            prenom,
            telephone,
            email,
            marque,
            modele,
            service,
            urgence,
            date_souhaitee,
            heure_souhaitee,
            probleme,
            statut
        ) VALUES (
            :user_id,
            :nom,
            :prenom,
            :telephone,
            :email,
            :marque,
            :modele,
            :service,
            :urgence,
            :date_souhaitee,
            :heure_souhaitee,
            :probleme,
            :statut
        )
    ";

    try {
        $request = Db()->prepare($query);

        return $request->execute([
            'user_id' => $userId,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'telephone' => $data['telephone'],
            'email' => $data['email'],
            'marque' => $data['marque'],
            'modele' => $data['modele'],
            'service' => $data['service'],
            'urgence' => $data['urgence'],
            'date_souhaitee' => $data['date_souhaitee'],
            'heure_souhaitee' => $data['heure_souhaitee'],
            'probleme' => $data['probleme'],
            'statut' => $data['statut'],
        ]);
    } catch (Throwable $e) {
        return false;
    }
}

function getRdvByUserId(int $userId): array
{
    if (!tableExists('rendez_vous')) {
        return [];
    }

    $query = "
        SELECT *
        FROM rendez_vous
        WHERE user_id = :user_id
        ORDER BY id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'user_id' => $userId
    ]);

    return $request->fetchAll() ?: [];
}

function getAllRdv(): array
{
    if (!tableExists('rendez_vous')) {
        return [];
    }

    $query = "SELECT * FROM rendez_vous ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function countRdv(): int
{
    if (!tableExists('rendez_vous')) {
        return 0;
    }

    $query = "SELECT COUNT(*) FROM rendez_vous";
    $request = Db()->prepare($query);
    $request->execute();

    return (int) $request->fetchColumn();
}

function countRdvByStatut(string $statut): int
{
    if (!tableExists('rendez_vous')) {
        return 0;
    }

    $query = "SELECT COUNT(*) FROM rendez_vous WHERE statut = :statut";
    $request = Db()->prepare($query);
    $request->execute(['statut' => $statut]);

    return (int) $request->fetchColumn();
}

function getRdvStatutLabel(?string $statut): string
{
    $labels = [
        'en_attente' => 'En attente',
        'confirme' => 'Confirmé',
        'termine' => 'Terminé',
        'annule' => 'Annulé',
    ];

    return $labels[$statut] ?? 'Inconnu';
}

function getRdvUrgenceLabel(?string $urgence): string
{
    $labels = [
        '' => 'Standard',
        'standard' => 'Standard',
        'rapide' => 'Rapide',
        'urgent' => 'Urgent',
    ];

    return $labels[$urgence] ?? 'Standard';
}

function getRdvById(int $id)
{
    if (!tableExists('rendez_vous')) {
        return null;
    }

    $query = "SELECT * FROM rendez_vous WHERE id = :id LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    return $request->fetch();
}

function updateRdvStatut(int $id, string $statut): bool
{
    if (!tableExists('rendez_vous')) {
        return false;
    }

    $query = "UPDATE rendez_vous SET statut = :statut WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'statut' => $statut
    ]);
}

function deleteRdv(int $id): bool
{
    if (!tableExists('rendez_vous')) {
        return false;
    }

    $query = "DELETE FROM rendez_vous WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id
    ]);
}
