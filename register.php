<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('/account.php');
$pageTitle = 'Регистрация';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Заполните имя, укажите корректный email и пароль не короче 8 символов.';
    } else {
        try {
            $stmt = db()->prepare("INSERT INTO users (name,email,phone,password_hash,role) VALUES (?,?,?,?, 'user')");
            $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
            set_flash('success','Аккаунт создан. Теперь войдите в систему.');
            redirect('/login.php');
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'Пользователь с таким email уже зарегистрирован.' : 'Не удалось создать аккаунт. Проверьте подключение к базе данных.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="container"><div class="form-card"><div class="eyebrow">Присоединяйся к команде</div><h1 class="page-title">Регистрация</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="form-group"><label>Имя и фамилия</label><input class="form-control" name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></div>
<div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
<div class="form-group"><label>Телефон</label><input class="form-control" name="phone" maxlength="30" value="<?= e($_POST['phone'] ?? '') ?>"></div>
<div class="form-group"><label>Пароль (не менее 8 символов)</label><input class="form-control" type="password" name="password" required minlength="8"></div>
<button class="btn">Создать аккаунт</button></form><p class="small">Уже есть аккаунт? <a class="text-link" href="login.php">Войти</a></p></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
