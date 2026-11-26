let usuario = document.getElementById('nombre-usuario-oculto') ? document.getElementById('nombre-usuario-oculto').value : 'invitado';

function mostrarNotificacion(mensaje, callback) {
    let noti = document.getElementById('notificacion-global');
    if (!noti) {
        noti = document.createElement('div');
        noti.id = 'notificacion-global';
        noti.className = 'notificacion-flotante';
        document.body.appendChild(noti);
    }
    
    noti.innerHTML = `<p>${mensaje}</p><button onclick="cerrarNotificacion()">Aceptar</button>`;
    setTimeout(() => { noti.classList.add('mostrar'); }, 10);
    window.accionCerrarNotificacion = callback;
}

function cerrarNotificacion() {
    let noti = document.getElementById('notificacion-global');
    if (noti) noti.classList.remove('mostrar');
    if (typeof window.accionCerrarNotificacion === 'function') {
        window.accionCerrarNotificacion();
        window.accionCerrarNotificacion = null;
    }
}

function agregarAlCarrito(nombre, precio) {
    if (usuario === 'invitado') {
        mostrarNotificacion("¡Hola! Para agregar productos al carrito y comprar, primero debes iniciar sesión.", function() {
            window.location.href = 'login.php';
        });
        return;
    }

    let llaveCarrito = 'carritoCafe_' + usuario;
    let carrito = JSON.parse(localStorage.getItem(llaveCarrito)) || [];
    carrito.push({ nombre: nombre, precio: precio });
    localStorage.setItem(llaveCarrito, JSON.stringify(carrito));
    
    mostrarNotificacion(`${nombre} agregado al carrito 🛒`);
    actualizarContador();
}

function mostrarCarrito() {
    const lista = document.getElementById('lista-carrito');
    const totalElemento = document.getElementById('total-pagar');
    if(!lista) return; 

    let llaveCarrito = 'carritoCafe_' + usuario;
    let carrito = JSON.parse(localStorage.getItem(llaveCarrito)) || [];

    lista.innerHTML = '';
    let total = 0;

    carrito.forEach((producto, index) => {
        const div = document.createElement('div');
        div.className = 'item-carrito';
        div.innerHTML = `
            <p>${producto.nombre} - $${producto.precio.toFixed(2)} 
            <button onclick="eliminarDelCarrito(${index})" style="width:auto; padding:2px 8px; margin-left:10px;">X</button></p>
        `;
        lista.appendChild(div);
        total += producto.precio;
    });

    totalElemento.innerText = `$${total.toFixed(2)}`;
}

function eliminarDelCarrito(index) {
    let llaveCarrito = 'carritoCarrito_' + usuario;
    let carritoActual = JSON.parse(localStorage.getItem(llaveCarrito)) || [];
    carritoActual.splice(index, 1);
    localStorage.setItem(llaveCarrito, JSON.stringify(carritoActual));
    mostrarCarrito();
    actualizarContador();
}

function actualizarContador() {
    let llaveCarrito = 'carritoCafe_' + usuario;
    let carritoActual = JSON.parse(localStorage.getItem(llaveCarrito)) || [];
    const contador = document.getElementById('contador-carrito');
    if(contador) contador.innerText = carritoActual.length;
}

function procesarPago() {
    let llaveCarrito = 'carritoCafe_' + usuario;
    let carritoActual = JSON.parse(localStorage.getItem(llaveCarrito)) || [];

    if(carritoActual.length === 0) {
        mostrarNotificacion("Tu carrito está vacío.");
        return;
    }
    
    let total = carritoActual.reduce((sum, item) => sum + item.precio, 0);
    let metodo = document.getElementById('metodo-pago').value;
    
    fetch('http://localhost:8081/guardar_pedido.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            total: total, 
            productos: carritoActual, 
            metodoPago: metodo,
            cliente: usuario 
        })
    })
    .then(response => response.text()) 
    .then(text => {
        try {
            let data = JSON.parse(text);
            if(data.success) {
                if (metodo === 'Efectivo') {
                    mostrarNotificacion("Pedido generado. Muestra tu código QR en caja para pagar.", function() {
                        localStorage.removeItem(llaveCarrito); 
                        window.location.href = 'perfil.php'; 
                    });
                } else {
                    mostrarNotificacion("¡Pago aprobado con tu saldo! Tu pedido está en preparación.", function() {
                        localStorage.removeItem(llaveCarrito); 
                        window.location.href = 'perfil.php'; 
                    });
                }
            } else {
                mostrarNotificacion("Error: " + data.mensaje);
            }
        } catch(e) {
            console.error("Respuesta del servidor:", text);
            mostrarNotificacion("Error del servidor. Revisa la consola.");
        }
    })
    .catch(error => {
        console.error('Error de red:', error);
        mostrarNotificacion("Error de conexión con el servicio de pedidos.");
    });
}

window.onload = function() {
    if(document.getElementById('lista-carrito')) {
        mostrarCarrito();
        actualizarContador();
    }
};