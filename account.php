<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'Личный кабинет';
$stmt = db()->prepare("SELECT b.id,b.status,b.created_at,s.training_date,s.start_time,s.end_time,p.name AS program_name,t.name AS trainer_name
 FROM bookings b JOIN schedule s ON s.id=b.schedule_id JOIN programs p ON p.id=s.program_id
 JOIN trainers t ON t.id=s.trainer_id WHERE b.user_id=? ORDER BY s.training_date DESC,s.start_time DESC");
$stmt->execute([current_user()['id']]); $bookings=$stmt->fetchAll();
$labels=['pending'=>'На рассмотрении','confirmed'=>'Подтверждена','cancelled'=>'Отменена'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="eyebrow">Личный кабинет</div><h1 class="page-title">Привет, <?= e(current_user()['name']) ?>!</h1><p class="muted">Здесь отображаются твои записи на тренировки.</p></div></section>
<section class="section"><div class="container"><div class="section-head"><h2>Мои тренировки</h2><a class="btn" href="schedule.php">Записаться</a></div>
<?php if (!$bookings): ?><div class="empty">У тебя пока нет записей. Выбери тренировку в расписании.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Дата</th><th>Время</th><th>Направление</th><th>Тренер</th><th>Статус</th></tr></thead><tbody>
<?php foreach($bookings as $b): ?><tr><td><?= format_date($b['training_date']) ?></td><td><?= e(substr($b['start_time'],0,5)) ?></td><td><?= e($b['program_name']) ?></td><td><?= e($b['trainer_name']) ?></td><td><?= e($labels[$b['status']] ?? $b['status']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
