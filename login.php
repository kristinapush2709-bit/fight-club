<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/account.php');
$pageTitle = 'Вход';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT id,name,email,password_hash,role FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && password_verify($password,$user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        set_flash('success','Вы успешно вошли в систему.');
        redirect($user['role']==='admin' ? '/admin/index.php' : '/account.php');
    } else $error = 'Неверный email или пароль.';
}
require __DIR__ . '/includes/header.php';
?>
<div class="container"><div class="form-card"><div class="eyebrow">Рады видеть снова</div><h1 class="page-title">Вход</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" required></div>
<div class="form-group"><label>Пароль</label><input class="form-control" type="password" name="password" required></div>
<button class="btn">Войти</button></form><p class="small">Нет аккаунта? <a class="text-link" href="register.php">Зарегистрироваться</a></p></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
