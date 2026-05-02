<?php
// =============================================================================
// Vista: Listado de grupos del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::grupos():
//   $grupos, $salas, $editarId, $observacionesPorGrupo, $mensaje
// =============================================================================
$vista = 'grupos';
require __DIR__ . '/_header.php';
$esAdminVista = (($_SESSION['usuario_rol'] ?? '') === 'admin');
?>

            <div class="etiqueta">AREA PROFESORADO</div>
            <h1>Grupos</h1>

            <?php if (!$esAdminVista): ?>
                <p class="aviso aviso-info">Los grupos los crea y asigna el administrador. Como profesor puedes consultar tus grupos y anadir observaciones.</p>
            <?php endif; ?>

            <section class="profesor-seccion">
                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Horario</th>
                                <th>Nivel</th>
                                <th>Tipo</th>
                                <th>Sala</th>
                                <th>Alumnos</th>
                                <th>Observaciones</th>
                                <?php if ($esAdminVista): ?><th>Acciones</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($grupos)): ?>
                                <tr><td colspan="<?= $esAdminVista ? 8 : 7 ?>" class="vacio-tabla">No hay grupos creados.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($grupos as $grupo): ?>
                                <?php $editando = $esAdminVista && $editarId === (int)$grupo['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-grupo-' . (int)$grupo['id']; ?>
                                        <td class="celda-doble">
                                            <form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/grupos">
                                                <input type="hidden" name="accion" value="actualizar">
                                                <input type="hidden" name="id" value="<?= (int)$grupo['id'] ?>">
                                            </form>
                                            <input form="<?= $formId ?>" type="text" name="nombre" value="<?= htmlspecialchars($grupo['nombre']) ?>" required>
                                            <input form="<?= $formId ?>" type="text" name="curso" value="<?= htmlspecialchars($grupo['curso'] ?? '') ?>" placeholder="Curso">
                                        </td>
                                        <td class="celda-doble">
                                            <select form="<?= $formId ?>" name="dia_semana" required>
                                                <?php foreach (['lunes','martes','miercoles','jueves','viernes','sabado','domingo'] as $dia): ?>
                                                    <option value="<?= $dia ?>"<?= $grupo['dia_semana'] === $dia ? ' selected' : '' ?>><?= ucfirst($dia) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="doble-input">
                                                <input form="<?= $formId ?>" type="time" name="hora_inicio" value="<?= htmlspecialchars(substr($grupo['hora_inicio'], 0, 5)) ?>" required>
                                                <input form="<?= $formId ?>" type="time" name="hora_fin" value="<?= htmlspecialchars(substr($grupo['hora_fin'], 0, 5)) ?>" required>
                                            </div>
                                        </td>
                                        <td>
                                            <select form="<?= $formId ?>" name="nivel" required>
                                                <option value="iniciacion"<?= $grupo['nivel'] === 'iniciacion' ? ' selected' : '' ?>>Iniciacion</option>
                                                <option value="intermedio"<?= $grupo['nivel'] === 'intermedio' ? ' selected' : '' ?>>Intermedio</option>
                                                <option value="avanzado"<?= $grupo['nivel'] === 'avanzado' ? ' selected' : '' ?>>Avanzado</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select form="<?= $formId ?>" name="tipo" required>
                                                <option value="teatro"<?= $grupo['tipo'] === 'teatro' ? ' selected' : '' ?>>Teatro</option>
                                                <option value="actuacion"<?= $grupo['tipo'] === 'actuacion' ? ' selected' : '' ?>>Actuacion</option>
                                                <option value="danza"<?= $grupo['tipo'] === 'danza' ? ' selected' : '' ?>>Danza</option>
                                                <option value="canto"<?= $grupo['tipo'] === 'canto' ? ' selected' : '' ?>>Canto</option>
                                            </select>
                                        </td>
                                        <td class="celda-doble">
                                            <select form="<?= $formId ?>" name="sala_id" required>
                                                <?php foreach ($salas as $sala): ?>
                                                    <option value="<?= (int)$sala['id'] ?>"<?= (int)$grupo['sala_id'] === (int)$sala['id'] ? ' selected' : '' ?>><?= htmlspecialchars($sala['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input form="<?= $formId ?>" type="date" name="fecha_inicio_curso" value="<?= htmlspecialchars($grupo['fecha_inicio_curso']) ?>" required title="Fecha inicio de curso">
                                            <label class="check-inline"><input form="<?= $formId ?>" type="checkbox" name="activo"<?= (int)$grupo['activo'] === 1 ? ' checked' : '' ?>> Activo</label>
                                        </td>
                                        <td><?= (int)$grupo['total_alumnos'] ?></td>
                                        <td class="celda-observaciones"><span class="tabla-subdato"><?= count($observacionesPorGrupo[(int)$grupo['id']] ?? []) ?> observ.</span></td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/grupos">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><strong><?= htmlspecialchars($grupo['nombre']) ?></strong><div class="tabla-subdato"><?= htmlspecialchars($grupo['curso'] ?: 'Sin curso') ?></div></td>
                                        <td><?= htmlspecialchars(ucfirst($grupo['dia_semana'])) ?><br><span class="tabla-subdato"><?= htmlspecialchars(substr($grupo['hora_inicio'], 0, 5) . ' - ' . substr($grupo['hora_fin'], 0, 5)) ?></span></td>
                                        <td><?= htmlspecialchars($grupo['nivel']) ?></td>
                                        <td><?= htmlspecialchars($grupo['tipo']) ?></td>
                                        <td><?= htmlspecialchars($grupo['sala_nombre']) ?><br><span class="tabla-subdato"><?= htmlspecialchars($grupo['espacio_nombre']) ?></span></td>
                                        <td class="celda-aforo">
                                            <?php
                                                $alumnosCount = (int)$grupo['total_alumnos'];
                                                $aforoMax = (int)($grupo['sala_aforo'] ?? 0);
                                                if ($aforoMax > 0) {
                                                    $porcentaje = min(100, round(($alumnosCount / $aforoMax) * 100));
                                                    if ($alumnosCount > $aforoMax) {
                                                        $aforoEstado = 'rojo';
                                                    } elseif ($porcentaje >= 85) {
                                                        $aforoEstado = 'amber';
                                                    } else {
                                                        $aforoEstado = 'verde';
                                                    }
                                                } else {
                                                    $porcentaje = 0;
                                                    $aforoEstado = 'sin-aforo';
                                                }
                                            ?>
                                            <div class="aforo-wrap aforo-<?= $aforoEstado ?>">
                                                <div class="aforo-num">
                                                    <strong><?= $alumnosCount ?></strong><span class="aforo-sep">/</span><span class="aforo-max"><?= $aforoMax > 0 ? $aforoMax : '?' ?></span>
                                                </div>
                                                <div class="aforo-barra" title="<?= $aforoMax > 0 ? $alumnosCount . ' de ' . $aforoMax . ' (' . $porcentaje . '%)' : 'Aforo no definido' ?>">
                                                    <div class="aforo-fill" style="width: <?= $porcentaje ?>%"></div>
                                                </div>
                                                <?php if ($aforoMax > 0 && $alumnosCount > $aforoMax): ?>
                                                    <div class="aforo-aviso">&#9888; Sobrecupo</div>
                                                <?php elseif ($aforoMax > 0 && $porcentaje >= 85): ?>
                                                    <div class="aforo-aviso">&#9888; Casi lleno</div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="celda-observaciones">
                                            <?php $obsGrupo = $observacionesPorGrupo[(int)$grupo['id']] ?? []; ?>
                                            <?php if (empty($obsGrupo)): ?>
                                                <p class="obs-vacio">Sin observaciones</p>
                                            <?php else: ?>
                                                <ul class="obs-lista obs-lista-visible">
                                                    <?php foreach ($obsGrupo as $obs): ?>
                                                        <li class="obs-item">
                                                            <div class="obs-meta">&#128197; <?= htmlspecialchars(date('d/m/Y H:i', strtotime($obs['fecha_creacion']))) ?></div>
                                                            <div class="obs-texto"><?= nl2br(htmlspecialchars($obs['texto'])) ?></div>
                                                            <?php if ($esAdminVista || $obs['profesor_id'] === ($_SESSION['usuario_id'] ?? '')): ?>
                                                                <form method="post" action="<?= BASE_URL ?>/profesor/grupos" class="obs-eliminar" onsubmit="return confirm('¿Eliminar esta observacion?');">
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
                                                <form method="post" action="<?= BASE_URL ?>/profesor/grupos" class="form-observaciones">
                                                    <input type="hidden" name="accion" value="observaciones">
                                                    <input type="hidden" name="destino_id" value="<?= (int)$grupo['id'] ?>">
                                                    <textarea name="texto" rows="2" required placeholder="Escribe tu observacion..."></textarea>
                                                    <button type="submit" class="badge badge-accion">&#128190; Guardar</button>
                                                </form>
                                            </details>
                                        </td>
                                        <?php if ($esAdminVista): ?>
                                            <td class="acciones-profesor">
                                                <a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/grupos?editar=<?= (int)$grupo['id'] ?>">Editar</a>
                                                <form method="post" action="<?= BASE_URL ?>/profesor/grupos" onsubmit="return confirm('¿Eliminar este grupo?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?= (int)$grupo['id'] ?>">
                                                    <button type="submit" class="badge badge-anular">Eliminar</button>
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
