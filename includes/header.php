<?php require_once __DIR__ . '/auth.php';
$flash = get_flash(); ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> · <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/../public/assets/style.css') ?>">
</head>

<body>
    <header class="topbar"><a class="brand<?= logged_in() ? '' : ' brand-auth' ?>" href="<?= logged_in() ? 'dashboard.php' : 'index.php' ?>"><span
                class="brand-mark">P</span><span>PennyTrack</span></a><?php if (logged_in()): ?>
            <nav><a href="dashboard.php">Dashboard</a><a href="expense_form.php">Add expense</a><a href="expenses.php">My
                    Expenses</a><a href="logout.php" class="nav-logout">Log out</a></nav><?php else: ?>
            <nav><a href="login.php" class="nav-login">Login</a><a href="register.php"
                    class="btn primary nav-auth">Create an account</a></nav><?php endif; ?>
    </header>
    <main class="container"><?php if ($flash): ?>
            <div class="alert <?= e($flash[0]) ?>"><?= e($flash[1]) ?></div><?php endif; ?>