<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root"; 
$pass = "";
$banco = "tabela_carros";

define('IMAGES_DIR', __DIR__ . '/imagens/');
define('IMAGES_URL', 'imagens/');

try {
    $conexao = new mysqli($host, $user, $pass, $banco);
    $conexao->set_charset("utf8");
} catch (Exception $e) {
    die("Erro de conexão: " . $e->getMessage());
}

if (!file_exists(IMAGES_DIR)) {
    if (!mkdir(IMAGES_DIR, 0755, true)) {
        die("Falha ao criar pasta de imagens");
    }
}
?>