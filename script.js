/* ==========================================================================
   SORTEO GUERRERENSE - VERSIÓN BLINDADA v2.0 (ACTUALIZADO 3000 NÚMEROS)
   ========================================================================== */

let boletosDisponibles = []; 
let seleccionados = [];      

const CONFIG = {
    precioUnitario: 5,
    maxBoletos: 3000,
    miWhatsapp: "5212227417702",
    // Definimos las promos aquí para que sean fáciles de cambiar
    promos: [
        { cantidad: 50, precio: 180 },
        { cantidad: 20, precio: 80 },
        { cantidad: 10, precio: 45 }
    ]
};

document.addEventListener('DOMContentLoaded', () => {
    inicializarApp().catch(err => console.error("Error crítico:", err));
});

async function inicializarApp() {
    await cargarBoletos();
    
    // BUSCADOR OPTIMIZADO PARA 3000 BOLETOS
    // BUSCADOR INSTANTÁNEO
// BUSCADOR ULTRA-LIGERO (Cero re-dibujo)
    const buscador = document.getElementById('buscador');
    if(buscador) {
        buscador.addEventListener('input', (e) => {
            // 1. Limpiar el valor (solo números)
            let valor = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = valor;

            if(valor.length >= 1) {
                // 2. Convertir a ID numérico (ej: 0358 -> 358)
                const numId = parseInt(valor);
                const el = document.getElementById(`b-${numId}`);

                if(el) {
                    // 3. Salto instantáneo (behavior: 'auto' es clave para evitar el loop de animación)
                    el.scrollIntoView({ behavior: 'auto', block: 'center' });

                    // 4. Resaltado simple con clases CSS (no estilos directos)
                    // Primero quitamos el resaltado de cualquier búsqueda anterior
                    const prev = document.querySelector('.busqueda-activa');
                    if(prev) prev.classList.remove('busqueda-activa');
                    
                    // Añadimos al nuevo
                    el.classList.add('busqueda-activa');
                }
            }
        });
    }
        

    const buscadorAdmin = document.getElementById('buscarAdmin');
    if(buscadorAdmin) {
        buscadorAdmin.addEventListener('input', filtrarAdmin);
    }
}

async function cargarBoletos() {
    const loading = document.getElementById('loading');
    try {
        const response = await fetch('obtener_boletos.php');
        if (!response.ok) throw new Error("Error de servidor");
        const data = await response.json();
        boletosDisponibles = Array.isArray(data) ? data : [];
        if(loading) loading.style.display = 'none';
        actualizarContadores();
        renderBoletos();
    } catch (error) {
        if(loading) loading.innerHTML = "❌ Error al cargar boletos.";
    }
}

function renderBoletos() {
    const grid = document.getElementById('boletosGrid');
    if(!grid) return;

    let html = '';
    boletosDisponibles.forEach(boleto => {
        const numStr = boleto.numero_boleto.toString().padStart(4, '0');
        const numInt = parseInt(boleto.numero_boleto);
        const claseSeleccionado = seleccionados.includes(numStr) ? 'seleccionado' : '';
        
        // El ID debe ser b-0, b-1, b-2... b-2999
        html += `<div id="b-${numInt}" 
                     class="boleto ${boleto.estado} ${claseSeleccionado}" 
                     onclick="gestionarClickBoleto('${numStr}')">
                     ${numStr}
                 </div>`;
    });
    grid.innerHTML = html;
}
function gestionarClickBoleto(numero) {
    if (seleccionados.includes(numero)) {
        seleccionados = seleccionados.filter(n => n !== numero);
    } else {
        if (seleccionados.length >= CONFIG.maxBoletos) {
            alert("Límite de boletos alcanzado.");
            return;
        }
        seleccionados.push(numero);
    }
    actualizarUI();
    renderBoletos();
}

