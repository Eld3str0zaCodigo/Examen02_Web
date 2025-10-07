<?php
require_once __DIR__ . '/../conexion.php';
$generos_stmt = $conexion->prepare('SELECT id_genero,nombre FROM generos ORDER BY nombre');
$generos_stmt->execute();
$generos_res = $generos_stmt->get_result();
$generos = $generos_res->fetch_all(MYSQLI_ASSOC);
$generos_stmt->close();
$titulo = '';
$sinopsis = '';
$anio = date('Y');
$id_genero = '';
$cartel_actual = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $sinopsis = trim($_POST['sinopsis']);
    $anio = (int)$_POST['anio'];
    $id_genero = (int)$_POST['id_genero'];
    $nombreArchivo = '';
    if (!empty($_FILES['cartel']['name'])) {
        $tmp = $_FILES['cartel']['tmp_name'];
        $name = basename($_FILES['cartel']['name']);
        $safe = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', $name);
        $nombreArchivo = time() . '_' . $safe;
        move_uploaded_file($tmp, __DIR__ . '/../imagenes/' . $nombreArchivo);
    }
    $stmt = $conexion->prepare('INSERT INTO peliculas (titulo,sinopsis,cartel,anio,id_genero) VALUES (?,?,?,?,?)');
    $stmt->bind_param('sssii', $titulo, $sinopsis, $nombreArchivo, $anio, $id_genero);
    $stmt->execute();
    $stmt->close();
    header('Location: listar.php');
    exit;
}
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/peliculas_form.php';
include __DIR__ . '/../templates/footer.php';
?>
