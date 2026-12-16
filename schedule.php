<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Расписание';
$sql = "SELECT s.*, p.name AS program_name, t.name AS trainer_name
        FROM schedule s JOIN programs p ON p.id=s.program_id
        JOIN trainers t ON t.id=s.trainer_id
        WHERE s.training_date >= CURDATE() AND s.status='active'
        ORDER BY s.training_date, s.start_time";
$items = db()->query($sql)->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="eyebrow">Планируй тренировки</div><h1 class="page-title">Расписание клуба</h1><p class="muted">Выбери занятие и отправь заявку. Запись будет доступна после входа в аккаунт.</p></div></section>
<section class="section"><div class="container">
<?php if (!$items): ?><div class="empty">На ближайшее время расписание ещё не опубликовано.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Дата</th><th>Время</th><th>Направление</th><th>Тренер</th><th>Места</th><th></th></tr></thead><tbody>
<?php foreach ($items as $item): ?><tr><td><?= format_date($item['training_date']) ?></td><td><?= e(substr($item['start_time'],0,5)) ?>–<?= e(substr($item['end_time'],0,5)) ?></td><td><?= e($item['program_name']) ?></td><td><?= e($item['trainer_name']) ?></td><td><?= (int)$item['capacity'] ?></td><td><?php if (is_logged_in()): ?><form method="post" action="book.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="schedule_id" value="<?= (int)$item['id'] ?>"><button class="btn btn-small">Записаться</button></form><?php else: ?><a class="text-link" href="login.php">Войти для записи</a><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
