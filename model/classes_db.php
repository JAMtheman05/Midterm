<?php
require_once BASE_PATH . '/model/database.php';

function get_classes() {
    $db = get_db();
    $query = 'SELECT class_id, class_name FROM classes ORDER BY class_name';
    return $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

function add_class($class_name) {
    $db = get_db();
    $query = 'INSERT INTO classes (class_name) VALUES (:class_name)';
    $statement = $db->prepare($query);
    $statement->execute([':class_name' => $class_name]);
}

function delete_class($class_id) {
    $db = get_db();
    $query = 'DELETE FROM classes WHERE class_id = :class_id';
    $statement = $db->prepare($query);
    $statement->execute([':class_id' => $class_id]);
}
