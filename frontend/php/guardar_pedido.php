<?php
session_start();
include 'conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if ($data && isset($_SESSION['usuario_id'])) {
    $total = floatval($data['total']);
    $cliente = $_SESSION['usuario_nombre'];
    $id_usuario = $_SESSION['usuario_id'];
    $metodoPago = isset($data['metodoPago']) ? $data['metodoPago'] : 'Linea';
    
    // Preparamos los detalles
    $detalles = "";
    foreach($data['productos'] as $prod) {
        $detalles .= $prod['nombre'] . " (x1), ";
    }

    if ($metodoPago === 'Efectivo') {
        // PAGO EN EFECTIVO: No se cobra aún, queda como "Pendiente"
        $sql_pedido = "INSERT INTO pedidos (cliente_nombre, total, estado, detalles) VALUES ('$cliente', '$total', 'Pendiente de Pago', '$detalles')";
        $conexion->query($sql_pedido);
        echo json_encode(["success" => true]);
    } else {
        // PAGO EN LÍNEA: Verificamos saldo y cobramos
        $sql_user = "SELECT saldo, estrellas FROM usuarios WHERE id = $id_usuario";
        $res_user = $conexion->query($sql_user);
        $usuario = $res_user->fetch_assoc();
        $saldo_actual = floatval($usuario['saldo']);
        $estrellas_actuales = intval($usuario['estrellas']);

        if ($saldo_actual >= $total) {
            $nuevo_saldo = $saldo_actual - $total;
            $estrellas_ganadas = floor($total / 10);
            $nuevas_estrellas = $estrellas_actuales + $estrellas_ganadas;

            $conexion->query("UPDATE usuarios SET saldo = $nuevo_saldo, estrellas = $nuevas_estrellas WHERE id = $id_usuario");
            
            $sql_pedido = "INSERT INTO pedidos (cliente_nombre, total, estado, detalles) VALUES ('$cliente', '$total', 'Pagado', '$detalles')";
            
            if ($conexion->query($sql_pedido) === TRUE) {
                echo json_encode(["success" => true, "estrellas_ganadas" => $estrellas_ganadas]);
            } else {
                echo json_encode(["success" => false, "mensaje" => "Error en pedido"]);
            }
        } else {
            echo json_encode(["success" => false, "mensaje" => "Saldo insuficiente. Recarga tu monedero o paga en efectivo."]);
        }
    }
} else {
    echo json_encode(["success" => false, "mensaje" => "No hay datos o no está logueado"]);
}
?>