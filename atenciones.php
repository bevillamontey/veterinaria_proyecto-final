<?php
require_once 'includes/data.php';
require_login();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$msg = '';
$rol = $_SESSION['rol'];

if ($action === 'save') {
    if ($rol !== 'Veterinario' && $rol !== 'Administrador') {
        $msg = 'No tienes permiso para registrar atenciones.';
    } else {
        q_exec($pdo, "INSERT INTO atenciones (id_mascota, id_usuario, diagnostico, tratamiento, observaciones) VALUES (?,?,?,?,?)",
               [(int)$_POST['id_mascota'], (int)$_SESSION['id_usuario'],
                trim($_POST['diagnostico']), trim($_POST['tratamiento']), trim($_POST['observaciones'])]);
        $msg = 'Atención registrada correctamente.';
    }
    $action = '';
}

$mascotas = q_all($pdo, "SELECT id_mascota, nombre FROM mascotas ORDER BY nombre");
$lista = q_all($pdo, "SELECT a.*, m.nombre AS mascota, u.nombre AS veterinario 
                     FROM atenciones a 
                     JOIN mascotas m ON a.id_mascota=m.id_mascota 
                     JOIN usuarios u ON a.id_usuario=u.id_usuario 
                     ORDER BY a.fecha DESC");

require 'includes/header.php';
?>
<div class="page-title"><a class="back" href="dashboard.php">← Volver al panel</a><h1>Atenciones veterinarias</h1><p>Registro de diagnóstico, tratamiento y observaciones.</p></div>
<?php if ($msg): ?><p class="ok"><?= $msg ?></p><?php endif; ?>

<?php if (in_array($rol, ['Veterinario','Administrador'])): ?>
<section class="section">
  <h2>Registrar atención</h2>

  <!-- INICIO MEMENTO: Banner de restauración -->
  <div id="memento-banner" style="display:none; background-color: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #ffeeba; align-items: center; justify-content: space-between; flex-wrap: wrap;">
      <div>
          <strong>⚠️ ¡Atención!</strong> Se detectó un borrador de una atención sin guardar. 
      </div>
      <div style="margin-top: 10px;">
          <button type="button" id="btn-restaurar" style="background: #176b87; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; margin-right: 10px;">Restaurar borrador</button>
          <button type="button" id="btn-descartar" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Descartar</button>
      </div>
  </div>
  <!-- FIN MEMENTO -->

  <form class="form" method="post" action="atenciones.php" id="form-atencion">
    <input type="hidden" name="action" value="save">
    
    <label>Mascota</label>
    <select name="id_mascota" id="memento-mascota" required>
      <?php foreach ($mascotas as $m): ?>
        <option value="<?= $m['id_mascota'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    
    <label>Diagnóstico</label>
    <textarea name="diagnostico" id="memento-diagnostico" rows="2" required></textarea>
    
    <label>Tratamiento</label>
    <textarea name="tratamiento" id="memento-tratamiento" rows="2" required></textarea>
    
    <label>Observaciones</label>
    <textarea name="observaciones" id="memento-observaciones" rows="2"></textarea>
    
    <button type="submit">Registrar atención</button>
  </form>
</section>
<?php endif; ?>

<section class="section">
  <h2>Historial de atenciones</h2>
  <div class="table-box"><table>
    <tr><th>Fecha</th><th>Mascota</th><th>Veterinario</th><th>Diagnóstico</th><th>Tratamiento</th><th>Observaciones</th></tr>
    <?php foreach ($lista as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['fecha']) ?></td>
        <td><?= htmlspecialchars($a['mascota']) ?></td>
        <td><?= htmlspecialchars($a['veterinario']) ?></td>
        <td><?= htmlspecialchars($a['diagnostico']) ?></td>
        <td><?= htmlspecialchars($a['tratamiento']) ?></td>
        <td><?= htmlspecialchars($a['observaciones']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table></div>
</section>

<!-- INICIO LÓGICA MEMENTO (JAVASCRIPT) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-atencion');
    if (!form) return; // Si el usuario no es veterinario/admin, no hace nada

    const campoMascota = document.getElementById('memento-mascota');
    const campoDiagnostico = document.getElementById('memento-diagnostico');
    const campoTratamiento = document.getElementById('memento-tratamiento');
    const campoObservaciones = document.getElementById('memento-observaciones');

    const banner = document.getElementById('memento-banner');
    const btnRestaurar = document.getElementById('btn-restaurar');
    const btnDescartar = document.getElementById('btn-descartar');

    // Clave única para guardar en el navegador
    const STORAGE_KEY = 'memento_borrador_atencion';

    // 1. Detectar si hay un borrador guardado al cargar la página
    const borradorGuardado = localStorage.getItem(STORAGE_KEY);
    if (borradorGuardado) {
        banner.style.display = 'flex'; // Mostrar la alerta
    }

    // 2. Guardar el estado (Originator) cada vez que se escribe
    function guardarBorrador() {
        const estado = {
            mascota: campoMascota.value,
            diagnostico: campoDiagnostico.value,
            tratamiento: campoTratamiento.value,
            observaciones: campoObservaciones.value
        };

        // Solo guarda si hay algo escrito en los textareas para no guardar vacíos
        if (estado.diagnostico || estado.tratamiento || estado.observaciones) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(estado));
        }
    }

    // Escuchar cambios en los campos
    campoMascota.addEventListener('change', guardarBorrador);
    campoDiagnostico.addEventListener('input', guardarBorrador);
    campoTratamiento.addEventListener('input', guardarBorrador);
    campoObservaciones.addEventListener('input', guardarBorrador);

    // 3. Restaurar el estado (Caretaker)
    btnRestaurar.addEventListener('click', function() {
        const estado = JSON.parse(borradorGuardado);
        if (estado) {
            campoMascota.value = estado.mascota;
            campoDiagnostico.value = estado.diagnostico;
            campoTratamiento.value = estado.tratamiento;
            campoObservaciones.value = estado.observaciones;
        }
        banner.style.display = 'none'; // Ocultar alerta
    });

    // 4. Descartar el borrador
    btnDescartar.addEventListener('click', function() {
        localStorage.removeItem(STORAGE_KEY);
        banner.style.display = 'none';
    });

    // 5. Limpiar el Memento después de guardar exitosamente en la Base de Datos
    form.addEventListener('submit', function() {
        localStorage.removeItem(STORAGE_KEY);
    });
});
</script>
<!-- FIN LÓGICA MEMENTO -->
<?php require 'includes/footer.php'; ?>