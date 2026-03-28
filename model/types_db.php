<?php
require_once BASE_PATH . '/model/database.php';

function get_types() {
    $db = get_db();
    $query = 'SELECT type_id, type_name FROM types ORDER BY type_name';
    return $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

function add_type($type_name) {
    $db = get_db();
    $query = 'INSERT INTO types (type_name) VALUES (:type_name)';
    $statement = $db->prepare($query);
    $statement->execute([':type_name' => $type_name]);
}

function delete_type($type_id) {
    $db = get_db();
    $query = 'DELETE FROM types WHERE type_id = :type_id';
    $statement = $db->prepare($query);
    $statement->execute([':type_id' => $type_id]);
}
