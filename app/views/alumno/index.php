<?php
function dia_semana_corto($f) { $d=['DOM','LUN','MAR','MIE','JUE','VIE','SAB']; return $d[date('w',strtotime($f))]; }
function mes_corto($f) { $m=['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC']; return $m[(int)date('n',strtotime($f))-1]; }
function es_hoy($f) { return date('Y-m-d') === $f; }
function tipo_clase($t) { $m=['teatro'=>'Teatro','improvisacion'=>'Improvisación','voz'=>'Voz','expresion_corporal'=>'Expresión Corporal','intensivo'=>'Intensivo']; return $m[$t]??$t; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Panel - Punto de Partida</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/styles.css">
</head>
<body class="pagina-dashboard">

    <header class="cabecera-dashboard">
        <span class="marca">PUNTO DE PARTIDA</span>
        <nav>
            <span class="enlace-nav activo">Mis clases</span>
            <a href="<?= BASE_URL ?>/alumno/calendario" class="enlace-nav">Calendario</a>
            <a href="<?= BASE_URL ?>/alumno/recuperar" class="enlace-nav">Recuperar</a>
            <a href="<?= BASE_URL ?>/alumno/tokens" class="enlace-nav">Tokens</a>
            <a href="<?= BASE_URL ?>/logout" class="enlace-cerrar">Cerrar sesión</a>
        </nav>
    </header>

    <main class="contenido">
        <p class="etiqueta">HOLA DE NUEVO</p>
        <h1><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h1>

        <?php if ($mensaje === 'avisado_token'): ?>
            <div class="aviso aviso-exito">✅ Ausencia registrada. Has ganado 1 token.</div>
        <?php elseif ($mensaje === 'avisado_sin_token'): ?>
            <div class="aviso aviso-warning">⚠️ Ausencia registrada, pero no genera token (menos de 24h).</div>
        <?php elseif ($mensaje === 'avisado_sin_token_maximo'): ?>
            <div class="aviso aviso-warning">⚠️ Ausencia registrada. No genera token porque ya tienes el máximo (<?= $tokens_maximo ?>).</div>
        <?php elseif ($mensaje === 'ya_avisado'): ?>
            <div class="aviso aviso-warning">ℹ️ Ya habías avisado de esta ausencia.</div>
        <?php elseif ($mensaje === 'anulado'): ?>
            <div class="aviso aviso-exito">✅ Aviso cancelado correctamente.</div>
        <?php elseif ($mensaje === 'anulado_con_token'): ?>
            <div class="aviso aviso-warning">⚠️ Aviso cancelado. Se ha eliminado el token. Si había una recuperación asociada, también se ha cancelado.</div>
        <?php endif; ?>

        <div class="resumen-dos">
            <div class="tarjeta tarjeta-roja">
                <p class="tarjeta-etiqueta">PRÓXIMA CLASE</p>
                <?php if ($proxima_clase): ?>
                    <p class="tarjeta-valor">
                        <?= dia_semana_corto($proxima_clase['fecha']) ?>
                        <?= date('d', strtotime($proxima_clase['fecha'])) ?>
                        <?= mes_corto($proxima_clase['fecha']) ?> ·
                        <?= substr($proxima_clase['hora_inicio'], 0, 5) ?>
                    </p>
                    <p class="tarjeta-sub"><?= tipo_clase($proxima_clase['grupo_tipo']) ?></p>
                <?php else: ?>
                    <p class="tarjeta-valor">Sin clases</p>
                <?php endif; ?>
            </div>

            <a href="<?= BASE_URL ?>/alumno/tokens" class="tokens-panel-link">
                <div class="tokens-panel-mini">
                    <div class="tokens-panel-cabecera">
                        <p class="tokens-titulo">TOKENS</p>
                        <div class="tooltip-container">
                            <span class="tooltip-icono">?</span>
                            <div class="tooltip-contenido">
                                <p><strong>1.</strong> Avisa con +24h → ganas 1 token</p>
                                <p><strong>2.</strong> Acumula hasta 4 tokens</p>
                                <p><strong>3.</strong> Usa 1 token para recuperar clase de impro</p>
                            </div>
                        </div>
                    </div>
                    <div class="tokens-slots-mini">
                        <?php for ($i = 1; $i <= $tokens_maximo; $i++): ?>
                            <div class="token-slot <?= $i <= $tokens_disponibles ? 'token-lleno' : 'token-vacio' ?>">
                                <?= $i <= $tokens_disponibles ? '★' : '○' ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <p class="tokens-info"><?= $tokens_disponibles ?> de <?= $tokens_maximo ?> disponibles</p>
                </div>
            </a>
        </div>

        <h2 class="titulo-seccion">PRÓXIMAS CLASES</h2>

        <?php if (empty($proximas_clases)): ?>
            <p class="vacio">No tienes clases programadas próximamente.</p>
        <?php else: ?>
            <div class="lista-clases">
                <?php foreach ($proximas_clases as $clase): ?>
                    <div class="fila-clase">
                        <div class="caja-fecha">
                            <p class="dia-semana <?= es_hoy($clase['fecha']) ? 'hoy' : '' ?>"><?= dia_semana_corto($clase['fecha']) ?></p>
                            <p class="dia-numero"><?= date('d', strtotime($clase['fecha'])) ?></p>
                            <p class="mes"><?= mes_corto($clase['fecha']) ?></p>
                        </div>
                        <div class="info-clase">
                            <p class="nombre-clase"><?= tipo_clase($clase['grupo_tipo']) ?></p>
                            <p class="detalles-clase"><?= substr($clase['hora_inicio'], 0, 5) ?> – <?= substr($clase['hora_fin'], 0, 5) ?></p>
                        </div>
                        <div class="badge-zona">
                            <?php if ($clase['asistencia_id']): ?>
                                <span class="badge badge-avisada">AUSENCIA AVISADA</span>
                                <form action="<?= BASE_URL ?>/alumno/anular-ausencia" method="POST" class="form-inline"
                                      onsubmit="return confirm('¿Cancelar el aviso de ausencia?');">
                                    <input type="hidden" name="asistencia_id" value="<?= $clase['asistencia_id'] ?>">
                                    <button type="submit" class="badge badge-cancelar">Cancelar</button>
                                </form>
                            <?php elseif (es_hoy($clase['fecha'])): ?>
                                <form action="<?= BASE_URL ?>/alumno/avisar-ausencia" method="POST" class="form-inline"
                                      onsubmit="return confirm('Esta clase es hoy. El aviso NO generará token. ¿Continuar?');">
                                    <input type="hidden" name="clase_id" value="<?= $clase['id'] ?>">
                                    <button type="submit" class="badge badge-avisar">AVISAR AUSENCIA</button>
                                </form>
                            <?php else: ?>
                                <form action="<?= BASE_URL ?>/alumno/avisar-ausencia" method="POST" class="form-inline"
                                      onsubmit="return confirm('¿Avisar de ausencia para esta clase?');">
                                    <input type="hidden" name="clase_id" value="<?= $clase['id'] ?>">
                                    <button type="submit" class="badge badge-avisar">AVISAR AUSENCIA</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <div class="franja-roja"></div>

    <?php if ($mensaje !== ''): ?>
    <script>
    <?php if ($mensaje === 'avisado_token'): ?>
        alert('✅ Ausencia registrada.\n\nHas ganado 1 token de recuperación.');
    <?php elseif ($mensaje === 'avisado_sin_token'): ?>
        alert('⚠️ Ausencia registrada.\n\nNo genera token porque faltan menos de 24 horas para la clase.');
    <?php elseif ($mensaje === 'avisado_sin_token_maximo'): ?>
        alert('⚠️ Ausencia registrada.\n\nNo genera token porque ya tienes el máximo (4).');
    <?php elseif ($mensaje === 'ya_avisado'): ?>
        alert('ℹ️ Ya habías avisado de esta ausencia anteriormente.');
    <?php elseif ($mensaje === 'anulado'): ?>
        alert('✅ Aviso de ausencia cancelado correctamente.');
    <?php elseif ($mensaje === 'anulado_con_token'): ?>
        alert('⚠️ Aviso cancelado.\n\nSe ha eliminado el token asociado. Si había una recuperación que dependía de ese token, también se ha cancelado automáticamente.');
    <?php endif; ?>
    </script>
    <?php endif; ?>
</body>
</html>
