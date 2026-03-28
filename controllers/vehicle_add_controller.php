<?php
require_once BASE_PATH . '/model/vehicle_db.php';
require_once BASE_PATH . '/model/makes_db.php';
require_once BASE_PATH . '/model/types_db.php';
require_once BASE_PATH . '/model/classes_db.php';

$action = filter_input(INPUT_POST, 'action') ?? 'show_form';

if ($action === 'add_vehicle') {
    $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT);
    $model = trim(filter_input(INPUT_POST, 'model'));
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $make_id = filter_input(INPUT_POST, 'make_id', FILTER_VALIDATE_INT);
    $type_id = filter_input(INPUT_POST, 'type_id', FILTER_VALIDATE_INT);
    $class_id = filter_input(INPUT_POST, 'class_id', FILTER_VALIDATE_INT);

    if ($year && $model !== '' && $price !== false && $make_id && $type_id && $class_id) {
        add_vehicle($year, $model, $price, $type_id, $class_id, $make_id);
        header('Location: /zippyusedautos/admin/');
        exit();
    }

    $error_message = 'Please fill in every field with a valid value.';
}

$makes = get_makes();
$types = get_types();
$classes = get_classes();
$page_title = 'Add Vehicle';
$is_admin = true;

include BASE_PATH . '/view/vehicle_form.php';
