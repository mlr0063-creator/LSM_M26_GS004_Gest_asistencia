<?php $titulo = 'Gestionar Evento'; $seccion = 'especiales'; require ROOT . '/app/views/admin/partials/header.php'; ?>

<div class="etiqueta">ADMINISTRACION</div>
<h1>Gestionar evento</h1>

<section class="profesor-seccion">
    <div class="titulo-seccion"><?= htmlspecialchars($evento['nombre']) ?></div>
    <p><strong>Tipo:</strong> <?= htmlspecialchars(str_replace('_', ' ', $evento['tipo'])) ?></p>
    <p><strong>Fecha:</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($evento['fecha']))) ?></p>
    <p><strong>Descripcion:</strong> <?= htmlspecialchars($evento['descripcion'] ?: 'Sin descripcion') ?></p>
</section>

<section class="profesor-seccion">
    <div class="admin-topbar">
        <div class="titulo-seccion">Alumnos inscritos</div>
        <a class="badge badge-anular" href="<?= BASE_URL ?>/admin/especiales">Volver</a>
    </div>
    <div class="tabla-scroll">
        <table class="tabla-profesor">
            <thead><tr><th>Alumno</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php if (empty($alumnos)): ?><tr><td colspan="2" class="vacio-tabla">No hay alumnos inscritos.</td></tr><?php endif; ?>
                <?php foreach ($alumnos as $alumno): ?>
                    <tr>
                        <td><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']) ?></td>
                        <td>
                            <form method="post" action="<?= BASE_URL ?>/admin/especiales/quitar-alumno" onsubmit="return confirm('¿Quitar este alumno del evento?');">
                                <input type="hidden" name="evento_id" value="<?= (int)$evento['id'] ?>">
                                <input type="hidden" name="alumno_id" value="<?= (int)$alumno['id'] ?>">
                                <button type="submit" class="badge badge-anular">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require ROOT . '/app/views/admin/partials/footer.php'; ?>
