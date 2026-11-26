<?php
include 'php/verificar_rol.php';
verificarRol(['admin']); 

include 'php/conexion.php';

// 1. Lógica para AGREGAR un producto
if (isset($_POST['agregar_producto'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $stock = intval($_POST['stock']);
    $ruta_imagen = 'img/productos/default.jpg';
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombre_temporal = $_FILES['imagen']['tmp_name'];
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $nuevo_nombre = uniqid('prod_') . '.' . $extension;
        $ruta_destino = 'img/productos/' . $nuevo_nombre;
        if (move_uploaded_file($nombre_temporal, $ruta_destino)) {
            $ruta_imagen = $ruta_destino;
        }
    }

    $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen, stock, activo) VALUES ('$nombre', '$descripcion', '$precio', '$categoria', '$ruta_imagen', $stock, 1)";
    $conexion->query($sql);
    header("Location: admin_productos.php?msg=agregado");
    exit();
}

// 2. Lógica para EDITAR un producto
if (isset($_POST['editar_producto'])) {
    $id_prod = $_POST['id_producto_editar'];
    $nombre = $_POST['nombre_edit'];
    $descripcion = $_POST['descripcion_edit'];
    $precio = $_POST['precio_edit'];
    $stock = intval($_POST['stock_edit']);
    
    if (isset($_FILES['imagen_edit']) && $_FILES['imagen_edit']['error'] === UPLOAD_ERR_OK) {
        $nombre_temporal = $_FILES['imagen_edit']['tmp_name'];
        $extension = strtolower(pathinfo($_FILES['imagen_edit']['name'], PATHINFO_EXTENSION));
        $nuevo_nombre = uniqid('prod_') . '.' . $extension;
        $ruta_destino = 'img/productos/' . $nuevo_nombre;
        if (move_uploaded_file($nombre_temporal, $ruta_destino)) {
            $conexion->query("UPDATE productos SET imagen = '$ruta_destino' WHERE id = $id_prod");
        }
    }

    $conexion->query("UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', stock = $stock WHERE id = $id_prod");
    header("Location: admin_productos.php?msg=editado");
    exit();
}

// 3. Lógica para PAUSAR/ACTIVAR
if (isset($_GET['pausar'])) {
    $id_producto = $_GET['pausar'];
    // Cambia el estado (si es 1 lo pasa a 0, y si es 0 lo pasa a 1)
    $conexion->query("UPDATE productos SET activo = NOT activo WHERE id = $id_producto");
    header("Location: admin_productos.php?msg=pausado");
    exit();
}

// 4. Lógica para ELIMINAR
if (isset($_GET['eliminar'])) {
    $id_producto = $_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE id = $id_producto");
    header("Location: admin_productos.php?msg=eliminado");
    exit();
}

