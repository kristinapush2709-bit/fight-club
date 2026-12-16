<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

verify_csrf();

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$consent = isset($_POST['consent']) && $_POST['consent'] === '1';

$errors = [];

if ($name === '' || mb_strlen($name) > 120) {
    $errors[] = 'Укажите имя (до 120 символов).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Укажите корректный e-mail.';
}
if (!$consent) {
    $errors[] = 'Необходимо согласие на обработку персональных данных.';
}

if ($errors) {
    set_flash('error', implode(' ', $errors));
    redirect('/index.php#subscribe');
}

try {
    $stmt = db()->prepare("SELECT id, status FROM subscribers WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $existing = $stmt->fetch();

    if ($existing) {
        if ($existing['status'] === 'confirmed') {
            set_flash('info', 'Этот e-mail уже подписан на рассылку.');
        } else {
            set_flash('info', 'Подписка уже ожидает подтверждения. Проверьте почту.');
        }
        redirect('/index.php#subscribe');
    }

    $token = bin2hex(random_bytes(32));
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    $stmt = db()->prepare("
        INSERT INTO subscribers (name, email, status, confirm_token, consent, ip, created_at)
        VALUES (?, ?, 'pending', ?, 1, ?, NOW())
    ");
    $stmt->execute([$name, $email, $token, $ip]);

    // Здесь отправка письма-подтверждения (double opt-in)
    // send_confirmation_email($email, $name, $token);

    set_flash('success', 'Проверьте почту: мы отправили письмо для подтверждения подписки.');
    redirect('/index.php#subscribe');

} catch (PDOException $e) {
    set_flash('error', 'Не удалось оформить подписку. Попробуйте позже.');
    redirect('/index.php#subscribe');
}