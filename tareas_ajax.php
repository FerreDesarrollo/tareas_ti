<?php
// tareas_ajax.php

// Este script devuelve las tareas en formato JSON para las actualizaciones en tiempo real.

include 'conexion.php';

header('Content-Type: application/json');

$sucursal_id = $_GET['sucursal_id'] ?? '';

$where_clause = '';
$params = [];

if (!empty($sucursal_id)) {
    $where_clause = 'WHERE tareas.sucursal_id = :sucursal_id';
    $params[':sucursal_id'] = $sucursal_id;
}

try {
    $sql = "
        SELECT
            tareas.*,
            usuarios.nombre_completo AS nombre_asignado,
            usuarios.foto_perfil AS foto_asignado
        FROM tareas
        LEFT JOIN usuarios ON tareas.usuario_asignado_id = usuarios.id
        $where_clause
        ORDER BY tareas.id DESC
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($tareas);

} catch (PDOException $e) {
    // En caso de error, devuelve un JSON vacío o un mensaje de error
    echo json_encode(['error' => $e->getMessage()]);
}