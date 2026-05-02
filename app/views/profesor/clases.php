<?php
// =============================================================================
// Vista: Listado de clases del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::clases():
//   $clases, $gruposDisponibles, $salas, $editarId, $mensaje
// =============================================================================
$vista = 'clases';
require __DIR__ . '/_header.php';
?>

            <div class="etiqueta">AREA PROFESORADO</div>
            <h1>Clases</h1>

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
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($clases)): ?>
                                <tr><td colspan="7" class="vacio-tabla">No hay clases registradas.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($clases as $clase): ?>
                                <?php $editando = $editarId === (int)$clase['id']; ?>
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
                                        <td class="acciones-profesor">
                                            <a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/clases?editar=<?= (int)$clase['id'] ?>">Editar</a>
                                            <form method="post" action="<?= BASE_URL ?>/profesor/clases" onsubmit="return confirm('¿Eliminar esta clase?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id" value="<?= (int)$clase['id'] ?>">
                                                <button type="submit" class="badge badge-anular">Eliminar</button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

<?php require __DIR__ . '/_footer.php'; ?>
