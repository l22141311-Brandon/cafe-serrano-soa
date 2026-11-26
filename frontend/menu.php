<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú - Café Serrano</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .producto { padding: 0; overflow: hidden; display: flex; flex-direction: column; transition: transform 0.2s; }
        .producto:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(0,0,0,0.15); }
        .producto img { width: 100%; height: 150px; object-fit: cover; }
        .producto-info { padding: 15px; display: flex; flex-direction: column; flex-grow: 1; }
        .producto-info h3 { margin: 0 0 10px 0; }
        .producto-info p { color: #666; font-size: 14px; flex-grow: 1; }
        .producto-info .precio { font-size: 18px; font-weight: bold; color: #3e2723; margin-bottom: 10px; }
        .stock-tag { font-size: 12px; color: #2a9d8f; font-weight: bold; margin-bottom: 10px; background: #e9f5f4; padding: 3px 8px; border-radius: 10px; display: inline-block; }
        .loader-productos { text-align: center; padding: 50px; font-size: 18px; color: #3e2723; }
    </style>
</head>
<body>
    <input type="hidden" id="nombre-usuario-oculto" value="<?php echo isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'invitado'; ?>">

    <nav>
        <h1>☕ Café Serrano</h1>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="menu.php">Menú</a></li>
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <li><a href="perfil.php">👤 Mi Perfil (<?php echo $_SESSION['usuario_nombre']; ?>)</a></li>
                <?php if($_SESSION['usuario_rol'] == 'admin'): ?>
                    <li><a href="admin_dashboard.php" style="color: #ffd700;">📊 Dashboard</a></li>
                <?php elseif($_SESSION['usuario_rol'] == 'barista'): ?>
                    <li><a href="admin.php" style="color: #ffd700;">👨‍🍳 Comandas</a></li>
                <?php endif; ?>
                <li><a href="php/logout.php" style="color: #ff9999;">Cerrar Sesión</a></li>
            <?php else: ?>
                <li><a href="login.php">Iniciar Sesión</a></li>
            <?php endif; ?>
            <li><a href="carrito.php">🛒 Mi Carrito</a></li>
        </ul>
    </nav>

    <main class="menu-container">
        <h2>Nuestro Menú</h2>
        <div id="contenedor-menu">
            <div class="loader-productos">Cargando el menú desde el servicio web... ☕</div>
        </div>
    </main>
    
    <script src="js/notificaciones.js"></script>
    <script src="js/carrito.js"></script>
    
    <script>
        function cargarProductos() {
            fetch('http://localhost:8082/api/productos.php')
                .then(response => response.json())
                .then(productos => {
                    const contenedor = document.getElementById('contenedor-menu');
                    contenedor.innerHTML = ''; 

                    if (productos.length === 0) {
                        contenedor.innerHTML = '<p style="text-align:center; padding:40px; color:gray;">No hay productos disponibles.</p>';
                        return;
                    }

                    const categorias = {};
                    productos.forEach(prod => {
                        if (!categorias[prod.categoria]) {
                            categorias[prod.categoria] = [];
                        }
                        categorias[prod.categoria].push(prod);
                    });

                    for (const [categoria, prods] of Object.entries(categorias)) {
                        let htmlCategoria = `<h3 style='margin-top: 40px; color: #3e2723; border-bottom: 2px solid #d4a373; padding-bottom: 10px;'>${categoria}</h3>`;
                        htmlCategoria += `<div class='productos'>`;

                        prods.forEach(prod => {
                            htmlCategoria += `
                                <div class='producto'>
                                    <img src='${prod.imagen}' alt='${prod.nombre}' onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=500'">
                                    <div class='producto-info'>
                                        <h3>${prod.nombre}</h3>
                                        <p>${prod.descripcion}</p>
                                        <span class='stock-tag'>Disponibles: ${prod.stock}</span>
                                        <p class='precio'>$${prod.precio}</p>
                                        <button onclick="agregarAlCarrito('${prod.nombre}', ${prod.precio})">Agregar</button>
                                    </div>
                                </div>
                            `;
                        });

                        htmlCategoria += `</div>`;
                        contenedor.innerHTML += htmlCategoria;
                    }
                })
                .catch(error => {
                    console.error('Error al consumir el servicio:', error);
                    document.getElementById('contenedor-menu').innerHTML = '<p style="color:red; text-align:center;">Error al cargar el menú. Revisa que el servicio esté activo.</p>';
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            cargarProductos();
            setInterval(cargarProductos, 5000);
        });
    </script>
</body>
</html>