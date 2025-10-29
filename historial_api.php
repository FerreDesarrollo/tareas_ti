<?php
session_start();
header('Content-Type: application/json');
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit();
}

$equipo_id = $_GET['equipo_id'] ?? 0;

if (empty($equipo_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Falta el ID del equipo.']);
    exit();
}

try {
    $sql = "
        SELECT 
            a.fecha_inicio,
            a.fecha_fin,
            COALESCE(u.nombre_completo, a.nombre_asignado_texto, 'N/A') AS nombre_asignado
        FROM inventario_asignaciones a
        LEFT JOIN usuarios u ON a.usuario_id = u.id
        WHERE a.equipo_id = ?
        ORDER BY a.fecha_inicio DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipo_id]);
    $historial = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $historial]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error de base de datos: ' . $e->getMessage()]);
}