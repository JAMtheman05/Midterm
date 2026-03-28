<?php $baseUrl = '/zippyusedautos'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Zippy Used Autos') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1><?= htmlspecialchars($page_title ?? 'Zippy Used Autos') ?></h1>
            <?php if (!empty($is_admin)): ?>
                <nav class="nav">
                    <a href="<?= $baseUrl ?>/admin/">Vehicles</a>
                    <a href="<?= $baseUrl ?>/admin/vehicles/add.php">Add Vehicle</a>
                    <a href="<?= $baseUrl ?>/admin/makes/">Makes</a>
                    <a href="<?= $baseUrl ?>/admin/types/">Types</a>
                    <a href="<?= $baseUrl ?>/admin/classes/">Classes</a>
                </nav>
            <?php endif; ?>
        </div>
    </header>
    <main class="container">
