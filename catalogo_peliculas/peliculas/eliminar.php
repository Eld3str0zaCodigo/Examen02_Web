<?php
require_once __DIR__ . '/../conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conexion->prepare('SELECT cartel FROM peliculas WHERE id_pelicula = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    if ($row && !empty($row['cartel']) && file_exists(__DIR__ . '/../imagenes/' . $row['cartel'])) {
        @unlink(__DIR__ . '/../imagenes/' . $row['cartel']);
    }
    $stmt = $conexion->prepare('DELETE FROM peliculas WHERE id_pelicula = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: listar.php');
exit;
?>
