<?php
session_start();
header('Content-Type: application/json');
include 'conexion.php';

// Verificamos que el usuario tenga sesión activa
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403); // Forbidden
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit();
}

try {
    // Consulta para obtener las 5 asignaciones más recientes
    $stmt = $pdo->query("
        SELECT
            ia.fecha_inicio,
            i.tipo_equipo,
            i.marca,
            i.modelo,
            COALESCE(u.nombre_completo, ia.nombre_asignado_texto, 'N/A') AS nombre_asignado
        FROM inventario_asignaciones AS ia
        JOIN inventario AS i ON ia.equipo_id = i.id
        LEFT JOIN usuarios AS u ON ia.usuario_id = u.id
        ORDER BY ia.id DESC
        LIMIT 5
    ");
    
    $asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $asignaciones]);

} catch (PDOException $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}
?>