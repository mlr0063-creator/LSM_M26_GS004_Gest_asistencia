<?php
// =============================================================================
// Vista: Listado de clases del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::clases():
//   $clases, $gruposDisponibles, $salas, $editarId, $mensaje, $observacionesPorClase
// =============================================================================
$vista = 'clases';
require __DIR__ . '/_header.php';
$esAdminVista = (($_SESSION['usuario_rol'] ?? '') === 'admin');
// Admin -> ultima columna = Acciones (Editar/Eliminar). Profesor -> Observaciones del grupo.
$totalColumnas = 7; // Grupo, Fecha, Horario, Sala, Cupo, Estado, [Acciones | Observaciones]
?>

            <div class="etiqueta">AREA PROFESORADO</div>
            <h1>Clases</h1>
            <section class="profesor-seccion">
    <div class="titulo-seccion">Control de asistencia</div>

    <?php if (empty($proximasClases)): ?>
        <p class="vacio">No tienes clases programadas.</p>
    <?php else: ?>
        <div class="asist-grid">
            <?php foreach ($proximasClases as $clase): ?>
                <a class="asist-card" href="<?= BASE_URL ?>/profesor/asistencia?clase_id=<?= (int)$clase['id'] ?>">
                    <div class="asist-card-icono">
                        <span class="asist-emoji">🎬</span>
                    </div>

                    <div class="asist-card-fecha">
                        <span class="asist-dia-numero"><?= date('d', strtotime($clase['fecha'])) ?></span>
                        <span class="asist-mes"><?= strtoupper(date('M', strtotime($clase['fecha']))) ?></span>
                    </div>

                    <div class="asist-card-grupo">
                        <?= htmlspecialchars($clase['grupo_nombre']) ?>
                        <span class="asist-alumnos">👥 <?= (int)$clase['total_alumnos'] ?></span>
                    </div>

                    <div class="asist-card-meta">
                        <span>🕒 <?= substr($clase['hora_inicio'], 0, 5) ?></span>
                        <span>📍 <?= htmlspecialchars($clase['sala_nombre'] ?? '-') ?></span>
                    </div>
                    
                </a>
            <?php endforeach; ?>
        </div>
        <div class="paginacion-clases-pro">
    <?php if (($pagina ?? 1) > 1): ?>
        <a class="pag-btn" href="<?= BASE_URL ?>/profesor/clases?pagina=<?= $pagina - 1 ?>">
            ← Anterior
        </a>
    <?php else: ?>
        <span class="pag-btn pag-disabled">← Anterior</span>
    <?php endif; ?>

    <span class="pag-numero">
        Página <?= $pagina ?? 1 ?>
    </span>

    <?php if (count($proximasClases) === 4): ?>
        <a class="pag-btn" href="<?= BASE_URL ?>/profesor/clases?pagina=<?= ($pagina ?? 1) + 1 ?>">
            Siguiente →
        </a>
    <?php else: ?>
        <span class="pag-btn pag-disabled">Siguiente →</span>
    <?php endif; ?>
</div>
    <?php endif; ?>
