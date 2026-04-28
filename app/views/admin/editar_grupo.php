<?php
$usuarioNombre = $_SESSION['usuario_nombre'] ?? 'Lucía';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar grupo</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/styles.css">
</head>

<body class="pagina-dashboard">



<main class="dashboard-contenido">

    <section class="admin-group-card" style="max-width: 900px; margin: 40px auto; padding: 25px;">

        <div class="admin-group-head">
            <div>
                <h1>Editar grupo</h1>
                
            </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/admin/grupos/actualizar">

            <input type="hidden" name="id" value="<?= $_GET['id'] ?? '' ?>">

            <label>Nombre del grupo</label><br>
            <input type="text" name="nombre" value="<?= htmlspecialchars($grupo['nombre'] ?? '') ?>"
            >

            
            <label>Nivel</label><br>
            <select name="nivel"> 
            <option value="Iniciación"
            <?= ($grupo['nivel'] ?? '') === 'Iniciación' ? 'selected' : '' ?>>
            Iniciación
            </option>

            <option value="Intermedio"
            <?= ($grupo['nivel'] ?? '') === 'Intermedio' ? 'selected' : '' ?>>
            Intermedio
            </option>

            <option value="Avanzado"
            <?= ($grupo['nivel'] ?? '') === 'Avanzado' ? 'selected' : '' ?>>
            Avanzado
            </option>

            </select>

            <br><br>

            <button type="submit" class="badge badge-accion">Guardar cambios</button>

            <a href="<?= BASE_URL ?>/admin/grupos" class="badge badge-anular">Volver</a>

        </form>

    </section>

</main>


</body>
</html>