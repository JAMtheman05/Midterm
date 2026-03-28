<?php include BASE_PATH . '/view/header.php'; ?>
<section class="card">
    <form method="get" class="filters">
        <div class="field-group">
            <label for="sort">Sort By</label>
            <select name="sort" id="sort">
                <option value="price" <?= ($sort ?? 'price') === 'price' ? 'selected' : '' ?>>Price (High to Low)</option>
                <option value="year" <?= ($sort ?? 'price') === 'year' ? 'selected' : '' ?>>Year (Newest First)</option>
            </select>
        </div>

        <div class="field-group">
            <label for="filter_by">Filter Category</label>
            <select name="filter_by" id="filter_by" onchange="this.form.submit()">
                <option value="">None</option>
                <option value="make" <?= ($filter_by ?? '') === 'make' ? 'selected' : '' ?>>Make</option>
                <option value="type" <?= ($filter_by ?? '') === 'type' ? 'selected' : '' ?>>Type</option>
                <option value="class" <?= ($filter_by ?? '') === 'class' ? 'selected' : '' ?>>Class</option>
            </select>
        </div>

        <?php if (($filter_by ?? '') === 'make'): ?>
            <div class="field-group">
                <label for="filter_id">Choose Make</label>
                <select name="filter_id" id="filter_id">
                    <option value="">All Makes</option>
                    <?php foreach ($makes as $make): ?>
                        <option value="<?= $make['make_id'] ?>" <?= ((int)($filter_id ?? 0) === (int)$make['make_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($make['make_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php elseif (($filter_by ?? '') === 'type'): ?>
            <div class="field-group">
                <label for="filter_id">Choose Type</label>
                <select name="filter_id" id="filter_id">
                    <option value="">All Types</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= $type['type_id'] ?>" <?= ((int)($filter_id ?? 0) === (int)$type['type_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($type['type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php elseif (($filter_by ?? '') === 'class'): ?>
            <div class="field-group">
                <label for="filter_id">Choose Class</label>
                <select name="filter_id" id="filter_id">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class['class_id'] ?>" <?= ((int)($filter_id ?? 0) === (int)$class['class_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($class['class_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="button-row">
            <button type="submit">Apply</button>
            <a class="button button-secondary" href="<?= !empty($is_admin) ? '/zippyusedautos/admin/' : '/zippyusedautos/' ?>">Reset</a>
        </div>
    </form>
</section>

<section class="card">
    <?php if (count($vehicles) === 0): ?>
        <p>No vehicles found.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Make</th>
                        <th>Model</th>
                        <th>Type</th>
                        <th>Class</th>
                        <th>Price</th>
                        <?php if (!empty($is_admin)): ?>
                            <th>Delete</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <tr>
                            <td><?= htmlspecialchars($vehicle['year']) ?></td>
                            <td><?= htmlspecialchars($vehicle['make_name']) ?></td>
                            <td><?= htmlspecialchars($vehicle['model']) ?></td>
                            <td><?= htmlspecialchars($vehicle['type_name']) ?></td>
                            <td><?= htmlspecialchars($vehicle['class_name']) ?></td>
                            <td>$<?= number_format($vehicle['price'], 2) ?></td>
                            <?php if (!empty($is_admin)): ?>
                                <td>
                                    <form method="post" action="/zippyusedautos/admin/" onsubmit="return confirm('Delete this vehicle?');">
                                        <input type="hidden" name="action" value="delete_vehicle">
                                        <input type="hidden" name="vehicle_id" value="<?= $vehicle['vehicle_id'] ?>">
                                        <button type="submit" class="danger">Delete</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php include BASE_PATH . '/view/footer.php'; ?>
