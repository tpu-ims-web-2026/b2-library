<?php
// config.php : the ONLY file that knows where the database is
date_default_timezone_set('Europe/Istanbul');

$local = ($_SERVER['SERVER_NAME'] ?? '') === 'localhost';

$host = $local ? 'localhost' : 'sql203.infinityfree.com';  // MySQL host name
$name = $local ? 'library'   : 'if0_43722848_libary';      // database name
$user = $local ? 'root'      : 'if0_43722848';             // MySQL username
$pass = $local ? ''          : '***';                      // the real password only on the host

$pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
