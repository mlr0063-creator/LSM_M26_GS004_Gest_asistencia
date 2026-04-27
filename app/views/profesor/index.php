<?php
$vista = $vista ?? 'inicio';
$titulo = 'Profesor - Punto de Partida';
if ($vista === 'alumnos') $titulo = 'Alumnos - Punto de Partida';
if ($vista === 'grupos') $titulo = 'Grupos - Punto de Partida';
if ($vista === 'clases') $titulo = 'Clases - Punto de Partida';
if ($vista === 'asistencia') $titulo = 'Asistencia - Punto de Partida';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="pagina-dashboard">
    <header class="cabecera-dashboard">
        <div>
            <div class="marca">PUNTO DE PARTIDA</div>
            <div class="subtitulo">AREA PROFESORADO</div>
        </div>
        <nav>
            <a class="enlace-nav<?= $vista === 'inicio' ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor">Inicio</a>
            <a class="enlace-nav<?= $vista === 'alumnos' ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/alumnos">Alumnos</a>
            <a class="enlace-nav<?= $vista === 'grupos' ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/grupos">Grupos</a>
            <a class="enlace-nav<?= $vista === 'clases' ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/clases">Clases</a>
            <a class="enlace-nav<?= $vista === 'asistencia' ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/asistencia">Asistencia</a>
        </nav>
        <div class="profesor-usuario">
            <span>Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong></span>
            <a class="enlace-cerrar" href="<?= BASE_URL ?>/logout">Cerrar sesion</a>
        </div>
    </header>

    <main class="contenido contenido-profesor">
        <?php if (!empty($mensaje['texto'])): ?>
            <div class="aviso aviso-<?= htmlspecialchars($mensaje['tipo']) ?>">
                <?= htmlspecialchars($mensaje['texto']) ?>
            </div>
        <?php endif; ?>

        <?php if ($vista === 'inicio'): ?>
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



<!-- *-------------------------------------------------------------------------------------------------------------
                                        TARJETAS DE INICIO
----------------------------------------------------------------------------------------------------------- -->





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
                            <?= htmlspecialchars(ucfirst($clase['tipo'])) ?> · <?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5)) ?> · <?= htmlspecialchars($clase['sala'] ?? 'Sin sala') ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>






        <?php endif; ?>




