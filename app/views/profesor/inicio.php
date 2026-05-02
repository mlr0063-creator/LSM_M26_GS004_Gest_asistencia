<?php
// =============================================================================
// Vista: Panel de inicio del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::showPanel():
//   $gruposActivos, $alumnosActivos, $proximasClases, $mensaje
// =============================================================================
$vista = 'inicio';
require __DIR__ . '/_header.php';
?>

            <div class="etiqueta">PANEL DE PROFESORADO</div>
            <h1>Gestion diaria del aula</h1>

            <section class="tarjetas tarjetas-profesor">
                <article class="tarjeta tarjeta-roja">
                    <div class="tarjeta-etiqueta">Grupos activos</div>
                    <div class="tarjeta-valor-grande"><?= (int)$gruposActivos ?></div>
                    <div class="tarjeta-sub">Sesiones activas en tu planificacion</div>
                </article>
                <article class="tarjeta tarjeta-negra">
                    <div class="tarjeta-etiqueta">Alumnado vinculado</div>
                    <div class="tarjeta-valor-grande"><?= (int)$alumnosActivos ?></div>
                    <div class="tarjeta-sub">Personas asignadas a tus grupos</div>
                </article>
                <article class="tarjeta tarjeta-roja">
                    <div class="tarjeta-etiqueta">Proximas clases</div>
                    <div class="tarjeta-valor-grande"><?= count($proximasClases) ?></div>
                    <div class="tarjeta-sub">Vista rapida de agenda inmediata</div>
                </article>
            </section>

            <!-- Tarjetas de inicio -->
            <section class="profesor-grid">

                <a class="profesor-card-link" href="<?= BASE_URL ?>/profesor/asistencia">
                    <article class="profesor-card">
                        <i class="fas fa-check-circle icono-card"></i>
                        <div class="titulo-seccion">Asistencia</div>
                    </article>
                </a>

                <a class="profesor-card-link" href="<?= BASE_URL ?>/profesor/grupos">
                    <article class="profesor-card">
                        <i class="fas fa-users icono-card"></i>
                        <div class="titulo-seccion">Grupos</div>
                        <p>Gestion de horarios, grupos y salas.</p>
                    </article>
                </a>

                <a class="profesor-card-link" href="<?= BASE_URL ?>/profesor/alumnos">
                    <article class="profesor-card">
                        <i class="fas fa-user-graduate icono-card"></i>
                        <div class="titulo-seccion">Alumnos</div>
                        <p>Alta, asignacion de grupo.</p>
                    </article>
                </a>

                <a class="profesor-card-link" href="<?= BASE_URL ?>/profesor/clases">
                    <article class="profesor-card">
                        <i class="fas fa-chalkboard-teacher icono-card"></i>
                        <div class="titulo-seccion">Clases</div>
                        <p>Gestion de clases, sala y aforo.</p>
                    </article>
                </a>

                <a class="profesor-card-link" href="<?= BASE_URL ?>/profesor/calendario">
                    <article class="profesor-card">
                        <i class="fas fa-calendar-alt icono-card"></i>
                        <div class="titulo-seccion">Calendario</div>
                        <p>Vista mensual de tus clases.</p>
                    </article>
                </a>

            </section>

            <section class="profesor-seccion">
                <div class="titulo-seccion">
                    <i class="fas fa-calendar-alt icono-titulo"></i>
                    Agenda inmediata
                </div>

                <?php if (empty($proximasClases)): ?>
                    <p class="vacio">
                        <i class="fas fa-calendar-times icono-vacio"></i>
                        No hay clases programadas por ahora.
                    </p>
                <?php else: ?>
                    <div class="lista-clases">
                        <?php foreach ($proximasClases as $clase): ?>
                            <article class="fila-clase">
                                <div class="caja-fecha">
                                    <i class="fas fa-calendar-day icono-fecha"></i>
                                    <div class="dia-numero"><?= date('d', strtotime($clase['fecha'])) ?></div>
                                    <div class="mes"><?= strtoupper(date('M', strtotime($clase['fecha']))) ?></div>
                                </div>

                                <div class="info-clase">
                                    <div class="nombre-clase">
                                        <i class="fas fa-chalkboard icono-clase"></i>
                                        <?= htmlspecialchars($clase['nombre']) ?>
                                    </div>

                                    <div class="detalles-clase">
                                        <i class="fas fa-info-circle icono-detalle"></i>
                                        <?= htmlspecialchars(ucfirst($clase['tipo'])) ?> &middot; <?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5)) ?> &middot; <?= htmlspecialchars($clase['sala'] ?? 'Sin sala') ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

<?php require __DIR__ . '/_footer.php'; ?>
