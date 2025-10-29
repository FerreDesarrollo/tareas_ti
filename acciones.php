<?php
session_start(); 
include 'conexion.php';

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

switch ($accion) {
    // --- LÓGICA PARA TAREAS ---
    case 'crear':
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $usuario_asignado_id = $_POST['usuario_asignado_id'] ?? null;
        $sucursal_id = $_POST['sucursal_id'] ?? null; // Obtener la sucursal

        if ($usuario_asignado_id === '') { $usuario_asignado_id = null; }

        if (empty($titulo) || empty($sucursal_id)) { // Asegurarse que la sucursal no esté vacía
            header('Location: index.php?status=error_missing_data'); 
            exit(); 
        }

        try {
            // Añadir sucursal_id al INSERT
            $sql = "INSERT INTO tareas (titulo, descripcion, estado, usuario_asignado_id, sucursal_id) VALUES (?, ?, 'pendiente', ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titulo, $descripcion, $usuario_asignado_id, $sucursal_id]);
            
            $nueva_tarea_id = $pdo->lastInsertId();
            if (!empty($usuario_asignado_id) && $usuario_asignado_id != $_SESSION['usuario_id']) {
                $nombre_creador = $_SESSION['nombre_completo'];
                $mensaje = $nombre_creador . " te asignó una nueva tarea: '" . substr($titulo, 0, 50) . "...'";
                $enlace = "index.php#tarea-" . $nueva_tarea_id;
                $sql_notif = "INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)";
                $stmt_notif = $pdo->prepare($sql_notif);
                $stmt_notif->execute([$usuario_asignado_id, $mensaje, $enlace]);
            }
        } catch (PDOException $e) { die("Error al insertar la tarea: " . $e->getMessage()); }
        
        // Regresar a la vista filtrada si es que había un filtro
        $redirect_url = 'index.php';
        if (!empty($_POST['sucursal_id_filtro'])) {
            $redirect_url .= '?sucursal_id=' . $_POST['sucursal_id_filtro'];
        }
        header('Location: ' . $redirect_url);
        exit();

    case 'editar':
        $id = $_POST['id_tarea'] ?? 0;
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $sucursal_id = $_POST['sucursal_id'] ?? null; // Obtener la sucursal

        if (!empty($id) && !empty($titulo) && !empty($sucursal_id)) {
            try {
                // Añadir sucursal_id al UPDATE
                $sql = "UPDATE tareas SET titulo = ?, descripcion = ?, sucursal_id = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$titulo, $descripcion, $sucursal_id, $id]);
            } catch (PDOException $e) { die("Error al editar la tarea: " . $e->getMessage()); }
        }
        
        $redirect_url = 'index.php';
        if (!empty($_POST['sucursal_id_filtro'])) {
            $redirect_url .= '?sucursal_id=' . $_POST['sucursal_id_filtro'];
        }
        header('Location: ' . $redirect_url);
        exit();

    case 'eliminar':
        $id = $_GET['id'] ?? 0;
        if (!empty($id)) {
            try {
                $sql = "DELETE FROM tareas WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id]);
            } catch (PDOException $e) { die("Error al eliminar la tarea: " . $e->getMessage()); }
        }
        header('Location: index.php');
        exit();

    case 'mover_drag':
        header('Content-Type: application/json');
        if (isset($_POST['id']) && isset($_POST['estado'])) {
            $id = $_POST['id'];
            $nuevo_estado = $_POST['estado'];
            $estados_validos = ['pendiente', 'en_curso', 'completada'];
            if (in_array($nuevo_estado, $estados_validos)) {
                try {
                    $sql = "UPDATE tareas SET estado = ? WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$nuevo_estado, $id]);
                    echo json_encode(['status' => 'success']);
                } catch (PDOException $e) {
                    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Estado no válido']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
        }
        exit();

    // --- LÓGICA PARA ACTIVIDADES DIARIAS ---
    case 'crear_actividad':
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $fecha_actividad = $_POST['fecha_actividad'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $usuario_id = $_SESSION['usuario_id'];
        if (empty($titulo) || empty($fecha_actividad) || empty($categoria)) {
            header('Location: actividades.php?status=error&msg=Faltan_datos_obligatorios');
            exit();
        }
        try {
            $sql = "INSERT INTO actividades_diarias (titulo, descripcion, fecha_actividad, categoria, usuario_id) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titulo, $descripcion, $fecha_actividad, $categoria, $usuario_id]);
            $actividad_id = $pdo->lastInsertId();
            if (isset($_FILES['evidencia_fotos']) && !empty($_FILES['evidencia_fotos']['name'][0])) {
                $directorio_subidas = 'uploads/';
                $sql_foto = "INSERT INTO actividad_fotos (actividad_id, nombre_archivo) VALUES (?, ?)";
                $stmt_foto = $pdo->prepare($sql_foto);
                foreach ($_FILES['evidencia_fotos']['name'] as $key => $name) {
                    if ($_FILES['evidencia_fotos']['error'][$key] === UPLOAD_ERR_OK) {
                        $nombre_temp = $_FILES['evidencia_fotos']['tmp_name'][$key];
                        $allowed_types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP];
                        $detected_type = exif_imagetype($nombre_temp);
                        if (in_array($detected_type, $allowed_types)) {
                            $extension = image_type_to_extension($detected_type, true);
                            $nombre_foto_unico = 'actividad-' . $actividad_id . '-' . uniqid() . $extension;
                            $ruta_guardar = $directorio_subidas . $nombre_foto_unico;
                            if (move_uploaded_file($nombre_temp, $ruta_guardar)) {
                                $stmt_foto->execute([$actividad_id, $nombre_foto_unico]);
                            }
                        }
                    }
                }
            }
        } catch (PDOException $e) { die("Error al guardar la actividad: " . $e->getMessage()); }
        header('Location: actividades.php?status=success_create');
        exit();

    case 'editar_actividad':
        $id = $_POST['id_actividad'] ?? 0;
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $fecha_actividad = $_POST['fecha_actividad'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        if (!empty($id) && !empty($titulo)) {
            try {
                $sql = "UPDATE actividades_diarias SET titulo = ?, descripcion = ?, fecha_actividad = ?, categoria = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$titulo, $descripcion, $fecha_actividad, $categoria, $id]);
            } catch (PDOException $e) { die("Error al editar la actividad: " . $e->getMessage()); }
        }
        header('Location: actividades.php');
        exit();

    case 'eliminar_actividad':
        header('Content-Type: application/json');
        $id_actividad = $_POST['id_actividad'] ?? 0;
        $password = $_POST['password'] ?? '';
        $admin_id = $_SESSION['usuario_id'] ?? 0;
        if (empty($id_actividad) || empty($password) || empty($admin_id) || $_SESSION['rol'] !== 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Faltan datos o no tienes permisos.']);
            exit();
        }
        try {
            $sql_admin = "SELECT contrasena FROM usuarios WHERE id = ?";
            $stmt_admin = $pdo->prepare($sql_admin);
            $stmt_admin->execute([$admin_id]);
            $admin = $stmt_admin->fetch(PDO::FETCH_OBJ);
            if ($admin && password_verify($password, $admin->contrasena)) {
                $sql_delete_fotos = "DELETE FROM actividad_fotos WHERE actividad_id = ?";
                $stmt_delete_fotos = $pdo->prepare($sql_delete_fotos);
                $stmt_delete_fotos->execute([$id_actividad]);
                $sql_delete = "DELETE FROM actividades_diarias WHERE id = ?";
                $stmt_delete = $pdo->prepare($sql_delete);
                $stmt_delete->execute([$id_actividad]);
                echo json_encode(['status' => 'success', 'message' => 'Actividad eliminada.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'La contraseña de administrador es incorrecta.']);
            }
        } catch (PDOException $e) { echo json_encode(['status' => 'error', 'message' => 'Error de base de datos: ' . $e->getMessage()]); }
        exit();

    // --- LÓGICA PARA INVENTARIO ---
    case 'crear_equipo':
        $pdo->beginTransaction();
        try {
            $sql_equipo = "INSERT INTO inventario (
                tipo_equipo, marca, modelo, numero_serie, 
                departamento, procesador, memoria_ram, disco_duro, 
                estado, fecha_compra, notas, sucursal_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt_equipo = $pdo->prepare($sql_equipo);

            $stmt_equipo->execute([
                $_POST['tipo_equipo'], $_POST['marca'], $_POST['modelo'],
                $_POST['numero_serie'], $_POST['departamento'], $_POST['procesador'],
                $_POST['memoria_ram'], $_POST['disco_duro'], $_POST['estado'],
                empty($_POST['fecha_compra']) ? null : $_POST['fecha_compra'],
                $_POST['notas'], $_POST['sucursal_id']
            ]);

            $equipo_id = $pdo->lastInsertId();
            $nombre_asignado_texto = !empty($_POST['nombre_usuario_asignado']) ? trim($_POST['nombre_usuario_asignado']) : null;
            if ($nombre_asignado_texto) {
                $usuario_asignado_id = !empty($_POST['usuario_asignado_id']) ? $_POST['usuario_asignado_id'] : null;
                $fecha_inicio = empty($_POST['fecha_inicio']) ? date('Y-m-d') : $_POST['fecha_inicio'];
                $fecha_fin = empty($_POST['fecha_fin']) ? null : $_POST['fecha_fin'];
                if ($usuario_asignado_id) { $nombre_asignado_texto = null; }
                $sql_asignacion = "INSERT INTO inventario_asignaciones (equipo_id, usuario_id, nombre_asignado_texto, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?)";
                $stmt_asignacion = $pdo->prepare($sql_asignacion);
                $stmt_asignacion->execute([$equipo_id, $usuario_asignado_id, $nombre_asignado_texto, $fecha_inicio, $fecha_fin]);
            }
            $pdo->commit();
            header('Location: inventario.php?status=success_create');
        } catch (PDOException $e) { 
            $pdo->rollBack();
            header('Location: inventario.php?status=error&msg=' . urlencode("Error al guardar: " . $e->getMessage()));
        }
        exit();

    case 'editar_equipo':
        $pdo->beginTransaction();
        try {
            $id_equipo = $_POST['id_equipo'];

            $sql_equipo = "UPDATE inventario SET 
                tipo_equipo=?, marca=?, modelo=?, numero_serie=?, 
                departamento=?, procesador=?, memoria_ram=?, disco_duro=?, 
                estado=?, fecha_compra=?, notas=?, sucursal_id=? 
                WHERE id=?";
            
            $stmt_equipo = $pdo->prepare($sql_equipo);

            $stmt_equipo->execute([
                $_POST['tipo_equipo'], $_POST['marca'], $_POST['modelo'],
                $_POST['numero_serie'], $_POST['departamento'], $_POST['procesador'],
                $_POST['memoria_ram'], $_POST['disco_duro'], $_POST['estado'],
                empty($_POST['fecha_compra']) ? null : $_POST['fecha_compra'],
                $_POST['notas'], $_POST['sucursal_id'], $id_equipo
            ]);

            $sql_finalizar = "UPDATE inventario_asignaciones SET fecha_fin = CURDATE() WHERE equipo_id = ? AND fecha_fin IS NULL";
            $stmt_finalizar = $pdo->prepare($sql_finalizar);
            $stmt_finalizar->execute([$id_equipo]);
            $nombre_asignado_texto = !empty($_POST['nombre_usuario_asignado']) ? trim($_POST['nombre_usuario_asignado']) : null;
             if ($nombre_asignado_texto) {
                $usuario_asignado_id = !empty($_POST['usuario_asignado_id']) ? $_POST['usuario_asignado_id'] : null;
                $fecha_inicio = empty($_POST['fecha_inicio']) ? date('Y-m-d') : $_POST['fecha_inicio'];
                $fecha_fin = empty($_POST['fecha_fin']) ? null : $_POST['fecha_fin'];
                if ($usuario_asignado_id) { $nombre_asignado_texto = null; }
                $sql_nueva_asignacion = "INSERT INTO inventario_asignaciones (equipo_id, usuario_id, nombre_asignado_texto, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?)";
                $stmt_nueva_asignacion = $pdo->prepare($sql_nueva_asignacion);
                $stmt_nueva_asignacion->execute([$id_equipo, $usuario_asignado_id, $nombre_asignado_texto, $fecha_inicio, $fecha_fin]);
             }
            $pdo->commit();
            header('Location: inventario.php?status=success_edit');
        } catch (PDOException $e) { 
            $pdo->rollBack();
            header('Location: inventario.php?status=error&msg=' . urlencode("Error al actualizar: " . $e->getMessage()));
        }
        exit();

    case 'eliminar_equipo':
        $id = $_GET['id'] ?? 0;
        if (!empty($id)) {
            $pdo->beginTransaction();
            try {
                $sql_delete_asignaciones = "DELETE FROM inventario_asignaciones WHERE equipo_id = ?";
                $stmt_delete = $pdo->prepare($sql_delete_asignaciones);
                $stmt_delete->execute([$id]);
                $sql = "DELETE FROM inventario WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id]);
                $pdo->commit();
            } catch (PDOException $e) { 
                $pdo->rollBack();
                die("Error al eliminar el equipo y su historial: " . $e->getMessage());
            }
        }
        header('Location: inventario.php?status=success_delete');
        exit();

    // --- LÓGICA PARA PROYECTOS ---
    case 'crear_proyecto':
        // (este bloque puede estar vacío si no lo has desarrollado aún)
        break;

    // --- LÓGICA PARA USUARIOS (RESTAURADA) ---
    case 'registrar':
        $nombre = $_POST['nombre_completo'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';
        $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);
        $nombre_foto = null;
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] == 0) {
            $directorio_subidas = 'uploads/';
            $nombre_foto = uniqid() . '-' . basename($_FILES['foto_perfil']['name']);
            move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $directorio_subidas . $nombre_foto);
        }
        try {
            $sql = "INSERT INTO usuarios (nombre_completo, correo, contrasena, foto_perfil) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $correo, $hash_contrasena, $nombre_foto]);
            header('Location: login.php?status=success');
        } catch (PDOException $e) {
            header('Location: registro.php?error=1');
        }
        exit();

    case 'login':
        $correo = $_POST['correo'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';
        try {
            $sql = "SELECT id, nombre_completo, correo, contrasena, foto_perfil, rol FROM usuarios WHERE correo = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$correo]);
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);

            if ($usuario && password_verify($contrasena, $usuario->contrasena)) {
                $_SESSION['usuario_id'] = $usuario->id;
                $_SESSION['nombre_completo'] = $usuario->nombre_completo;
                $_SESSION['foto_perfil'] = $usuario->foto_perfil;
                $_SESSION['last_activity'] = time();
                $_SESSION['rol'] = $usuario->rol;
                header('Location: index.php');
            } else {
                header('Location: login.php?error=1');
            }
        } catch (PDOException $e) {
            die("Error en la base de datos: " . $e->getMessage());
        }
        exit();
}

// Redirección por defecto si no se encuentra la acción
header('Location: index.php');
exit();