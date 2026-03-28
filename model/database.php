<?php
require_once BASE_PATH . '/config.php';

function get_db() {
    static $db = null;

    if ($db === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
        try {
            $db = new PDO($dsn, DB_USER, DB_PASS);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $message = $e->getMessage();
            $page_title = 'Database Error';
            $is_admin = false;
            include BASE_PATH . '/view/error.php';
            exit();
        }
    }

    return $db;
}
