<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SlotFlow - Appointment Booking</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">SlotFlow</a>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="book.php">Book</a>
                <a href="my_appointments.php">My Appointments</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-outline">Logout (<?= e($_SESSION['user_name']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">