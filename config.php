<?php
// 1. Configurações do Banco de Dados
$host = 'localhost';
$db   = 'dess';
$user = 'root';
$pass = ''; 

// charset utf8mb4 é o padrão mais completo para acentuação moderna
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    // Garante que a comunicação entre PHP e MySQL fale a mesma língua (utf8mb4)
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Erro na conexão: " . $e->getMessage());
}

// 2. Forçar o PHP a enviar o cabeçalho correto para o navegador
// Isso resolve 90% dos erros de acentuação em telas como "Corpo Docente"
header('Content-Type: text/html; charset=utf-8');

// 3. CONFIGURAÇÃO DE URL
$protocolo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https://" : "http://";
$url_base = $protocolo . $_SERVER['HTTP_HOST'] . '/';

if(!defined('INCLUDE_PATH')){
    define('INCLUDE_PATH', $url_base);
}
?>