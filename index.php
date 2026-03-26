<?php
include 'conectar.php'; // Tu archivo de conexión

// Consultar la configuración actual
$queryConfig = "SELECT * FROM configuracion WHERE id = 1";
$resConfig = mysqli_query($conn, $queryConfig);
$config = mysqli_fetch_assoc($resConfig);

// Ahora $config['precio_boleto'], $config['premio_detalle'] y $config['whatsapp_contacto'] tienen los valores del admin
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteo Guerrerense | ¡Gana $5,000 Ya!</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<header class="hero-header">
    <div class="header-content">
        <img src="logo.png" alt="Logo Sorteo" class="main-logo">
        <div class="header-text">
            <h1>SORTEO GUERRERENSE</h1>
            <h1>Gran Sorteo por: $5,000</h1>
            <p>Costo por boleto: $<?php echo number_format($config['precio_boleto'], 2); ?> MXN</p>
        </div>
    </div>
</header>

<div class="status-bar container">
    <div class="status-info">
        <span id="contadorDisponibles" class="badge badge-success">0</span> Disponibles
    </div>
    <div class="tools">
        <div class="search-box">
            <input type="number" id="buscador" placeholder="🔎 Buscar número..." min="0" max="9999">
        </div>
        <div class="random-tool">
    <select id="cantidadAzar" class="select-premium-small">
        <option value="" disabled selected>💎 Elige tu Promo</option>
        
        <optgroup label="Básicos">
            <option value="1">1 Boleto - $5</option>
            <option value="5">5 Boletos - $25</option>
        </optgroup>

        <optgroup label="🔥 Súper Ofertas">
            <option value="10">10 Boletos - $45 (Ahorra $5)</option>
            <option value="20">20 Boletos - $80 (Ahorra $20)</option>
            <option value="50">50 Boletos - $180 (¡Súper Precio!)</option>
        </optgroup>

        <optgroup label="👑 VIP (Precio $4 c/u)">
            <option value="60">60 Boletos - $240</option>
            <option value="100">100 Boletos - $400</option>
            <option value="200">200 Boletos - $800</option>
            <option value="500">500 Boletos - $2,000</option>
        </optgroup>
    </select>
    
    <button onclick="elegirAzar()" class="btn-random">🎰 Azar</button>
</div>
    </div>
</div>

<main class="main-layout container">
    
    <section class="boletos-section">
        <div id="loading" class="loading-spin">Cargando boletos...</div>
        <div id="boletosGrid" class="boletos-grid"></div>
    </section>

    <aside class="carrito-panel">
        <div class="carrito-header">
            <h2>🛒 Tu Selección</h2>
           
        </div>
 <button onclick="limpiarSeleccion()" class="btn-clear">
                <i class="fas fa-trash"></i> Borrar Todo
            </button>
        <div class="carrito-body">
            <div class="lista-numeros" id="listaSeleccionados">
                <p class="placeholder-text">Haz clic en los números...</p>
            </div>

            <div class="promo-box">
    <p>🔥 <strong>OFERTAS ESPECIALES:</strong></p>
    <ul>
        <li>1 Boleto x <strong>$5</strong></li>
        <li>10 Boletos x <strong>$45</strong> <small>(Ahorra $5)</small></li>
        <li>20 Boletos x <strong>$80</strong> <small>(Ahorra $20)</small></li>
        <li>50 Boletos x <strong>$180</strong> <small>(¡Súper Precio!)</small></li>
    </ul>
</div>

            <div class="total-box">
                <span>Total a pagar:</span>
                <span class="total-price" id="totalPago">$0 MXN</span>
            </div>

            <div class="form-compra">
                <div class="input-container">
                    <i class="fas fa-user"></i>
                    <input type="text" id="nombreCliente" placeholder="Nombre Completo" required>
                </div>
                
                <div class="input-container">
                    <i class="fas fa-phone"></i>
                    <input type="tel" id="telefonoCliente" placeholder="WhatsApp (10 dígitos)" required pattern="[0-9]{10}">
                </div>
                
                <div class="input-container">
                    <i class="fas fa-map-marker-alt"></i>
                    <select id="estadoMexico" class="select-premium" required>
                        <option value="" disabled selected>Selecciona tu Estado</option>
                        <option value="Aguascalientes">Aguascalientes</option>
                        <option value="Baja California">Baja California</option>
                        <option value="Baja California Sur">Baja California Sur</option>
                        <option value="Campeche">Campeche</option>
                        <option value="Chiapas">Chiapas</option>
                        <option value="Chihuahua">Chihuahua</option>
                        <option value="Ciudad de México">Ciudad de México</option>
                        <option value="Coahuila">Coahuila</option>
                        <option value="Colima">Colima</option>
                        <option value="Durango">Durango</option>
                        <option value="Estado de México">Estado de México</option>
                        <option value="Guanajuato">Guanajuato</option>
                        <option value="Guerrero">Guerrero</option>
                        <option value="Hidalgo">Hidalgo</option>
                        <option value="Jalisco">Jalisco</option>
                        <option value="Michoacán">Michoacán</option>
                        <option value="Morelos">Morelos</option>
                        <option value="Nayarit">Nayarit</option>
                        <option value="Nuevo León">Nuevo León</option>
                        <option value="Oaxaca">Oaxaca</option>
                        <option value="Puebla">Puebla</option>
                        <option value="Querétaro">Querétaro</option>
                        <option value="Quintana Roo">Quintana Roo</option>
                        <option value="San Luis Potosí">San Luis Potosí</option>
                        <option value="Sinaloa">Sinaloa</option>
                        <option value="Sonora">Sonora</option>
                        <option value="Tabasco">Tabasco</option>
                        <option value="Tamaulipas">Tamaulipas</option>
                        <option value="Tlaxcala">Tlaxcala</option>
                        <option value="Veracruz">Veracruz</option>
                        <option value="Yucatán">Yucatán</option>
                        <option value="Zacatecas">Zacatecas</option>
                    </select>
                </div>
                
                <button class="btn-checkout" onclick="procesarCompra()">
                    <i class="fab fa-whatsapp"></i> Apartar y Pagar vía WhatsApp
                </button>
            </div>

            <p class="nota-seguridad"><i class="fas fa-lock"></i> Pago 100% seguro y verificado.</p>
        </div>
    </aside>
</main>

<div id="modalAzar" class="modal">
    <div class="modal-content">
        <h3>🎰 Girando la Ruleta... 🎰</h3>
        <div id="animacionAzar" class="casino-spin"></div>
    </div>
</div>

<footer class="main-footer">
    <p>&copy; 2026 Sorteo Guerrerense. Todos los derechos reservados.</p>
    <p>Juega con responsabilidad.</p>
    <div class="header-actions">
        <a href="admin.php" class="btn btn-link">
            Control Admin
        </a>
</footer>

<script src="script.js"></script>
</body>
</html>