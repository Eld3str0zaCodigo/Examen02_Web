<?php
$host = "hopper.proxy.rlwy.net";
$user = "root";
$password = "JtpLZEtkUNThGPukNAHioECloHjJFaLf";
$dbname = "railway";
$port = 15362;

$conexion = new mysqli($host, $user, $password, $dbname, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

echo "✅ Conexión exitosa a la base de datos.";
?>
