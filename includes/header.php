<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= BASE_URL ?>/index.php"><span>FIGHT</span> CLUB<span class="brand-dot">.</span></a>
  <button class="menu-toggle" aria-label="Открыть меню" onclick="document.querySelector('.nav').classList.toggle('open')">☰</button>
  <nav class="nav">
    <a href="<?= BASE_URL ?>/index.php">Главная</a>
    <a href="<?= BASE_URL ?>/programs.php">Направления</a>
    <a href="<?= BASE_URL ?>/schedule.php">Расписание</a>
    <a href="<?= BASE_URL ?>/trainers.php">Тренеры</a>
    <?php if (is_admin()): ?>
      <a href="<?= BASE_URL ?>/admin/index.php">Администрирование</a>
    <?php elseif (is_logged_in()): ?>
      <a href="<?= BASE_URL ?>/account.php">Кабинет</a>
    <?php endif; ?>
    <?php if (is_logged_in()): ?>
      <a class="nav-cta" href="<?= BASE_URL ?>/logout.php">Выйти</a>
    <?php else: ?>
      <a class="nav-cta" href="<?= BASE_URL ?>/login.php">Войти</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if ($flash): ?>
  <div class="container"><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div>
<?php endif; ?>
