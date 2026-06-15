<?php
/** @var string $view */
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Event Registration Portal</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<nav class="navbar">
    <strong>Mini Event Registration Portal</strong>
    <a href="/">Home</a>
    <a href="/events">Events</a>
    <a href="/events/create">Đăng ký mới</a>
    <a href="/dashboard">Dashboard</a>
    <?php if (!is_logged_in()): ?>
        <a href="/login">Login</a>
    <?php else: ?>
        <form method="post" action="/logout" class="inline-form">
            <button type="submit" class="link-button">Logout</button>
        </form>
    <?php endif; ?>
</nav>

<main class="container">
    <?php if ($success = flash_get('success')): ?>
        <div class="alert success"><?= h($success) ?></div>
    <?php endif; ?>

    <?php if ($error = flash_get('error')): ?>
        <div class="alert error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php require view_path($view); ?>
</main>
</body>
</html>
