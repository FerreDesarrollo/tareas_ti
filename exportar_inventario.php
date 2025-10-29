<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    // Si no ha iniciado sesión, no puede descargar reportes
    exit('Acceso denegado.');
}
include 'conexion.php';

// --- LÓGICA DE FILTRADO ---
$filtro_sucursal_id = $_GET['sucursal_id'] ?? '';
$where_clause = '';
$params = [];
if (!empty($filtro_sucursal_id)) {
    $where_clause = ' WHERE i.sucursal_id = :sucursal_id';
    $params[':sucursal_id'] = $filtro_sucursal_id;
}

// --- CONSULTA DEL INVENTARIO ACTUALIZADA ---
try {
    $sql_export = "
        SELECT 
            i.tipo_equipo, 
            i.marca, 
            i.modelo, 
            i.numero_serie, 
            s.nombre AS nombre_sucursal,
            COALESCE(u_current.nombre_completo, a_current.nombre_asignado_texto, 'Sin Asignar') AS nombre_asignado,
            i.fecha_compra, 
            i.estado,
            i.notas
        FROM inventario i
        LEFT JOIN sucursales s ON i.sucursal_id = s.id
        LEFT JOIN inventario_asignaciones a_current ON a_current.equipo_id = i.id AND a_current.fecha_fin IS NULL
        LEFT JOIN usuarios u_current ON a_current.usuario_id = u_current.id
        $where_clause
        ORDER BY i.id DESC
    ";

    $stmt = $pdo->prepare($sql_export);
    $stmt->execute($params);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC); // La variable correcta es $registros

} catch (PDOException $e) {
    die("Error al consultar el inventario para exportar: " . $e->getMessage());
}


// --- GENERACIÓN DEL ARCHIVO CSV (Excel) ---

// 1. Definir el nombre del archivo
$filename = "reporte_inventario_" . date('Y-m-d') . ".csv";

// 2. Cabeceras HTTP para forzar la descarga
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '";');

// BOM para UTF-8 (para que Excel abra los acentos correctamente)
echo "\xEF\xBB\xBF";

// 3. Abrir el flujo de salida de PHP
$output = fopen('php://output', 'w');

// 4. Escribir la fila de encabezados del CSV
fputcsv($output, [
    'Tipo de Equipo', 
    'Marca', 
    'Modelo', 
    'Numero de Serie',
    'Sucursal', 
    'Usuario Asignado', 
    'Fecha de Compra', 
    'Estado', 
    'Notas'
]);

// 5. Escribir los datos de cada equipo en el CSV
// ***** CORRECCIÓN: Usamos la variable $registros en lugar de $equipos *****
if (count($registros) > 0) {
    foreach ($registros as $fila) {
        fputcsv($output, [
            $fila['tipo_equipo'],
            $fila['marca'],
            $fila['modelo'],
            $fila['numero_serie'],
            $fila['nombre_sucursal'],
            $fila['nombre_asignado'],
            $fila['fecha_compra'],
            $fila['estado'],
            $fila['notas']
        ]);
    }
}

// 6. Cerrar el flujo y terminar el script
fclose($output);
exit();