</section>

            <?php if (!$esAdminVista): ?>
                <p class="aviso aviso-info">Las clases las programa el administrador. Aqui puedes consultarlas y dejar observaciones de cada sesion.</p>
            <?php endif; ?>

            <section class="profesor-seccion">
                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Fecha</th>
                                <th>Horario</th>
                                <th>Sala</th>
                                <th>Cupo</th>
                                <th>Estado</th>
                                <?php if ($esAdminVista): ?>
                                    <th>Acciones</th>
                                <?php else: ?>
                                    <th>Observaciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($clases)): ?>
                                <tr><td colspan="<?= $totalColumnas ?>" class="vacio-tabla">No hay clases registradas.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($clases as $clase): ?>
                                <?php $editando = $esAdminVista && $editarId === (int)$clase['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-clase-' . (int)$clase['id']; ?>
                                        <td>
                                            <form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/clases">
                                                <input type="hidden" name="accion" value="actualizar">
                                                <input type="hidden" name="id" value="<?= (int)$clase['id'] ?>">
                                            </form>
                                            <select form="<?= $formId ?>" name="grupo_id" required>
                                                <?php foreach ($gruposDisponibles as $grupo): ?>
                                                    <option value="<?= (int)$grupo['id'] ?>"<?= (int)$clase['grupo_id'] === (int)$grupo['id'] ? ' selected' : '' ?>><?= htmlspecialchars($grupo['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td><input form="<?= $formId ?>" type="date" name="fecha" value="<?= htmlspecialchars($clase['fecha']) ?>" required></td>
                                        <td><input form="<?= $formId ?>" type="time" name="hora_inicio" value="<?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5)) ?>" required title="Hora de la clase"></td>
                                        <td>
                                            <select form="<?= $formId ?>" name="sala_id" required>
                                                <?php foreach ($salas as $sala): ?>
                                                    <option value="<?= (int)$sala['id'] ?>"<?= (int)$clase['sala_id'] === (int)$sala['id'] ? ' selected' : '' ?>><?= htmlspecialchars($sala['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td><input form="<?= $formId ?>" type="number" name="cupo_maximo" min="1" value="<?= (int)$clase['cupo_maximo'] ?>" required></td>
                                        <td>
                                            <select form="<?= $formId ?>" name="estado" required>
                                                <option value="programada"<?= $clase['estado'] === 'programada' ? ' selected' : '' ?>>Programada</option>
                                                <option value="cancelada"<?= $clase['estado'] === 'cancelada' ? ' selected' : '' ?>>Cancelada</option>
                                                <option value="realizada"<?= $clase['estado'] === 'realizada' ? ' selected' : '' ?>>Realizada</option>
                                            </select>
                                        </td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/clases">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><strong><?= htmlspecialchars($clase['grupo_nombre']) ?></strong><div class="tabla-subdato"><?= htmlspecialchars($clase['grupo_tipo']) ?></div></td>
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($clase['fecha']))) ?></td>
                                        <td><?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5) . ' - ' . substr($clase['hora_fin'], 0, 5)) ?></td>
                                        <td><?= htmlspecialchars($clase['sala_nombre'] ?: '-') ?></td>
                                        <td><?= (int)$clase['cupo_maximo'] ?></td>
                                        <td><?= htmlspecialchars($clase['estado']) ?></td>
                                        <?php if ($esAdminVista): ?>
                                            <td class="acciones-profesor">
                                                <a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/clases?editar=<?= (int)$clase['id'] ?>">Editar</a>
                                                <form method="post" action="<?= BASE_URL ?>/profesor/clases" onsubmit="return confirm('¿Eliminar esta clase?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?= (int)$clase['id'] ?>">
                                                    <button type="submit" class="badge badge-anular">Eliminar</button>
                                                </form>
                                            </td>
                                        <?php else: ?>
                                            <td class="celda-observaciones">
                                                <?php $obsClase = $observacionesPorClase[(int)$clase['id']] ?? []; ?>
                                                <?php if (empty($obsClase)): ?>
                                                    <p class="obs-vacio">Sin observaciones</p>
                                                <?php else: ?>
                                                    <ul class="obs-lista obs-lista-visible">
                                                        <?php foreach ($obsClase as $obs): ?>
                                                            <li class="obs-item">
                                                                <div class="obs-meta">&#128197; <?= htmlspecialchars(date('d/m/Y H:i', strtotime($obs['fecha_creacion']))) ?></div>
                                                                <div class="obs-texto"><?= nl2br(htmlspecialchars($obs['texto'])) ?></div>
                                                                <?php if ($esAdminVista || $obs['profesor_id'] === ($_SESSION['usuario_id'] ?? '')): ?>
                                                                    <form method="post" action="<?= BASE_URL ?>/profesor/clases" class="obs-eliminar" onsubmit="return confirm('¿Eliminar esta observacion?');">
                                                                        <input type="hidden" name="accion" value="eliminar_observacion">
                                                                        <input type="hidden" name="observacion_id" value="<?= (int)$obs['id'] ?>">
                                                                        <button type="submit" class="badge badge-anular" title="Eliminar">&#128465;</button>
                                                                    </form>
                                                                <?php endif; ?>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>

                                                <details class="obs-anadir">
                                                    <summary class="obs-boton-anadir">&#43; Anadir observacion</summary>
                                                    <form method="post" action="<?= BASE_URL ?>/profesor/clases" class="form-observaciones">
                                                        <input type="hidden" name="accion" value="observaciones">
                                                        <input type="hidden" name="destino_id" value="<?= (int)$clase['id'] ?>">
                                                        <textarea name="texto" rows="2" required placeholder="Escribe tu observacion..."></textarea>
                                                        <button type="submit" class="badge badge-accion">&#128190; Guardar</button>
                                                    </form>
                                                </details>
                                            </td>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

<?php require __DIR__ . '/_footer.php'; ?>
