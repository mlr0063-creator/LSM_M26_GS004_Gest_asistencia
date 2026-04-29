<?php $titulo = 'Posibles Alumnos'; $seccion = 'posibles'; require ROOT . '/app/views/admin/partials/header.php'; ?>

<div class="etiqueta">ADMINISTRACION</div>
<h1>Posibles alumnos</h1>

<section class="tarjetas tarjetas-profesor">
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Total leads</div><div class="tarjeta-valor-grande"><?= $metricas['total'] ?></div></article>
    <article class="tarjeta tarjeta-roja"><div class="tarjeta-etiqueta">Clase de prueba</div><div class="tarjeta-valor-grande"><?= $metricas['clase_prueba'] ?></div></article>
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Interes intensivo</div><div class="tarjeta-valor-grande"><?= $metricas['intensivo'] ?></div></article>
    <article class="tarjeta tarjeta-roja"><div class="tarjeta-etiqueta">Ex alumnos</div><div class="tarjeta-valor-grande"><?= $metricas['ex_alumno'] ?></div></article>
</section>

<section class="profesor-seccion">
    <div class="admin-topbar">
        <div class="titulo-seccion">Listado de leads</div>
            <div class="acciones-topbar">
                <a class="boton-principal boton-profesor boton-auto boton-icono" href="<?= BASE_URL ?>/admin/alumnos/crear" title="Nuevo posible alumno">&#43;</a>
                <a href="#" onclick="toggleFiltros(); return false;" class="boton-icono" title="Filtrar">&#9776;</a>
            </div>    
    </div>
    <div class="tabla-scroll">

<!-- Añado filtro para tabla-->
    <div id= "panel-filtros" style="display: <?= isset($_GET['mostrar_filtros']) || !empty($_GET) ? 'block' : 'none' ?>;">
        <form method="GET" action="<?= BASE_URL ?>/admin/posibles">
            <div class="profesor-form-grid profesor-form-grid-amplio" >
                    <input type="text" name="nombre" placeholder="Nombre"
                        value="<?= htmlspecialchars($_GET['nombre'] ?? '') ?>">
                    <input type="text" name="email" placeholder="Email"
                        value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
                    <input type="text" name="telefono" placeholder="Teléfono"
                        value="<?= htmlspecialchars($_GET['telefono'] ?? '') ?>">
                    <select name="nivel">
                        <option value="">Nivel</option>
                        <option value="iniciacion">Iniciación</option>
                        <option value="intermedio">Intermedio</option>
                        <option value="avanzado">Avanzado</option>
                    </select>
                    <select name="tipo_interes">
                        <option value="">Tipo interés</option>
                        <option value="intensivo">Intensivo</option>
                        <option value="ex_alumno">Ex alumno</option>
                    </select>
                    <select name="clase_prueba">
                        <option value="">Clase prueba</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
            </div>

            <div id="filtros-extra"
     style="display: <?= (!empty($_GET['fecha_interes']) || !empty($_GET['fecha_primera_clase']) || !empty($_GET['fecha_registro'])) ? 'grid' : 'none' ?>;"
     class="filtros-extra-grid">
                    <div>
                        <label>Fecha interés</label>
                        <input type="date" name="fecha_interes"
                                    value="<?= htmlspecialchars($_GET['fecha_interes'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Primera clase</label>
                        <input type="date" name="fecha_primera_clase"
                                    value="<?= htmlspecialchars($_GET['fecha_primera_clase'] ?? '') ?>">
                    </div>
                    <div>
                        <label>Fecha registro</label>
                        <input type="date" name="fecha_registro"
                                    value="<?= htmlspecialchars($_GET['fecha_registro'] ?? '') ?>">
                    </div>
            </div>
              

            <div class="acciones-filtros">    
                <button class="boton-principal boton-auto">Filtrar</button>
                <a href="#" onclick="toggleMasFiltros(); return false;" class="badge badge-limpiar" title="Mostrar más filtros">Mostrar más filtros</a>           
                <a href="<?= BASE_URL ?>/admin/posibles?mostrar_filtros=1" class="badge badge-limpiar">Limpiar</a>
            </div>
        </form>
    </div>

        <table class="tabla-profesor">
            <thead><tr><th>Nombre y apellidos</th><th>Email</th><th>Telefono</th><th>Nivel</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php if (empty($alumnos)): ?><tr><td colspan="5" class="vacio-tabla">No hay posibles alumnos.</td></tr><?php endif; ?>
                <?php foreach ($alumnos as $alumno): ?>
                    <tr>
                        <td><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']) ?></td>
                        <td><?= htmlspecialchars($alumno['email'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($alumno['telefono'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($alumno['nivel'] ?: '-') ?></td>
                        <td class="acciones-profesor">
                            <a class="badge badge-accion" href="<?= BASE_URL ?>/admin/alumnos/detalle?id=<?= (int)$alumno['id'] ?>&origen=posibles">Ver detalle</a>
                            <a class="badge badge-anular" title="Editar alumno" href="<?= BASE_URL ?>/admin/alumnos/editar?id=<?= (int)$alumno['id'] ?>"> &#9998</a>
                            <form method="POST" action="<?= BASE_URL ?>/admin/alumnos/eliminar">
                                <input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>">
                                <button type="submit"class="badge badge-eliminar"onclick="return confirm('¿Eliminar este posible alumno?')">🗑
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Script para boton de filtro -->
<script>
function toggleFiltros() {
    const panel = document.getElementById('panel-filtros');
    if (!panel) return; // evita errores

    panel.style.display = (panel.style.display === 'none') ? 'block' : 'none';
}
</script>
<!-- Script para filtros extra -->
<script>
function toggleMasFiltros() {
    const panel = document.getElementById('filtros-extra');
    if (!panel) return;

    panel.style.display = (panel.style.display === 'none') ? 'grid' : 'none';
}
</script>

<?php require ROOT . '/app/views/admin/partials/footer.php'; ?>
