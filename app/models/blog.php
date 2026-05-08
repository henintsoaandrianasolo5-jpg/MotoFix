<?php
// MODEL BLOG //

require_once ROOT . '/database/data-base.php';

function blogTableExists(): bool
{
    return tableExists('blog_articles');
}

function getBlogArticlesPublies(): array
{
    if (!blogTableExists()) {
        return [];
    }

    $query = "
        SELECT *
        FROM blog_articles
        WHERE statut = 'publie'
        ORDER BY id DESC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function getBlogArticlePublieById(int $id)
{
    if (!blogTableExists()) {
        return null;
    }

    $query = "
        SELECT *
        FROM blog_articles
        WHERE id = :id AND statut = 'publie'
        LIMIT 1
    ";

    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    return $request->fetch();
}

function adminGetBlogArticles(): array
{
    if (!blogTableExists()) {
        return [];
    }

    $query = "SELECT * FROM blog_articles ORDER BY id DESC";
    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll() ?: [];
}

function adminGetBlogArticleById(int $id)
{
    if (!blogTableExists()) {
        return null;
    }

    $query = "SELECT * FROM blog_articles WHERE id = :id LIMIT 1";
    $request = Db()->prepare($query);
    $request->execute([
        'id' => $id
    ]);

    return $request->fetch();
}

function adminCreateBlogArticle(array $data): bool
{
    if (!blogTableExists()) {
        return false;
    }

    $query = "
        INSERT INTO blog_articles (
            titre,
            categorie,
            resume,
            contenu,
            image,
            statut
        ) VALUES (
            :titre,
            :categorie,
            :resume,
            :contenu,
            :image,
            :statut
        )
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'titre' => $data['titre'],
        'categorie' => $data['categorie'],
        'resume' => $data['resume'],
        'contenu' => $data['contenu'],
        'image' => $data['image'],
        'statut' => $data['statut']
    ]);
}

function adminUpdateBlogArticle(int $id, array $data): bool
{
    if (!blogTableExists()) {
        return false;
    }

    $query = "
        UPDATE blog_articles
        SET titre = :titre,
            categorie = :categorie,
            resume = :resume,
            contenu = :contenu,
            image = :image,
            statut = :statut
        WHERE id = :id
    ";

    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id,
        'titre' => $data['titre'],
        'categorie' => $data['categorie'],
        'resume' => $data['resume'],
        'contenu' => $data['contenu'],
        'image' => $data['image'],
        'statut' => $data['statut']
    ]);
}

function adminDeleteBlogArticle(int $id): bool
{
    if (!blogTableExists()) {
        return false;
    }

    $query = "DELETE FROM blog_articles WHERE id = :id";
    $request = Db()->prepare($query);

    return $request->execute([
        'id' => $id
    ]);
}


function getBlogCategories(): array
{
    if (!blogTableExists()) {
        return [];
    }

    if (tableExists('categories')) {
        $check = Db()->prepare("SHOW COLUMNS FROM categories LIKE 'type'");
        $check->execute();

        if ($check->fetch()) {
            $query = "
                SELECT nom
                FROM categories
                WHERE type = 'blog'
                ORDER BY nom ASC
            ";

            $request = Db()->prepare($query);
            $request->execute();

            $categories = $request->fetchAll(PDO::FETCH_COLUMN) ?: [];

            if (!empty($categories)) {
                return $categories;
            }
        }
    }

    $query = "
        SELECT DISTINCT categorie
        FROM blog_articles
        WHERE categorie IS NOT NULL AND categorie != ''
        ORDER BY categorie ASC
    ";

    $request = Db()->prepare($query);
    $request->execute();

    return $request->fetchAll(PDO::FETCH_COLUMN) ?: [];
}

function getBlogArticlesFiltres(string $categorie, string $recherche): array
{
    if (!blogTableExists()) {
        return [];
    }

    $query = "
        SELECT *
        FROM blog_articles
        WHERE statut = 'publie'
    ";

    $params = [];

    if ($categorie !== '') {
        if (strtolower($categorie) === 'atelier') {
            $query .= " AND (LOWER(categorie) = LOWER(:categorie) OR categorie IS NULL OR categorie = '')";
        } else {
            $query .= " AND LOWER(categorie) = LOWER(:categorie)";
        }
        $params['categorie'] = $categorie;
    }

    if ($recherche !== '') {
        $query .= " AND (
            LOWER(titre) LIKE LOWER(:recherche)
            OR LOWER(categorie) LIKE LOWER(:recherche)
            OR LOWER(resume) LIKE LOWER(:recherche)
            OR LOWER(contenu) LIKE LOWER(:recherche)
        )";
        $params['recherche'] = '%' . $recherche . '%';
    }

    $query .= " ORDER BY id DESC";

    $request = Db()->prepare($query);
    $request->execute($params);

    return $request->fetchAll() ?: [];
}

function adminGetBlogCategories(): array
{
    return getBlogCategories();
}
