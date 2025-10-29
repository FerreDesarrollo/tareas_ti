<?php
// ***** CAMBIO: Verificamos si la sesión ya está activa antes de iniciarla *****
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    exit('Acceso denegado.');
}

// ***** CAMBIO: Corregimos la ruta para "subir un nivel" con ../ *****
require_once __DIR__ . '/fpdf/fpdf.php'; 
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
            i.tipo_equipo, i.marca, i.modelo, i.numero_serie, i.estado, i.fecha_compra,
            s.nombre AS nombre_sucursal,
            COALESCE(u_current.nombre_completo, a_current.nombre_asignado_texto, 'Sin Asignar') AS nombre_asignado
        FROM inventario i
        LEFT JOIN sucursales s ON i.sucursal_id = s.id
        LEFT JOIN inventario_asignaciones a_current ON a_current.equipo_id = i.id AND a_current.fecha_fin IS NULL
        LEFT JOIN usuarios u_current ON a_current.usuario_id = u_current.id
        $where_clause
        ORDER BY s.nombre, i.tipo_equipo
    ";
    $stmt = $pdo->prepare($sql_export);
    $stmt->execute($params);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) { 
    die("Error al consultar el inventario para exportar: " . $e->getMessage()); 
}

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',15);
        $this->Cell(0,10, 'Reporte de Inventario de Equipo', 0, 1, 'C');
        $this->SetFont('Arial','',10);
        $this->Cell(0,10, 'Generado el: ' . date('d/m/Y'), 0, 1, 'C');
        $this->Ln(5);
    }
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10, 'Pagina '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

// --- GENERACIÓN DEL DOCUMENTO PDF ---
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$header = ['Tipo', 'Marca / Modelo', 'N/S', 'Sucursal', 'Asignado a', 'Fecha Compra', 'Estado'];
$widths = [30, 60, 45, 45, 45, 25, 25];

// Imprimir la cabecera de la tabla
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('Arial','B',9);
for($i=0; $i<count($header); $i++) {
    $pdf->Cell($widths[$i], 7, utf8_decode($header[$i]), 1, 0, 'C', true);
}
$pdf->Ln();

// Imprimir los datos de la tabla
$pdf->SetFont('Arial','',8);
if (count($registros) > 0) {
    foreach($registros as $row) {
        $pdf->Cell($widths[0], 6, utf8_decode($row['tipo_equipo']), 1);
        $pdf->Cell($widths[1], 6, utf8_decode($row['marca'] . ' - ' . $row['modelo']), 1);
        $pdf->Cell($widths[2], 6, utf8_decode($row['numero_serie']), 1);
        $pdf->Cell($widths[3], 6, utf8_decode($row['nombre_sucursal']), 1);
        $pdf->Cell($widths[4], 6, utf8_decode($row['nombre_asignado']), 1);
        $fecha_compra = $row['fecha_compra'] ? date('d/m/Y', strtotime($row['fecha_compra'])) : 'N/A';
        $pdf->Cell($widths[5], 6, utf8_decode($fecha_compra), 1);
        $pdf->Cell($widths[6], 6, utf8_decode($row['estado']), 1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(array_sum($widths), 10, 'No hay registros que coincidan con el filtro.', 1, 1, 'C');
}

$pdf->Output('D', 'Reporte_Inventario_'.date('Y-m-d').'.pdf');
exit();
?>