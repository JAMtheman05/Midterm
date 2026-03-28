<?php
require_once BASE_PATH . '/model/makes_db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? 'list_makes';

if ($action === 'add_make') {
    $make_name = trim(filter_input(INPUT_POST, 'make_name'));
    if ($make_name !== '') {
        add_make($make_name);
    }
    header('Location: /zippyusedautos/admin/makes/');
    exit();
}

if ($action === 'delete_make') {
    $make_id = filter_input(INPUT_POST, 'make_id', FILTER_VALIDATE_INT);
    if ($make_id) {
        try {
            delete_make($make_id);
        } catch (PDOException $e) {
            $error_message = 'You cannot delete a make that is currently assigned to a vehicle.';
        }
    }
}

$items = get_makes();
$page_title = 'Manage Makes';
$list_title = 'Makes';
$item_key = 'make_id';
$item_label = 'make_name';
$form_action = 'add_make';
$delete_action = 'delete_make';
$label_text = 'Make Name';

include BASE_PATH . '/view/category_list.php';
