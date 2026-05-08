<?php
// INDEX //

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/path.php';
require_once ROOT . '/config/template.php';
require_once ROOT . '/routes/web.php';
