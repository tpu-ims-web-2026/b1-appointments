<?php
require 'config.php';
$stmt = $pdo->query('SELECT * FROM services ORDER BY id ASC LIMIT 3');
$featured = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <h1>Book Your Appointment in Seconds</h1>
    <p>Choose a service, pick a free time slot, and avoid double-booking automatically.</p>
    <a href="book.php" class="btn">Book Now</a>
</section>

<h2>Popular Services</h2>
<div class="card-grid" style="margin-top: 14px;">
    <?php foreach ($featured as $s): ?>
        <div class="card">
            <h3><?= e($s['name']) ?></h3>
            <p><?= e($s['description']) ?></p>
            <p style="margin-top:10px;"><strong><?= (int)$s['duration_min'] ?> min</strong> &mdash; <?= number_format((float)$s['price'], 2) ?> TL</p>
        </div>
    <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>