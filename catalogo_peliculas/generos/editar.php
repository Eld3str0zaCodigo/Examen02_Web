<?php
require_once __DIR__ . '/../conexion.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$nombre = '';
if ($id) {
    $stmt = $conexion->prepare('SELECT nombre FROM generos WHERE id_genero = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    if ($row) $nombre = $row['nombre'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $stmt = $conexion->prepare('UPDATE generos SET nombre = ? WHERE id_genero = ?');
    $stmt->bind_param('si', $nombre, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: listar.php');
    exit;
}
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/generos_form.php';
include __DIR__ . '/../templates/footer.php';
?>
