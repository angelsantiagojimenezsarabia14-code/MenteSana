<?php
$host = 'sql111.infinityfree.com';
$db   = 'if0_43581071_mentesana';
$user = 'if0_43581071';
$pass = '9tTwAIxYnoD9';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log("Error de conexión BD: " . $e->getMessage());
    die("Error interno del servidor al conectar con la base de datos. Intenta más tarde.");
}
?>