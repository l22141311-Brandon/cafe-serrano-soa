<?php
header('Access-Control-Allow-Origin: *');
session_start();
include 'php/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['usuario_id'])) {
    $monto = isset($_POST['monto']) ? floatval($_POST['monto']) : 0;
    $metodo = isset($_POST['metodo']) ? $_POST['metodo'] : 'Tarjeta';
    $id_usuario = $_SESSION['usuario_id'];
    
    if ($monto > 0) {
        usleep(1500000); 
        $sql = "UPDATE usuarios SET saldo = saldo + $monto WHERE id = $id_usuario";
        
        if ($conexion->query($sql) === TRUE) {
            header("Location: http://localhost:8000/perfil.php?pago=exitoso&metodo=" . urlencode($metodo) . "&monto=" . $monto);
            exit();
        }
    }
}
header("Location: http://localhost:8000/perfil.php?pago=error");
exit();
?>