<?php
require_once BASE_PATH . '/model/vehicle_db.php';
require_once BASE_PATH . '/model/makes_db.php';
require_once BASE_PATH . '/model/types_db.php';
require_once BASE_PATH . '/model/classes_db.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? 'list_vehicles';

if ($action === 'delete_vehicle') {
    $vehicle_id = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);
    if ($vehicle_id) {
        delete_vehicle($vehicle_id);
    }
    header('Location: /zippyusedautos/admin/');
    exit();
}

$sort = filter_input(INPUT_GET, 'sort') ?? 'price';
$filter_by = filter_input(INPUT_GET, 'filter_by');
$filter_id = filter_input(INPUT_GET, 'filter_id', FILTER_VALIDATE_INT);

$vehicles = get_vehicles($sort, $filter_by, $filter_id);
$makes = get_makes();
$types = get_types();
$classes = get_classes();

$page_title = 'Admin Vehicle List';
$is_admin = true;

include BASE_PATH . '/view/vehicle_list.php';
