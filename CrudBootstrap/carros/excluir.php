<?php
require_once 'conexao.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conexao->prepare("SELECT Foto FROM carros WHERE Id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $carro = $resultado->fetch_assoc();

    $stmt = $conexao->prepare("DELETE FROM carros WHERE Id = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        if (!empty($carro['Foto']) && file_exists(IMAGES_DIR . $carro['Foto'])) {
            unlink(IMAGES_DIR . $carro['Foto']);
        }
        header("Location: mostrar.php?success=delete");
    } else {
        header("Location: mostrar.php?error=9");
    }
} else {
    header("Location: mostrar.php?error=10");
}
exit();
?>
