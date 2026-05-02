<?php
// =============================================================================
// Vista: Listado de alumnos del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::alumnos():
//   $alumnos, $gruposDisponibles, $editarId, $observacionesPorAlumno, $mensaje
// =============================================================================
$vista = 'alumnos';
require __DIR__ . '/_header.php';
$esAdminVista = (($_SESSION['usuario_rol'] ?? '') === 'admin');
?>

            <div class="etiqueta">AREA PROFESORADO</div>
            <div class="alumnos-head">
                <h1>Alumnos</h1>
                <i class="fas fa-user-graduate icono-card"></i>
            </div>

            <section class="profesor-seccion">
                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Telefono</th>
                                <th>Estado</th>
                                <th>Grupo</th>
                                <th>Observaciones</th>
                                <?php if ($esAdminVista): ?><th>Acciones</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($alumnos)): ?>
                                <tr><td colspan="<?= $esAdminVista ? 8 : 7 ?>" class="vacio-tabla">No hay alumnos disponibles.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($alumnos as $alumno): ?>
                                <?php $editando = $esAdminVista && $editarId === (int)$alumno['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-alumno-' . (int)$alumno['id']; ?>
                                        <td><?= (int)$alumno['id'] ?><form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/alumnos"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>"></form></td>
                                        <td class="celda-doble"><input form="<?= $formId ?>" type="text" name="nombre" value="<?= htmlspecialchars($alumno['nombre']) ?>" required><input form="<?= $formId ?>" type="text" name="apellidos" value="<?= htmlspecialchars($alumno['apellidos']) ?>" required></td>
                                        <td><input form="<?= $formId ?>" type="email" name="email" value="<?= htmlspecialchars($alumno['email'] ?? '') ?>"></td>
                                        <td><input form="<?= $formId ?>" type="text" name="telefono" value="<?= htmlspecialchars($alumno['telefono'] ?? '') ?>"></td>
                                        <td>
                                            <select form="<?= $formId ?>" name="estado">
                                                <option value="posible"<?= $alumno['estado'] === 'posible' ? ' selected' : '' ?>>Posible</option>
                                                <option value="matriculado"<?= $alumno['estado'] === 'matriculado' ? ' selected' : '' ?>>Matriculado</option>
                                                <option value="baja"<?= $alumno['estado'] === 'baja' ? ' selected' : '' ?>>Baja</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select form="<?= $formId ?>" name="grupo_id">
                                                <option value="0">Sin grupo</option>
                                                <?php foreach ($gruposDisponibles as $grupo): ?>
                                                    <option value="<?= (int)$grupo['id'] ?>"<?= (int)($alumno['grupo_id'] ?? 0) === (int)$grupo['id'] ? ' selected' : '' ?>><?= htmlspecialchars($grupo['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="celda-observaciones"><span class="tabla-subdato"><?= count($observacionesPorAlumno[(int)$alumno['id']] ?? []) ?> observ.</span></td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/alumnos">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><?= (int)$alumno['id'] ?></td>
                                        <td><?= htmlspecialchars(trim($alumno['nombre'] . ' ' . $alumno['apellidos'])) ?></td>
                                        <td><?= htmlspecialchars($alumno['email'] ?: '-') ?></td>
                                        <td><?= htmlspecialchars($alumno['telefono'] ?: '-') ?></td>
                                        <td><?= htmlspecialchars($alumno['estado']) ?></td>
                                        <td><?= htmlspecialchars($alumno['grupo_nombre'] ?: 'Sin grupo') ?></td>
                                        <td class="celda-observaciones">
                                            <?php $obsAlumno = $observacionesPorAlumno[(int)$alumno['id']] ?? []; ?>
                                            <?php if (empty($obsAlumno)): ?>
                                                <p class="obs-vacio">Sin observaciones</p>
                                            <?php else: ?>
                                                <ul class="obs-lista obs-lista-visible">
                                                    <?php foreach ($obsAlumno as $obs): ?>
                                                        <li class="obs-item">
                                                            <div class="obs-meta">&#128197; <?= htmlspecialchars(date('d/m/Y H:i', strtotime($obs['fecha_creacion']))) ?></div>
                                                            <div class="obs-texto"><?= nl2br(htmlspecialchars($obs['texto'])) ?></div>
                                                            <?php if ($esAdminVista || $obs['profesor_id'] === ($_SESSION['usuario_id'] ?? '')): ?>
                                                                <form method="post" action="<?= BASE_URL ?>/profesor/alumnos" class="obs-eliminar" onsubmit="return confirm('¿Eliminar esta observacion?');">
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
                                                <form method="post" action="<?= BASE_URL ?>/profesor/alumnos" class="form-observaciones">
                                                    <input type="hidden" name="accion" value="observaciones">
                                                    <input type="hidden" name="destino_id" value="<?= (int)$alumno['id'] ?>">
                                                    <textarea name="texto" rows="2" required placeholder="Escribe tu observacion..."></textarea>
                                                    <button type="submit" class="badge badge-accion">&#128190; Guardar</button>
                                                </form>
                                            </details>
                                        </td>
                                        <?php if ($esAdminVista): ?>
                                            <td class="acciones-profesor">
                                                <a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/alumnos?editar=<?= (int)$alumno['id'] ?>" title="Editar">&#9998; Editar</a>
                                                <?php $gruposRepetibles = array_filter($gruposDisponibles, fn($g) => (int)$g['id'] !== (int)($alumno['grupo_id'] ?? 0)); ?>
                                                <?php if (!empty($gruposRepetibles)): ?>
                                                    <form method="post" action="<?= BASE_URL ?>/profesor/alumnos" class="form-repetir" onsubmit="return this.grupo_id.value !== '' && confirm('¿Anadir este alumno al grupo seleccionado?');">
                                                        <input type="hidden" name="accion" value="repetir">
                                                        <input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>">
                                                        <select name="grupo_id" required>
                                                            <option value="">&#128257; Repetir en...</option>
                                                            <?php foreach ($gruposRepetibles as $g): ?>
                                                                <option value="<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['nombre']) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <button type="submit" class="badge badge-accion" title="Anadir al grupo seleccionado">&#10003;</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="post" action="<?= BASE_URL ?>/profesor/alumnos" onsubmit="return confirm('¿Eliminar este alumno?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>">
                                                    <button type="submit" class="badge badge-anular" title="Eliminar">&#128465;</button>
                                                </form>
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
