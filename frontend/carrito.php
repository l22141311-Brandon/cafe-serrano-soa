<?php 
include 'php/sesion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Carrito - Café Serrano</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body style="background-color: #f4f1ea;">
    <input type="hidden" id="nombre-usuario-oculto" value="<?php echo isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'invitado'; ?>">

    <nav>
        <h1>☕ Café Serrano</h1>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="menu.php">Menú</a></li>
            <li><a href="perfil.php">👤 Mi Perfil</a></li>
            <li><a href="php/logout.php" style="color: #ff9999;">Cerrar Sesión</a></li>
            <li><a href="carrito.php">🛒 Mi Carrito (<span id="contador-carrito">0</span>)</a></li>
        </ul>
    </nav>

    <main class="menu-container">
        <h2>Tu Pedido (Mi Bolsa)</h2>
        <div id="lista-carrito" class="lista-carrito" style="margin: 20px 0;">
        </div>
        
        <div class="resumen-pago" style="background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <h3>Total a pagar: <span id="total-pagar">$0.00</span></h3>
            
            <label for="metodo-pago" style="display: block; margin-top: 15px; font-weight: bold;">Método de pago:</label>
            <select id="metodo-pago" style="padding: 10px; margin: 10px 0; width: 100%; border-radius: 5px; border: 1px solid #ccc; font-size: 15px;">
                <option value="Linea">💳 Pago en Línea (Saldo del Monedero)</option>
                <option value="Efectivo">💵 Pago en Efectivo (Escanear QR en Caja)</option>
            </select>
            
            <div id="mensaje-efectivo" style="display: none; background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 13px; border: 1px solid #ffeeba;">
                Al confirmar, se generará un código QR. Deberás mostrarlo en caja para pagar en efectivo. Tu pedido se enviará a la barra solo cuando el barista escanee el código.
            </div>

            <button onclick="procesarPago()" class="btn-pagar" style="margin-top: 10px; width: 100%; padding: 12px; font-size: 16px;">Confirmar Pedido</button>
        </div>
    </main>

    <script src="js/notificaciones.js"></script>
    <script src="js/carrito.js"></script>
    <script>
        document.getElementById('metodo-pago').addEventListener('change', function() {
            if(this.value === 'Efectivo') {
                document.getElementById('mensaje-efectivo').style.display = 'block';
            } else {
                document.getElementById('mensaje-efectivo').style.display = 'none';
            }
        });
    </script>
</body>
</html>