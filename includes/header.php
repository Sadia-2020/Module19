<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="<?= e(BASE_URL) ?>/index.php"><?= e(APP_NAME) ?></a>
            <div class="nav-links">
                <a href="<?= e(BASE_URL) ?>/index.php">Home</a>
                <?php if (is_logged_in()): ?>
                    <a href="<?= e(BASE_URL) ?>/dashboard.php">Dashboard</a>
                    <a href="<?= e(BASE_URL) ?>/blog_create.php">Create Blog</a>
                    <a href="<?= e(BASE_URL) ?>/logout.php">Logout</a>
                <?php else: ?>
                    <a href="<?= e(BASE_URL) ?>/register.php">Register</a>
                    <a href="<?= e(BASE_URL) ?>/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
