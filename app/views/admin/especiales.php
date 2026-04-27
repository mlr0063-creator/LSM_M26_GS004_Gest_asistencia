<?php $titulo = 'Grupos Especiales'; $seccion = 'especiales'; require ROOT . '/app/views/admin/partials/header.php'; ?>

<div class="etiqueta">ADMINISTRACION</div>
<h1>Eventos especiales</h1>

<section class="tarjetas tarjetas-profesor">
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Total eventos</div><div class="tarjeta-valor-grande"><?= $metricas['total'] ?></div></article>
    <article class="tarjeta tarjeta-roja"><div class="tarjeta-etiqueta">Intensivos</div><div class="tarjeta-valor-grande"><?= $metricas['intensivos'] ?></div></article>
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Salidas</div><div class="tarjeta-valor-grande"><?= $metricas['salidas'] ?></div></article>
</section>

<section class="admin-group-grid">
    <?php if (empty($eventos)): ?><p class="vacio">No hay eventos especiales registrados.</p><?php endif; ?>
    <?php foreach ($eventos as $evento): ?>
        <?php $ocupacion = ((int)$evento['plazas_maximas'] > 0) ? min(100, (int)round(((int)$evento['apuntados'] / (int)$evento['plazas_maximas']) * 100)) : 0; ?>
        <article class="admin-event-card">
            <div class="admin-group-head">
                <div>
                    <h2><?= htmlspecialchars($evento['nombre']) ?></h2>
                    <p><?= htmlspecialchars(date('d/m/Y', strtotime($evento['fecha']))) ?></p>
                </div>
                <span class="badge badge-accion"><?= htmlspecialchars(str_replace('_', ' ', $evento['tipo'])) ?></span>
            </div>
            <p><?= htmlspecialchars($evento['descripcion'] ?: 'Sin descripcion') ?></p>
            <div class="admin-progress"><div style="width: <?= $ocupacion ?>%"></div></div>
            <p><?= (int)$evento['apuntados'] ?> inscritos / <?= (int)$evento['plazas_maximas'] ?> plazas</p>
            <a class="badge badge-accion" href="<?= BASE_URL ?>/admin/especiales/gestionar?id=<?= (int)$evento['id'] ?>">Gestionar alumnos</a>
        </article>
    <?php endforeach; ?>
</section>

<?php require ROOT . '/app/views/admin/partials/footer.php'; ?>
