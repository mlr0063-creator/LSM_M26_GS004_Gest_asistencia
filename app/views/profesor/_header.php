<?php
// =============================================================================
// Partial: cabecera comun a todas las vistas del profesor.
// Variable esperada: $vista (string) -> identifica la pestaña activa.
// Uso: $vista = 'alumnos'; require __DIR__ . '/_header.php';
// =============================================================================
$vista = $vista ?? '';
$titulosVista = [
    'inicio'      => 'Profesor - Punto de Partida',
    'alumnos'     => 'Alumnos - Punto de Partida',
    'grupos'      => 'Grupos - Punto de Partida',
    'clases'      => 'Clases - Punto de Partida',
    'asistencia'  => 'Asistencia - Punto de Partida',
    'calendario'  => 'Calendario - Punto de Partida',
];
$titulo = $titulosVista[$vista] ?? 'Profesor - Punto de Partida';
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
            <a class="enlace-nav<?= $vista === 'inicio'      ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor">Inicio</a>
            <a class="enlace-nav<?= $vista === 'alumnos'     ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/alumnos">Alumnos</a>
            <a class="enlace-nav<?= $vista === 'grupos'      ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/grupos">Grupos</a>
            <a class="enlace-nav<?= $vista === 'clases'      ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/clases">Clases</a>
            <a class="enlace-nav<?= $vista === 'asistencia'  ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/asistencia">Asistencia</a>
            <a class="enlace-nav<?= $vista === 'calendario'  ? ' activo' : '' ?>" href="<?= BASE_URL ?>/profesor/calendario">Calendario</a>
        </nav>
        <div class="profesor-usuario">
            <span>Hola, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?></strong></span>
            <a class="enlace-cerrar" href="<?= BASE_URL ?>/logout">Cerrar sesion</a>
        </div>
    </header>

    <main class="contenido contenido-profesor">
        <?php if (!empty($mensaje['texto'])): ?>
            <div class="aviso aviso-<?= htmlspecialchars($mensaje['tipo']) ?>">
                <?= htmlspecialchars($mensaje['texto']) ?>
            </div>
        <?php endif; ?>
