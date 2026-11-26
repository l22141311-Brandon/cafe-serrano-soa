<?php
include 'php/sesion.php'; 
include 'php/conexion.php';

$nombre_usuario = $_SESSION['usuario_nombre'];
$id_usuario = $_SESSION['usuario_id'];

$sql_user = "SELECT saldo, estrellas FROM usuarios WHERE id = $id_usuario";
$res_user = $conexion->query($sql_user);
$datos_user = $res_user->fetch_assoc();
$saldo_actual = $datos_user['saldo'] ? $datos_user['saldo'] : 0.00;
$estrellas_actuales = $datos_user['estrellas'] ? $datos_user['estrellas'] : 0;

if (isset($_POST['canjear_estrellas']) && $estrellas_actuales >= 100) {
    $nuevas_estrellas = $estrellas_actuales - 100;
    $conexion->query("UPDATE usuarios SET estrellas = $nuevas_estrellas WHERE id = $id_usuario");
    header("Location: perfil.php?msg=canjeado");
    exit();
}

$porcentaje = ($estrellas_actuales >= 100) ? 100 : $estrellas_actuales;

$sql_pedidos = "SELECT * FROM pedidos WHERE cliente_nombre = '$nombre_usuario' ORDER BY fecha DESC LIMIT 5";
$resultado_pedidos = $conexion->query($sql_pedidos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil - Café Serrano</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .perfil-container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header-perfil { text-align: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .foto-perfil { width: 120px; height: 120px; border-radius: 50%; background-color: #d4a373; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 40px; }
        .tarjeta-digital { background: linear-gradient(135deg, #3e2723, #d4a373); color: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .btn-recargar { background: white; color: #3e2723; border: none; padding: 10px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.2s; }
        .barra-progreso { width: 100%; background: rgba(255,255,255,0.3); border-radius: 10px; height: 15px; margin: 10px 0; overflow: hidden; }
        .barra-relleno { height: 100%; background: #ffd700; border-radius: 10px; transition: width 0.5s ease; }
        .historial-pedidos { margin-top: 30px; }
        .pedido-item { border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: flex-start; background: #fafafa; }
        .detalle-productos { font-size: 13px; color: #666; margin-top: 5px; line-height: 1.4; }
        .estado-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; color: white; display: inline-block; margin-bottom: 5px; }
        .badge-pagado { background-color: #d4a373; }
        .badge-preparacion { background-color: #f4a261; }
        .badge-listo { background-color: #2a9d8f; }
        .btn-qr { display: block; width: 100%; text-align: center; background-color: #3e2723; color: white; padding: 15px; border-radius: 10px; text-decoration: none; font-weight: bold; margin-top: 20px; font-size: 18px; border: none; cursor: pointer; }
        .modal-qr { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 10000; justify-content: center; align-items: center; flex-direction: column; }
        .modal-qr img { background: white; padding: 20px; border-radius: 10px; width: 250px; height: 250px; }
        .modal-qr p { color: white; font-size: 18px; margin-top: 20px; font-weight: bold; }
        .modal-qr button { margin-top: 20px; padding: 10px 20px; background: #d4a373; color: white; border: none; border-radius: 25px; cursor: pointer; font-weight: bold; font-size: 16px; }
        .btn-canje { background: #ffd700; color: #3e2723; border: none; padding: 10px 20px; border-radius: 25px; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.2s; width: 100%; }
        .modal-pago { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 10000; justify-content: center; align-items: center; }
        .contenido-pago { background: #f4f1ea; color: #3e2723; padding: 30px; border-radius: 12px; width: 90%; max-width: 500px; text-align: left; font-family: Arial, sans-serif; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border-top: 8px solid #3e2723; }
        .contenido-pago h2 { color: #3e2723; margin-top: 0; font-size: 22px; border-bottom: 2px solid #d4a373; padding-bottom: 10px; }
        .contenido-pago h3 { color: #d4a373; font-size: 18px; margin-bottom: 20px; font-weight: bold; }
        .metodos-pago { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn-pago-opcion { flex: 1; padding: 10px; border: 2px solid #ccc; border-radius: 8px; cursor: pointer; background: white; color: #3e2723; transition: 0.2s; display: flex; justify-content: center; align-items: center; height: 45px; font-weight: bold; }
        .btn-pago-opcion:hover, .btn-pago-opcion.activo { border-color: #d4a373; background: #fffaf5; color: #3e2723; box-shadow: 0 2px 5px rgba(212,163,115,0.3); }
        .form-pago-seccion { display: none; }
        .form-pago-seccion.activo { display: block; }
        .input-pago { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ccc; background: white; color: #3e2723; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .input-pago:focus { outline: none; border-color: #d4a373; box-shadow: 0 0 5px rgba(212,163,115,0.5); }
        .fila-inputs { display: flex; gap: 15px; }
        .fila-inputs .input-pago { flex: 1; }
        .loader { border: 4px solid #e0e0e0; border-top: 4px solid #d4a373; border-radius: 50%; width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 20px auto; display: none; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .botones-pago { display: flex; gap: 10px; margin-top: 25px; justify-content: flex-end; }
        .btn-cancelar { background: transparent; color: #3e2723; border: 1px solid #3e2723; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-cancelar:hover { background: #e0e0e0; }
        .btn-confirmar { background: #d4a373; color: white; border: none; padding: 10px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-confirmar:hover { background: #b5835a; }
        .paypal-overlay { display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 20; justify-content: center; align-items: center; }
        .paypal-box { background: white; padding: 30px; border-radius: 10px; width: 85%; max-width: 400px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .paypal-box h2 { color: #003087; border-bottom: none; margin-bottom: 10px; font-size: 20px; }
        .paypal-box p { color: #666; font-size: 14px; margin-bottom: 20px; }
        .paypal-box input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        .paypal-box input:focus { outline: none; border-color: #0070ba; }
        .btn-paypal-yellow { background: #ffc439; color: #003087; border: none; padding: 12px 20px; border-radius: 25px; font-weight: bold; font-size: 16px; cursor: pointer; width: 100%; margin-top: 15px; }
        .btn-paypal-yellow:hover { background: #f0b52f; }
    </style>
</head>
<body style="background-color: #f4f1ea;">
    <nav>
        <h1>☕ Café Serrano</h1>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="menu.php">Menú</a></li>
            <li><a href="carrito.php">🛒 Carrito</a></li>
            <li><a href="php/logout.php" style="color: #ff9999;">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <div id="modal-qr" class="modal-qr">
        <p>Muestra este código al barista</p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?php echo urlencode($nombre_usuario); ?>" alt="Código QR">
        <button onclick="cerrarQR()">Cerrar</button>
    </div>

    <div id="modal-pago" class="modal-pago">
        <div class="contenido-pago">
            <div id="paypal-overlay" class="paypal-overlay">
                <div class="paypal-box">
                    <h2>Iniciar sesión en PayPal</h2>
                    <p>Paga de forma segura con tu cuenta.</p>
                    <input type="email" id="paypal-email" placeholder="Correo electrónico de PayPal">
                    <input type="password" placeholder="Contraseña">
                    <button type="button" class="btn-paypal-yellow" onclick="procesarPagoPaypal()">Pagar</button>
                    <button type="button" onclick="cancelarPaypal()" style="background: transparent; border: none; color: #003087; margin-top: 15px; cursor: pointer; font-weight: bold;">Cancelar y volver</button>
                </div>
            </div>

            <h2>Método de Pago</h2>
            <h3>Monto a recargar: $<span id="monto-mostrar">0.00</span></h3>
            
            <form id="form-pago-real" action="http://localhost:8081/procesar_recarga.php" method="POST">
                <input type="hidden" name="monto" id="input-monto" value="0">
                <input type="hidden" name="metodo" id="input-metodo" value="Tarjeta">

                <p style="font-size: 14px; margin-bottom: 10px; font-weight: bold;">Selecciona un método de pago</p>
                <div class="metodos-pago">
                    <button type="button" class="btn-pago-opcion activo" id="btn-tarjeta" onclick="seleccionarMetodo('Tarjeta')">💳 Tarjeta</button>
                    <button type="button" class="btn-pago-opcion" id="btn-spei" onclick="seleccionarMetodo('SPEI')">🏦 SPEI</button>
                    <button type="button" class="btn-pago-opcion" id="btn-paypal" onclick="seleccionarMetodo('PayPal')">🅿️ PayPal</button>
                </div>

                <div id="form-tarjeta" class="form-pago-seccion activo">
                    <div class="fila-inputs">
                        <select id="tipo-tarjeta" class="input-pago" style="flex: 1;">
                            <option value="Credito">Crédito</option>
                            <option value="Debito">Débito</option>
                        </select>
                        <input type="text" class="input-pago" placeholder="Banco (Ej. BBVA)" style="flex: 2;">
                    </div>
                    <p style="font-size: 13px; font-weight: bold; margin-top: 10px;">Información de la tarjeta</p>
                    <input type="text" id="num-tarjeta" class="input-pago" placeholder="Número de tarjeta (16 dígitos)" maxlength="16">
                    <div class="fila-inputs">
                        <input type="text" id="fecha-tarjeta" class="input-pago" placeholder="MM/AA" maxlength="5">
                        <input type="text" id="cvv-tarjeta" class="input-pago" placeholder="CVV" maxlength="3">
                    </div>
                    <p style="font-size: 13px; margin-top: 15px; font-weight: bold;">Información de facturación</p>
                    <div class="fila-inputs">
                        <input type="text" id="nombre-factura" class="input-pago" placeholder="Nombre">
                        <input type="text" id="apellido-factura" class="input-pago" placeholder="Apellidos">
                    </div>
                    <input type="text" class="input-pago" placeholder="Dirección de facturación">
                    <div class="fila-inputs">
                        <input type="text" class="input-pago" placeholder="Código postal">
                        <input type="text" class="input-pago" placeholder="País" value="México" readonly>
                    </div>
                </div>

                <div id="form-spei" class="form-pago-seccion">
                    <p style="font-size: 14px; text-align: center; color: #3e2723; font-weight: bold; margin-top: 15px;">CLABE Interbancaria</p>
                    <div style="background: white; padding: 15px; border-radius: 6px; text-align: center; font-size: 20px; letter-spacing: 2px; margin-bottom: 10px; border: 1px dashed #d4a373; color: #3e2723;">
                        0121 8000 1234 5678 90
                    </div>
                    <p style="font-size: 13px; text-align: center; color: #666;">Realiza una transferencia desde tu banca en línea a esta cuenta.</p>
                </div>

                <div id="form-paypal" class="form-pago-seccion">
                    <p style="font-size: 14px; text-align: center; margin: 20px 0; color: #3e2723;">Serás redirigido al sitio seguro de PayPal para completar tu pago.</p>
                    <div style="text-align: center;">
                        <button type="button" onclick="abrirPaypal()" style="background: #0070ba; color: white; border: none; padding: 12px 30px; border-radius: 25px; font-weight: bold; cursor: pointer; font-size: 16px;">Pagar con PayPal</button>
                    </div>
                </div>

                <div id="loader-pago" class="loader"></div>

                <div class="botones-pago">
                    <button type="button" onclick="cerrarPago()" class="btn-cancelar">Cancelar</button>
                    <button type="button" id="btn-confirmar-pago" onclick="validarYContinuar()" class="btn-confirmar">Continuar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="perfil-container">
        <div class="header-perfil">
            <div class="foto-perfil"><?php echo strtoupper(substr($nombre_usuario, 0, 1)); ?></div>
            <h2><?php echo $nombre_usuario; ?></h2>
            <p style="color: gray; margin: 5px 0;">Miembro desde: Hoy | Rol: <?php echo $_SESSION['usuario_rol']; ?></p>
            <span style="background: gold; color: #3e2723; padding: 3px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">⭐ Miembro Oro</span>
        </div>

        <div class="tarjeta-digital">
            <p style="margin: 0; font-size: 14px; opacity: 0.8;">Saldo Disponible</p>
            <h1 style="margin: 10px 0; font-size: 40px;">$<?php echo number_format($saldo_actual, 2); ?></h1>
            <div style="margin-top: 20px;">
                <p style="margin: 0; font-size: 14px; font-weight: bold;">⭐ Estrellas: <?php echo $estrellas_actuales; ?> / 100</p>
                <div class="barra-progreso">
                    <div class="barra-relleno" style="width: <?php echo $porcentaje; ?>%;"></div>
                </div>
                <?php if ($estrellas_actuales >= 100): ?>
                    <form method="POST">
                        <button type="submit" name="canjear_estrellas" class="btn-canje">¡Canjear 100 estrellas por un café gratis!</button>
                    </form>
                <?php endif; ?>
            </div>
            <div id="form-recarga" style="margin-top: 15px; display: flex; gap: 10px; justify-content: center;">
                <select id="monto-recarga" style="padding: 8px; border-radius: 5px; border: none; font-weight: bold;" onchange="actualizarMontoOculto()">
                    <option value="50">+ $50</option>
                    <option value="100">+ $100</option>
                    <option value="200">+ $200</option>
                </select>
                <button type="button" class="btn-recargar" onclick="abrirPago()" style="margin-top: 0;">Recargar</button>
            </div>
        </div>

        <button class="btn-qr" onclick="abrirQR()">📱 Mostrar mi Código QR</button>

        <div class="historial-pedidos">
            <h3>Mis Pedidos Recientes</h3>
            <?php if ($resultado_pedidos && $resultado_pedidos->num_rows > 0): ?>
                <?php while($pedido = $resultado_pedidos->fetch_assoc()): 
                    $estado_texto = $pedido['estado'];
                    $clase_badge = 'badge-pagado';
                    $icono = '☕';
                    if ($estado_texto == 'En preparación') { $clase_badge = 'badge-preparacion'; $icono = '⏳'; }
                    elseif ($estado_texto == 'Listo') { $clase_badge = 'badge-listo'; $icono = '✅'; }
                ?>
                    <div class="pedido-item">
                        <div>
                            <strong>Pedido #<?php echo $pedido['id']; ?></strong><br>
                            <small style="color: gray;"><?php echo date('d/m/Y h:i A', strtotime($pedido['fecha'])); ?></small>
                            <div class="detalle-productos">
                                <?php echo isset($pedido['detalles']) ? rtrim($pedido['detalles'], ', ') : "Detalle no disponible"; ?>
                            </div>
                        </div>
                        <div style="text-align: right; min-width: 100px;">
                            <span class="estado-badge <?php echo $clase_badge; ?>"><?php echo $icono . ' ' . $estado_texto; ?></span><br>
                            <strong style="font-size: 18px;">$<?php echo $pedido['total']; ?></strong>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: gray; text-align: center; padding: 20px;">Aún no tienes pedidos registrados. ¡Pide tu primer café!</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="js/notificaciones.js"></script>
    <script>
        function abrirQR() { document.getElementById('modal-qr').style.display = 'flex'; }
        function cerrarQR() { document.getElementById('modal-qr').style.display = 'none'; }

        function actualizarMontoOculto() {
            let monto = document.getElementById('monto-recarga').value;
            document.getElementById('input-monto').value = monto;
            document.getElementById('monto-mostrar').innerText = parseFloat(monto).toFixed(2);
        }

        function abrirPago() {
            actualizarMontoOculto();
            document.getElementById('modal-pago').style.display = 'flex';
        }
        function cerrarPago() { 
            document.getElementById('modal-pago').style.display = 'none'; 
            document.getElementById('paypal-overlay').style.display = 'none';
            document.getElementById('btn-confirmar-pago').style.display = 'block';
        }

        function seleccionarMetodo(metodo) {
            document.getElementById('input-metodo').value = metodo;
            
            document.getElementById('form-tarjeta').classList.remove('activo');
            document.getElementById('form-spei').classList.remove('activo');
            document.getElementById('form-paypal').classList.remove('activo');
            
            document.getElementById('btn-tarjeta').classList.remove('activo');
            document.getElementById('btn-spei').classList.remove('activo');
            document.getElementById('btn-paypal').classList.remove('activo');
            
            let botonContinuar = document.getElementById('btn-confirmar-pago');

            if(metodo == 'Tarjeta') {
                document.getElementById('form-tarjeta').classList.add('activo');
                document.getElementById('btn-tarjeta').classList.add('activo');
                botonContinuar.style.display = 'block';
            } else if(metodo == 'SPEI') {
                document.getElementById('form-spei').classList.add('activo');
                document.getElementById('btn-spei').classList.add('activo');
                botonContinuar.style.display = 'block';
            } else if(metodo == 'PayPal') {
                document.getElementById('form-paypal').classList.add('activo');
                document.getElementById('btn-paypal').classList.add('activo');
                botonContinuar.style.display = 'none';
            }
        }

        function validarYContinuar() {
            let metodo = document.getElementById('input-metodo').value;
            if (metodo === 'Tarjeta') {
                let numTarjeta = document.getElementById('num-tarjeta').value;
                let fecha = document.getElementById('fecha-tarjeta').value;
                let cvv = document.getElementById('cvv-tarjeta').value;
                let nombre = document.getElementById('nombre-factura').value;

                if (numTarjeta.length !== 16 || isNaN(numTarjeta)) { mostrarNotificacion('El número de tarjeta debe tener 16 dígitos.'); return; }
                if (fecha.length !== 5) { mostrarNotificacion('La fecha debe tener formato MM/AA.'); return; }
                if (cvv.length !== 3 || isNaN(cvv)) { mostrarNotificacion('El CVV debe tener 3 dígitos.'); return; }
                if (nombre.trim() === '') { mostrarNotificacion('Por favor, llena tu nombre.'); return; }
            }
            mostrarCargaYEnviar();
        }

        function abrirPaypal() {
            document.getElementById('paypal-overlay').style.display = 'flex';
        }

        function cancelarPaypal() {
            document.getElementById('paypal-overlay').style.display = 'none';
        }

        function procesarPagoPaypal() {
            let email = document.getElementById('paypal-email').value;
            let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!regexEmail.test(email)) {
                mostrarNotificacion('Por favor, ingresa un correo electrónico válido.');
                return;
            }
            
            document.getElementById('paypal-overlay').style.display = 'none';
            mostrarCargaYEnviar();
        }

        function mostrarCargaYEnviar() {
            document.getElementById('btn-confirmar-pago').style.display = 'none';
            document.getElementById('loader-pago').style.display = 'block';
            setTimeout(function() {
                document.getElementById('form-pago-real').submit();
            }, 500);
        }

        <?php if(isset($_GET['pago']) && $_GET['pago'] == 'exitoso'): ?>
            window.onload = function() {
                let metodo = "<?php echo isset($_GET['metodo']) ? $_GET['metodo'] : 'Tarjeta'; ?>";
                let monto = "<?php echo isset($_GET['monto']) ? $_GET['monto'] : '0'; ?>";
                mostrarNotificacion('¡Pago aprobado vía ' + metodo + '! Se han añadido $' + monto + ' a tu saldo.');
            }
        <?php endif; ?>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'canjeado'): ?>
            window.onload = function() {
                mostrarNotificacion('¡Felicidades! Has canjeado tus estrellas. Disfruta tu café gratis. ☕');
            }
        <?php endif; ?>
    </script>
</body>
</html>