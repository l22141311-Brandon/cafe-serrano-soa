<?php
// Leemos las variables de entorno (si no existen, usamos los valores por defecto de XAMPP)
$host = getenv('DB_HOST') ?: "localhost";
$user = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASSWORD') ?: "";
$db = getenv('DB_NAME') ?: "cafe_serrano";

$conexion = new mysqli($host, $user, $password, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>