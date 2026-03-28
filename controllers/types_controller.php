<?php
require_once BASE_PATH . '/model/types_db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? 'list_types';

if ($action === 'add_type') {
    $type_name = trim(filter_input(INPUT_POST, 'type_name'));
    if ($type_name !== '') {
        add_type($type_name);
    }
    header('Location: /zippyusedautos/admin/types/');
    exit();
}

if ($action === 'delete_type') {
    $type_id = filter_input(INPUT_POST, 'type_id', FILTER_VALIDATE_INT);
    if ($type_id) {
        try {
            delete_type($type_id);
        } catch (PDOException $e) {
            $error_message = 'You cannot delete a type that is currently assigned to a vehicle.';
        }
    }
}

$items = get_types();
$page_title = 'Manage Types';
$list_title = 'Types';
$item_key = 'type_id';
$item_label = 'type_name';
$form_action = 'add_type';
$delete_action = 'delete_type';
$label_text = 'Type Name';

include BASE_PATH . '/view/category_list.php';
