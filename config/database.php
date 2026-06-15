<?php
declare(strict_types=1);

date_default_timezone_set('America/Fortaleza');


$host = getenv('DB_HOST') ?: 'sql312.infinityfree.com';
$db   = getenv('DB_NAME') ?: 'if0_41620435_ksa_scrubs';
$user = getenv('DB_USER') ?: 'if0_41620435';
$pass = getenv('DB_PASS') ?: 'SamyLai0123';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true,
        ]
    );

   $pdo->exec("SET time_zone = '-03:00'");
} catch (PDOException $e) {
    die('Erro de conexão com o banco: ' . $e->getMessage());
}


