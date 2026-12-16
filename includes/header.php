<?php
$pageTitle = $pageTitle ?? APP_NAME;
$flash = getFlash();
$cartCount = array_sum($_SESSION['cart'] ?? []);
$currentPath = parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH) ?: '';
$catalogPath = parse_url(url('index.php'), PHP_URL_PATH) ?: '';
$isCatalogPage = rtrim($currentPath, '/') === rtrim($catalogPath, '/');
$catalogHref = $isCatalogPage ? '#catalog' : url('index.php#catalog');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e5eddf">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/style.css?v=5.19')) ?>">
    <script src="<?= e(url('assets/app.js?v=5.19')) ?>" defer></script>
</head>
<body class="botanical-theme">
<div class="nook-atmosphere" aria-hidden="true">
    <div class="nook-atmosphere__glow nook-atmosphere__glow--upper" data-parallax="0.035"></div>
    <div class="nook-atmosphere__glow nook-atmosphere__glow--middle" data-parallax="0.075"></div>
    <div class="nook-atmosphere__glow nook-atmosphere__glow--lower" data-parallax="0.045"></div>
    <div class="nook-atmosphere__sprig nook-atmosphere__sprig--left" data-parallax="0.12"></div>
    <div class="nook-atmosphere__sprig nook-atmosphere__sprig--right" data-parallax="0.18"></div>
    <div class="nook-atmosphere__sprig nook-atmosphere__sprig--lower" data-parallax="0.09"></div>
</div>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="Nook — главная">
            <span class="brand-mark">⌂</span><span class="brand-copy">nook<small>smart home</small></span>
        </a>
        <nav class="main-nav" aria-label="Основная навигация">
            <a href="<?= e($catalogHref) ?>">Каталог</a>
            <?php if (isAdmin()): ?><a href="<?= e(url('admin/index.php')) ?>">Админ-панель</a><?php endif; ?>
            <?php if (isLoggedIn()): ?>
                <span class="nav-user">Привет, <?= e($_SESSION['user']['name']) ?></span>
                <a href="<?= e(url('change_password.php')) ?>">Пароль</a>
                <a href="<?= e(url('logout.php')) ?>">Выйти</a>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Войти</a>
                <a href="<?= e(url('register.php')) ?>" class="nav-register">Регистрация</a>
            <?php endif; ?>
            <a class="cart-link" id="cartLink" href="<?= e(url('cart.php')) ?>" aria-label="Корзина, товаров: <?= (int)$cartCount ?>">
                <span class="cart-icon-wrap"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></span>
                <span>Корзина</span><span class="cart-count" id="cartCount" aria-live="polite"><?= (int)$cartCount ?></span>
            </a>
        </nav>
    </div>
</header>
<main class="container main-content">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
