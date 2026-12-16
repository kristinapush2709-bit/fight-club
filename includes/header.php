<?php
require_once __DIR__ . '/functions.php';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'FIGHT CLUB') ?></title>

  <!-- Шрифты без блокировки рендера -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Inter:wght@400;600&display=swap"
        media="print" onload="this.media='all'">
  <noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Inter:wght@400;600&display=swap">
  </noscript>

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