<?php
require_once __DIR__ . '/../includes/functions.php'; require_admin();
$pageTitle='Управление расписанием'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 if (($_POST['action']??'')==='delete') {
  $s=db()->prepare("DELETE FROM schedule WHERE id=?"); $s->execute([(int)$_POST['id']]); set_flash('success','Тренировка удалена.'); redirect('/admin/schedule.php');
 }
 $program=(int)($_POST['program_id']??0); $trainer=(int)($_POST['trainer_id']??0); $date=$_POST['training_date']??''; $start=$_POST['start_time']??''; $end=$_POST['end_time']??''; $capacity=max(1,(int)($_POST['capacity']??12));
 if (!$program||!$trainer||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||$start>=$end) $error='Проверьте заполнение формы и время занятия.';
 else { $s=db()->prepare("INSERT INTO schedule(program_id,trainer_id,training_date,start_time,end_time,capacity,status) VALUES(?,?,?,?,?,?,'active')"); $s->execute([$program,$trainer,$date,$start,$end,$capacity]); set_flash('success','Тренировка добавлена.'); redirect('/admin/schedule.php'); }
}
$programs=db()->query("SELECT * FROM programs")->fetchAll(); $trainers=db()->query("SELECT * FROM trainers")->fetchAll();
$rows=db()->query("SELECT s.*,p.name AS program_name,t.name AS trainer_name FROM schedule s JOIN programs p ON p.id=s.program_id JOIN trainers t ON t.id=s.trainer_id ORDER BY training_date DESC,start_time DESC LIMIT 100")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><h1 class="page-title">Управление расписанием</h1><a class="text-link" href="index.php">← В панель управления</a></div></section>
<section class="section"><div class="container">
<div class="form-card" style="max-width:none;margin:0 0 30px"><h3>Добавить тренировку</h3><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="grid two"><div class="form-group"><label>Направление</label><select class="form-control" name="program_id" required><?php foreach($programs as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Тренер</label><select class="form-control" name="trainer_id" required><?php foreach($trainers as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Дата</label><input class="form-control" type="date" name="training_date" required min="<?= date('Y-m-d') ?>"></div><div class="form-group"><label>Количество мест</label><input class="form-control" type="number" name="capacity" min="1" max="100" value="12" required></div>
<div class="form-group"><label>Начало</label><input class="form-control" type="time" name="start_time" required></div><div class="form-group"><label>Окончание</label><input class="form-control" type="time" name="end_time" required></div></div><button class="btn">Добавить в расписание</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Дата</th><th>Время</th><th>Направление</th><th>Тренер</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= format_date($r['training_date']) ?></td><td><?= e(substr($r['start_time'],0,5)) ?>–<?= e(substr($r['end_time'],0,5)) ?></td><td><?= e($r['program_name']) ?></td><td><?= e($r['trainer_name']) ?></td><td><form method="post" data-confirm="Удалить тренировку и связанные заявки?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-small btn-danger">Удалить</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
