<?php
/** @var array $alumnos */
/** @var array $grupo */
/** @var array $alumnosDisponibles */
/** @var array $grupos */
/** @var array $salas */
?>
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos del grupo</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/styles.css">
</head>

<body class="pagina-dashboard">

<div style="
    max-width: 760px;
    margin: 40px auto;
    background: #ffffff;
    border: 1px solid #d9d9d9;
    border-radius: 8px;
    padding: 22px;
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:18px;">
        <div>
            <h2 style="margin:0 0 6px 0;">
                <?= htmlspecialchars($grupo['nombre'] ?? 'Grupo') ?>
            </h2>

            <p style="margin:0; color:#666;">
                Alumnos Matriculados en este grupo
            </p>
        </div>

        <a href="<?= BASE_URL ?>/admin/grupos"
           style="text-decoration:none; color:#c62828; font-weight:bold; font-size:18px;">
            ✕
        </a>
    </div>

    <!-- Formulario para agregar un alumno al grupo -->
    <form method="POST" action="<?= BASE_URL ?>/admin/grupos/agregar-alumno"
          style="margin: 18px 0; display:flex; gap:8px; justify-content:flex-end;">

        <input type="hidden" name="grupo_id" value="<?= htmlspecialchars($grupo['id']) ?>">

        <select name="alumno_id" style="padding:8px; border:1px solid #ccc; border-radius:6px;">

    <?php if (empty($alumnosDisponibles)): ?>
        <option value="">No hay alumnos disponibles</option>
    <?php else: ?>
        <?php foreach ($alumnosDisponibles as $alumnoDisponible): ?>
            <option value="<?= $alumnoDisponible['id'] ?>">
                <?= htmlspecialchars($alumnoDisponible['nombre'] . ' ' . $alumnoDisponible['apellidos']) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>

    </select>

        <button type="submit" 
        class="badge badge-accion"
        <?= empty($alumnosDisponibles) ? 'disabled' : '' ?>
    >
        Añadir
        </button>
    </form>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid #ddd;">
                <th style="text-align:left; padding:10px;">Nombre</th>
                <th style="text-align:left; padding:10px;">Email</th>
                <th style="text-align:left; padding:10px;">Teléfono</th>
                <th style="text-align:left; padding:10px;">Acción</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($alumnos as $alumno): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">
                        <?= htmlspecialchars(($alumno['nombre'] ?? '') . ' ' . ($alumno['apellidos'] ?? '')) ?>
                    </td>

                    <td style="padding:10px;">
                        <?= htmlspecialchars($alumno['email'] ?? '') ?>
                    </td>

                    <td style="padding:10px;">
                        <?= htmlspecialchars($alumno['telefono'] ?? '') ?>
                    </td>

                    <td style="padding:10px;">
                        <a href="<?= BASE_URL ?>/admin/grupos/eliminar-alumno?id=<?= $grupo['id'] ?>&alumno=<?= $alumno['alumno_id'] ?>" class="badge badge-anular">
                            Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top:20px; display:flex; justify-content:flex-end;">
        <a href="<?= BASE_URL ?>/admin/grupos" class="badge badge-anular">
            Volver
        </a>
    </div>

</div>

</body>
</html>