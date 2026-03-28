<?php
require_once BASE_PATH . '/model/classes_db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? 'list_classes';

if ($action === 'add_class') {
    $class_name = trim(filter_input(INPUT_POST, 'class_name'));
    if ($class_name !== '') {
        add_class($class_name);
    }
    header('Location: /zippyusedautos/admin/classes/');
    exit();
}

if ($action === 'delete_class') {
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);
    if ($class_id) {
        try {
            delete_class($class_id);
        } catch (PDOException $e) {
            $error_message = 'You cannot delete a class that is currently assigned to a vehicle.';
        }
    }
}

$items = get_classes();
$page_title = 'Manage Classes';
$list_title = 'Classes';
$item_key = 'class_id';
$item_label = 'class_name';
$form_action = 'add_class';
$delete_action = 'delete_class';
$label_text = 'Class Name';

include BASE_PATH . '/view/category_list.php';
