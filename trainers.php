<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Тренеры';
$trainers = db()->query("SELECT t.*, p.name AS program_name FROM trainers t LEFT JOIN programs p ON p.id=t.program_id ORDER BY t.id")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="eyebrow">Опыт и поддержка</div><h1 class="page-title">Команда тренеров</h1><p class="muted">Наставники, которые помогут раскрыть потенциал.</p></div></section>
<section class="section"><div class="container grid">
<?php foreach ($trainers as $t): ?><article class="card"><div class="card-body"><span class="tag"><?= e($t['program_name'] ?? 'Тренер клуба') ?></span><h3><?= e($t['name']) ?></h3><p><?= e($t['bio']) ?></p><p class="small">Опыт: <?= (int)$t['experience'] ?> лет</p></div></article><?php endforeach; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
