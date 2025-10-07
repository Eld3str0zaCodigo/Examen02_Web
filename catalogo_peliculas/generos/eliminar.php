<?php
require_once __DIR__ . '/../conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conexion->prepare('DELETE FROM generos WHERE id_genero = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: listar.php');
exit;
?>
