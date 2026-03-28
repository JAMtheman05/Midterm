<?php include BASE_PATH . '/view/header.php'; ?>
<section class="card">
    <h2>Database Error</h2>
    <p><?= htmlspecialchars($message ?? 'An unexpected database error occurred.') ?></p>
</section>
<?php include BASE_PATH . '/view/footer.php'; ?>
