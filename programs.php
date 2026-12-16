<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Направления';
$programs = db()->query("SELECT * FROM programs ORDER BY id")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="eyebrow">Выбери свой стиль</div><h1 class="page-title">Направления тренировок</h1><p class="muted">Четыре дисциплины — одна цель: стать лучше.</p></div></section>
<section class="section"><div class="container grid two">
<?php foreach ($programs as $p): ?><article class="card"><div class="card-body"><span class="tag">Направление</span><h3><?= e($p['name']) ?></h3><p><?= e($p['description']) ?></p><p class="small">Продолжительность занятия: <?= (int)$p['duration'] ?> минут</p><a class="text-link" href="schedule.php">Посмотреть расписание →</a></div></article><?php endforeach; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
