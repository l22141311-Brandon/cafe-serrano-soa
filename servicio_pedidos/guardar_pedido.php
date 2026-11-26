<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

include 'php/conexion.php';

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $total = floatval($data['total']);
    $cliente = isset($data['cliente']) ? $data['cliente'] : 'Cliente Invitado';
    $metodoPago = isset($data['metodoPago']) ? $data['metodoPago'] : 'Linea';
    
    $detalles = "";
    foreach($data['productos'] as $prod) {
        $detalles .= $prod['nombre'] . " (x1), ";
    }

    if ($metodoPago === 'Efectivo') {
        $sql_pedido = "INSERT INTO pedidos (cliente_nombre, total, estado, detalles) VALUES ('$cliente', '$total', 'Pendiente de Pago', '$detalles')";
        if ($conexion->query($sql_pedido) === TRUE) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "mensaje" => "Error BD: " . $conexion->error]);
        }
    } else {
        $sql_user = "SELECT id, saldo, estrellas FROM usuarios WHERE nombre = '$cliente'";
        $res_user = $conexion->query($sql_user);
        
        if ($res_user && $res_user->num_rows > 0) {
            $usuario = $res_user->fetch_assoc();
            $id_usuario = $usuario['id'];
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
                    echo json_encode(["success" => false, "mensaje" => "Error al guardar pedido."]);
                }
            } else {
                echo json_encode(["success" => false, "mensaje" => "Saldo insuficiente. Tienes $" . $saldo_actual . " y necesitas $" . $total]);
            }
        } else {
            echo json_encode(["success" => false, "mensaje" => "No se encontró el usuario en la base de datos."]);
        }
    }
} else {
    echo json_encode(["success" => false, "mensaje" => "No se recibieron datos."]);
}
?>