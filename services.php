<?php
require 'config.php';
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE name LIKE ? OR description LIKE ? ORDER BY name ASC');
    $like = "%$q%";
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query('SELECT * FROM services ORDER BY name ASC');
}
$services = $stmt->fetchAll();
require 'includes/header.php';
?>
<div class="card">
    <h2>Available Services</h2>
    <form method="GET" action="services.php" style="display:flex; gap:10px; margin-top:12px;">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search services...">
        <button type="submit" class="btn" style="margin-top:0;">Search</button>
    </form>
</div>

<div class="card-grid">
    <?php if (empty($services)): ?>
        <div class="card"><p>No services matched your search.</p></div>
    <?php else: ?>
        <?php foreach ($services as $s): ?>
            <div class="card">
                <h3><?= e($s['name']) ?></h3>
                <p><?= e($s['description']) ?></p>
                <p style="margin:10px 0;"><strong><?= (int)$s['duration_min'] ?> min</strong> &mdash; <?= number_format((float)$s['price'], 2) ?> TL</p>
                <a href="book.php?service_id=<?= (int)$s['id'] ?>" class="btn">Select</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>