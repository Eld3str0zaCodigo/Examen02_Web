<?php
require_once __DIR__ . '/../conexion.php';
$stmt = $conexion->prepare('SELECT id_genero,nombre FROM generos ORDER BY nombre');
$stmt->execute();
$result = $stmt->get_result();
$generos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/generos_listar.php';
include __DIR__ . '/../templates/footer.php';
?>
