<?php
require 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Please enter a valid name, email, and password (min 6 characters).';
    } else {
        $avatarPath = null;
        if (!empty($_FILES['avatar']['name'])) {
            $file = $_FILES['avatar'];
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if ($file['size'] > 1048576) {
                $error = 'Profile image must be 1 MB or smaller.';
            } elseif (!isset($allowed[$mime])) {
                $error = 'Only JPG and PNG images are allowed.';
            } else {
                if (!is_dir('uploads')) mkdir('uploads', 0755, true);
                $avatarPath = 'uploads/' . uniqid('user_', true) . '.' . $allowed[$mime];
                move_uploaded_file($file['tmp_name'], $avatarPath);
            }
        }

        if ($error === '') {
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'This email is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, avatar) VALUES (?, ?, ?, "user", ?)');
                $stmt->execute([$name, $email, $hash, $avatarPath]);
                header('Location: login.php?registered=1');
                exit;
            }
        }
    }
}
require 'includes/header.php';
?>
<div class="card" style="max-width:480px; margin:0 auto;">
    <h2>Create Account</h2>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

        <label for="password">Password (min 6 chars)</label>
        <input type="password" id="password" name="password" required>

        <label for="avatar">Profile Photo (optional, JPG/PNG, max 1 MB)</label>
        <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png">

        <button type="submit" class="btn">Register</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>