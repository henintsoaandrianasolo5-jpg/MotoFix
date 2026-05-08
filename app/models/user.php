<?php
// MODEL USER //

require_once ROOT . "/database/data-base.php";

function tableExists(string $tableName): bool
{
    static $cache = [];

    if (isset($cache[$tableName])) {
        return $cache[$tableName];
    }

    try {
        $request = Db()->prepare("SHOW TABLES LIKE :table_name");
        $request->execute([
            "table_name" => $tableName
        ]);
        $cache[$tableName] = (bool) $request->fetchColumn();
    } catch (Throwable $e) {
        $cache[$tableName] = false;
    }

    return $cache[$tableName];
}

function findUserByEmail(string $email)
{
    $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        "email" => $email
    ]);

    return $request->fetch();
}

function createUser($nom, $prenom, $email, $passwordHash): bool
{
    $query = "
        INSERT INTO users (
            nom,
            prenom,
            email,
            password_hash,
            avatar,
            role
        ) VALUES (
            :nom,
            :prenom,
            :email,
            :password_hash,
            :avatar,
            :role
        )
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "password_hash" => $passwordHash,
        "avatar" => null,
        "role" => "user"
    ]);
}

function adminGetAllUsers(): array
{
    $query = "SELECT * FROM users WHERE role = 'user' ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function adminCountUsers(): int
{
    $query = "SELECT COUNT(*) FROM users WHERE role = 'user'";
    $request = Db()->prepare($query);
    $request->execute();

    return (int) $request->fetchColumn();
}

function adminCountAdmins(): int
{
    $query = "SELECT COUNT(*) FROM users WHERE role = 'admin'";
    $request = Db()->prepare($query);
    $request->execute();

    return (int) $request->fetchColumn();
}

function adminCountClientsWithOrders(): int
{
    if (!tableExists("commandes")) {
        return 0;
    }

    $query = "SELECT COUNT(DISTINCT user_id) FROM commandes WHERE user_id IS NOT NULL";
    $request = Db()->prepare($query);
    $request->execute();

    return (int) $request->fetchColumn();
}

function adminGetUsersWithOrderStats(): array
{
    if (!tableExists("commandes")) {
        return adminGetAllUsers();
    }

    $query = "
        SELECT
            u.*,
            COUNT(c.id) AS total_commandes,
            COALESCE(SUM(c.total), 0) AS total_depense,
            MAX(c.created_at) AS derniere_commande
        FROM users u
        LEFT JOIN commandes c ON c.user_id = u.id
        WHERE u.role = 'user'
        GROUP BY u.id
        ORDER BY u.id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function adminGetClientById(int $id)
{
    $query = "
        SELECT
            u.*,
            COUNT(c.id) AS total_commandes,
            COALESCE(SUM(c.total), 0) AS total_depense,
            MAX(c.created_at) AS derniere_commande
        FROM users u
        LEFT JOIN commandes c ON c.user_id = u.id
        WHERE u.id = :id AND u.role = 'user'
        GROUP BY u.id
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    return $request->fetch();
}

function adminGetCommandesByClientId(int $id): array
{
    if (!tableExists("commandes")) {
        return [];
    }

    $query = "
        SELECT *
        FROM commandes
        WHERE user_id = :id
        ORDER BY id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    return $request->fetchAll() ?: [];
}

function adminUpdateClient(int $id, string $nom, string $prenom, string $email): bool
{
    $query = "
        UPDATE users
        SET nom = :nom,
            prenom = :prenom,
            email = :email
        WHERE id = :id AND role = 'user'
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email
    ]);
}

function adminDeleteClient(int $id): bool
{
    $query = "DELETE FROM users WHERE id = :id AND role = 'user'";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id
    ]);
}
