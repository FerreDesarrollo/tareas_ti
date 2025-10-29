<?php
session_start();
include 'conexion.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

$current_user_id = $_SESSION['usuario_id'];

// 1. Actualizar la marca de tiempo "last_seen" del usuario actual
$sql_update = "UPDATE usuarios SET last_seen = NOW() WHERE id = ?";
$stmt_update = $pdo->prepare($sql_update);
$stmt_update->execute([$current_user_id]);

// 2. Obtener todos los usuarios que han estado activos en los últimos 30 segundos
$sql_select = "SELECT id, nombre_completo, foto_perfil FROM usuarios WHERE last_seen > NOW() - INTERVAL 30 SECOND ORDER BY nombre_completo";
$stmt_select = $pdo->query($sql_select);
$active_users = $stmt_select->fetchAll(PDO::FETCH_ASSOC);

// 3. Devolver la lista como JSON
echo json_encode($active_users);
?>