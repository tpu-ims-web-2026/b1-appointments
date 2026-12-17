<?php
require 'config.php';
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die('Access denied. Admins only.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_id'], $_POST['status'])) {
        $allowed = ['pending', 'confirmed', 'cancelled'];
        if (in_array($_POST['status'], $allowed, true)) {
            $upd = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
            $upd->execute([$_POST['status'], (int)$_POST['update_id']]);
        }
    } elseif (isset($_POST['delete_id'])) {
        $del = $pdo->prepare('DELETE FROM appointments WHERE id = ?');
        $del->execute([(int)$_POST['delete_id']]);
    }
}

$stmt = $pdo->query(
    'SELECT a.*, u.name AS user_name, u.email AS user_email, s.name AS service_name
     FROM appointments a
     JOIN users u ON u.id = a.user_id
     JOIN services s ON s.id = a.service_id
     ORDER BY a.appointment_date DESC, a.appointment_time DESC'
);
$all = $stmt->fetchAll();
require 'includes/header.php';
?>
<div class="card">
    <h2>Admin Panel &mdash; All Appointments</h2>
    <table>
        <thead>
            <tr><th>User</th><th>Service</th><th>Date</th><th>Time</th><th>Notes</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach ($all as $a): ?>
                <tr>
                    <td><?= e($a['user_name']) ?><br><small><?= e($a['user_email']) ?></small></td>
                    <td><?= e($a['service_name']) ?></td>
                    <td><?= e($a['appointment_date']) ?></td>
                    <td><?= e(substr($a['appointment_time'], 0, 5)) ?></td>
                    <td><?= e($a['notes']) ?></td>
                    <td>
                        <form method="POST" style="display:flex; gap:6px; align-items:center;">
                            <input type="hidden" name="update_id" value="<?= (int)$a['id'] ?>">
                            <select name="status" style="width:auto; padding:4px;">
                                <?php foreach (['pending','confirmed','cancelled'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $a['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn" style="margin-top:0; padding:4px 8px;">Save</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="delete_id" value="<?= (int)$a['id'] ?>">
                            <button type="submit" class="btn btn-danger" style="margin-top:0; padding:4px 8px;">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require 'includes/footer.php'; ?>