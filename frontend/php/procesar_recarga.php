<?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['usuario_id'])) {
    $monto = isset($_POST['monto']) ? floatval($_POST['monto']) : 0;
    $metodo = isset($_POST['metodo']) ? $_POST['metodo'] : 'Tarjeta';
    $id_usuario = $_SESSION['usuario_id'];
    
    if ($monto > 0) {
        // Simulamos la espera del banco (1.5 segundos)
        usleep(1500000); 

        // Actualizamos el saldo en la base de datos
        $sql = "UPDATE usuarios SET saldo = saldo + $monto WHERE id = $id_usuario";
        
        if ($conexion->query($sql) === TRUE) {
            header("Location: ../perfil.php?pago=exitoso&metodo=" . urlencode($metodo) . "&monto=" . $monto);
            exit();
        }
    }
}
header("Location: ../perfil.php?pago=error");
exit();
?>