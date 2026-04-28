<?php
/**
 * Nombre del usuario logueado para mostrarlo en la cabecera.
 * Si no existe en sesión, usamos "Lucía" como respaldo.
 */
$usuarioNombre = $_SESSION['usuario_nombre'] ?? $_SESSION['nombre'] ?? 'Lucía';

/**
 * Agrupamos las salas por espacio.
 * Ejemplo:
 * - Espacio en Blanco -> Sala Azul, Sala Blanca, etc.
 * - Sala ETC -> Sala ETC
 * - Sala Komodia -> Sala Komodia
 *
 * Esto nos permite pintar el bloque "Salas y espacios disponibles"
 * de una forma más limpia.
 */
$espaciosAgrupados = [];

foreach ($salas as $sala) {
    $espacio = $sala['espacio_nombre'] ?? 'Sin espacio';

    if (!isset($espaciosAgrupados[$espacio])) {
        $espaciosAgrupados[$espacio] = [
            'direccion' => $sala['direccion'] ?? '',
            'salas' => []
        ];
    }

    $espaciosAgrupados[$espacio]['salas'][] = $sala['nombre'] ?? 'Sala';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupos / Clases</title>

    <!--
        Cargamos el CSS oficial del equipo de desarrollo.
        Este CSS incluye estilos base, tipografías, colores y componentes comunes.
    -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/styles.css">
</head>

<body class="pagina-dashboard">
    <!-- CABECERA SUPERIOR -->
    <header class="cabecera-dashboard">
        <div>
            <div class="marca">🎭 PUNTO DE PARTIDA</div>
            <div class="subtitulo">ADMINISTRACIÓN</div>
        </div>

        <nav>
            <a href="<?= BASE_URL ?>/admin" class="enlace-nav">Inicio</a>
            <a href="<?= BASE_URL ?>/admin/posibles" class="enlace-nav">Posibles</a>
            <a href="<?= BASE_URL ?>/admin/matriculados" class="enlace-nav">Matriculados</a>
            <a href="<?= BASE_URL ?>/admin/grupos" class="enlace-nav activo">Grupos</a>
            <a href="<?= BASE_URL ?>/admin/especiales" class="enlace-nav">Especiales</a>
        </nav>

        <div class="profesor-usuario">
            <span>Hola, <?= htmlspecialchars($usuarioNombre) ?></span>
            <a href="<?= BASE_URL ?>/logout" class="enlace-cerrar">Cerrar sesión</a>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenido contenido-admin">
        <!-- Etiqueta pequeña superior -->
  <div class="admin-topbar" style="justify-content:flex-end; margin-bottom:24px;">

    <a href="<?= BASE_URL ?>/admin/grupos/crear" class="boton-principal boton-auto">
        + Nuevo Grupo
    </a>

</div>

        <!-- Título visual de la sección -->
        <div class="titulo-bloque" style="margin-bottom: 24px;">
            <div style="display:flex; align-items:flex-start; gap:14px;">
                <span style="font-size: 28px;">👥</span>
                <div>
                    <h1 style="margin-bottom: 6px;">GRUPOS</h1>
                    <p style="color:#666;">Gestión de grupos y horarios</p>
                </div>
            </div>
        </div>

        <!-- TARJETAS DE RESUMEN -->
        <section class="tarjetas tarjetas-profesor">
            <article class="tarjeta tarjeta-negra">
                <div class="tarjeta-etiqueta">Total grupos</div>
                <div class="tarjeta-valor-grande"><?= (int)($metricas['total'] ?? 0) ?></div>
            </article>

            <article class="tarjeta tarjeta-roja">
                <div class="tarjeta-etiqueta">Iniciación</div>
                <div class="tarjeta-valor-grande"><?= (int)($metricas['iniciacion'] ?? 0) ?></div>
            </article>

            <article class="tarjeta tarjeta-negra">
                <div class="tarjeta-etiqueta">Intermedio</div>
                <div class="tarjeta-valor-grande"><?= (int)($metricas['intermedio'] ?? 0) ?></div>
            </article>

            <article class="tarjeta tarjeta-roja">
                <div class="tarjeta-etiqueta">Avanzado</div>
                <div class="tarjeta-valor-grande"><?= (int)($metricas['avanzado'] ?? 0) ?></div>
            </article>
        </section>

        <!-- BLOQUE DE SALAS Y ESPACIOS -->
        <section class="profesor-seccion">
            <div class="titulo-seccion">Salas y espacios disponibles</div>

            <div class="admin-space-grid">
                <?php foreach ($espaciosAgrupados as $nombreEspacio => $datosEspacio): ?>
                    <article class="admin-space-card">
                        <strong><?= htmlspecialchars($nombreEspacio) ?></strong>
                        <p><?= htmlspecialchars($datosEspacio['direccion']) ?></p>

                        <?php foreach ($datosEspacio['salas'] as $nombreSala): ?>
                            <span><?= htmlspecialchars($nombreSala) ?></span><br>
                        <?php endforeach; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- LISTADO DE GRUPOS -->
        <section>
            <?php if (empty($grupos)): ?>
                <p class="vacio">No hay grupos creados.</p>
            <?php endif; ?>

            <?php foreach ($grupos as $grupo): ?>
                <?php
                /**
                 * Cálculos de ocupación.
                 * Asumimos 16 plazas por grupo como máximo, pero esto se podría adaptar 
                 * fácilmente si en el futuro queremos tener grupos con más o menos alumnos.
                 */
                $maxAlumnos   = 16;
                $totalAlumnos = (int)($grupo['total_alumnos'] ?? 0);
                $plazasLibres = max(0, $maxAlumnos - $totalAlumnos);
                $porcentaje   = $maxAlumnos > 0 ? round(($totalAlumnos / $maxAlumnos) * 100) : 0;

                /**
                 * Nivel del grupo.
                 * Lo usamos para pintar el badge y el color de la barra.
                 */
                $nivel = strtolower(trim($grupo['nivel'] ?? ''));

                /**
                 * Título principal de la tarjeta.
                 * Ejemplo:
                 * Lunes 17:30 - Iniciación Segundo Año
                 */
                $tituloGrupo = ucfirst($grupo['dia_semana'] ?? '') . ' ' .
                    substr($grupo['hora_inicio'] ?? '00:00:00', 0, 5) .
                    ' - ' . ($grupo['nombre'] ?? 'Grupo');

                /**
                 * Color de la barra según nivel.
                 */
                $colorBarra = '#DC2626'; // valor por defecto

                if ($nivel === 'iniciacion') {
                    $colorBarra = '#16A34A';
                } elseif ($nivel === 'intermedio') {
                    $colorBarra = '#BA7517';
                } elseif ($nivel === 'avanzado') {
                    $colorBarra = '#DC2626';
                }
                ?>

                <!-- Tarjeta individual de grupo -->
                <article class="admin-group-card" style="margin-bottom: 18px;">
                    <!-- Cabecera del grupo -->
                    <div class="admin-group-head">
                        <div style="flex: 1;">
                            <h2><?= htmlspecialchars($tituloGrupo) ?></h2>

                            <div class="admin-group-meta">
                                <span>🗓️ <?= htmlspecialchars(ucfirst($grupo['dia_semana'] ?? '') . ' ' . substr($grupo['hora_inicio'] ?? '00:00:00', 0, 5)) ?></span>
                                <span>👨‍🏫 <?= htmlspecialchars($grupo['profesor_nombre'] ?: 'Sin profesor') ?></span>
                            </div>

                            <div class="admin-group-meta">
                                <span>📍 <?= htmlspecialchars(($grupo['espacio_nombre'] ?? 'Sin espacio') . ' - ' . ($grupo['sala_nombre'] ?? 'Sin sala')) ?></span>
                            </div>
                        </div>

                        <!-- Resumen numérico a la derecha -->
                        <div style="text-align: right; min-width: 120px;">
                            <div style="font-size: 34px; font-weight: 700; line-height: 1;">
                                <?= $totalAlumnos ?>/<?= $maxAlumnos ?>
                            </div>
                            <div style="font-size: 13px; color: #666;">Alumnos</div>
                            <div style="margin-top: 8px; font-size: 13px; color: #16a34a;">
                                <?= $plazasLibres ?> plazas libres
                            </div>
                        </div>
                    </div>

                    <!-- Texto de ocupación -->
                    <p style="margin-top: 14px; margin-bottom: 6px; font-size: 13px;">
                        Ocupación <?= $porcentaje ?>%
                    </p>

                    <!-- Barra de progreso -->
                    <div class="admin-progress">
                        <div style="width: <?= $porcentaje ?>%; background: <?= $colorBarra ?>;"></div>
                    </div>

                    <!-- Pie de tarjeta:
                         izquierda -> badge nivel
                         derecha -> acciones
                    -->
                    <div style="margin-top: 16px; display: flex; justify-content: space-between; align-items: flex-start;">
                        <span class="badge">
                            <?= htmlspecialchars(ucfirst($grupo['nivel'] ?? 'Sin nivel')) ?>
                        </span>

                        <div class="acciones-profesor">
                            <a href="/Teatro_Punto_Partida/admin/grupos/editar?id=<?= $grupo['id'] ?>" class="badge badge-accion">Editar</a>
                            <!--<button type="button" class="badge badge-accion">Editar</button>-->
                            <button type="button" class="badge badge-anular">Ver alumnos</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>