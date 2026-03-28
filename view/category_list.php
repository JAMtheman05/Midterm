<?php include BASE_PATH . '/view/header.php'; ?>
<section class="card">
    <?php if (!empty($error_message)): ?>
        <p class="error"><?= htmlspecialchars($error_message) ?></p>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th><?= htmlspecialchars($list_title) ?></th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item[$item_label]) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="<?= htmlspecialchars($delete_action) ?>">
                                <input type="hidden" name="<?= htmlspecialchars($item_key) ?>" value="<?= $item[$item_key] ?>">
                                <button type="submit" class="danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card">
    <h2>Add <?= htmlspecialchars(rtrim($list_title, 's')) ?></h2>
    <form method="post" class="stacked-form">
        <input type="hidden" name="action" value="<?= htmlspecialchars($form_action) ?>">
        <?php $input_name = strtolower(explode(' ', $label_text)[0]) . '_name'; ?>
        <label for="name_input"><?= htmlspecialchars($label_text) ?></label>
        <input type="text" name="<?= $input_name ?>" id="name_input" required>
        <button type="submit">Add</button>
    </form>
</section>
<?php include BASE_PATH . '/view/footer.php'; ?>
