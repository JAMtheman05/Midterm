<?php include BASE_PATH . '/view/header.php'; ?>
<section class="card">
    <?php if (!empty($error_message)): ?>
        <p class="error"><?= htmlspecialchars($error_message) ?></p>
    <?php endif; ?>

    <form method="post" class="stacked-form">
        <input type="hidden" name="action" value="add_vehicle">

        <label for="year">Year</label>
        <input type="number" name="year" id="year" min="1900" max="2099" required>

        <label for="model">Model</label>
        <input type="text" name="model" id="model" required>

        <label for="price">Price</label>
        <input type="number" name="price" id="price" min="0" step="0.01" required>

        <label for="make_id">Make</label>
        <select name="make_id" id="make_id" required>
            <option value="">Choose a make</option>
            <?php foreach ($makes as $make): ?>
                <option value="<?= $make['make_id'] ?>"><?= htmlspecialchars($make['make_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="type_id">Type</label>
        <select name="type_id" id="type_id" required>
            <option value="">Choose a type</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= $type['type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="class_id">Class</label>
        <select name="class_id" id="class_id" required>
            <option value="">Choose a class</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?= $class['class_id'] ?>"><?= htmlspecialchars($class['class_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Add Vehicle</button>
    </form>
</section>
<?php include BASE_PATH . '/view/footer.php'; ?>