/* --- LÓGICA DE PRECIOS ÚNICA --- */
function calcularTotalFinal(cantidad) {
    let total = 0;

    // --- REGLA DE ORO: 60 o más boletos ---
    if (cantidad >= 60) {
        // Si compra 60 o más, cada boleto cuesta $4 pesos parejo
        total = cantidad * 4;
    } 
    // --- OFERTAS MENORES ---
    else if (cantidad >= 50) {
        // 50 a 59 boletos (Oferta de $180)
        const resto50 = cantidad - 50;
        total = 180 + (resto50 * 5);
    } 
    else if (cantidad >= 20) {
        // 20 a 49 boletos (Oferta de $80)
        const paquetesDe20 = Math.floor(cantidad / 20);
        const resto20 = cantidad % 20;
        total = (paquetesDe20 * 80) + (resto20 * 5);
    } 
    else if (cantidad >= 10) {
        // 10 a 19 boletos (Oferta de $45)
        const paquetesDe10 = Math.floor(cantidad / 10);
        const resto10 = cantidad % 10;
        total = (paquetesDe10 * 45) + (resto10 * 5);
    } 
    else {
        // Menos de 10 boletos ($5 c/u)
        total = cantidad * 5;
    }

    return total;
}

function actualizarUI() {
    const lista = document.getElementById('listaSeleccionados');
    const totalTxt = document.getElementById('totalPago');
    if (!lista || !totalTxt) return;

    if (seleccionados.length > 0) {
        const total = calcularTotalFinal(seleccionados.length);
        totalTxt.innerText = `$${total} MXN`;

        // Si hay más de 100 boletos, solo mostramos un resumen para no trabar el navegador
        if (seleccionados.length > 100) {
            lista.innerHTML = `<div class="pills-container">
                <span class="pill">✅ ${seleccionados.length} boletos seleccionados</span>
                <p style="font-size:0.8rem; color:#aaa; margin-top:5px;">(Lista completa en el mensaje de WhatsApp)</p>
            </div>`;
        } else {
            const ordenados = [...seleccionados].sort((a, b) => a - b);
            lista.innerHTML = `<div class="pills-container">
                ${ordenados.map(n => `<span class="pill">${n}</span>`).join('')}
            </div>`;
        }
    } else {
        lista.innerHTML = '<p class="placeholder-text">Haz clic en los números...</p>';
        totalTxt.innerText = '$0 MXN';
    }
}

