<?php
$flash = take_flash();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(isset($pageTitle) ? $pageTitle : 'Atelier') ?> | Thread &amp; Form</title>
    <link rel="stylesheet" href="assets/css/app.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php?route=dashboard">
        <span class="brand-mark" aria-hidden="true">T</span>
        <span>Thread <span class="brand-amp">&amp;</span> Form<small>TAILORING STUDIO</small></span>
    </a>
    <?php if ($user): ?>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">Menu</button>
        <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
            <a href="index.php?route=dashboard">Overview</a>
            <a href="index.php?route=orders">Orders</a>
            <a href="index.php?route=customers">Customers</a>
            <a href="index.php?route=tailors">Tailors</a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="index.php?route=users">Team</a>
            <?php endif; ?>
            <span class="nav-user"><?= e($user['username']) ?></span>
            <form method="post" action="index.php?route=logout" class="logout-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="nav-logout" type="submit">Sign out</button>
            </form>
        </nav>
    <?php endif; ?>
</header>
<main class="page-shell">
    <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>
    <?php require $viewFile; ?>
</main>
<footer class="site-footer">
    <span>Thoughtfully made, beautifully fitted.</span>
    <span>Thread &amp; Form <span aria-hidden="true">·</span> Order management</span>
</footer>
</body>
</html>
