<?php
require 'config.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$services = $pdo->query('SELECT * FROM services ORDER BY name ASC')->fetchAll();
$selectedService = (int)($_GET['service_id'] ?? 0);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = (int)($_POST['service_id'] ?? 0);
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($service_id <= 0 || $date === '' || $time === '') {
        $error = 'Please fill in service, date, and time.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Cannot book an appointment in the past.';
    } else {
        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE service_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'"
        );
        $check->execute([$service_id, $date, $time . ':00']);
        if ($check->fetchColumn() > 0) {
            $error = 'This time slot is already booked for the selected service. Please choose another time.';
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO appointments (user_id, service_id, appointment_date, appointment_time, notes, status)
                 VALUES (?, ?, ?, ?, ?, "pending")'
            );
            $ins->execute([$_SESSION['user_id'], $service_id, $date, $time . ':00', $notes]);
            $success = 'Appointment booked successfully!';
        }
    }
}
require 'includes/header.php';
?>
<div class="card" style="max-width:560px; margin:0 auto;">
    <h2>Book an Appointment</h2>
    <div id="client-error" class="alert alert-error" style="display:none;"></div>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

    <form id="book-form" method="POST">
        <label for="service_id">Service</label>
        <select id="service_id" name="service_id" required>
            <option value="">-- Choose a service --</option>
            <?php foreach ($services as $s): ?>
                <option value="<?= (int)$s['id'] ?>" <?= $selectedService === (int)$s['id'] ? 'selected' : '' ?>>
                    <?= e($s['name']) ?> (<?= (int)$s['duration_min'] ?> min - <?= number_format((float)$s['price'], 2) ?> TL)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="appointment_date">Date</label>
        <input type="date" id="appointment_date" name="appointment_date" required value="<?= e($_POST['appointment_date'] ?? date('Y-m-d')) ?>">

        <label for="appointment_time">Time</label>
        <select id="appointment_time" name="appointment_time" required>
            <?php foreach (['09:00','10:00','11:00','13:00','14:00','15:00','16:00','17:00'] as $slot): ?>
                <option value="<?= $slot ?>"><?= $slot ?></option>
            <?php endforeach; ?>
        </select>

        <label for="notes">Notes (optional)</label>
        <textarea id="notes" name="notes" rows="3" maxlength="500"><?= e($_POST['notes'] ?? '') ?></textarea>
        <small id="char-count" style="color:#6b7280;">0 / 500 characters</small>

        <button type="submit" class="btn">Confirm Booking</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>