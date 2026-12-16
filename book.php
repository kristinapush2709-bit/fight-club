<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/schedule.php');
verify_csrf();
$scheduleId = filter_input(INPUT_POST,'schedule_id',FILTER_VALIDATE_INT);
if (!$scheduleId) { set_flash('error','Некорректная тренировка.'); redirect('/schedule.php'); }
try {
    $pdo = db();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id,capacity FROM schedule WHERE id=? AND status='active' AND training_date>=CURDATE() FOR UPDATE");
    $stmt->execute([$scheduleId]); $training = $stmt->fetch();
    if (!$training) throw new RuntimeException('Тренировка недоступна для записи.');
    $count = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE schedule_id=? AND status IN ('pending','confirmed')");
    $count->execute([$scheduleId]);
    if ((int)$count->fetchColumn() >= (int)$training['capacity']) throw new RuntimeException('Свободных мест на эту тренировку не осталось.');
    $exists = $pdo->prepare("SELECT id FROM bookings WHERE schedule_id=? AND user_id=? AND status IN ('pending','confirmed')");
    $exists->execute([$scheduleId,current_user()['id']]);
    if ($exists->fetch()) throw new RuntimeException('Вы уже записаны на эту тренировку.');
    $insert = $pdo->prepare("INSERT INTO bookings (schedule_id,user_id,status) VALUES (?,?,'pending')");
    $insert->execute([$scheduleId,current_user()['id']]);
    $pdo->commit();
    set_flash('success','Заявка отправлена. Её статус доступен в личном кабинете.');
} catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    set_flash('error',$e instanceof RuntimeException ? $e->getMessage() : 'Не удалось оформить запись.');
}
redirect('/account.php');
