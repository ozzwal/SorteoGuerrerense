<?php
session_start();

if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== "AUTORIZADO") {
    header("Location: login.php");
    exit();
}

include 'conectar.php';

$sentencia = $pdo->query("SELECT * FROM boletos WHERE estado != 'disponible' ORDER BY numero_boleto ASC");
$ventas = $sentencia->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin | Sorteo</title>
<div class="header-flex">
    <h2>📊 Control de Boletos Vendidos</h2>

    <div class="header-actions">
        <a href="index.php" class="btn btn-link">
            🎟 Ver Boletos
        </a>

        <a href="logout.php" class="btn btn-logout">
            🚪 Cerrar Sesión
        </a>
    </div>
</div>
<style>
.header-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

/* Botón link (ir a boletos) */
.btn-link {
    background: #f1c40f;
    color: black;
    text-decoration: none;
}

.btn-link:hover {
    background: #d4ac0d;
}

/* Botón logout */
.btn-logout {
    background: #e74c3c;
    color: white;
    text-decoration: none;
}

.btn-logout:hover {
    background: #c0392b;
}
body {
    padding: 20px;
    background: #121212;
    color: white;
    font-family: 'Segoe UI', sans-serif;
}

.admin-container {
    max-width: 1100px;
    margin: 0 auto;
}

h2 {
    color: #f1c40f;
    margin-bottom: 20px;
}

/* Buscador */
#buscarAdmin {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #2a2a2a;
    color: white;
    margin-bottom: 15px;
}

/* Botones */
.btn {
    padding: 10px 15px;
    border: none;
    cursor: pointer;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
}

.btn-reset {
    background: #555;
    color: white;
}

.btn-reset:hover {
    background: #777;
}

.hidden {
    display: none;
}

/* Tabla */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    background: #1e1e1e;
    border-radius: 10px;
    overflow: hidden;
}

.admin-table th {
    background: #333;
    color: #f1c40f;
    padding: 15px;
}

.admin-table td {
    padding: 12px;
    border-bottom: 1px solid #333;
}

/* Hover fila */
.admin-table tr:hover {
    background: #2a2a2a;
}

/* Estado */
.status-badge {
    background: #f1c40f;
    color: black;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: bold;
}

/* Checkbox */
input[type="checkbox"] {
    transform: scale(1.2);
    cursor: pointer;
}

/* Botón liberar */
.btn-liberar {
    background: #e74c3c;
    color: white;
    padding: 6px 12px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
}

.btn-liberar:hover {
    background: #c0392b;
}
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: #1e1e1e;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    border: 1px solid #333;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0 10px rgba(241,196,15,0.2);
}

