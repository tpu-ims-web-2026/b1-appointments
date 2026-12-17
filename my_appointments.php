<?php
require 'config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del = $pdo->prepare('DELETE FROM appointments WHERE id = ? AND user_id = ?');
    $del->execute([(int)$_POST['delete_id'], $_SESSION['user_id']]);
}

$stmt = $pdo->prepare(
    'SELECT a.*, s.name AS service_name, s.price
     FROM appointments a
     JOIN services s ON s.id = a.service_id
     WHERE a.user_id = ?
     ORDER BY a.appointment_date DESC, a.appointment_time DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();
require 'includes/header.php';
?>
<div class="card">
    <h2>My Appointments</h2>
    <?php if (empty($appointments)): ?>
        <p style="margin-top:10px;">You have no appointments yet. <a href="book.php">Book one now</a>.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Service</th><th>Date</th><th>Time</th><th>Notes</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?= e($a['service_name']) ?></td>
                        <td><?= e($a['appointment_date']) ?></td>
                        <td><?= e(substr($a['appointment_time'], 0, 5)) ?></td>
                        <td><?= e($a['notes']) ?></td>
                        <td><span class="badge badge-<?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this appointment?');">
                                <input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>">
                                <button type="submit" class="btn btn-danger" style="margin-top:0; padding:4px 10px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>