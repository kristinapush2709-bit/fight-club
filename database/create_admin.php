<?php
// Одноразовый скрипт создания администратора.
// После успешного запуска удалите этот файл с сервера.
require_once __DIR__ . '/../includes/functions.php';

$email = 'admin@fightclub.local';
$password = 'Admin123!';
$name = 'Администратор FIGHT CLUB';

$stmt = db()->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('Администратор уже существует. Удалите create_admin.php.');
}
$insert = db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
$insert->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
echo 'Администратор создан.<br>Email: ' . e($email) . '<br>Пароль: ' . e($password) . '<br><strong>Удалите файл database/create_admin.php после выполнения!</strong>';
