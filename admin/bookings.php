<?php
require_once __DIR__ . '/../includes/functions.php'; require_admin();
$pageTitle='Заявки';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $id=(int)($_POST['id']??0); $status=$_POST['status']??'';
 if (in_array($status,['pending','confirmed','cancelled'],true)) {
  $s=db()->prepare("UPDATE bookings SET status=? WHERE id=?"); $s->execute([$status,$id]);
  set_flash('success','Статус заявки обновлён.');
 } else set_flash('error','Недопустимый статус.');
 redirect('/admin/bookings.php');
}
$rows=db()->query("SELECT b.id,b.status,b.created_at,u.name AS user_name,u.email,s.training_date,s.start_time,p.name AS program_name
 FROM bookings b JOIN users u ON u.id=b.user_id JOIN schedule s ON s.id=b.schedule_id JOIN programs p ON p.id=s.program_id ORDER BY b.created_at DESC")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><h1 class="page-title">Заявки на тренировки</h1><a class="text-link" href="index.php">← В панель управления</a></div></section>
<section class="section"><div class="container"><?php if(!$rows): ?><div class="empty">Заявок пока нет.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Участник</th><th>Тренировка</th><th>Дата</th><th>Статус</th><th>Действие</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['user_name']) ?><br><span class="small"><?= e($r['email']) ?></span></td><td><?= e($r['program_name']) ?></td><td><?= format_date($r['training_date']) ?>, <?= e(substr($r['start_time'],0,5)) ?></td><td><?= e($r['status']) ?></td><td><form method="post" class="actions"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><select class="form-control" name="status"><option value="pending" <?= $r['status']==='pending'?'selected':'' ?>>На рассмотрении</option><option value="confirmed" <?= $r['status']==='confirmed'?'selected':'' ?>>Подтвердить</option><option value="cancelled" <?= $r['status']==='cancelled'?'selected':'' ?>>Отменить</option></select><button class="btn btn-small">Сохранить</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
