<?php $titulo = 'Dashboard Admin'; $seccion = 'dashboard'; require ROOT . '/app/views/admin/partials/header.php'; ?>

<div class="etiqueta">PANEL DE ADMINISTRACION</div>
<h1>Gestion de la academia</h1>

<section class="tarjetas tarjetas-profesor">
    <article class="tarjeta tarjeta-roja"><div class="tarjeta-etiqueta">Posibles alumnos</div><div class="tarjeta-valor-grande"><?= $metricas['posibles'] ?></div></article>
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Matriculados</div><div class="tarjeta-valor-grande"><?= $metricas['matriculados'] ?></div></article>
    <article class="tarjeta tarjeta-roja"><div class="tarjeta-etiqueta">Grupos activos</div><div class="tarjeta-valor-grande"><?= $metricas['grupos'] ?></div></article>
    <article class="tarjeta tarjeta-negra"><div class="tarjeta-etiqueta">Eventos</div><div class="tarjeta-valor-grande"><?= $metricas['eventos'] ?></div></article>
</section>

<section class="admin-grid">
    <a class="profesor-card-link" href="<?= BASE_URL ?>/admin/posibles"><article class="profesor-card"><div class="titulo-seccion">Posibles alumnos</div><p>Leads, interesados y seguimiento inicial.</p></article></a>
    <a class="profesor-card-link" href="<?= BASE_URL ?>/admin/matriculados"><article class="profesor-card"><div class="titulo-seccion">Matriculados</div><p>Alumnos activos, grupos y bloques de pago.</p></article></a>
    <a class="profesor-card-link" href="<?= BASE_URL ?>/admin/grupos"><article class="profesor-card"><div class="titulo-seccion">Grupos</div><p>Clases, salas, horarios y ocupacion.</p></article></a>
    <a class="profesor-card-link" href="<?= BASE_URL ?>/admin/especiales"><article class="profesor-card"><div class="titulo-seccion">Especiales</div><p>Intensivos y salidas al teatro con sus inscritos.</p></article></a>
</section>

<?php require ROOT . '/app/views/admin/partials/footer.php'; ?>
