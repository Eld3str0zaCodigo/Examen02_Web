<?php
require_once __DIR__ . '/../conexion.php';
$sql = 'SELECT p.*, g.nombre AS genero FROM peliculas p JOIN generos g ON p.id_genero = g.id_genero ORDER BY p.titulo';
$res = $conexion->query($sql);
$peliculas = $res->fetch_all(MYSQLI_ASSOC);
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/peliculas_listar.php';
include __DIR__ . '/../templates/footer.php';
?>
