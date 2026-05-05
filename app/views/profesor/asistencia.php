<?php
// =============================================================================
// Vista: Control de asistencia del profesor (pagina autonoma)
// Variables disponibles desde ProfesorController::asistencia():
//   $proximasClases, $clasesPasadas, $detalleClase, $alumnos, $registros,
//   $avisos, $resumen, $mensaje
// =============================================================================
$vista = 'asistencia';
require __DIR__ . '/_header.php';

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
                                   <div class="asist-card-grupo">
    <?= htmlspecialchars($clase['grupo_nombre']) ?>
    <span class="asist-total-alumnos">👥 <?= (int)$clase['total_alumnos'] ?></span>
</div>

<div class="asist-card-meta">
    <span title="Hora">&#128336; <?= substr($clase['hora_inicio'], 0, 5) ?></span>
    <span title="Sala">&#128205; <?= htmlspecialchars($clase['sala_nombre'] ?? '-') ?></span>
</div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="paginacion-clases-pro">
    <?php if ($pagina > 1): ?>
        <a class="pag-btn" href="<?= BASE_URL ?>/profesor/asistencia?pagina=<?= $pagina - 1 ?>">
            ← Anterior
        </a>
    <?php else: ?>
        <span class="pag-btn pag-disabled">← Anterior</span>
    <?php endif; ?>

    <span class="pag-numero">
        Página <?= $pagina ?>
    </span>

    <?php if (count($proximasClases) === 4): ?>
        <a class="pag-btn" href="<?= BASE_URL ?>/profesor/asistencia?pagina=<?= $pagina + 1 ?>">
            Siguiente →
        </a>
    <?php else: ?>
        <span class="pag-btn pag-disabled">Siguiente →</span>
    <?php endif; ?>
</div>

<style>
.paginacion-clases-pro {
    margin-top: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
}

.pag-btn {
    padding: 10px 18px;
    background: #181818;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    border: 1px solid #181818;
    transition: all .2s ease;
}

.pag-btn:hover {
    background: #e02020;
    border-color: #e02020;
    color: #fff;
}

.pag-disabled {
    opacity: .35;
    cursor: not-allowed;
}

.pag-numero {
    padding: 9px 16px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fff;
    font-weight: bold;
}
</style>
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
                        <div class="asist-resumen-numero" data-resumen="asiste"><?= $resumen['asiste'] ?></div>
                        <div class="asist-resumen-texto">Asisten</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-avisados">
                        <div class="asist-resumen-icono">&#128683;</div>
                        <div class="asist-resumen-numero" data-resumen="avisado"><?= $resumen['avisado'] ?></div>
                        <div class="asist-resumen-texto">No vendran</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-ausentes">
                        <div class="asist-resumen-icono">&#10060;</div>
                        <div class="asist-resumen-numero" data-resumen="ausente"><?= $resumen['ausente'] ?></div>
                        <div class="asist-resumen-texto">Ausentes</div>
                    </div>
                    <div class="asist-resumen-item asist-resumen-total">
                        <div class="asist-resumen-icono">&#128101;</div>
                        <div class="asist-resumen-numero" data-resumen="total"><?= count($alumnos) ?></div>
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
                                        $avisoInfoFila = $avisos[$aid] ?? null;
                                        $tieneTokenFila = $avisoInfoFila && !empty($avisoInfoFila['aviso_valido']);
                                        $fechaAvisoFila = $avisoInfoFila && !empty($avisoInfoFila['fecha_aviso'])
                                            ? date('d/m H:i', strtotime($avisoInfoFila['fecha_aviso']))
                                            : null;
                                    ?>
                                    <div class="asist-fila asist-fila-<?= htmlspecialchars($estadoActual) ?><?= $tieneTokenFila ? ' asist-fila-con-token' : '' ?>">
                                        <div class="asist-fila-nombre">
                                            <?php if ($estadoActual === 'asiste'): ?>
                                                <span class="asist-indicador asist-indicador-ok" title="Confirma asistencia">&#10003;</span>
                                            <?php elseif ($estadoActual === 'avisado'): ?>
                                                <span class="asist-indicador asist-indicador-no" title="No asistira">&#10007;</span>
                                            <?php else: ?>
                                                <span class="asist-indicador asist-indicador-pendiente" title="Sin confirmar">&#9675;</span>
                                            <?php endif; ?>
                                            <span class="asist-fila-texto"><?= htmlspecialchars(trim($alumno['nombre'] . ' ' . $alumno['apellidos'])) ?></span>
                                            <?php if ($tieneTokenFila): ?>
                                                <span class="asist-token-badge" title="Aviso valido (+24h) - tiene token de recuperacion<?= $fechaAvisoFila ? ' (avisado el ' . htmlspecialchars($fechaAvisoFila) . ')' : '' ?>">
                                                    &#127915; Token
                                                </span>
                                            <?php elseif ($avisoInfoFila && $estadoActual === 'avisado'): ?>
                                                <span class="asist-token-badge asist-token-sin" title="Aviso fuera de plazo (-24h) - sin token<?= $fechaAvisoFila ? ' (avisado el ' . htmlspecialchars($fechaAvisoFila) . ')' : '' ?>">
                                                    Sin token
                                                </span>
                                            <?php endif; ?>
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

