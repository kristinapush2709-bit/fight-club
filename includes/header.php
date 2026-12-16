<?php
$ogTitle = $ogTitle ?? ($pageTitle ?? 'FIGHT CLUB — клуб единоборств');
$ogDescription = $ogDescription ?? ($pageDescription ?? 'Бокс, ММА, кикбоксинг, муай-тай. Онлайн-запись на пробное занятие за 30 секунд.');
$ogImage = $ogImage ?? (BASE_URL . '/assets/img/og-default.jpg');
$ogUrl = $ogUrl ?? (BASE_URL . ($_SERVER['REQUEST_URI'] ?? '/'));
$ogType = $ogType ?? 'website';
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'FIGHT CLUB') ?></title>

  <!-- Open Graph -->
  <meta property="og:title" content="<?= e($ogTitle) ?>">
  <meta property="og:description" content="<?= e($ogDescription) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:url" content="<?= e($ogUrl) ?>">
  <meta property="og:type" content="<?= e($ogType) ?>">
  <meta property="og:site_name" content="FIGHT CLUB">
  <meta property="og:locale" content="ru_RU">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($ogTitle) ?>">
  <meta name="twitter:description" content="<?= e($ogDescription) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  ...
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
