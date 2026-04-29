<?php ?>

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
                Lista completa de alumnos
            </p>
        </div>

        <a href="<?= BASE_URL ?>/admin/grupos"
           style="
           text-decoration:none;
           color:#c62828;
           font-weight:bold;
           font-size:18px;
           ">
           ✕
        </a>
    </div>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:1px solid #ddd;">
                <th style="text-align:left; padding:10px;">Nombre</th>
                <th style="text-align:left; padding:10px;">Email</th>
                <th style="text-align:left; padding:10px;">Teléfono</th>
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
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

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

</div>

</body>
</html>