<?php
require_once __DIR__ . '/../conexion.php';
$nombre = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    if ($nombre !== '') {
        $stmt = $conexion->prepare('INSERT INTO generos (nombre) VALUES (?)');
        $stmt->bind_param('s', $nombre);
        $stmt->execute();
        $stmt->close();
        header('Location: listar.php');
        exit;
    }
}
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/generos_form.php';
include __DIR__ . '/../templates/footer.php';
?>
