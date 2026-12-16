<?php
declare(strict_types=1);

define('APP_NAME', 'FIGHT CLUB');
define('BASE_URL', ''); // Для домена в корне сайта укажите пустую строку: ''.
define('DB_HOST', 'MySQL-8.0');
define('DB_NAME', 'fight_club');
define('DB_USER', 'root');
define('DB_PASS', '');

date_default_timezone_set('Europe/Moscow');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
