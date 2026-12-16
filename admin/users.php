<?php
require_once __DIR__ . '/../includes/functions.php'; require_admin();
$pageTitle='Пользователи';
$rows=db()->query("SELECT id,name,email,phone,created_at FROM users WHERE role='user' ORDER BY created_at DESC")->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><h1 class="page-title">Пользователи</h1><a class="text-link" href="index.php">← В панель управления</a></div></section>
<section class="section"><div class="container"><?php if(!$rows): ?><div class="empty">Зарегистрированных пользователей пока нет.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Имя</th><th>Email</th><th>Телефон</th><th>Дата регистрации</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= format_date($r['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