$sql_productos = "SELECT * FROM productos ORDER BY id DESC";
$res_productos = $conexion->query($sql_productos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Menú - Café Serrano</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .admin-container { padding: 40px; max-width: 1200px; margin: 0 auto; }
        .form-producto { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom: 30px; display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end; }
        .form-producto input, .form-producto select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; flex: 1; min-width: 100px; }
        .form-producto button { background: #2a9d8f; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; height: 40px; }
        
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; vertical-align: middle; }
        th { background-color: #3e2723; color: white; }
        .img-tabla { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        
        .btn-editar { background: #f4a261; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; cursor: pointer; border: none; margin-bottom: 5px; display: inline-block;}
        .btn-eliminar { background: #e63946; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; display: inline-block;}
        .btn-pausar { background: #6c757d; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; display: inline-block;}
        .btn-activar { background: #2a9d8f; color: white; padding: 5px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; display: inline-block;}
        
        .estado-pausado { opacity: 0.5; background-color: #eee; }
        
        /* Modal de Edición */
        .modal-editar { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; justify-content: center; align-items: center; }
        .modal-contenido { background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px; }
        .modal-contenido input { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    </style>
</head>
<body style="background-color: #f4f1ea;">
    <nav>
        <h1>☕ Café Serrano - Dueño</h1>
        <ul>
            <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
            <li><a href="admin.php">👨‍🍳 Barista</a></li>
            <li><a href="admin_productos.php" style="color: #ffd700;">🍔 Menú</a></li>
            <li><a href="php/logout.php" style="color: #ff9999;">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <div class="admin-container">
        <h2>Gestión del Menú e Inventario</h2>

        <form class="form-producto" method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="descripcion" placeholder="Descripción" required>
            <input type="number" step="0.01" name="precio" placeholder="Precio ($)" required>
            <select name="categoria" required>
                <option value="Bebidas Calientes">Bebidas Calientes</option>
                <option value="Bebidas Frías">Bebidas Frías</option>
                <option value="Panadería">Panadería</option>
            </select>
            <input type="file" name="imagen" accept="image/*" required>
            <input type="number" name="stock" placeholder="Stock" value="50" required style="flex: 0.5;">
            <button type="submit" name="agregar_producto">+ Agregar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($res_productos && $res_productos->num_rows > 0) {
                    while($prod = $res_productos->fetch_assoc()) {
                        $img_url = isset($prod['imagen']) && !empty($prod['imagen']) ? $prod['imagen'] : 'img/productos/default.jpg';
                        $stock = isset($prod['stock']) ? intval($prod['stock']) : 50;
                        $activo = isset($prod['activo']) ? intval($prod['activo']) : 1;
                        
                        $clase_fila = ($activo == 0) ? 'estado-pausado' : '';
                        
                        echo "<tr class='$clase_fila'>";
                        echo "<td>#" . $prod["id"] . "</td>";
                        echo "<td><img src='" . $img_url . "' class='img-tabla' onerror=\"this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=500'\"></td>";
                        echo "<td><strong>" . $prod["nombre"] . "</strong><br><small>" . $prod["categoria"] . "</small></td>";
                        echo "<td>$" . $prod["precio"] . "</td>";
                        echo "<td>" . $stock . "</td>";
                        
                        if ($activo == 1) {
                            echo "<td style='color: green; font-weight: bold;'>Activo</td>";
                        } else {
                            echo "<td style='color: red; font-weight: bold;'>Pausado</td>";
                        }
                        
                        echo "<td>";
                        echo "<button class='btn-editar' onclick=\"abrirEditar(" . $prod['id'] . ", '" . addslashes($prod['nombre']) . "', '" . addslashes($prod['descripcion']) . "', " . $prod['precio'] . ", " . $stock . ")\">Editar</button> ";
                        
                        if ($activo == 1) {
                            echo "<a href='admin_productos.php?pausar=" . $prod["id"] . "' class='btn-pausar'>Pausar</a> ";
                        } else {
                            echo "<a href='admin_productos.php?pausar=" . $prod["id"] . "' class='btn-activar'>Activar</a> ";
                        }
                        
                        echo "<a href='admin_productos.php?eliminar=" . $prod["id"] . "' class='btn-eliminar' onclick='return confirm(\"¿Seguro?\")'>Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>No hay productos en el menú.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- MODAL DE EDICIÓN -->
    <div id="modal-editar" class="modal-editar">
        <div class="modal-contenido">
            <h3>Editar Producto</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="id_producto_editar" id="edit-id">
                <label>Nombre:</label>
                <input type="text" name="nombre_edit" id="edit-nombre" required>
                <label>Descripción:</label>
                <input type="text" name="descripcion_edit" id="edit-descripcion" required>
                <label>Precio:</label>
                <input type="number" step="0.01" name="precio_edit" id="edit-precio" required>
                <label>Stock:</label>
                <input type="number" name="stock_edit" id="edit-stock" required>
                <label>Cambiar Imagen (Opcional):</label>
                <input type="file" name="imagen_edit" accept="image/*">
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" onclick="cerrarEditar()" style="background:#ccc; color:#333; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">Cancelar</button>
                    <button type="submit" name="editar_producto" style="background:#2a9d8f; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold;">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/notificaciones.js"></script>
    <script>
        function abrirEditar(id, nombre, descripcion, precio, stock) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nombre').value = nombre;
            document.getElementById('edit-descripcion').value = descripcion;
            document.getElementById('edit-precio').value = precio;
            document.getElementById('edit-stock').value = stock;
            document.getElementById('modal-editar').style.display = 'flex';
        }
        function cerrarEditar() {
            document.getElementById('modal-editar').style.display = 'none';
        }

        <?php if(isset($_GET['msg'])): ?>
            window.onload = function() {
                <?php if($_GET['msg'] == 'agregado'): ?>
                    mostrarNotificacion('¡Producto agregado!');
                <?php elseif($_GET['msg'] == 'editado'): ?>
                    mostrarNotificacion('¡Producto actualizado!');
                <?php elseif($_GET['msg'] == 'eliminado'): ?>
                    mostrarNotificacion('Producto eliminado.');
                <?php elseif($_GET['msg'] == 'pausado'): ?>
                    mostrarNotificacion('El estado del producto ha cambiado.');
                <?php endif; ?>
            }
        <?php endif; ?>
    </script>
</body>
</html>