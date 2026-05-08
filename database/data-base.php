<?php
// DATA BASE //

function Db()
{
    $conn = null;

    try {
        $conn = new PDO(
            'mysql:host=127.0.0.1;dbname=MotoFix;charset=utf8mb4',
            'root',
            ''
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $conn = null;
    }

    return $conn;
}
