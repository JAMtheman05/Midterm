<?php
require_once BASE_PATH . '/model/vehicle_db.php';
require_once BASE_PATH . '/model/makes_db.php';
require_once BASE_PATH . '/model/types_db.php';
require_once BASE_PATH . '/model/classes_db.php';

$sort = filter_input(INPUT_GET, 'sort') ?? 'price';
$filter_by = filter_input(INPUT_GET, 'filter_by');
$filter_id = filter_input(INPUT_GET, 'filter_id', FILTER_VALIDATE_INT);

$vehicles = get_vehicles($sort, $filter_by, $filter_id);
$makes = get_makes();
$types = get_types();
$classes = get_classes();

$page_title = 'Zippy Used Autos';
$is_admin = false;

include BASE_PATH . '/view/vehicle_list.php';