<!----------------------------------------------------------------------------------------------------------------------------------------------------0
                                                               Gestion de alumnos
   ----------------------------------------------------------------------------------------------------------------------------------------------------         -->



        <?php if ($vista === 'alumnos'): ?>
            <div class="etiqueta">AREA PROFESORADO</div>
            <div class="alumnos-head">
                <h1>Alumnos</h1>
              <i class="fas fa-user-graduate icono-card"></i>
            </div>







           
            <section class="profesor-seccion">




                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Telefono</th><th>Estado</th><th>Grupo</th><th>Acciones</th></tr></thead>
                        <tbody>
                            <?php if (empty($alumnos)): ?><tr><td colspan="7" class="vacio-tabla">No hay alumnos disponibles.</td></tr><?php endif; ?>
                            <?php foreach ($alumnos as $alumno): ?>
                                <?php $editando = $editarId === (int)$alumno['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-alumno-' . (int)$alumno['id']; ?>
                                        <td><?= (int)$alumno['id'] ?><form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/alumnos"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>"></form></td>
                                        <td class="celda-doble"><input form="<?= $formId ?>" type="text" name="nombre" value="<?= htmlspecialchars($alumno['nombre']) ?>" required><input form="<?= $formId ?>" type="text" name="apellidos" value="<?= htmlspecialchars($alumno['apellidos']) ?>" required></td>
                                        <td><input form="<?= $formId ?>" type="email" name="email" value="<?= htmlspecialchars($alumno['email'] ?? '') ?>"></td>
                                        <td><input form="<?= $formId ?>" type="text" name="telefono" value="<?= htmlspecialchars($alumno['telefono'] ?? '') ?>"></td>
                                        <td><select form="<?= $formId ?>" name="estado"><option value="posible"<?= $alumno['estado'] === 'posible' ? ' selected' : '' ?>>Posible</option><option value="matriculado"<?= $alumno['estado'] === 'matriculado' ? ' selected' : '' ?>>Matriculado</option><option value="baja"<?= $alumno['estado'] === 'baja' ? ' selected' : '' ?>>Baja</option></select></td>
                                        <td><select form="<?= $formId ?>" name="grupo_id"><option value="0">Sin grupo</option><?php foreach ($gruposDisponibles as $grupo): ?><option value="<?= (int)$grupo['id'] ?>"<?= (int)($alumno['grupo_id'] ?? 0) === (int)$grupo['id'] ? ' selected' : '' ?>><?= htmlspecialchars($grupo['nombre']) ?></option><?php endforeach; ?></select></td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/alumnos">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><?= (int)$alumno['id'] ?></td>
                                        <td><?= htmlspecialchars(trim($alumno['nombre'] . ' ' . $alumno['apellidos'])) ?></td>
                                        <td><?= htmlspecialchars($alumno['email'] ?: '-') ?></td>
                                        <td><?= htmlspecialchars($alumno['telefono'] ?: '-') ?></td>
                                        <td><?= htmlspecialchars($alumno['estado']) ?></td>
                                        <td><?= htmlspecialchars($alumno['grupo_nombre'] ?: 'Sin grupo') ?></td>
                                        <td class="acciones-profesor">
                                            <a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/alumnos?editar=<?= (int)$alumno['id'] ?>" title="Editar">&#9998; Editar</a>
                                            <?php
                                                $gruposRepetibles = array_filter($gruposDisponibles, fn($g) => (int)$g['id'] !== (int)($alumno['grupo_id'] ?? 0));
                                            ?>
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
                                            <form method="post" action="<?= BASE_URL ?>/profesor/alumnos" onsubmit="return confirm('¿Eliminar este alumno?');"><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="<?= (int)$alumno['id'] ?>"><button type="submit" class="badge badge-anular" title="Eliminar">&#128465;</button></form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>






<!----------------------------------------------------------------------------------------------------------------------------------------------------0
                                                               Gestion de Grupos
   ----------------------------------------------------------------------------------------------------------------------------------------------------         -->





        <?php if ($vista === 'grupos'): ?>
            <div class="etiqueta">AREA PROFESORADO</div>
            <h1>Grupos</h1>
           



            <section class="profesor-seccion">
                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead><tr><th>Grupo</th><th>Horario</th><th>Nivel</th><th>Sala</th><th>Alumnos</th><th>Observaciones</th></tr></thead>
                        <tbody>
                            
                            <?php if (empty($grupos)): ?><tr><td colspan="7" class="vacio-tabla">No hay grupos creados.</td></tr><?php endif; ?>
                            <?php foreach ($grupos as $grupo): ?>
                                <?php $editando = $editarId === (int)$grupo['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-grupo-' . (int)$grupo['id']; ?>
                                        <td class="celda-doble"><form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/grupos"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= (int)$grupo['id'] ?>"></form><input form="<?= $formId ?>" type="text" name="nombre" value="<?= htmlspecialchars($grupo['nombre']) ?>" required><input form="<?= $formId ?>" type="text" name="curso" value="<?= htmlspecialchars($grupo['curso'] ?? '') ?>" placeholder="Curso"></td>
                                        <td class="celda-doble"><select form="<?= $formId ?>" name="dia_semana" required><?php foreach (['lunes','martes','miercoles','jueves','viernes','sabado','domingo'] as $dia): ?><option value="<?= $dia ?>"<?= $grupo['dia_semana'] === $dia ? ' selected' : '' ?>><?= ucfirst($dia) ?></option><?php endforeach; ?></select><div class="doble-input"><input form="<?= $formId ?>" type="time" name="hora_inicio" value="<?= htmlspecialchars(substr($grupo['hora_inicio'], 0, 5)) ?>" required><input form="<?= $formId ?>" type="time" name="hora_fin" value="<?= htmlspecialchars(substr($grupo['hora_fin'], 0, 5)) ?>" required></div></td>
                                        <td><select form="<?= $formId ?>" name="nivel" required><option value="iniciacion"<?= $grupo['nivel'] === 'iniciacion' ? ' selected' : '' ?>>Iniciacion</option><option value="intermedio"<?= $grupo['nivel'] === 'intermedio' ? ' selected' : '' ?>>Intermedio</option><option value="avanzado"<?= $grupo['nivel'] === 'avanzado' ? ' selected' : '' ?>>Avanzado</option></select></td>
                                        <td><select form="<?= $formId ?>" name="tipo" required><option value="teatro"<?= $grupo['tipo'] === 'teatro' ? ' selected' : '' ?>>Teatro</option><option value="actuacion"<?= $grupo['tipo'] === 'actuacion' ? ' selected' : '' ?>>Actuacion</option><option value="danza"<?= $grupo['tipo'] === 'danza' ? ' selected' : '' ?>>Danza</option><option value="canto"<?= $grupo['tipo'] === 'canto' ? ' selected' : '' ?>>Canto</option></select></td>
                                        <td class="celda-doble"><select form="<?= $formId ?>" name="sala_id" required><?php foreach ($salas as $sala): ?><option value="<?= (int)$sala['id'] ?>"<?= (int)$grupo['sala_id'] === (int)$sala['id'] ? ' selected' : '' ?>><?= htmlspecialchars($sala['nombre']) ?></option><?php endforeach; ?></select><input form="<?= $formId ?>" type="date" name="fecha_inicio_curso" value="<?= htmlspecialchars($grupo['fecha_inicio_curso']) ?>" required title="Fecha inicio de curso"><label class="check-inline"><input form="<?= $formId ?>" type="checkbox" name="activo"<?= (int)$grupo['activo'] === 1 ? ' checked' : '' ?>> Activo</label></td>
                                        <td><?= (int)$grupo['total_alumnos'] ?></td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/grupos">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><strong><?= htmlspecialchars($grupo['nombre']) ?></strong><div class="tabla-subdato"><?= htmlspecialchars($grupo['curso'] ?: 'Sin curso') ?></div></td>
                                        <td><?= htmlspecialchars(ucfirst($grupo['dia_semana'])) ?><br><span class="tabla-subdato"><?= htmlspecialchars(substr($grupo['hora_inicio'], 0, 5) . ' - ' . substr($grupo['hora_fin'], 0, 5)) ?></span></td>
                                        <td><?= htmlspecialchars($grupo['nivel']) ?></td>
                                        <td><?= htmlspecialchars($grupo['tipo']) ?></td>
                                        <td><?= htmlspecialchars($grupo['sala_nombre']) ?><br><span class="tabla-subdato"><?= htmlspecialchars($grupo['espacio_nombre']) ?></span></td>
                                        <td><?= (int)$grupo['total_alumnos'] ?></td>
                                        <td class="acciones-profesor"><a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/grupos?editar=<?= (int)$grupo['id'] ?>">Editar</a><form method="post" action="<?= BASE_URL ?>/profesor/grupos" onsubmit="return confirm('¿Eliminar este grupo?');"><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="<?= (int)$grupo['id'] ?>"><button type="submit" class="badge badge-anular">Eliminar</button></form></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>






        <?php if ($vista === 'clases'): ?>
            <div class="etiqueta">AREA PROFESORADO</div>
            <h1>Clases</h1>
        
            <section class="profesor-seccion">
                <div class="titulo-seccion">Listado</div>
                <div class="tabla-scroll">
                    <table class="tabla-profesor">
                        <thead><tr><th>Grupo</th><th>Fecha</th><th>Horario</th><th>Sala</th><th>Cupo</th><th>Estado</th><th>Acciones</th></tr></thead>
                        <tbody>
                            <?php if (empty($clases)): ?><tr><td colspan="7" class="vacio-tabla">No hay clases registradas.</td></tr><?php endif; ?>
                            <?php foreach ($clases as $clase): ?>
                                <?php $editando = $editarId === (int)$clase['id']; ?>
                                <tr>
                                    <?php if ($editando): ?>
                                        <?php $formId = 'editar-clase-' . (int)$clase['id']; ?>
                                        <td><form id="<?= $formId ?>" method="post" action="<?= BASE_URL ?>/profesor/clases"><input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= (int)$clase['id'] ?>"></form><select form="<?= $formId ?>" name="grupo_id" required><?php foreach ($gruposDisponibles as $grupo): ?><option value="<?= (int)$grupo['id'] ?>"<?= (int)$clase['grupo_id'] === (int)$grupo['id'] ? ' selected' : '' ?>><?= htmlspecialchars($grupo['nombre']) ?></option><?php endforeach; ?></select></td>
                                        <td><input form="<?= $formId ?>" type="date" name="fecha" value="<?= htmlspecialchars($clase['fecha']) ?>" required></td>
                                        <td><input form="<?= $formId ?>" type="time" name="hora_inicio" value="<?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5)) ?>" required title="Hora de la clase"></td>
                                        <td><select form="<?= $formId ?>" name="sala_id" required><?php foreach ($salas as $sala): ?><option value="<?= (int)$sala['id'] ?>"<?= (int)$clase['sala_id'] === (int)$sala['id'] ? ' selected' : '' ?>><?= htmlspecialchars($sala['nombre']) ?></option><?php endforeach; ?></select></td>
                                        <td><input form="<?= $formId ?>" type="number" name="cupo_maximo" min="1" value="<?= (int)$clase['cupo_maximo'] ?>" required></td>
                                        <td><select form="<?= $formId ?>" name="estado" required><option value="programada"<?= $clase['estado'] === 'programada' ? ' selected' : '' ?>>Programada</option><option value="cancelada"<?= $clase['estado'] === 'cancelada' ? ' selected' : '' ?>>Cancelada</option><option value="realizada"<?= $clase['estado'] === 'realizada' ? ' selected' : '' ?>>Realizada</option></select></td>
                                        <td class="acciones-profesor"><button form="<?= $formId ?>" type="submit" class="badge badge-accion">Guardar</button><a class="badge badge-anular" href="<?= BASE_URL ?>/profesor/clases">Cancelar</a></td>
                                    <?php else: ?>
                                        <td><strong><?= htmlspecialchars($clase['grupo_nombre']) ?></strong><div class="tabla-subdato"><?= htmlspecialchars($clase['grupo_tipo']) ?></div></td>
                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($clase['fecha']))) ?></td>
                                        <td><?= htmlspecialchars(substr($clase['hora_inicio'], 0, 5) . ' - ' . substr($clase['hora_fin'], 0, 5)) ?></td>
                                        <td><?= htmlspecialchars($clase['sala_nombre'] ?: '-') ?></td>
                                        <td><?= (int)$clase['cupo_maximo'] ?></td>
                                        <td><?= htmlspecialchars($clase['estado']) ?></td>
                                        <td class="acciones-profesor"><a class="badge badge-accion" href="<?= BASE_URL ?>/profesor/clases?editar=<?= (int)$clase['id'] ?>">Editar</a><form method="post" action="<?= BASE_URL ?>/profesor/clases" onsubmit="return confirm('¿Eliminar esta clase?');"><input type="hidden" name="accion" value="eliminar"><input type="hidden" name="id" value="<?= (int)$clase['id'] ?>"><button type="submit" class="badge badge-anular">Eliminar</button></form></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($vista === 'asistencia'): ?>
            <?php
            // Iconos por tipo de grupo
            $iconosGrupo = [
                'actuacion'     => ['icono' => '&#127917;', 'etiqueta' => 'Actuacion'],    // 🎭
                'danza'         => ['icono' => '&#128131;', 'etiqueta' => 'Danza'],        // 💃
                'canto'         => ['icono' => '&#127908;', 'etiqueta' => 'Canto'],        // 🎤
                'teatro'        => ['icono' => '&#127916;', 'etiqueta' => 'Teatro'],       // 🎬
                'improvisacion' => ['icono' => '&#9889;',   'etiqueta' => 'Improvisacion'],// ⚡
            ];
            $iconoPara = function(string $tipo) use ($iconosGrupo) {
                return $iconosGrupo[$tipo] ?? ['icono' => '&#127914;', 'etiqueta' => ucfirst($tipo)];
            };
            $diasCortos = ['LUN','MAR','MIE','JUE','VIE','SAB','DOM'];
            ?>

            <?php if (!$detalleClase): ?>
                <div class="etiqueta">CONTROL DE ASISTENCIA</div>
                <h1>Tus proximas clases</h1>

                <section class="profesor-seccion">
                    <div class="titulo-seccion">Proximas clases programadas</div>
                    <?php if (empty($proximasClases)): ?>
                        <p class="vacio">No tienes clases programadas.</p>
                    <?php else: ?>
                        <div class="asist-grid">
                            <?php foreach ($proximasClases as $clase): ?>
                                <?php $info = $iconoPara($clase['grupo_tipo']); ?>
                                <a class="asist-card" href="<?= BASE_URL ?>/profesor/asistencia?clase_id=<?= (int)$clase['id'] ?>">
                                    <div class="asist-card-icono">
                                        <span class="asist-emoji" aria-hidden="true"><?= $info['icono'] ?></span>
                                        <?php if ((int)$clase['total_confirmados'] > 0): ?>
                                            <span class="asist-badge-confirmados" title="Confirman asistencia">
                                                &#10003; <?= (int)$clase['total_confirmados'] ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ((int)$clase['total_avisos'] > 0): ?>
                                            <span class="asist-badge-avisos" title="Alumnos que no asistiran">
                                                &#10007; <?= (int)$clase['total_avisos'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="asist-card-fecha">
                                        <span class="asist-dia-texto"><?= $diasCortos[(int)date('N', strtotime($clase['fecha'])) - 1] ?? '' ?></span>
                                        <span class="asist-dia-numero"><?= date('d', strtotime($clase['fecha'])) ?></span>
                                        <span class="asist-mes"><?= strtoupper(date('M', strtotime($clase['fecha']))) ?></span>
                                    </div>
                                    <div class="asist-card-grupo"><?= htmlspecialchars($clase['grupo_nombre']) ?></div>
                                    <div class="asist-card-meta">
                                        <span title="Hora">&#128336; <?= substr($clase['hora_inicio'], 0, 5) ?></span>
                                        <span title="Sala">&#128205; <?= htmlspecialchars($clase['sala_nombre'] ?? '-') ?></span>
                                        <span title="Alumnos">&#128101; <?= (int)$clase['total_alumnos'] ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <?php if (!empty($clasesPasadas)): ?>
                    <section class="profesor-seccion">
                        <div class="titulo-seccion">Clases recientes</div>
                        <div class="asist-grid asist-grid-compacto">
                            <?php foreach ($clasesPasadas as $clase): ?>
                                <?php $info = $iconoPara($clase['grupo_tipo']); ?>
                                <a class="asist-card asist-card-compacto" href="<?= BASE_URL ?>/profesor/asistencia?clase_id=<?= (int)$clase['id'] ?>">
                                    <span class="asist-emoji asist-emoji-compacto"><?= $info['icono'] ?></span>
                                    <div class="asist-card-info">
                                        <div class="asist-card-grupo asist-card-grupo-izq"><?= htmlspecialchars($clase['grupo_nombre']) ?></div>
                                        <div class="asist-card-meta asist-card-meta-izq">
                                            <span><?= date('d/m', strtotime($clase['fecha'])) ?></span>
                                            <span><?= substr($clase['hora_inicio'], 0, 5) ?></span>
                                            <?php if ((int)$clase['total_avisos'] > 0): ?>
                                                <span class="asist-mini-aviso">&#128683; <?= (int)$clase['total_avisos'] ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

            <?php elseif ($detalleClase): ?>
                <?php $info = $iconoPara($detalleClase['grupo_tipo']); ?>
                <section class="asist-hero">
                    <div class="asist-hero-icono" aria-hidden="true"><?= $info['icono'] ?></div>
                    <div class="asist-hero-info">
                        <div class="asist-hero-etiqueta"><?= htmlspecialchars($info['etiqueta']) ?></div>
                        <div class="asist-hero-titulo"><?= htmlspecialchars($detalleClase['grupo_nombre']) ?></div>
                        <div class="asist-hero-meta">
                            <span>&#128197; <?= date('d/m/Y', strtotime($detalleClase['fecha'])) ?></span>
                            <span>&#128336; <?= substr($detalleClase['hora_inicio'], 0, 5) ?> - <?= substr($detalleClase['hora_fin'], 0, 5) ?></span>
                            <span>&#128205; <?= htmlspecialchars($detalleClase['sala_nombre'] ?? '-') ?></span>
                        </div>
                    </div>
                    <a class="asist-volver" href="<?= BASE_URL ?>/profesor/asistencia">&larr; Volver</a>
                </section>

                <section class="asist-resumen">
                    <div class="asist-resumen-item asist-resumen-presentes">
                        <div class="asist-resumen-icono">&#9989;</div>
                        <div class="asist-resumen-numero"><?= $resumen['asiste'] ?></div>
                        <div class="asist-resumen-texto">Asisten</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-avisados">
                        <div class="asist-resumen-icono">&#128683;</div>
                        <div class="asist-resumen-numero"><?= $resumen['avisado'] ?></div>
                        <div class="asist-resumen-texto">No vendran</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-ausentes">
                        <div class="asist-resumen-icono">&#10060;</div>
                        <div class="asist-resumen-numero"><?= $resumen['ausente'] ?></div>
                        <div class="asist-resumen-texto">Ausentes</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-total">
                        <div class="asist-resumen-icono">&#128101;</div>
                        <div class="asist-resumen-numero"><?= count($alumnos) ?></div>
                        <div class="asist-resumen-texto">Total</div>
                    </div>
                </section>

                <?php
                $avisadosLista = [];
                foreach ($alumnos as $alumno) {
                    if (($registros[(int)$alumno['id']] ?? '') === 'avisado') {
                        $avisadosLista[] = $alumno;
                    }
                }
                ?>

                <?php if (!empty($avisadosLista)): ?>
                    <section class="profesor-seccion asist-seccion-avisados">
                        <div class="titulo-seccion">&#128683; No asistiran a esta clase (<?= count($avisadosLista) ?>)</div>
                        <div class="asist-chips">
                            <?php foreach ($avisadosLista as $alumno): ?>
                                <?php
                                    $aid = (int)$alumno['id'];
                                    $avisoInfo = $avisos[$aid] ?? null;
                                    $fechaAvisoTxt = $avisoInfo && $avisoInfo['fecha_aviso']
                                        ? date('d/m H:i', strtotime($avisoInfo['fecha_aviso']))
                                        : null;
                                    $conToken = $avisoInfo && !empty($avisoInfo['aviso_valido']);
                                ?>
                                <div class="asist-chip asist-chip-avisado">
                                    <div class="asist-chip-avatar">&#128683;</div>
                                    <div class="asist-chip-info">
                                        <div class="asist-chip-nombre"><?= htmlspecialchars(trim($alumno['nombre'] . ' ' . $alumno['apellidos'])) ?></div>
                                        <?php if ($fechaAvisoTxt): ?>
                                            <div class="asist-chip-extra">
                                                <span title="Fecha del aviso">&#128340; <?= $fechaAvisoTxt ?></span>
                                                <?php if ($conToken): ?>
                                                    <span class="asist-chip-token" title="Aviso valido (+24h) - genero token de recuperacion">&#127915;</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <form method="post" action="<?= BASE_URL ?>/profesor/asistencia">
                    <input type="hidden" name="accion" value="guardar">
                    <input type="hidden" name="clase_id" value="<?= (int)$detalleClase['id'] ?>">
                    <section class="profesor-seccion">
                        <div class="titulo-seccion">Pase de lista</div>
                        <?php if (empty($alumnos)): ?>
                            <p class="vacio">No hay alumnos activos en este grupo.</p>
                        <?php else: ?>
                            <div class="asist-lista">
                                <?php foreach ($alumnos as $alumno): ?>
                                    <?php
                                        $aid = (int)$alumno['id'];
                                        $estadoActual = $registros[$aid] ?? 'ausente';
                                    ?>
                                    <div class="asist-fila asist-fila-<?= htmlspecialchars($estadoActual) ?>">
                                        <div class="asist-fila-nombre">
                                            <?php if ($estadoActual === 'asiste'): ?>
                                                <span class="asist-indicador asist-indicador-ok" title="Confirma asistencia">&#10003;</span>
                                            <?php elseif ($estadoActual === 'avisado'): ?>
                                                <span class="asist-indicador asist-indicador-no" title="No asistira">&#10007;</span>
                                            <?php else: ?>
                                                <span class="asist-indicador asist-indicador-pendiente" title="Sin confirmar">&#9675;</span>
                                            <?php endif; ?>
                                            <span class="asist-fila-texto"><?= htmlspecialchars(trim($alumno['nombre'] . ' ' . $alumno['apellidos'])) ?></span>
                                        </div>
                                        <div class="asist-fila-botones">
                                            <label class="asist-boton asist-boton-asiste<?= $estadoActual === 'asiste' ? ' activo' : '' ?>" title="Asiste">
                                                <input type="radio" name="filas[<?= $aid ?>][estado]" value="asiste"<?= $estadoActual === 'asiste' ? ' checked' : '' ?>>
                                                <span>&#10003;</span>
                                            </label>
                                            <label class="asist-boton asist-boton-avisado<?= $estadoActual === 'avisado' ? ' activo' : '' ?>" title="Avisado (no vendra)">
                                                <input type="radio" name="filas[<?= $aid ?>][estado]" value="avisado"<?= $estadoActual === 'avisado' ? ' checked' : '' ?>>
                                                <span>&#128683;</span>
                                            </label>
                                            <label class="asist-boton asist-boton-ausente<?= $estadoActual === 'ausente' ? ' activo' : '' ?>" title="Ausente sin avisar">
                                                <input type="radio" name="filas[<?= $aid ?>][estado]" value="ausente"<?= $estadoActual === 'ausente' ? ' checked' : '' ?>>
                                                <span>&#10007;</span>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="acciones-barra">
                                <button type="submit" class="boton-principal boton-profesor">&#128190; Guardar</button>
                            </div>
                        <?php endif; ?>
                    </section>
                </form>
            <?php else: ?>
                <section class="profesor-seccion">
                    <p class="vacio">No se ha podido cargar esa clase o no tienes permiso para verla.</p>
                    <div class="acciones-barra"><a class="boton-principal boton-profesor" href="<?= BASE_URL ?>/profesor/asistencia">&larr; Volver</a></div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