.stat-card h3 {
    color: #f1c40f;
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.stat-card p {
    font-size: 1.5rem;
    font-weight: bold;
}
</style>

</head>

<body>

<div class="admin-container">

<h2>📊 Control de Boletos Vendidos</h2>

<input type="text" id="buscarAdmin" placeholder="Buscar cliente...">

<div style="display:flex; gap:10px; margin-bottom:15px;">
    <button id="btnLiberarMasivo" class="btn btn-danger hidden">
        🔓 Liberar (<span id="countMarcados">0</span>)
    </button>

    <button onclick="liberarTodos()" class="btn btn-reset">
        ⚠️ Reset Total
    </button>
    <button onclick="liberarFiltrados()" class="btn btn-danger">
    🔎 Liberar filtrados
</button>
</div>

<table id="tablaAdmin" class="admin-table">
<thead>
<tr>
<th><input type="checkbox" id="checkAll"></th>
<th>Boleto</th>
<th>Cliente</th>
<th>WhatsApp</th>
<th>Estado</th>
<th>Acción</th>
</tr>
</thead>

<tbody>
<?php foreach($ventas as $v): ?>
<tr>

<td>
<input type="checkbox" class="checkBoleto" value="<?php echo $v['numero_boleto']; ?>">
</td>

<td><strong>#<?php echo str_pad($v['numero_boleto'], 4, '0', STR_PAD_LEFT); ?></strong></td>

<td><?php echo htmlspecialchars($v['nombre_cliente'] ?? 'N/A'); ?></td>

<td><?php echo htmlspecialchars($v['telefono'] ?? '-'); ?></td>

<td>
<?php 
    $estado = strtolower($v['estado']);
    $color = $estado === 'vendido' ? '#2ecc71' : '#f1c40f';
?>
<span class="status-badge" style="background: <?php echo $color; ?>;">
    <?php echo strtoupper($estado); ?>
</span>
</td>

<td>
<a href="liberar.php?id=<?php echo $v['numero_boleto']; ?>" 
onclick="return confirm('¿Liberar boleto?')" 
class="btn-liberar">
Liberar
</a>
</td>

</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>

<script>

// 🔎 BUSCADOR
document.getElementById("buscarAdmin").addEventListener("input", function() {
    const filtro = this.value.toLowerCase();
    const filas = document.querySelectorAll("#tablaAdmin tbody tr");

    filas.forEach(fila => {
        const nombre = fila.children[2].textContent.toLowerCase();
        fila.style.display = nombre.includes(filtro) ? "" : "none";
    });
});

// ✅ CHECKBOX
const btn = document.getElementById("btnLiberarMasivo");
const count = document.getElementById("countMarcados");

function actualizar() {
    const seleccionados = document.querySelectorAll(".checkBoleto:checked");
    count.textContent = seleccionados.length;
    btn.classList.toggle("hidden", seleccionados.length === 0);
}

document.getElementById("checkAll").addEventListener("change", function() {
    document.querySelectorAll(".checkBoleto").forEach(c => c.checked = this.checked);
    actualizar();
});

document.addEventListener("change", e => {
    if (e.target.classList.contains("checkBoleto")) actualizar();
});

// 🔓 LIBERAR MASIVO
btn.addEventListener("click", () => {
    const seleccionados = [];

    document.querySelectorAll(".checkBoleto:checked").forEach(c => {
        seleccionados.push(c.value);
    });

    if (!confirm("¿Liberar " + seleccionados.length + " boletos?")) return;

    fetch('procesar_admin.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'accion=liberar_multiples&ids=' + seleccionados.join(',')
    })
    .then(r=>r.json())
    .then(res=>{
        if(res.success){
            alert("✅ Liberados correctamente");
            location.reload();
        }
    });
});

// ⚠️ RESET
function liberarTodos() {
    if (!confirm("¿Resetear todo?")) return;

    fetch('procesar_admin.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'accion=liberar_todo'
    })
    .then(r=>r.json())
    .then(res=>{
        if(res.success){
            alert("✅ Sistema reiniciado");
            location.reload();
        }
    });
}
// =============================
// 🔎 LIBERAR SOLO FILTRADOS
// =============================
function liberarFiltrados() {
    const filtro = document.getElementById("buscarAdmin").value.toLowerCase();
    const filas = document.querySelectorAll("#tablaAdmin tbody tr");

    const ids = [];

    filas.forEach(fila => {
        const nombre = fila.children[2]?.textContent.toLowerCase() || "";

        // 🔥 MISMA LÓGICA QUE EL BUSCADOR
        if (nombre.includes(filtro)) {
            const checkbox = fila.querySelector(".checkBoleto");
            if (checkbox) {
                ids.push(checkbox.value);
            }
        }
    });

    if (ids.length === 0) {
        alert("⚠️ No hay resultados para liberar");
        return;
    }

    if (!confirm("¿Liberar " + ids.length + " boletos filtrados?")) return;

    fetch('procesar_admin.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'accion=liberar_multiples&ids=' + ids.join(',')
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("✅ Boletos liberados correctamente");
            location.reload();
        } else {
            alert("❌ Error: " + data.message);
        }
    })
    .catch(() => alert("❌ Error de conexión"));
}
// =============================
// 📊 CALCULAR ESTADÍSTICAS
// =============================


</script>

</body>
</html>