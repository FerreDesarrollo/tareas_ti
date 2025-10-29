<?php
header('Content-Type: application/json');
include 'conexion.php'; // Tu archivo de conexión a la base de datos

$metodo = $_SERVER['REQUEST_METHOD'];
$accion = isset($_GET['accion']) ? $_GET['accion'] : null;

switch ($metodo) {
    case 'GET':
        // Obtener todos los proyectos
        try {
            $stmt = $pdo->query("SELECT id, nombre as name, descripcion as description, fecha_inicio as start, fecha_fin as end, progreso as progress, estado as status FROM proyectos ORDER BY id DESC");
            $proyectos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['status' => 'success', 'data' => $proyectos]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Error al obtener proyectos: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        if ($accion === 'crear') {
            try {
                $sql = "INSERT INTO proyectos (nombre, descripcion, fecha_inicio, fecha_fin, progreso, estado) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $data['name'],
                    $data['description'],
                    $data['start'],
                    $data['end'],
                    $data['progress'],
                    $data['status']
                ]);
                $data['id'] = $pdo->lastInsertId();
                echo json_encode(['status' => 'success', 'data' => $data]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Error al crear el proyecto: ' . $e->getMessage()]);
            }
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? 0;

        try {
            $sql = "UPDATE proyectos SET nombre = ?, descripcion = ?, fecha_inicio = ?, fecha_fin = ?, progreso = ?, estado = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $data['name'],
                $data['description'],
                $data['start'],
                $data['end'],
                $data['progress'],
                $data['status'],
                $id
            ]);
            echo json_encode(['status' => 'success', 'data' => $data]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Error al actualizar el proyecto: ' . $e->getMessage()]);
        }
        break;
        
    case 'DELETE':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id > 0) {
            try {
                $sql = "DELETE FROM proyectos WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id]);
                echo json_encode(['status' => 'success', 'message' => 'Proyecto eliminado.']);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Error al eliminar el proyecto: ' . $e->getMessage()]);
            }
        } else {
             http_response_code(400);
             echo json_encode(['status' => 'error', 'message' => 'ID de proyecto no válido.']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Método no soportado.']);
        break;
}
?>