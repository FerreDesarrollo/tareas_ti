<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
include 'conexion.php';
require('../fpdf.php'); // Asegúrate que esta ruta sea correcta

$asignacion_id = $_GET['asignacion_id'] ?? 0;
if (empty($asignacion_id)) {
    die("Error: No se proporcionó un ID de asignación.");
}

// Consulta para obtener todos los datos necesarios (es la misma que antes)
try {
    $sql = "
        SELECT
            ia.fecha_inicio,
            ia.fecha_fin,
            COALESCE(u.nombre_completo, ia.nombre_asignado_texto, 'No especificado') AS nombre_responsable,
            i.tipo_equipo,
            i.marca,
            i.modelo,
            i.numero_serie,
            i.notas,
            s.nombre AS nombre_sucursal
        FROM inventario_asignaciones AS ia
        JOIN inventario AS i ON ia.equipo_id = i.id
        JOIN sucursales AS s ON i.sucursal_id = s.id
        LEFT JOIN usuarios AS u ON ia.usuario_id = u.id
        WHERE ia.id = ?
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$asignacion_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        die("No se encontró la asignación.");
    }
} catch (PDOException $e) {
    die("Error al consultar los datos: " . $e->getMessage());
}


// Clase extendida para poder crear un Header y Footer si se necesita
class PDF extends FPDF
{
    // Cabecera de página (opcional, por si quieres añadirla después)
    function Header()
    {
        // Puedes poner un logo o título aquí si quieres que se repita en cada página
    }

    // Pie de página (opcional)
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10, 'Pagina '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

// Creación del PDF
$pdf = new PDF('P','mm','Letter');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

// --- Cabecera del Documento ---
// Logo (opcional, si tienes una imagen)
// $pdf->Image('ruta/a/tu/logo.png', 10, 8, 33);
$pdf->SetXY(55, 10);
$pdf->SetFont('Arial','B',14);
$pdf->SetFillColor(224, 224, 224); // Gris claro
$pdf->MultiCell(100, 8, utf8_decode('ENTREGA DE EQUIPO PERMANENTE Y TEMPORAL FERREPACIFICO GROUP'), 1, 'C', true);

$pdf->SetXY(155, 10);
$pdf->SetFont('Arial','',9);
$pdf->Cell(50, 8, utf8_decode('Código: FG-TIFSP-04'), 1, 1, 'L');
$pdf->SetX(155);
$pdf->Cell(50, 8, utf8_decode('Versión: 2.1'), 1, 1, 'L');

// Salto de línea
$pdf->Ln(5);

// --- Información General ---
$pdf->SetFont('Arial','B',9);
$pdf->Cell(45, 7, utf8_decode('FECHA DE ELABORACIÓN:'), 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(55, 7, date("d/m/Y", strtotime($data['fecha_inicio'])), 1, 0, 'L');
$pdf->SetFont('Arial','B',9);
$pdf->Cell(30, 7, 'SUCURSAL:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, utf8_decode($data['nombre_sucursal']), 1, 1, 'L');

$pdf->SetFont('Arial','B',9);
$pdf->Cell(45, 7, 'MOTIVO DE ENTREGA:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, utf8_decode('Asignación de equipo para actividades laborales'), 1, 1, 'L');

$pdf->Ln(5);

// --- Sección de Descripción del Equipo ---
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(242, 242, 242);
$pdf->Cell(0, 7, utf8_decode('DESCRIPCIÓN'), 1, 1, 'C', true);

$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'EQUIPO:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(60, 7, utf8_decode($data['tipo_equipo']), 1, 0, 'L');
$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'TIPO DE ENTREGA:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, (is_null($data['fecha_fin']) ? "PERMANENTE" : "TEMPORAL"), 1, 1, 'L');

$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'NOMBRE DEL EQUIPO:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, utf8_decode($data['tipo_equipo'] . ' ' . $data['marca']), 1, 1, 'L');

$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'MARCA:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(60, 7, utf8_decode($data['marca']), 1, 0, 'L');
$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'MODELO:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, utf8_decode($data['modelo']), 1, 1, 'L');

$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'SERIE EQUIPO:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, utf8_decode($data['numero_serie']), 1, 1, 'L');

// Campos adicionales (puedes llenarlos si los agregas a tu BD)
$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'PROCESADOR:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(60, 7, 'N/A', 1, 0, 'L');
$pdf->SetFont('Arial','B',9);
$pdf->Cell(40, 7, 'DISCO DURO:', 1, 0, 'L');
$pdf->SetFont('Arial','',9);
$pdf->Cell(0, 7, 'N/A', 1, 1, 'L');

// ... (Puedes agregar más filas para RAM, Monitor, etc. de la misma manera)

$pdf->Ln(5);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0, 7, utf8_decode('OBSERVACIONES'), 1, 1, 'C', true);
$pdf->SetFont('Arial','',9);
$pdf->MultiCell(0, 7, utf8_decode($data['notas'] ?? 'Sin observaciones.'), 1, 'L');

$pdf->Ln(5);

// --- Términos y Condiciones ---
$pdf->SetFont('Arial','',8);
$texto_largo = "Acepto este equipo propiedad de FERREPACIFICO CORPORATION S.A. DE C.V. y me responsabilizo a salvaguardar de cualquier daño, mantener siempre en buen estado y limpieza, así mismo me comprometo a reportar cualquier tipo de avería o falla que presente el equipo, entendiéndose que soy responsable del mal uso o daños derivados de una negligencia.";
$pdf->MultiCell(0, 4, utf8_decode($texto_largo));
$pdf->Ln(3);
$pdf->MultiCell(0, 4, utf8_decode(
    "*Queda estrictamente prohibido realizar cambios en los equipos sin previo aviso al depto. De Tecnologías\n" .
    "*Queda prohibido introducir Memorias USB.\n" .
    "*No hacer mal uso de la navegación en internet.\n" .
    "*Al terminar la relación laboral entregara al depto. de tecnologías el equipo para su liberación y Control.\n" .
    "*Los equipos se encuentran inventariados y no podrán asignarse sin previo aviso al depto. De Tecnologías."
));

// --- Firmas ---
$pdf->SetY($pdf->GetY() + 25); // Bajar 25mm para dar espacio a las firmas

// Firma del Responsable
$pdf->Cell(90, 10, utf8_decode($data['nombre_responsable']), 0, 0, 'C');
$pdf->Cell(15, 10, '', 0, 0, 'C'); // Espacio
// Firma del Jefe Inmediato
$pdf->Cell(90, 10, '', 0, 1, 'C');

// Líneas de firma
$pdf->Line(15, $pdf->GetY(), 100, $pdf->GetY());
$pdf->Line(115, $pdf->GetY(), 200, $pdf->GetY());

// Etiquetas de firma
$pdf->SetFont('Arial','B',9);
$pdf->Cell(90, 10, 'RESPONSABLE', 0, 0, 'C');
$pdf->Cell(15, 10, '', 0, 0, 'C'); // Espacio
$pdf->Cell(90, 10, 'NOMBRE Y FIRMA DE JEFE INMEDIATO', 0, 1, 'C');


// --- Salida del PDF ---
$filename = "Responsiva_" . str_replace(' ', '_', $data['nombre_responsable']) . "_" . $data['numero_serie'] . ".pdf";
$pdf->Output('I', $filename); // 'I' para previsualizar, 'D' para forzar descarga