<?php
include 'php/verificar_rol.php';
verificarRol(['admin', 'barista']); 

include 'php/conexion.php';

// Lógica para cambiar el estado o cobrar
if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id_pedido = $_GET['id'];
    $accion = $_GET['accion'];
    
    if ($accion == 'cobrar') {
        $conexion->query("UPDATE pedidos SET estado = 'Pagado' WHERE id = $id_pedido");
    } elseif ($accion == 'preparar') {
        $conexion->query("UPDATE pedidos SET estado = 'En preparación' WHERE id = $id_pedido");
    } elseif ($accion == 'listo') {
        // 1. Cambiamos el estado a Listo
        $conexion->query("UPDATE pedidos SET estado = 'Listo' WHERE id = $id_pedido");
        
        // 2. Obtenemos los detalles del pedido para descontar del inventario
        $res_pedido = $conexion->query("SELECT detalles FROM pedidos WHERE id = $id_pedido");
        if ($res_pedido->num_rows > 0) {
            $fila = $res_pedido->fetch_assoc();
            $detalles = $fila['detalles']; // Ej: "Capuchino (x1), Americano (x1), "
            
            // Separamos los productos por coma
            $productos_pedidos = explode(',', $detalles);
            
            foreach ($productos_pedidos as $item) {
                // Limpiamos el texto para obtener solo el nombre
                // Ej: "Capuchino (x1)" -> "Capuchino"
                $nombre_producto = trim(str_replace('(x1)', '', $item));
                
                if (!empty($nombre_producto)) {
                    // Buscamos el producto en la tabla y le restamos 1 al stock
                    $conexion->query("UPDATE productos SET stock = stock - 1 WHERE nombre = '$nombre_producto' AND stock > 0");
                }
            }
        }
    }
    
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Barista - Café Serrano</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .admin-container { padding: 40px; max-width: 1100px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3e2723; color: white; }
        .badge { padding: 5px 10px; border-radius: 15px; color: white; font-size: 12px; font-weight: bold; }
        .bg-pendiente { background-color: #e63946; }
        .bg-pagado { background-color: #d4a373; }
        .bg-preparacion { background-color: #f4a261; }
        .bg-listo { background-color: #2a9d8f; }
        .btn-accion { padding: 5px 10px; text-decoration: none; border-radius: 5px; color: white; font-size: 12px; display: inline-block; width: auto; font-weight: bold; }
        .btn-cobrar { background-color: #e63946; }
        .btn-preparar { background-color: #f4a261; }
        .btn-listo { background-color: #2a9d8f; }
    </style>
</head>
<body style="background-color: #f4f1ea;">
    <nav>
        <h1>☕ Café Serrano - Barista</h1>
        <ul>
            <?php if($_SESSION['usuario_rol'] == 'admin'): ?>
                <li><a href="admin_dashboard.php">📊 Dashboard Dueño</a></li>
            <?php endif; ?>
            <li><a href="index.php">Ver Página Pública</a></li>
            <li><a href="php/logout.php" style="color: #ff9999;">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <div class="admin-container">
        <h2>Comandas de Pedidos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Detalle</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM pedidos ORDER BY fecha DESC";
                $resultado = $conexion->query($sql);

                if ($resultado && $resultado->num_rows > 0) {
                    while($row = $resultado->fetch_assoc()) {
                        $estado = $row["estado"];
                        $badge_class = "bg-pagado";
                        if ($estado == "Pendiente de Pago") $badge_class = "bg-pendiente";
                        if ($estado == "En preparación") $badge_class = "bg-preparacion";
                        if ($estado == "Listo") $badge_class = "bg-listo";

                        echo "<tr>";
                        echo "<td>#" . $row["id"] . "</td>";
                        echo "<td>" . (isset($row["cliente_nombre"]) ? $row["cliente_nombre"] : "Cliente") . "</td>";
                        echo "<td>" . (isset($row["detalles"]) ? $row["detalles"] : "Ver en sistema") . "</td>";
                        echo "<td>$" . $row["total"] . "</td>";
                        echo "<td><span class='badge $badge_class'>" . $estado . "</span></td>";
                        
                        echo "<td>";
                        if ($estado == "Pendiente de Pago") {
                            echo "<a href='admin.php?accion=cobrar&id=" . $row["id"] . "' class='btn-accion btn-cobrar'>Cobrar (QR)</a>";
                        } elseif ($estado == "Pagado") {
                            echo "<a href='admin.php?accion=preparar&id=" . $row["id"] . "' class='btn-accion btn-preparar'>Preparar</a>";
                        } elseif ($estado == "En preparación") {
                            echo "<a href='admin.php?accion=listo&id=" . $row["id"] . "' class='btn-accion btn-listo'>Marcar Listo</a>";
                        } else {
                            echo "✔ Completado";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No hay pedidos registrados aún.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>