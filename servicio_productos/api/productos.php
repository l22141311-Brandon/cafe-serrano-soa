<?php
// api/productos.php - SERVICIO DE PRODUCTOS
header('Content-Type: application/json'); // Le decimos al navegador que devolveremos JSON
header('Access-Control-Allow-Origin: *'); // Permitimos que otros servicios lo consulten

include '../php/conexion.php';

// Solo devolvemos productos activos y con stock
$sql = "SELECT id, nombre, descripcion, precio, imagen, stock, categoria FROM productos WHERE activo = 1 AND stock > 0";
$resultado = $conexion->query($sql);

$productos = array();

if ($resultado && $resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        // Validamos la imagen
        $row['imagen'] = !empty($row['imagen']) ? $row['imagen'] : 'img/productos/default.jpg';
        $productos[] = $row;
    }
}

// Devolvemos la lista de productos en formato JSON
echo json_encode($productos);
?>