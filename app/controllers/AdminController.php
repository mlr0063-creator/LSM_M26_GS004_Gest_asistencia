<?php

class AdminController {

    private function requireAdminAuth(): void {
        session_start();

        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
            if ($_SESSION['usuario_rol'] === 'profesor') {
                header('Location: ' . BASE_URL . '/profesor');
                exit;
            }

            header('Location: ' . BASE_URL . '/alumno');
            exit;
        }
    }

    private function redirect(string $ruta, string $mensaje = ''): void {
        $destino = BASE_URL . $ruta;
        if ($mensaje !== '') {
            $destino .= (strpos($ruta, '?') === false ? '?' : '&') . 'mensaje=' . urlencode($mensaje);
        }
        header('Location: ' . $destino);
        exit;
    }

    private function mensaje(string $codigo): array {
        $mensajes = [
            'creado' => ['tipo' => 'exito', 'texto' => 'Registro creado correctamente.'],
            'actualizado' => ['tipo' => 'exito', 'texto' => 'Registro actualizado correctamente.'],
            'alumno_quitado' => ['tipo' => 'exito', 'texto' => 'Alumno quitado del evento correctamente.'],
            'error_datos' => ['tipo' => 'warning', 'texto' => 'Revisa los datos del formulario y vuelve a intentarlo.'],
            'evento_no_encontrado' => ['tipo' => 'warning', 'texto' => 'No se ha encontrado el evento solicitado.'],
        ];

        return $mensajes[$codigo] ?? ['tipo' => '', 'texto' => ''];
    }

    private function cargarSalas(): array {
        global $conexion;
        $resultado = $conexion->query("SELECT id, nombre, espacio_nombre, direccion FROM sala ORDER BY espacio_nombre, nombre");
        return $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function dashboard(): void {
        $this->requireAdminAuth();
        global $conexion;

        $metricas = [
            'posibles' => (int)$conexion->query("SELECT COUNT(*) total FROM alumno WHERE estado = 'posible'")->fetch_assoc()['total'],
            'matriculados' => (int)$conexion->query("SELECT COUNT(*) total FROM alumno WHERE estado = 'matriculado'")->fetch_assoc()['total'],
            'grupos' => (int)$conexion->query("SELECT COUNT(*) total FROM grupo WHERE activo = TRUE")->fetch_assoc()['total'],
            'eventos' => (int)$conexion->query("SELECT COUNT(*) total FROM evento_grupal")->fetch_assoc()['total'],
        ];

        $mensaje = $this->mensaje($_GET['mensaje'] ?? '');
        require ROOT . '/app/views/admin/dashboard.php';
    }

    public function posibles(): void {
        $this->requireAdminAuth();
        global $conexion;
    
        //Pongo query dinámica para que funcionen los filtros de tablas y añado filtros
        $sql = "SELECT id, nombre, apellidos, email, telefono, nivel, tipo_interes, clase_prueba
                FROM alumno
                WHERE estado = 'posible'";
        $params = [];
        $tipos = '';    
        //Filtros
            if (!empty($_GET['nombre'])) {
                $sql .= " AND nombre LIKE ?";
                $params[] = '%' . $_GET['nombre'] . '%';
                $tipos .= 's';
            }
            if (!empty($_GET['email'])) {
                $sql .= " AND email LIKE ?";
                $params[] = '%' . $_GET['email'] . '%';
                $tipos .= 's';
            }
            if (!empty($_GET['telefono'])) {
                $sql .= " AND telefono LIKE ?";
                $params[] = '%' . $_GET['telefono'] . '%';
                $tipos .= 's';
            }
            if (!empty($_GET['nivel'])) {
                $sql .= " AND nivel = ?";
                $params[] = $_GET['nivel'];
                $tipos .= 's';
            }
            if (!empty($_GET['tipo_interes'])) {
                $sql .= " AND tipo_interes = ?";
                $params[] = $_GET['tipo_interes'];
                $tipos .= 's';
            }
            if (isset($_GET['clase_prueba']) && $_GET['clase_prueba'] !== '') {
                $sql .= " AND clase_prueba = ?";
                $params[] = (int)$_GET['clase_prueba'];
                $tipos .= 'i';
            }
            if (!empty($_GET['fecha_interes'])) {
                $sql .= " AND fecha_interes = ?";
                $params[] = $_GET['fecha_interes'];
                $tipos .= 's';
            }

            if (!empty($_GET['fecha_primera_clase'])) {
                $sql .= " AND fecha_primera_clase = ?";
                $params[] = $_GET['fecha_primera_clase'];
                $tipos .= 's';
            }
            if (!empty($_GET['fecha_registro'])) {
                $sql .= " AND fecha_registro = ?";
                $params[] = $_GET['fecha_registro'];
                $tipos .= 's';
            }

        $sql .= " ORDER BY nombre, apellidos";
        $stmt = $conexion->prepare($sql);
            if (!empty($params)) {
                $stmt->bind_param($tipos, ...$params);
            }
            $stmt->execute();
            $resultado = $stmt->get_result();
            $alumnos = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];    

        $metricas = [
            'total' => count($alumnos),
            'clase_prueba' => 0,
            'intensivo' => 0,
            'ex_alumno' => 0,
        ];

        foreach ($alumnos as $alumno) {
            if ((int)$alumno['clase_prueba'] === 1) {
                $metricas['clase_prueba']++;
            }
            if (($alumno['tipo_interes'] ?? '') === 'intensivo') {
                $metricas['intensivo']++;
            }
            if (($alumno['tipo_interes'] ?? '') === 'ex_alumno') {
                $metricas['ex_alumno']++;
            }
        }

        $mensaje = $this->mensaje($_GET['mensaje'] ?? '');
        require ROOT . '/app/views/admin/posibles.php';
    }

    //Pongo query dinámica para que funcionen los filtros de tablas y añado filtros
    public function matriculados(): void {
        $this->requireAdminAuth();
        global $conexion;

        // ─── QUERY BASE ─────────────────────────────────────────
        $sql = "SELECT a.id, a.nombre, a.apellidos,
                    g.nombre AS grupo_nombre
                FROM alumno a
                LEFT JOIN alumno_grupo ag ON ag.alumno_id = a.id AND ag.activo = TRUE
                LEFT JOIN grupo g ON g.id = ag.grupo_id
                WHERE a.estado = 'matriculado'";

        $params = [];
        $tipos = '';

        // ─── FILTROS ───────────────────────────────────────────
        if (!empty($_GET['nombre'])) {
            $sql .= " AND (a.nombre LIKE ? OR a.apellidos LIKE ?)";
            $busqueda = '%' . $_GET['nombre'] . '%';
            $params[] = $busqueda;
            $params[] = $busqueda;
            $tipos .= 'ss';
        }
        if (!empty($_GET['telefono'])) {
            $sql .= " AND a.telefono LIKE ?";
            $params[] = '%' . $_GET['telefono'] . '%';
            $tipos .= 's';
        }
        if (!empty($_GET['nivel'])) {
            $sql .= " AND a.nivel = ?";
            $params[] = $_GET['nivel'];
            $tipos .= 's';
        }
        if (!empty($_GET['grupo_id'])) {
            if ($_GET['grupo_id'] === 'sin_grupo') {
                $where[] = "a.grupo_id IS NULL";
            } else {
                $where[] = "a.grupo_id = ?";
                $params[] = (int)$_GET['grupo_id'];
                $types .= 'i';
            }
        }

        if (!empty($_GET['fecha_registro'])) {
            $sql .= " AND a.fecha_registro = ?";
            $params[] = $_GET['fecha_registro'];
            $tipos .= 's';
        }
        if (!empty($_GET['fecha_primera_clase'])) {
            $sql .= " AND a.fecha_primera_clase = ?";
            $params[] = $_GET['fecha_primera_clase'];
            $tipos .= 's';
        }

        $sql .= " ORDER BY a.nombre, a.apellidos";
        $stmt = $conexion->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        $resultado = $stmt->get_result();
        $alumnos = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];

        $metricas = [
            'total_alumnos' => count($alumnos),
            'con_grupo' => 0,
            'sin_grupo' => 0,
        ];
        foreach ($alumnos as $alumno) {
            if (!empty($alumno['grupo_nombre'])) {
                $metricas['con_grupo']++;
            } else {
                $metricas['sin_grupo']++;
            }
        }       

        $grupos_result = $conexion->query("SELECT id, nombre FROM grupo WHERE activo = TRUE ORDER BY nombre");
        $grupos = $grupos_result ? $grupos_result->fetch_all(MYSQLI_ASSOC) : [];

        require ROOT . '/app/views/admin/matriculados.php';
    }

    public function grupos(): void {
        $this->requireAdminAuth();
        global $conexion;

        $resultado = $conexion->query(
            "SELECT g.id, g.nombre, g.dia_semana, g.hora_inicio, g.hora_fin, g.nivel, g.tipo, g.activo,
                    s.nombre AS sala_nombre, s.espacio_nombre,
                    CONCAT(p.nombre, ' ', p.apellidos) AS profesor_nombre,
                    COUNT(CASE WHEN ag.activo = TRUE THEN 1 END) AS total_alumnos
             FROM grupo g
             LEFT JOIN sala s ON s.id = g.sala_id
             LEFT JOIN profesor p ON p.usuario_id = g.profesor_id
             LEFT JOIN alumno_grupo ag ON ag.grupo_id = g.id
             GROUP BY g.id
             ORDER BY g.dia_semana, g.hora_inicio, g.nombre"
        );
        $grupos = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
        $salas = $this->cargarSalas();

        $metricas = ['total' => count($grupos), 'iniciacion' => 0, 'intermedio' => 0, 'avanzado' => 0];
        foreach ($grupos as $grupo) {
            $nivel = $grupo['nivel'] ?? '';
            if (isset($metricas[$nivel])) {
                $metricas[$nivel]++;
            }
        }

        require ROOT . '/app/views/admin/grupos.php';
    }

    public function especiales(): void {
        $this->requireAdminAuth();
        global $conexion;

        $resultado = $conexion->query(
            "SELECT e.id, e.nombre, e.tipo, e.descripcion, e.fecha, e.plazas_maximas,
                    COUNT(CASE WHEN i.estado = 'inscrito' THEN 1 END) AS apuntados
             FROM evento_grupal e
             LEFT JOIN inscripcion_evento i ON i.evento_id = e.id
             GROUP BY e.id
             ORDER BY e.fecha ASC"
        );
        $eventos = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];

        foreach ($eventos as &$evento) {
            $stmt = $conexion->prepare(
                "SELECT a.id, a.nombre, a.apellidos
                 FROM inscripcion_evento i
                 INNER JOIN alumno a ON a.id = i.alumno_id
                 WHERE i.evento_id = ? AND i.estado = 'inscrito'
                 ORDER BY a.nombre, a.apellidos"
            );
            $stmt->bind_param('i', $evento['id']);
            $stmt->execute();
            $evento['alumnos'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        unset($evento);

        $metricas = ['total' => count($eventos), 'intensivos' => 0, 'salidas' => 0];
        foreach ($eventos as $evento) {
            if ($evento['tipo'] === 'intensivo') {
                $metricas['intensivos']++;
            }
            if ($evento['tipo'] === 'salida_teatro') {
                $metricas['salidas']++;
            }
        }

        $mensaje = $this->mensaje($_GET['mensaje'] ?? '');
        require ROOT . '/app/views/admin/especiales.php';
    }

    public function gestionarEvento(): void {
        $this->requireAdminAuth();
        global $conexion;

        $idEvento = (int)($_GET['id'] ?? 0);
        if ($idEvento <= 0) {
            $this->redirect('/admin/especiales', 'evento_no_encontrado');
        }

        $stmt = $conexion->prepare(
            "SELECT e.id, e.nombre, e.tipo, e.fecha, e.descripcion, e.plazas_maximas
             FROM evento_grupal e
             WHERE e.id = ?
             LIMIT 1"
        );
        $stmt->bind_param('i', $idEvento);
        $stmt->execute();
        $evento = $stmt->get_result()->fetch_assoc();

        if (!$evento) {
            $this->redirect('/admin/especiales', 'evento_no_encontrado');
        }

        $stmt = $conexion->prepare(
            "SELECT a.id, a.nombre, a.apellidos
             FROM inscripcion_evento i
             INNER JOIN alumno a ON a.id = i.alumno_id
             WHERE i.evento_id = ? AND i.estado = 'inscrito'
             ORDER BY a.nombre, a.apellidos"
        );
        $stmt->bind_param('i', $idEvento);
        $stmt->execute();
        $alumnos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        require ROOT . '/app/views/admin/gestionar_evento.php';
    }

    public function quitarAlumnoEvento(): void {
        $this->requireAdminAuth();
        global $conexion;

        $idEvento = (int)($_POST['evento_id'] ?? 0);
        $idAlumno = (int)($_POST['alumno_id'] ?? 0);

        if ($idEvento > 0 && $idAlumno > 0) {
            $stmt = $conexion->prepare("DELETE FROM inscripcion_evento WHERE evento_id = ? AND alumno_id = ? LIMIT 1");
            $stmt->bind_param('ii', $idEvento, $idAlumno);
            $stmt->execute();
        }

        $this->redirect('/admin/especiales/gestionar?id=' . $idEvento, 'alumno_quitado');
    }

    public function detalleAlumno(): void {
        $this->requireAdminAuth();
        global $conexion;

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('/admin/posibles', 'error_datos');
        }

        $stmt = $conexion->prepare(
            "SELECT a.*, g.nombre AS grupo_nombre
             FROM alumno a
             LEFT JOIN alumno_grupo ag ON ag.alumno_id = a.id AND ag.activo = TRUE
             LEFT JOIN grupo g ON g.id = ag.grupo_id
             WHERE a.id = ?
             LIMIT 1"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $alumno = $stmt->get_result()->fetch_assoc();

        if (!$alumno) {
            $this->redirect('/admin/posibles', 'error_datos');
        }

        $mensaje = $this->mensaje($_GET['mensaje'] ?? '');
        require ROOT . '/app/views/admin/detalle_alumno.php';
    }

    public function crearAlumno(): void {
        $this->requireAdminAuth();

        $origen = $_GET['origen'] ?? 'posibles';
        $errores = $_SESSION['errores_formulario'] ?? [];
        $datos = $_SESSION['datos_formulario'] ?? [];
        unset($_SESSION['errores_formulario'], $_SESSION['datos_formulario']);

        require ROOT . '/app/views/admin/crear_alumno.php';
    }

    public function guardarAlumno(): void {
        global $conexion;

        $origen = $_POST['origen'] ?? 'posibles';
        $estado = ($origen === 'matriculados') ? 'matriculado' : 'posible';

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellidos' => trim($_POST['apellidos'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'estado' => $estado,
            'nivel' => $_POST['nivel'] ?? '',
            'tipo_interes' => $_POST['tipo_interes'] ?? '',
            'clase_prueba' => (int)($_POST['clase_prueba'] ?? 0),
            'fecha_interes' => $_POST['fecha_interes'] ?? '',
            'fecha_primera_clase' => $_POST['fecha_primera_clase'] ?? '',
        ];

        $errores = [];
        if ($datos['nombre'] === '') $errores[] = 'El nombre es obligatorio.';
        if ($datos['apellidos'] === '') $errores[] = 'Los apellidos son obligatorios.';
        if ($datos['email'] !== '' && !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no tiene un formato valido.';
        if ($datos['telefono'] !== '' && !preg_match('/^[0-9]{9}$/', $datos['telefono'])) $errores[] = 'El telefono debe tener 9 digitos.';

        if ($errores) {
            $_SESSION['errores_formulario'] = $errores;
            $_SESSION['datos_formulario'] = $datos;
            $this->redirect('/admin/alumnos/crear');
        }

        $stmt = $conexion->prepare(
            "INSERT INTO alumno (
                nombre, apellidos, email, telefono, estado, nivel, tipo_interes,
                clase_prueba, fecha_interes, fecha_primera_clase
            ) VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''), ?, NULLIF(?, ''), NULLIF(?, ''), ?, NULLIF(?, ''), NULLIF(?, ''))"
        );
        $stmt->bind_param(
            'sssssssiss',
            $datos['nombre'],
            $datos['apellidos'],
            $datos['email'],
            $datos['telefono'],
            $datos['estado'],
            $datos['nivel'],
            $datos['tipo_interes'],
            $datos['clase_prueba'],
            $datos['fecha_interes'],
            $datos['fecha_primera_clase']
        );
        $stmt->execute();

        $ruta = ($origen === 'matriculados') ? '/admin/matriculados' : '/admin/posibles';
        $this->redirect($ruta, 'creado');
    }

    public function editarAlumno(): void {
        $this->requireAdminAuth();
        global $conexion;

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('/admin/posibles', 'error_datos');
        }

        $stmt = $conexion->prepare("SELECT * FROM alumno WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $alumno = $stmt->get_result()->fetch_assoc();

        if (!$alumno) {
            $this->redirect('/admin/posibles', 'error_datos');
        }

        require ROOT . '/app/views/admin/editar_alumno.php';
    }

    public function actualizarAlumno(): void {
        $this->requireAdminAuth();
        global $conexion;

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('/admin/posibles', 'error_datos');
        }

        $stmt = $conexion->prepare(
            "UPDATE alumno SET
                nombre = ?, apellidos = ?, email = NULLIF(?, ''), telefono = NULLIF(?, ''),
                estado = ?, nivel = NULLIF(?, ''), tipo_interes = NULLIF(?, ''), clase_prueba = ?,
                fecha_interes = NULLIF(?, ''), fecha_primera_clase = NULLIF(?, '')
             WHERE id = ?"
        );
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $estado = $_POST['estado'] ?? 'posible';
        $nivel = $_POST['nivel'] ?? '';
        $tipoInteres = $_POST['tipo_interes'] ?? '';
        $clasePrueba = (int)($_POST['clase_prueba'] ?? 0);
        $fechaInteres = $_POST['fecha_interes'] ?? '';
        $fechaPrimeraClase = $_POST['fecha_primera_clase'] ?? '';
        $origen = $_POST['origen'] ?? 'posibles';

        $stmt->bind_param(
            'sssssssissi',
            $nombre,
            $apellidos,
            $email,
            $telefono,
            $estado,
            $nivel,
            $tipoInteres,
            $clasePrueba,
            $fechaInteres,
            $fechaPrimeraClase,
            $id
        );
        $stmt->execute();

        $this->redirect('/admin/alumnos/detalle?id=' . $id . '&origen=' . $origen, 'actualizado');
    }
    // Método para mostrar el formulario de edición de un grupo
    public function editarGrupo() {
        require ROOT . '/config/database.php';

        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        $consulta = "SELECT * FROM grupo WHERE id = $id LIMIT 1";
        $resultado = $conexion->query($consulta);

        if (!$resultado || $resultado->num_rows === 0) {
        die('Grupo no encontrado');
        }

        $grupo = $resultado->fetch_assoc();

    require ROOT . '/app/views/admin/editar_grupo.php';
}
    // Método para procesar la actualización de un grupo
    public function actualizarGrupo()
{
    require ROOT . '/config/database.php';

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $nombre = trim($_POST['nombre'] ?? '');
        $nivel = trim($_POST['nivel'] ?? '');

        if ($id <= 0 || $nombre === '' || $nivel === '') {
            die('Faltan datos obligatorios');
        }

        $stmt = $conexion->prepare("UPDATE grupo SET nombre = ?, nivel = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nombre, $nivel, $id);
        $stmt->execute();

    header('Location: ' . BASE_URL . '/admin/grupos');
    exit;
}

// Método para ver alumnos de un grupo
public function alumnosGrupo()
{
    require ROOT . '/config/database.php';

    $idGrupo = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($idGrupo <= 0) {
        die('Grupo no válido');
    }

     // Consulta para obtener los datos del grupo
    $consultaGrupo = "SELECT * FROM grupo WHERE id = $idGrupo LIMIT 1";
    $resultadoGrupo = $conexion->query($consultaGrupo);

    if (!$resultadoGrupo || $resultadoGrupo->num_rows === 0) {
        die('Grupo no encontrado');
    }

    $grupo = $resultadoGrupo->fetch_assoc();

    // Consulta para obtener los alumnos del grupo
    $consultaAlumnos = "
        SELECT a.id AS alumno_id, a.nombre, a.apellidos, a.email, a.telefono
        FROM alumno_grupo ag
        INNER JOIN alumno a ON ag.alumno_id = a.id
        WHERE ag.grupo_id = $idGrupo
        AND ag.activo = 1
        ORDER BY a.nombre ASC
        ";

    $resultadoAlumnos = $conexion->query($consultaAlumnos);

    $alumnos = [];

    if ($resultadoAlumnos) {
    while ($fila = $resultadoAlumnos->fetch_assoc()) {
        $alumnos[] = $fila;
    }
    }
    $consultaDisponibles = "
    SELECT id, nombre, apellidos
    FROM alumno
    WHERE estado = 'matriculado'
    AND id NOT IN (
    SELECT alumno_id
    FROM alumno_grupo
    WHERE grupo_id = $idGrupo
    )
    ORDER BY nombre ASC";

$resultadoDisponibles = $conexion->query($consultaDisponibles);

$alumnosDisponibles = [];

if ($resultadoDisponibles) {
    while ($fila = $resultadoDisponibles->fetch_assoc()) {
        $alumnosDisponibles[] = $fila;
    }
}

$consultaDisponibles = "
SELECT id, nombre, apellidos
FROM alumno
WHERE estado = 'matriculado'
AND id NOT IN (
    SELECT alumno_id
    FROM alumno_grupo
    WHERE grupo_id = $idGrupo
)
ORDER BY nombre ASC
";

$resultadoDisponibles = $conexion->query($consultaDisponibles);

$alumnosDisponibles = [];

if ($resultadoDisponibles) {
    while ($fila = $resultadoDisponibles->fetch_assoc()) {
        $alumnosDisponibles[] = $fila;
    }
}
    require ROOT . '/app/views/admin/alumnos_grupo.php';
}

// Método para eliminar un alumno de un grupo
public function eliminarAlumnoGrupo()
{
    require ROOT . '/config/database.php';

    $idGrupo = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $idAlumno = isset($_GET['alumno']) ? (int) $_GET['alumno'] : 0;

    if ($idGrupo <= 0 || $idAlumno <= 0) {
        die('Datos no válidos');
    }

    $stmt = $conexion->prepare("
        DELETE FROM alumno_grupo
        WHERE grupo_id = ?
        AND alumno_id = ?
    ");

    $stmt->bind_param("ii", $idGrupo, $idAlumno);
    $stmt->execute();

    header('Location: ' . BASE_URL . '/admin/grupos/alumnos?id=' . $idGrupo);
    exit;
}

// Método para agregar un alumno a un grupo
public function agregarAlumnoGrupo()
{
    require ROOT . '/config/database.php';

    $idGrupo = isset($_POST['grupo_id']) ? (int) $_POST['grupo_id'] : 0;
    $idAlumno = isset($_POST['alumno_id']) ? (int) $_POST['alumno_id'] : 0;

    if ($idGrupo <= 0 || $idAlumno <= 0) {
        die('Datos no válidos');
    }

    // Comprobar si ya existe
$check = $conexion->prepare("
    SELECT id FROM alumno_grupo
    WHERE alumno_id = ?
    AND grupo_id = ?
    LIMIT 1
");

$check->bind_param("ii", $idAlumno, $idGrupo);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Ya existe → no insertar
    header('Location: ' . BASE_URL . '/admin/grupos/alumnos?id=' . $idGrupo);
    exit;
}

    $stmt = $conexion->prepare("
        INSERT INTO alumno_grupo (alumno_id, grupo_id, activo)
        VALUES (?, ?, 1)
    ");

    $stmt->bind_param("ii", $idAlumno, $idGrupo);
    $stmt->execute();

    header('Location: ' . BASE_URL . '/admin/grupos/alumnos?id=' . $idGrupo);
    exit;
}



}   
