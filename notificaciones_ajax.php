<?php
session_start();
include 'conexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$accion = $_GET['accion'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

switch ($accion) {
    case 'fetch':
        $sql = "SELECT * FROM notificaciones WHERE usuario_id = ? AND estado = 'no_leida' ORDER BY fecha_creacion DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuario_id]);
        $notificaciones = $stmt->fetchAll(PDO::FETCH_OBJ);
        
        echo json_encode([
            'notificaciones' => $notificaciones,
            'unread_count' => count($notificaciones)
        ]);
        break;

    case 'mark_read':
        $sql = "UPDATE notificaciones SET estado = 'leida' WHERE usuario_id = ? AND estado = 'no_leida'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuario_id]);
        echo json_encode(['status' => 'success']);
        break;

    default:
        echo json_encode(['error' => 'Acción no válida']);
        break;
}