async function procesarCompra() {
    const btn = document.querySelector('.btn-checkout');
    const nombre = document.getElementById('nombreCliente')?.value.trim();
    const tel = document.getElementById('telefonoCliente')?.value.trim();
    const edo = document.getElementById('estadoMexico')?.value;

    if (seleccionados.length === 0) return alert("⚠️ Selecciona al menos un número.");
    if (!nombre || !tel || !edo) return alert("⚠️ Completa tus datos de contacto.");

    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';

    try {
        const response = await fetch('apartar.php', {
            method: 'POST',
            body: JSON.stringify({
                numeros: seleccionados,
                nombre: nombre,
                telefono: tel,
                estado_mexico: edo
            }),
            headers: { 'Content-Type': 'application/json' }
        });

        const res = await response.json();

        if (res.status === 'success') {
            const total = calcularTotalFinal(seleccionados.length);
            const textoWA = `✨ *RESERVACIÓN CONFIRMADA* ✨%0A%0A` +
                `👤 *Cliente:* ${nombre.toUpperCase()}%0A` +
                `📍 *Estado:* ${edo}%0A` +
                `🎟️ *Boletos:* ${seleccionados.join(', ')}%0A` +
                `💰 *Total a pagar:* $${total} MXN%0A%0A` +
                `----------------------------%0A` +
                `⚠️ *AVISO IMPORTANTE:*%0A` +
                `Cuentas con *5 horas* para enviar tu comprobante de pago. De lo contrario, los números se liberarán automáticamente.%0A%0A` +
                `¡Muchas gracias por participar y mucha suerte! 🍀`;
            window.open(`https://wa.me/${CONFIG.miWhatsapp}?text=${textoWA}`, '_blank');
            window.location.href = "confirmar.php";
        } else {
            alert("⚠️ " + res.message);
            await cargarBoletos(); 
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (error) {
        alert("❌ Error de conexión.");
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

function actualizarContadores() {
    const cont = document.getElementById('contadorDisponibles');
    if(cont) {
        // Asegúrate de que cuente solo los que dicen 'disponible' (en minúsculas)
        const total = boletosDisponibles.filter(b => b.estado === 'disponible').length;
        cont.innerText = total;
    }
}
function buscarBoleto(val) {
    // Convertimos a número para quitar ceros a la izquierda (ej: 0358 -> 358)
    const idBuscado = parseInt(val);
    const el = document.getElementById(`b-${idBuscado}`);

    if(el) {
        // Scroll instantáneo sin animaciones pesadas si hay muchos boletos
        el.scrollIntoView({ behavior: 'auto', block: 'center' });

        // Resaltado visual simple
        el.style.outline = "4px solid #f1c40f";
        el.style.transform = "scale(1.2)";
        el.style.zIndex = "10";

        // Quitamos el resaltado después de 2 segundos
        setTimeout(() => {
            el.style.outline = "none";
            el.style.transform = "scale(1)";
            el.style.zIndex = "1";
        }, 2000);
    }
}

async function elegirAzar() {
    const selector = document.getElementById('cantidadAzar');
    const cantidad = parseInt(selector.value);
    
    if (isNaN(cantidad) || cantidad <= 0) return;
    
    const disponibles = boletosDisponibles.filter(b => b.estado === 'disponible');
    if (cantidad > disponibles.length) return alert("No hay suficientes boletos.");

    const modal = document.getElementById('modalAzar');
    const display = document.getElementById('animacionAzar');
    
    // 1. Abrir modal
    modal.style.display = "flex";
    modal.classList.add('open');
    display.style.color = "#f1c40f";

    // 2. Iniciar la ruleta con un tiempo de vida definido
    const inicioAnimacion = Date.now();
    const duracionMaxima = 1000; // 1 segundo exacto de ruleta

    const intervalo = setInterval(() => {
        // Cambiar número visual
        display.innerText = Math.floor(Math.random() * 3000).toString().padStart(4, '0');

        // 3. Verificar si ya pasó el segundo para DETENER
        if (Date.now() - inicioAnimacion > duracionMaxima) {
            clearInterval(intervalo); // Detener la ruleta por completo
            
            // --- PROCESO DE SELECCIÓN ---
            const nuevos = disponibles.sort(() => 0.5 - Math.random()).slice(0, cantidad);
            seleccionados = nuevos.map(b => b.numero_boleto.toString().padStart(4, '0'));

            // Marcar visualmente en la cuadrícula
            document.querySelectorAll('.boleto.seleccionado').forEach(el => el.classList.remove('seleccionado'));
            seleccionados.forEach(num => {
                const el = document.getElementById(`b-${parseInt(num)}`);
                if(el) el.classList.add('seleccionado');
            });

            // --- MOSTRAR LISTO Y CERRAR ---
            display.innerHTML = `<span style="color:#2ecc71">✅ LISTO</span>`;
            
            setTimeout(() => {
                modal.classList.remove('open');
                modal.style.display = "none";
                
                // Actualizar carrito al final
                actualizarUI();
                
                // Salto al primer boleto
                if(seleccionados.length > 0) {
                    const el = document.getElementById(`b-${parseInt(seleccionados[0])}`);
                    if(el) el.scrollIntoView({ behavior: 'auto', block: 'center' });
                }
            }, 500); // El "Listo" dura medio segundo
        }
    }, 60); // Velocidad de giro
}
function filtrarAdmin() {
    const input = document.getElementById("buscarAdmin");
    if (!input) return;

    const filtro = input.value.toLowerCase();
    // Seleccionamos todas las filas de la tabla excepto el encabezado
    const filas = document.querySelectorAll("table tr:not(:first-child)");

    filas.forEach(fila => {
        // Obtenemos todo el texto de la fila (Nombre, Teléfono, etc.)
        const textoFila = fila.innerText.toLowerCase();
        
        // Si el texto del buscador está en la fila, se queda; si no, se oculta
        fila.style.display = textoFila.includes(filtro) ? "" : "none";
    });
}
function limpiarSeleccion() {
    // 1. Vaciamos el array de números seleccionados
    seleccionados = [];
    
    // 2. Quitamos la clase visual 'seleccionado' de todos los div en la cuadrícula
    const todosLosBoletos = document.querySelectorAll('.boleto.seleccionado');
    todosLosBoletos.forEach(div => {
        div.classList.remove('seleccionado');
    });

    // 3. Actualizamos el carrito (pondrá el total en $0 y mostrará el mensaje vacío)
    actualizarUI();
    
    // 4. Opcional: Si quieres que se refresque todo desde la base de datos
    // renderBoletos(); 
    
    console.log("Selección limpiada correctamente");
}
let iberarMarcadosAdmin = [];

function handleAdminSearch(event) {
    // Si presiona Enter
    if (event.key === "Enter") {
        const input = event.target;
        let valor = input.value.replace(/[^0-9]/g, ''); // Solo números
        if (valor === "") return;

        const numInt = parseInt(valor);
        const idBoleto = `b-${numInt}`;
        const elemento = document.getElementById(idBoleto);

        if (elemento) {
            // Si ya estaba seleccionado, lo quitamos, si no, lo agregamos
            if (boletosParaLiberar.includes(valor)) {
                boletosParaLiberar = boletosParaLiberar.filter(b => b !== valor);
                elemento.classList.remove('marcado-admin');
            } else {
                boletosParaLiberar.push(valor);
                elemento.classList.add('marcado-admin');
                elemento.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            actualizarInterfazAdmin();
            input.value = ""; // Limpiar buscador para el siguiente
        } else {
            alert("Boleto no encontrado");
        }
    }
}

function actualizarInterfazAdmin() {
    const btn = document.getElementById('btnLiberarMasivo');
    const count = document.getElementById('countMarcados');
    
    count.innerText = boletosParaLiberar.length;
    btn.style.display = boletosParaLiberar.length > 0 ? "block" : "none";
}

async function liberarMarcadosAdmin() {
    if (boletosParaLiberar.length === 0) return;

    const confirmacion = confirm(`¿Estás seguro de liberar los ${boletosParaLiberar.length} boletos seleccionados?`);
    if (!confirmacion) return;

    // Llamada al PHP (debes crear este archivo o usar el que tengas)
    try {
        const response = await fetch('liberar_masivo.php', {
            method: 'POST',
            body: JSON.stringify({ boletos: boletosParaLiberar }),
            headers: { 'Content-Type': 'application/json' }
        });

        const data = await response.json();
        if (data.success) {
            alert("✅ Boletos liberados exitosamente");
            location.reload(); // Recargar para ver los cambios
        }
    } catch (e) {
        alert("Error al conectar con el servidor");
    }
}
// 1. SOLO UNA VEZ AL PRINCIPIO DE ESTA SECCIÓN
let boletosParaLiberar = []; 

function handleAdminSearch(event) {
    if (event.key === "Enter") {
        const input = event.target;
        let valor = input.value.replace(/[^0-9]/g, ''); 
        if (valor === "") return;

        const numInt = parseInt(valor);
        const idBoleto = `b-${numInt}`;
        const elemento = document.getElementById(idBoleto);

        if (elemento) {
            if (boletosParaLiberar.includes(valor)) {
                boletosParaLiberar = boletosParaLiberar.filter(b => b !== valor);
                elemento.classList.remove('marcado-admin');
            } else {
                boletosParaLiberar.push(valor);
                elemento.classList.add('marcado-admin');
                elemento.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            actualizarInterfazAdmin();
            input.value = ""; 
        } else {
            alert("Boleto no encontrado");
        }
    }
}

// 2. AQUÍ ESTABA EL ERROR: Borré el segundo "let boletosParaLiberar" 
// y mantuve la lógica de filtrado corregida.

function filtrarAdmin() {
    const input = document.getElementById('buscarAdmin');
    let valor = input.value.replace(/[^0-9]/g, ''); 

    if (valor.length >= 1) {
        const numInt = parseInt(valor);
        const idBoleto = `b-${numInt}`;
        const elemento = document.getElementById(idBoleto);

        if (elemento) {
            elemento.scrollIntoView({ behavior: 'auto', block: 'center' });

            if (!boletosParaLiberar.includes(valor)) {
                boletosParaLiberar.push(valor);
                elemento.classList.add('marcado-admin');
                actualizarInterfazAdmin(); // Uso el nombre de función que ya tenías arriba
            }
        }
    }
}

// 3. Mantén tus funciones de apoyo abajo
function actualizarInterfazAdmin() {
    const btn = document.getElementById('btnLiberarMasivo');
    const count = document.getElementById('countMarcados');
    
    if(count) count.innerText = boletosParaLiberar.length;
    if(btn) btn.style.display = boletosParaLiberar.length > 0 ? "block" : "none";
}