<?php if ($detalleClase && !empty($alumnos)): ?>
<script>
// Pase de lista interactivo:
//  - Cambia el color de la fila al instante (verde=asiste, rojo=avisado, gris tachado=ausente).
//  - Recalcula el resumen (Asisten / No vendran / Ausentes / Total) en vivo.
(function () {
    var lista = document.querySelector('.asist-lista');
    if (!lista) return;
    var estados = ['asiste', 'avisado', 'ausente'];

    function recontarResumen() {
        var contador = { asiste: 0, avisado: 0, ausente: 0 };
        // Una fila => un alumno => un estado seleccionado
        lista.querySelectorAll('.asist-fila').forEach(function (fila) {
            var marcado = fila.querySelector('input[type=radio]:checked');
            var valor = marcado ? marcado.value : 'ausente';
            if (contador.hasOwnProperty(valor)) contador[valor]++;
        });
        var total = contador.asiste + contador.avisado + contador.ausente;
        var nodos = document.querySelectorAll('[data-resumen]');
        nodos.forEach(function (n) {
            var clave = n.getAttribute('data-resumen');
            if (clave === 'total') {
                n.textContent = total;
            } else if (contador.hasOwnProperty(clave)) {
                n.textContent = contador[clave];
            }
        });
    }

    function actualizarFila(input) {
        var fila = input.closest('.asist-fila');
        if (!fila) return;
        // Cambiar clase de estado de la fila
        estados.forEach(function (e) { fila.classList.remove('asist-fila-' + e); });
        fila.classList.add('asist-fila-' + input.value);
        // Indicador (circulo de la izquierda)
        var ind = fila.querySelector('.asist-indicador');
        if (ind) {
            ind.classList.remove('asist-indicador-ok', 'asist-indicador-no', 'asist-indicador-pendiente');
            if (input.value === 'asiste') {
                ind.classList.add('asist-indicador-ok');
                ind.innerHTML = '&#10003;';
                ind.title = 'Confirma asistencia';
            } else if (input.value === 'avisado') {
                ind.classList.add('asist-indicador-no');
                ind.innerHTML = '&#10007;';
                ind.title = 'No asistira';
            } else {
                ind.classList.add('asist-indicador-pendiente');
                ind.innerHTML = '&#9675;';
                ind.title = 'Ausente sin avisar';
            }
        }
        // Marcar el boton activo
        fila.querySelectorAll('.asist-boton').forEach(function (btn) {
            var radio = btn.querySelector('input[type=radio]');
            if (!radio) return;
            btn.classList.toggle('activo', radio.checked);
        });
    }

    lista.addEventListener('change', function (ev) {
        var input = ev.target;
        if (!input || input.type !== 'radio') return;
        actualizarFila(input);
        recontarResumen();
    });

    // Recuento inicial por si el HTML se cargo con estados ya marcados
    recontarResumen();
})();
</script>
<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>