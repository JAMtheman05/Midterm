<?php
require_once BASE_PATH . '/model/database.php';

function get_makes() {
    $db = get_db();
    $query = 'SELECT make_id, make_name FROM makes ORDER BY make_name';
    return $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

function add_make($make_name) {
    $db = get_db();
    $query = 'INSERT INTO makes (make_name) VALUES (:make_name)';
    $statement = $db->prepare($query);
    $statement->execute([':make_name' => $make_name]);
}

function delete_make($make_id) {
    $db = get_db();
    $query = 'DELETE FROM makes WHERE make_id = :make_id';
    $statement = $db->prepare($query);
    $statement->execute([':make_id' => $make_id]);
}
