<?php
require_once __DIR__ . '/../conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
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
if ($id) {
    $stmt = $conexion->prepare('SELECT * FROM peliculas WHERE id_pelicula = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    if ($row) {
        $titulo = $row['titulo'];
        $sinopsis = $row['sinopsis'];
        $anio = $row['anio'];
        $id_genero = $row['id_genero'];
        $cartel_actual = $row['cartel'];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $sinopsis = trim($_POST['sinopsis']);
    $anio = (int)$_POST['anio'];
    $id_genero = (int)$_POST['id_genero'];
    $nombreArchivo = $cartel_actual;
    if (!empty($_FILES['cartel']['name'])) {
        $tmp = $_FILES['cartel']['tmp_name'];
        $name = basename($_FILES['cartel']['name']);
        $safe = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', $name);
        $nombreArchivo = time() . '_' . $safe;
        move_uploaded_file($tmp, __DIR__ . '/../imagenes/' . $nombreArchivo);
        if (!empty($cartel_actual) && file_exists(__DIR__ . '/../imagenes/' . $cartel_actual)) {
            @unlink(__DIR__ . '/../imagenes/' . $cartel_actual);
        }
    }
    $stmt = $conexion->prepare('UPDATE peliculas SET titulo = ?, sinopsis = ?, cartel = ?, anio = ?, id_genero = ? WHERE id_pelicula = ?');
    $stmt->bind_param('sssiii', $titulo, $sinopsis, $nombreArchivo, $anio, $id_genero, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: listar.php');
    exit;
}
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/peliculas_form.php';
include __DIR__ . '/../templates/footer.php';
?>
