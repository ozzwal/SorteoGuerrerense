<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Reserva Exitosa! | Sorteo Guerrerense</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-confirm">

<div class="confirm-container">
    <div class="card-success">
        <div class="check-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>¡Reserva Recibida!</h1>
        <p class="msg-principal">Tus boletos han sido apartados en nuestro sistema.</p>

        <div class="pasos-instrucciones">
            <h3>¿Qué sigue ahora?</h3>
            <div class="paso">
                <span class="num">1</span>
                <p>Envía el mensaje automático por <strong>WhatsApp</strong>.</p>
            </div>
            <div class="paso">
                <span class="num">2</span>
                <p>Te responderemos con los <strong>números de cuenta</strong> para el depósito.</p>
            </div>
            <div class="paso">
                <span class="num">3</span>
                <p>Envía tu <strong>comprobante de pago</strong> y ¡listo!</p>
            </div>
        </div>

        <div class="botones-finales">
            <a href="index.php" class="btn-regresar">
                <i class="fas fa-arrow-left"></i> Volver al inicio
            </a>
        </div>
    </div>
</div>

<style>
/* Estilos específicos para la página de confirmación */
.bg-confirm {
    background: radial-gradient(circle, #1a1a1a 0%, #000 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.confirm-container {
    padding: 20px;
    max-width: 500px;
    width: 100%;
}

.card-success {
    background: #1e1e1e;
    padding: 40px;
    border-radius: 20px;
    text-align: center;
    border-top: 5px solid #f1c40f;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

.check-icon {
    font-size: 4rem;
    color: #2ecc71;
    margin-bottom: 20px;
}

.card-success h1 { color: white; margin-bottom: 10px; }
.msg-principal { color: #bbb; margin-bottom: 30px; }

.pasos-instrucciones {
    text-align: left;
    background: #121212;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.pasos-instrucciones h3 {
    color: #f1c40f;
    margin-bottom: 15px;
    font-size: 1rem;
    text-transform: uppercase;
}

.paso {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 12px;
}

.num {
    background: #f1c40f;
    color: black;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.paso p { font-size: 0.95rem; color: #ddd; }

.btn-regresar {
    display: inline-block;
    padding: 12px 25px;
    background: #333;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.btn-regresar:hover { background: #444; }
</style>

</body>
</html>