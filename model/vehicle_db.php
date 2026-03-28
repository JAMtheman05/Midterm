<?php
require_once BASE_PATH . '/model/database.php';

function get_valid_sort($sort) {
    return $sort === 'year' ? 'year' : 'price';
}

function get_vehicles($sort = 'price', $filter_by = null, $filter_id = null) {
    $db = get_db();
    $sort = get_valid_sort($sort);

    $order_by = $sort === 'year'
        ? 'v.year DESC, v.price DESC'
        : 'v.price DESC, v.year DESC';

    $sql = '
        SELECT 
            v.vehicle_id,
            v.year,
            v.model,
            v.price,
            m.make_name,
            t.type_name,
            c.class_name,
            v.make_id,
            v.type_id,
            v.class_id
        FROM vehicles v
        JOIN makes m ON v.make_id = m.make_id
        JOIN types t ON v.type_id = t.type_id
        JOIN classes c ON v.class_id = c.class_id
    ';

    $allowed_filters = [
        'make' => 'v.make_id',
        'type' => 'v.type_id',
        'class' => 'v.class_id'
    ];

    $params = [];

    if ($filter_by && $filter_id && array_key_exists($filter_by, $allowed_filters)) {
        $sql .= ' WHERE ' . $allowed_filters[$filter_by] . ' = :filter_id ';
        $params[':filter_id'] = (int) $filter_id;
    }

    $sql .= ' ORDER BY ' . $order_by;

    $statement = $db->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function add_vehicle($year, $model, $price, $type_id, $class_id, $make_id) {
    $db = get_db();
    $query = '
        INSERT INTO vehicles (year, model, price, type_id, class_id, make_id)
        VALUES (:year, :model, :price, :type_id, :class_id, :make_id)
    ';
    $statement = $db->prepare($query);
    $statement->execute([
        ':year' => $year,
        ':model' => $model,
        ':price' => $price,
        ':type_id' => $type_id,
        ':class_id' => $class_id,
        ':make_id' => $make_id
    ]);
}

function delete_vehicle($vehicle_id) {
    $db = get_db();
    $query = 'DELETE FROM vehicles WHERE vehicle_id = :vehicle_id';
    $statement = $db->prepare($query);
    $statement->execute([':vehicle_id' => $vehicle_id]);
}
