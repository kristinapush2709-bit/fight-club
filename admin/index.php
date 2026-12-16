<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle='Администрирование';
$stats=[
'users'=>(int)db()->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
'trainings'=>(int)db()->query("SELECT COUNT(*) FROM schedule WHERE training_date>=CURDATE()")->fetchColumn(),
'bookings'=>(int)db()->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn(),
'trainers'=>(int)db()->query("SELECT COUNT(*) FROM trainers")->fetchColumn()
];
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="eyebrow">Панель управления</div><h1 class="page-title">Администрирование</h1><p class="muted">Управление основными данными клуба FIGHT CLUB.</p></div></section>
<section class="section"><div class="container">
<div class="dashboard-grid"><?php foreach(['users'=>'Пользователи','trainings'=>'Будущие тренировки','bookings'=>'Новые заявки','trainers'=>'Тренеры'] as $key=>$label): ?><div class="dash-box"><strong><?= $stats[$key] ?></strong><span><?= e($label) ?></span></div><?php endforeach; ?></div>
<div class="grid two">
<a class="card card-body" href="bookings.php"><h3>Заявки на тренировки</h3><p>Просмотр и изменение статусов заявок.</p></a>
<a class="card card-body" href="schedule.php"><h3>Расписание</h3><p>Добавление и удаление тренировок.</p></a>
<a class="card card-body" href="trainers.php"><h3>Тренеры</h3><p>Управление тренерским составом.</p></a>
<a class="card card-body" href="users.php"><h3>Пользователи</h3><p>Список зарегистрированных участников.</p></a>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
